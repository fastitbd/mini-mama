<?php

namespace App\Services;

use App\Models\AdjustStockItem;
use App\Models\DamageItem;
use App\Models\Invoice;
use App\Models\InvoiceItem;
use App\Models\PurchaseItem;
use App\Models\ReturnItem;
use App\Models\ReturnPurchaseItem;
use App\Models\TransferItem;
use Illuminate\Support\Facades\DB;

class StockMetricsService
{
    /**
     * Bulk-fetch live stock totals for frontend listings in a single SQL query.
     *
     * @param  array<int>  $productIds
     * @return array<int, array{has_purchases: bool, total_stock: float}>
     */
    public static function bulkFrontendStocks(array $productIds): array
    {
        if (empty($productIds)) {
            return [];
        }

        $rows = PurchaseItem::selectRaw('product_id, COUNT(*) as row_count, SUM(stock_qty) as total_stock')
            ->whereIn('product_id', $productIds)
            ->groupBy('product_id')
            ->get();

        $map = [];
        foreach ($rows as $row) {
            $map[(int) $row->product_id] = [
                'has_purchases' => (int) $row->row_count > 0,
                'total_stock' => max(0.0, (float) $row->total_stock),
            ];
        }

        return $map;
    }

    /**
     * Bulk-fetch variation-level stock totals for a single product in 1 SQL query.
     *
     * @return array<int, float>
     */
    public static function bulkVariationStocks(int $productId): array
    {
        $rows = PurchaseItem::selectRaw('product_variation_id, SUM(stock_qty) as total_stock')
            ->where('product_id', $productId)
            ->whereNotNull('product_variation_id')
            ->groupBy('product_variation_id')
            ->get();

        $map = [];
        foreach ($rows as $row) {
            $map[(int) $row->product_variation_id] = max(0.0, (float) $row->total_stock);
        }

        return $map;
    }

    /**
     * Bulk-fetch variation-level stock totals for multiple products + optional branch filter.
     * Returns map keyed by "{$productId}:{$variationId}" (or "{$productId}:0" for non-variation).
     *
     * @param  array<int>  $productIds
     * @return array<string, float>
     */
    public static function bulkOrderItemStocks(array $productIds, bool $onlyPositive = true): array
    {
        if (empty($productIds)) {
            return [];
        }

        $query = PurchaseItem::selectRaw('product_id, COALESCE(product_variation_id, 0) as var_id, SUM(stock_qty) as total_stock')
            ->whereIn('product_id', $productIds);

        if ($onlyPositive) {
            $query->where('stock_qty', '>', 0);
        }

        $rows = $query->groupBy('product_id', DB::raw('COALESCE(product_variation_id, 0)'))->get();

        $totals = [];
        $byVar = [];
        foreach ($rows as $row) {
            $pid = (int) $row->product_id;
            $vid = (int) $row->var_id;
            $qty = (float) $row->total_stock;
            $byVar["{$pid}:{$vid}"] = $qty;
            $totals[$pid] = ($totals[$pid] ?? 0.0) + $qty;
        }

        return [
            'by_variation' => $byVar,
            'by_product' => $totals,
        ];
    }

    /**
     * Compute stock valuation (purchase value & sale value) across many products
     * using GROUP BY aggregates instead of per-product N+1 queries.
     *
     * @param  \Illuminate\Support\Collection  $products  Products with `unit` relation loaded
     * @return array{purchase_value: float, sale_value: float, fake_stock_by_product: array<int, float>, unit_cost_by_product: array<int, float>}
     */
    public static function bulkStockValuation($products, ?int $branchId = null): array
    {
        if (!$products || $products->isEmpty()) {
            return [
                'purchase_value' => 0.0,
                'sale_value' => 0.0,
                'fake_stock_by_product' => [],
                'unit_cost_by_product' => [],
            ];
        }

        $productIds = $products->pluck('id')->map(fn ($id) => (int) $id)->unique()->values()->all();
        $user = auth()->user();
        $hasFakeSale = $user && (float) ($user->fake_sale_percentage ?? 0) > 0;

        // 1. Single aggregate query on purchase_items for actual stock + active batch valuation + historical weighted avg
        $purAggQuery = PurchaseItem::selectRaw('
                product_id,
                SUM(stock_qty) as actual_stock,
                SUM(CASE WHEN stock_qty > 0 THEN stock_qty ELSE 0 END) as active_stock_sum,
                SUM(CASE WHEN stock_qty > 0 THEN stock_qty * rate ELSE 0 END) as active_rate_val,
                SUM(main_qty) as all_main_qty,
                SUM(COALESCE(sub_qty, 0)) as all_sub_qty,
                SUM(subtotal) as all_subtotal
            ')
            ->whereIn('product_id', $productIds);

        if ($branchId) {
            $purAggQuery->where('branch_id', $branchId);
        }

        $purAgg = $purAggQuery->groupBy('product_id')->get()->keyBy('product_id');

        // 2. Fake-sale adjustment (only runs when user has fake_sale_percentage > 0)
        $fakeDiffByProduct = [];
        if ($hasFakeSale) {
            $fakeDiffByProduct = self::computeFakeStockDiffs($productIds, $products, $branchId);
        }

        $availPurchaseVal = 0.0;
        $availSaleVal = 0.0;
        $fakeStockByProduct = [];
        $unitCostByProduct = [];

        foreach ($products as $product) {
            $pid = (int) $product->id;
            $factor = ($product->unit && (float) $product->unit->related_value > 0)
                ? (float) $product->unit->related_value
                : 1.0;

            $row = $purAgg->get($pid);
            $actualStock = $row ? (float) $row->actual_stock : 0.0;
            $fakeStockQty = $actualStock + ($fakeDiffByProduct[$pid] ?? 0.0);

            // Unit cost mirrors product_purchase_unit_cost()
            $activeStockSum = $row ? (float) $row->active_stock_sum : 0.0;
            if ($activeStockSum > 0) {
                $unitCost = ((float) $row->active_rate_val / $factor) / $activeStockSum;
            } else {
                $totalPurQty = $row ? ((float) $row->all_main_qty + ((float) $row->all_sub_qty / $factor)) : 0.0;
                $totalPurSubtotal = $row ? (float) $row->all_subtotal : 0.0;
                if ($totalPurQty > 0 && $totalPurSubtotal > 0) {
                    $unitCost = ($totalPurSubtotal / $totalPurQty) / $factor;
                } else {
                    $unitCost = ((float) $product->purchase_price) / $factor;
                }
            }

            $sellingPriceUnit = ((float) ($product->selling_price ?: $product->dis_selling_price)) / $factor;

            $availPurchaseVal += $fakeStockQty * $unitCost;
            $availSaleVal += $fakeStockQty * $sellingPriceUnit;
            $fakeStockByProduct[$pid] = $fakeStockQty;
            $unitCostByProduct[$pid] = $unitCost;
        }

        return [
            'purchase_value' => $availPurchaseVal,
            'sale_value' => $availSaleVal,
            'fake_stock_by_product' => $fakeStockByProduct,
            'unit_cost_by_product' => $unitCostByProduct,
        ];
    }

    /**
     * Compute bulk stock movement breakdown for a collection of products
     * in ~7-8 GROUP BY SQL queries regardless of product count.
     *
     * @param  \Illuminate\Support\Collection  $products  Products with `unit.related_unit` loaded
     * @return array<int, array<string, mixed>>
     */
    public static function bulkProductMetrics($products, ?int $branchId = null): array
    {
        if (!$products || $products->isEmpty()) {
            return [];
        }

        $productIds = $products->pluck('id')->map(fn ($id) => (int) $id)->unique()->values()->all();
        $user = auth()->user();
        $hasFakeSale = $user && (float) ($user->fake_sale_percentage ?? 0) > 0;

        // 1. Purchase items (non-transfer for purchased_qty + all for stock & cost)
        $purNonTransferQ = PurchaseItem::selectRaw('product_id, SUM(main_qty) as main_qty, SUM(COALESCE(sub_qty, 0)) as sub_qty')
            ->whereIn('product_id', $productIds)
            ->whereHas('purchase', function ($q) {
                $q->where(function ($sub) {
                    $sub->whereNull('is_transfer')->orWhere('is_transfer', 0);
                });
            });
        if ($branchId) {
            $purNonTransferQ->where('branch_id', $branchId);
        }
        $purNonTransfer = $purNonTransferQ->groupBy('product_id')->get()->keyBy('product_id');

        // 2. Valuation + actual stock
        $valuation = self::bulkStockValuation($products, $branchId);

        // 3. Invoice items (sale qty)
        $invMap = [];
        if ($hasFakeSale) {
            $invQ = InvoiceItem::with('invoice:id,branch_id,created_at')
                ->select('id', 'invoice_id', 'product_id', 'branch_id', 'actual_main', 'actual_sub', 'main_qty', 'sub_qty', 'created_at')
                ->whereIn('product_id', $productIds);
            if ($branchId) {
                $invQ->where('branch_id', $branchId);
            }
            $allInv = $invQ->get();
            foreach ($allInv->groupBy('product_id') as $pid => $items) {
                $filtered = InvoiceItem::filterByFakeSale($items);
                $invMap[(int) $pid] = [
                    'main_qty' => (float) $filtered->sum('actual_main'),
                    'sub_qty' => (float) $filtered->sum('actual_sub'),
                ];
            }
        } else {
            $invQ = InvoiceItem::selectRaw('product_id, SUM(COALESCE(actual_main, main_qty)) as main_qty, SUM(COALESCE(actual_sub, sub_qty, 0)) as sub_qty')
                ->whereIn('product_id', $productIds);
            if ($branchId) {
                $invQ->where('branch_id', $branchId);
            }
            foreach ($invQ->groupBy('product_id')->get() as $row) {
                $invMap[(int) $row->product_id] = [
                    'main_qty' => (float) $row->main_qty,
                    'sub_qty' => (float) $row->sub_qty,
                ];
            }
        }

        // 4. Return items (sale returns)
        $retMap = [];
        if ($hasFakeSale) {
            $retQ = ReturnItem::with('return.invoice:id,created_by')
                ->select('id', 'return_id', 'product_id', 'branch_id', 'main_qty', 'sub_qty')
                ->whereIn('product_id', $productIds);
            if ($branchId) {
                $retQ->where('branch_id', $branchId);
            }
            $allRet = $retQ->get();
            foreach ($allRet->groupBy('product_id') as $pid => $items) {
                $filtered = ReturnItem::filterByFakeSale($items);
                $retMap[(int) $pid] = [
                    'main_qty' => (float) $filtered->sum('main_qty'),
                    'sub_qty' => (float) $filtered->sum('sub_qty'),
                ];
            }
        } else {
            $retQ = ReturnItem::selectRaw('product_id, SUM(main_qty) as main_qty, SUM(COALESCE(sub_qty, 0)) as sub_qty')
                ->whereIn('product_id', $productIds);
            if ($branchId) {
                $retQ->where('branch_id', $branchId);
            }
            foreach ($retQ->groupBy('product_id')->get() as $row) {
                $retMap[(int) $row->product_id] = [
                    'main_qty' => (float) $row->main_qty,
                    'sub_qty' => (float) $row->sub_qty,
                ];
            }
        }

        // 5. Return purchase items
        $retPurQ = ReturnPurchaseItem::selectRaw('product_id, SUM(main_qty) as main_qty, SUM(COALESCE(sub_qty, 0)) as sub_qty')
            ->whereIn('product_id', $productIds);
        if ($branchId) {
            $retPurQ->where('branch_id', $branchId);
        }
        $retPur = $retPurQ->groupBy('product_id')->get()->keyBy('product_id');

        // 6. Transfer out / receive in
        $trOutQ = TransferItem::selectRaw('product_id, SUM(main_qty) as main_qty, SUM(COALESCE(sub_qty, 0)) as sub_qty')
            ->whereIn('product_id', $productIds);
        if ($branchId) {
            $trOutQ->where('from_branch_id', $branchId);
        }
        $trOut = $trOutQ->groupBy('product_id')->get()->keyBy('product_id');

        $trInQ = TransferItem::selectRaw('product_id, SUM(main_qty) as main_qty, SUM(COALESCE(sub_qty, 0)) as sub_qty')
            ->where('status', 1)
            ->whereIn('product_id', $productIds);
        if ($branchId) {
            $trInQ->where('to_branch_id', $branchId);
        }
        $trIn = $trInQ->groupBy('product_id')->get()->keyBy('product_id');

        // 7. Damage items
        $dmgQ = DamageItem::selectRaw('product_id, SUM(main_qty) as main_qty, SUM(COALESCE(sub_qty, 0)) as sub_qty')
            ->whereIn('product_id', $productIds);
        if ($branchId) {
            $dmgQ->where('branch_id', $branchId);
        }
        $dmg = $dmgQ->groupBy('product_id')->get()->keyBy('product_id');

        // 8. Adjust stock items (in & out in a single query)
        $adjQ = AdjustStockItem::selectRaw('
                product_id,
                SUM(CASE WHEN stock_status = 1 THEN main_qty ELSE 0 END) as in_main,
                SUM(CASE WHEN stock_status = 1 THEN COALESCE(sub_qty, 0) ELSE 0 END) as in_sub,
                SUM(CASE WHEN stock_status = 0 THEN main_qty ELSE 0 END) as out_main,
                SUM(CASE WHEN stock_status = 0 THEN COALESCE(sub_qty, 0) ELSE 0 END) as out_sub
            ')
            ->whereIn('product_id', $productIds);
        if ($branchId) {
            $adjQ->where('branch_id', $branchId);
        }
        $adj = $adjQ->groupBy('product_id')->get()->keyBy('product_id');

        $result = [];
        foreach ($products as $product) {
            $pid = (int) $product->id;
            $unit = $product->unit;
            $hasSub = $unit && $unit->related_unit != null;
            $factor = ($unit && (float) $unit->related_value > 0) ? (float) $unit->related_value : 1.0;

            $purRow = $purNonTransfer->get($pid);
            $invRow = $invMap[$pid] ?? ['main_qty' => 0.0, 'sub_qty' => 0.0];
            $retRow = $retMap[$pid] ?? ['main_qty' => 0.0, 'sub_qty' => 0.0];
            $rpRow = $retPur->get($pid);
            $toRow = $trOut->get($pid);
            $tiRow = $trIn->get($pid);
            $dmRow = $dmg->get($pid);
            $ajRow = $adj->get($pid);

            $fakeStock = $valuation['fake_stock_by_product'][$pid] ?? 0.0;
            $unitCost = $valuation['unit_cost_by_product'][$pid] ?? 0.0;

            $result[$pid] = [
                'purchased_qty' => self::formatQty($purRow->main_qty ?? 0, $purRow->sub_qty ?? 0, $unit, $hasSub, $factor),
                'purchased_num' => (float) ($purRow->main_qty ?? 0),
                'invoiced_qty' => self::formatQty($invRow['main_qty'], $invRow['sub_qty'], $unit, $hasSub, $factor),
                'invoiced_num' => (float) $invRow['main_qty'],
                'returned_qty' => self::formatQty($retRow['main_qty'], $retRow['sub_qty'], $unit, $hasSub, $factor),
                'returned_num' => (float) $retRow['main_qty'],
                'return_pur_qty' => self::formatQty($rpRow->main_qty ?? 0, $rpRow->sub_qty ?? 0, $unit, $hasSub, $factor),
                'return_pur_num' => (float) ($rpRow->main_qty ?? 0),
                'transfer_qty' => self::formatQty($toRow->main_qty ?? 0, $toRow->sub_qty ?? 0, $unit, $hasSub, $factor),
                'transfer_num' => (float) ($toRow->main_qty ?? 0),
                'receive_qty' => self::formatQty($tiRow->main_qty ?? 0, $tiRow->sub_qty ?? 0, $unit, $hasSub, $factor),
                'receive_num' => (float) ($tiRow->main_qty ?? 0),
                'damaged_qty' => self::formatQty($dmRow->main_qty ?? 0, $dmRow->sub_qty ?? 0, $unit, $hasSub, $factor),
                'damaged_num' => (float) ($dmRow->main_qty ?? 0),
                'adjust_in' => self::formatQty($ajRow->in_main ?? 0, $ajRow->in_sub ?? 0, $unit, $hasSub, $factor),
                'adjust_in_num' => (float) ($ajRow->in_main ?? 0),
                'adjust_out' => self::formatQty($ajRow->out_main ?? 0, $ajRow->out_sub ?? 0, $unit, $hasSub, $factor),
                'adjust_out_num' => (float) ($ajRow->out_main ?? 0),
                'fake_stock_val' => $fakeStock,
                'stock_qty_num' => $fakeStock / $factor,
                'stock_formatted' => self::formatStockFromBase($fakeStock, $unit, $hasSub, $factor),
                'unit_cost' => $unitCost,
            ];
        }

        return $result;
    }

    /**
     * Compute fake-sale stock adjustment delta per product using only 2 bulk queries.
     *
     * @param  array<int>  $productIds
     * @return array<int, float>
     */
    private static function computeFakeStockDiffs(array $productIds, $products, ?int $branchId): array
    {
        $factors = [];
        foreach ($products as $p) {
            $f = ($p->unit && (float) $p->unit->related_value > 0) ? (float) $p->unit->related_value : 1.0;
            $factors[(int) $p->id] = $f;
        }

        $invQ = InvoiceItem::with('invoice:id,branch_id,created_at')
            ->select('id', 'invoice_id', 'product_id', 'branch_id', 'main_qty', 'sub_qty', 'created_at')
            ->whereIn('product_id', $productIds);
        $retQ = ReturnItem::with('return.invoice:id,created_by')
            ->select('id', 'return_id', 'product_id', 'branch_id', 'main_qty', 'sub_qty')
            ->whereIn('product_id', $productIds);

        if ($branchId) {
            $invQ->where('branch_id', $branchId);
            $retQ->where('branch_id', $branchId);
        }

        $invGrouped = $invQ->get()->groupBy('product_id');
        $retGrouped = $retQ->get()->groupBy('product_id');

        $diffs = [];
        foreach ($productIds as $pid) {
            $factor = $factors[$pid] ?? 1.0;
            $invItems = $invGrouped->get($pid, collect());
            $actualInv = $invItems->sum(fn ($i) => ($i->main_qty * $factor) + ($i->sub_qty ?? 0));
            $fakeInv = $invItems->isNotEmpty()
                ? InvoiceItem::filterByFakeSale($invItems)->sum(fn ($i) => ($i->main_qty * $factor) + ($i->sub_qty ?? 0))
                : 0.0;

            $retItems = $retGrouped->get($pid, collect());
            $actualRet = $retItems->sum(fn ($i) => ($i->main_qty * $factor) + ($i->sub_qty ?? 0));
            $fakeRet = $retItems->isNotEmpty()
                ? ReturnItem::filterByFakeSale($retItems)->sum(fn ($i) => ($i->main_qty * $factor) + ($i->sub_qty ?? 0))
                : 0.0;

            $diffs[$pid] = ($actualInv - $fakeInv) - ($actualRet - $fakeRet);
        }

        return $diffs;
    }

    private static function formatQty($main, $sub, $unit, bool $hasSub, float $factor): string
    {
        $unitName = $unit->name ?? 'pcs';
        if (!$hasSub) {
            return (float) $main . ' ' . $unitName;
        }
        $subName = $unit->related_unit->name ?? '';
        $total = ((float) $main * $factor) + (float) $sub;
        $whole = floor($total / $factor);
        $rem = $total - ($whole * $factor);
        return $whole . ' ' . $unitName . ' ' . $rem . ' ' . $subName;
    }

    private static function formatStockFromBase(float $baseStock, $unit, bool $hasSub, float $factor): string
    {
        $unitName = $unit->name ?? 'pcs';
        if (!$hasSub) {
            return $baseStock . ' ' . $unitName;
        }
        $main = floor($baseStock / $factor);
        $sub = fmod($baseStock, $factor);
        if ($sub == 0) {
            return $main . ' ' . $unitName;
        }
        return $main . ' ' . $unitName . ' ' . $sub . ' ' . ($unit->related_unit->name ?? '');
    }
}
