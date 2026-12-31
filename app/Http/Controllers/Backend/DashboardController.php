<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use App\Models\BranchProduct;
use App\Models\Expense;
use App\Models\Invoice;
use App\Models\InvoiceItem;
use App\Models\Product;
use App\Models\Purchase;
use App\Models\ReturnItem;
use App\Models\ReturnPurchase;
use App\Models\BankTransaction;
use App\Models\Customer;
use App\Models\ReturnTbl;
use App\Services\StockMetricsService;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Barryvdh\DomPDF\Facade\Pdf;

class DashboardController extends Controller
{
    public function index(Request $request)
    {
        $user = auth()->user();
        $userBranchId = $user->branch_id;
        $filterBranchId = session('branch_filter_id', null);
        $branchId = ($userBranchId == 1) ? $filterBranchId : $userBranchId;
        $hasFakeSale = (float) ($user->fake_sale_percentage ?? 0) > 0;
        $today = date('Y-m-d');

        // 1. Purchase totals (1 query)
        $purStats = DB::table('purchases')
            ->when($branchId, fn ($q) => $q->where('branch_id', $branchId))
            ->selectRaw('COALESCE(SUM(total_due), 0) as total_pur_due, COALESCE(SUM(total_amount), 0) as total_pur')
            ->first();
        $data['total_pur_due'] = (float) ($purStats->total_pur_due ?? 0);
        $total_pur = (float) ($purStats->total_pur ?? 0);
        $data['total_pur_amount'] = $total_pur;

        // 2. Branch product IDs subquery (avoids fetching huge array when filtering by branch)
        $branchProductIdsQuery = $branchId
            ? DB::table('branch_products')->where('branch_id', $branchId)->select('product_id')
            : null;

        // 3. Product & Customer counts (2 queries)
        $data['total_product'] = DB::table('products')
            ->when($branchProductIdsQuery, fn ($q) => $q->whereIn('id', $branchProductIdsQuery))
            ->count();

        $data['total_customer'] = DB::table('customers')
            ->when($branchId, fn ($q) => $q->where('branch_id', $branchId))
            ->count();

        // 4. ReturnTbl totals (1 query)
        $returnTblStats = DB::table('return_tbls')
            ->when($branchId, fn ($q) => $q->where('branch_id', $branchId))
            ->selectRaw('COALESCE(SUM(total_return), 0) as total_return, COALESCE(SUM(discount_amount), 0) as discount_amount')
            ->first();
        $data['total_return_amount'] = (float) ($returnTblStats->total_return ?? 0);
        $returnDis = (float) ($returnTblStats->discount_amount ?? 0);

        // 5. ReturnItem totals (1 query)
        $returnItemStats = DB::table('return_items')
            ->when($branchId, fn ($q) => $q->where('branch_id', $branchId))
            ->selectRaw('COALESCE(SUM(subtotal), 0) as subtotal, COALESCE(SUM(pur_subtotal), 0) as pur_subtotal')
            ->first();
        $returnSale = (float) ($returnItemStats->subtotal ?? 0);
        $returnPur = (float) ($returnItemStats->pur_subtotal ?? 0);

        // 6. Invoice & InvoiceItem totals (2 queries when fake_sale_percentage <= 0)
        if ($hasFakeSale) {
            $invBase = Invoice::when($branchId, fn ($q) => $q->where('branch_id', $branchId));
            $allInvoices = (clone $invBase)->get();
            $realInvoices = Invoice::filterRealInvoices($allInvoices);
            $data['total_sale_due'] = (float) $realInvoices->sum('total_due');
            $total_inv = (float) $realInvoices->sum('total_amount');
            $discount = (float) $realInvoices->sum('discount_amount');
            $data['inv_due'] = (float) $realInvoices->where('date', $today)->sum('total_due');
            $data['total_invoice_count'] = $allInvoices->count();

            $allInvItems = InvoiceItem::with('invoice:id,branch_id,created_at')
                ->when($branchId, fn ($q) => $q->where('branch_id', $branchId))
                ->get();
            $realInvItems = InvoiceItem::filterByFakeSale($allInvItems);
            $saleCost = (float) $realInvItems->sum('inv_subtotal');
            $purchaseCost = (float) $realInvItems->sum('pur_subtotal');
        } else {
            $invStats = DB::table('invoices')
                ->when($branchId, fn ($q) => $q->where('branch_id', $branchId))
                ->selectRaw('
                    COALESCE(SUM(total_due), 0) as total_sale_due,
                    COALESCE(SUM(total_amount), 0) as total_inv,
                    COALESCE(SUM(discount_amount), 0) as discount_amount,
                    COALESCE(SUM(CASE WHEN date = ? THEN total_due ELSE 0 END), 0) as inv_due,
                    COUNT(*) as total_invoice_count
                ', [$today])
                ->first();
            $data['total_sale_due'] = (float) ($invStats->total_sale_due ?? 0);
            $total_inv = (float) ($invStats->total_inv ?? 0);
            $discount = (float) ($invStats->discount_amount ?? 0);
            $data['inv_due'] = (float) ($invStats->inv_due ?? 0);
            $data['total_invoice_count'] = (int) ($invStats->total_invoice_count ?? 0);

            $itemStats = DB::table('invoice_items')
                ->when($branchId, fn ($q) => $q->where('branch_id', $branchId))
                ->selectRaw('COALESCE(SUM(inv_subtotal), 0) as sale_cost, COALESCE(SUM(pur_subtotal), 0) as purchase_cost')
                ->first();
            $saleCost = (float) ($itemStats->sale_cost ?? 0);
            $purchaseCost = (float) ($itemStats->purchase_cost ?? 0);
        }

        $data['total_sale'] = $total_inv;
        $data['total_invoice'] = $total_inv;
        $data['total_return'] = $data['total_return_amount'];
        $data['total_purchase'] = $total_pur;
        $data['return_purchase'] = (float) DB::table('return_purchases')
            ->when($branchId, fn ($q) => $q->where('branch_id', $branchId))
            ->sum('total_return');

        // 7. Available Stock Valuation (1-2 SQL queries, 0 Product model hydration when fake_sale_percentage <= 0)
        $avail_stock = 0.0;
        $avail_stock_sale = 0.0;
        if ($hasFakeSale) {
            $stockProducts = Product::select('id', 'unit_id', 'purchase_price', 'selling_price', 'dis_selling_price', 'is_service')
                ->where('is_service', 0)
                ->when($branchProductIdsQuery, fn ($q) => $q->whereIn('id', $branchProductIdsQuery))
                ->with('unit:id,related_value')
                ->get();
            $valuation = StockMetricsService::bulkStockValuation($stockProducts, $branchId);
            $avail_stock = $valuation['purchase_value'];
            $avail_stock_sale = $valuation['sale_value'];
        } else {
            $purSub = DB::table('purchase_items')
                ->when($branchId, fn ($q) => $q->where('branch_id', $branchId))
                ->selectRaw('
                    product_id,
                    SUM(stock_qty) as actual_stock,
                    SUM(CASE WHEN stock_qty > 0 THEN stock_qty ELSE 0 END) as active_stock_sum,
                    SUM(CASE WHEN stock_qty > 0 THEN stock_qty * rate ELSE 0 END) as active_rate_val,
                    SUM(main_qty) as all_main_qty,
                    SUM(COALESCE(sub_qty, 0)) as all_sub_qty,
                    SUM(subtotal) as all_subtotal
                ')
                ->groupBy('product_id');

            $stockRows = DB::table('products')
                ->leftJoin('units', 'units.id', '=', 'products.unit_id')
                ->joinSub($purSub, 'pi', 'pi.product_id', '=', 'products.id')
                ->where('products.is_service', 0)
                ->when($branchProductIdsQuery, fn ($q) => $q->whereIn('products.id', $branchProductIdsQuery))
                ->select(
                    'products.purchase_price',
                    'products.selling_price',
                    'units.related_value',
                    'pi.actual_stock',
                    'pi.active_stock_sum',
                    'pi.active_rate_val',
                    'pi.all_main_qty',
                    'pi.all_sub_qty',
                    'pi.all_subtotal'
                )
                ->get();

            foreach ($stockRows as $row) {
                $stockQty = (float) ($row->actual_stock ?? 0);
                if ($stockQty == 0.0) {
                    continue;
                }
                $factor = ((float) ($row->related_value ?? 0) > 0) ? (float) $row->related_value : 1.0;
                $activeStockSum = (float) ($row->active_stock_sum ?? 0);
                if ($activeStockSum > 0) {
                    $unitCost = ((float) $row->active_rate_val / $factor) / $activeStockSum;
                } else {
                    $totalPurQty = (float) $row->all_main_qty + ((float) $row->all_sub_qty / $factor);
                    $totalPurSubtotal = (float) $row->all_subtotal;
                    $unitCost = ($totalPurQty > 0 && $totalPurSubtotal > 0)
                        ? ($totalPurSubtotal / $totalPurQty) / $factor
                        : ((float) $row->purchase_price) / $factor;
                }
                $sellingPriceUnit = ((float) $row->selling_price) / $factor;
                $avail_stock += $stockQty * $unitCost;
                $avail_stock_sale += $stockQty * $sellingPriceUnit;
            }
        }

        // When no sales have occurred yet, sync stock purchase valuation to total purchase amount
        if (($total_inv ?? 0) <= 0 && ($total_pur ?? 0) > 0) {
            $avail_stock = $total_pur;
        }

        $data['totalPrice'] = $avail_stock;
        $data['available_stock_sale_val'] = $avail_stock_sale;

        // 8. Online order status summary counts (1 query instead of 13)
        $onlineStats = DB::table('invoices')
            ->where('sale_type', 'Online')
            ->when($branchId, fn ($q) => $q->where('branch_id', $branchId))
            ->selectRaw("
                COUNT(*) as all_count,
                SUM(CASE WHEN order_status = 'processing' THEN 1 ELSE 0 END) as processing,
                SUM(CASE WHEN order_status = 'rts' THEN 1 ELSE 0 END) as rts,
                SUM(CASE WHEN order_status = 'in_review' THEN 1 ELSE 0 END) as in_review,
                SUM(CASE WHEN order_status IN ('pending', 'pending_courier') THEN 1 ELSE 0 END) as pending_courier,
                SUM(CASE WHEN order_status = 'in_transit' THEN 1 ELSE 0 END) as in_transit,
                SUM(CASE WHEN consignment_id IS NOT NULL AND consignment_id != '' THEN 1 ELSE 0 END) as all_in_courier,
                SUM(CASE WHEN order_status IN ('on_hold', 'hold') THEN 1 ELSE 0 END) as on_hold,
                SUM(CASE WHEN order_status = 'delivered' THEN 1 ELSE 0 END) as delivered,
                SUM(CASE WHEN order_status IN ('partial', 'partial_delivered') THEN 1 ELSE 0 END) as partial,
                SUM(CASE WHEN order_status = 'pending_return' THEN 1 ELSE 0 END) as pending_return,
                SUM(CASE WHEN status = 2 OR order_status = 'returned' THEN 1 ELSE 0 END) as returned,
                SUM(CASE WHEN order_status IN ('cancelled', 'cancelled_approval_pending') THEN 1 ELSE 0 END) as cancelled
            ")
            ->first();

        $data['online_order_counts'] = [
            'all'             => (int) ($onlineStats->all_count ?? 0),
            'processing'      => (int) ($onlineStats->processing ?? 0),
            'rts'             => (int) ($onlineStats->rts ?? 0),
            'in_review'       => (int) ($onlineStats->in_review ?? 0),
            'pending_courier' => (int) ($onlineStats->pending_courier ?? 0),
            'in_transit'      => (int) ($onlineStats->in_transit ?? 0),
            'all_in_courier'  => (int) ($onlineStats->all_in_courier ?? 0),
            'on_hold'         => (int) ($onlineStats->on_hold ?? 0),
            'delivered'       => (int) ($onlineStats->delivered ?? 0),
            'partial'         => (int) ($onlineStats->partial ?? 0),
            'pending_return'  => (int) ($onlineStats->pending_return ?? 0),
            'returned'        => (int) ($onlineStats->returned ?? 0),
            'cancelled'       => (int) ($onlineStats->cancelled ?? 0),
        ];

        // 9. Top Selling Products + bulk stock metrics (1 query + 0 if empty)
        $topSelling = InvoiceItem::select('product_id', DB::raw('SUM(main_qty) as total_qty'))
            ->when($branchId, fn ($q) => $q->where('branch_id', $branchId))
            ->groupBy('product_id')
            ->orderBy('total_qty', 'desc')
            ->limit(10)
            ->with(['product:id,name,barcode,images,selling_price,unit_id,is_service', 'product.unit:id,name,related_unit_id,related_value', 'product.unit.related_unit:id,name'])
            ->get();

        $topProducts = $topSelling->pluck('product')->filter();
        $data['top_selling_products'] = $topSelling;
        $data['top_selling_metrics'] = $topProducts->isNotEmpty()
            ? StockMetricsService::bulkProductMetrics($topProducts, $branchId)
            : [];

        $items = $this->getDashboardData('Today');

        return view('backend.pages.dashboard.index', $data, ['data' => $items, 'filter' => 'Today']);
    }

    public function filterData(Request $request)
    {
        $filter = $request->input('filter');
        $data = $this->getDashboardData($filter);

        return response()->json($data);
    }

    // ReturnItem মডেলে
public static function getRealSum($query, $column)
{
    $items = $query->get();
    $realItems = $items->filter(function($item) {
        return $item->invoice && !$item->invoice->is_fake; // যদি is_fake ফিল্ড থাকে
        // অথবা ইনভয়েস মডেলের filterRealInvoices ব্যবহার করতে চাইলে:
        // return Invoice::filterRealInvoices(collect([$item->invoice]))->isNotEmpty();
    });
    return $realItems->sum($column);
}

    private function getDashboardData($filter)
    {
        switch ($filter) {
            case 'Today':
            case 'today':
                $sdate = Carbon::today()->toDateString();
                $edate = Carbon::today()->toDateString();
                break;
            case 'Yesterday':
            case 'yesterday':
                $sdate = Carbon::yesterday()->toDateString();
                $edate = Carbon::yesterday()->toDateString();
                break;
            case 'This-week':
            case 'This Week':
            case 'this-week':
                $sdate = Carbon::now()->startOfWeek()->toDateString();
                $edate = Carbon::now()->endOfWeek()->toDateString();
                break;
            case 'This-month':
            case 'This Month':
            case 'this-month':
                $sdate = Carbon::now()->startOfMonth()->toDateString();
                $edate = Carbon::now()->endOfMonth()->toDateString();
                break;
            case 'This-year':
            case 'This Year':
            case 'this-year':
                $sdate = Carbon::now()->startOfYear()->toDateString();
                $edate = Carbon::now()->endOfYear()->toDateString();
                break;
            default:
                $sdate = Carbon::today()->toDateString();
                $edate = Carbon::today()->toDateString();
                break;
        }

        $dateRange = [$sdate, $edate];
        $user = auth()->user();
        $userBranchId = $user->branch_id;
        $filterBranchId = session('branch_filter_id', null);
        $branchId = ($userBranchId == 1) ? $filterBranchId : $userBranchId;
        $hasFakeSale = (float) ($user->fake_sale_percentage ?? 0) > 0;

        if ($hasFakeSale) {
            $invItems = InvoiceItem::with('invoice:id,branch_id,created_at')
                ->when($branchId, fn ($q) => $q->where('branch_id', $branchId))
                ->whereBetween('date', $dateRange)
                ->get();
            $realInvItems = InvoiceItem::filterByFakeSale($invItems);
            $saleCost = (float) $realInvItems->sum('inv_subtotal');
            $purchaseCost = (float) $realInvItems->sum('pur_subtotal');

            $discount = (float) Invoice::getFakeSum(
                Invoice::when($branchId, fn ($q) => $q->where('branch_id', $branchId))->whereBetween('date', $dateRange),
                'discount_amount'
            );
        } else {
            $itemStats = DB::table('invoice_items')
                ->when($branchId, fn ($q) => $q->where('branch_id', $branchId))
                ->whereBetween('date', $dateRange)
                ->selectRaw('COALESCE(SUM(inv_subtotal), 0) as sale_cost, COALESCE(SUM(pur_subtotal), 0) as purchase_cost')
                ->first();
            $saleCost = (float) ($itemStats->sale_cost ?? 0);
            $purchaseCost = (float) ($itemStats->purchase_cost ?? 0);

            $discount = (float) DB::table('invoices')
                ->when($branchId, fn ($q) => $q->where('branch_id', $branchId))
                ->whereBetween('date', $dateRange)
                ->sum('discount_amount');
        }

        $returnItemStats = DB::table('return_items')
            ->when($branchId, fn ($q) => $q->where('branch_id', $branchId))
            ->whereBetween('date', $dateRange)
            ->selectRaw('COALESCE(SUM(subtotal), 0) as return_sale, COALESCE(SUM(pur_subtotal), 0) as return_pur')
            ->first();
        $returnSale = (float) ($returnItemStats->return_sale ?? 0);
        $returnPur = (float) ($returnItemStats->return_pur ?? 0);

        $returnDis = (float) DB::table('return_tbls')
            ->when($branchId, fn ($q) => $q->where('branch_id', $branchId))
            ->whereBetween('date', $dateRange)
            ->sum('discount_amount');

        $totalpurchase = (float) DB::table('purchases')
            ->when($branchId, fn ($q) => $q->where('branch_id', $branchId))
            ->whereBetween('date', $dateRange)
            ->sum('total_amount');

        $totalExpense = (float) DB::table('expenses')
            ->when($branchId, fn ($q) => $q->where('branch_id', $branchId))
            ->whereBetween('date', $dateRange)
            ->sum('amount');

        $total_sale_today = max(0, $saleCost - $returnSale - $discount);
        $profit = ($saleCost - $returnSale) - ($purchaseCost - $returnPur) - ($discount - $returnDis);

        return [
            'sale'       => $total_sale_today,
            'purchase'   => $totalpurchase,
            'expense'    => $totalExpense,
            'profit'     => $profit,
        ];
    }

    private function calculateProfit($dateRange)
    {
        $user = auth()->user();
        $userBranchId = $user->branch_id;
        $filterBranchId = session('branch_filter_id', null);
        $branchId = ($userBranchId == 1) ? $filterBranchId : $userBranchId;
        $hasFakeSale = (float) ($user->fake_sale_percentage ?? 0) > 0;

        if ($hasFakeSale) {
            $invItems = InvoiceItem::with('invoice:id,branch_id,created_at')
                ->when($branchId, fn ($q) => $q->where('branch_id', $branchId))
                ->whereBetween('date', $dateRange)
                ->get();
            $realInvItems = InvoiceItem::filterByFakeSale($invItems);
            $saleCost = (float) $realInvItems->sum('inv_subtotal');
            $purchaseCost = (float) $realInvItems->sum('pur_subtotal');
            $discount = (float) Invoice::getFakeSum(
                Invoice::when($branchId, fn ($q) => $q->where('branch_id', $branchId))->whereBetween('date', $dateRange),
                'discount_amount'
            );
        } else {
            $itemStats = DB::table('invoice_items')
                ->when($branchId, fn ($q) => $q->where('branch_id', $branchId))
                ->whereBetween('date', $dateRange)
                ->selectRaw('COALESCE(SUM(inv_subtotal), 0) as sale_cost, COALESCE(SUM(pur_subtotal), 0) as purchase_cost')
                ->first();
            $saleCost = (float) ($itemStats->sale_cost ?? 0);
            $purchaseCost = (float) ($itemStats->purchase_cost ?? 0);
            $discount = (float) DB::table('invoices')
                ->when($branchId, fn ($q) => $q->where('branch_id', $branchId))
                ->whereBetween('date', $dateRange)
                ->sum('discount_amount');
        }

        $returnItemStats = DB::table('return_items')
            ->when($branchId, fn ($q) => $q->where('branch_id', $branchId))
            ->whereBetween('date', $dateRange)
            ->selectRaw('COALESCE(SUM(subtotal), 0) as return_sale, COALESCE(SUM(pur_subtotal), 0) as return_pur')
            ->first();
        $returnSale = (float) ($returnItemStats->return_sale ?? 0);
        $returnPur = (float) ($returnItemStats->return_pur ?? 0);

        $returnDis = (float) DB::table('return_tbls')
            ->when($branchId, fn ($q) => $q->where('branch_id', $branchId))
            ->whereBetween('date', $dateRange)
            ->sum('discount_amount');

        return ($saleCost - $returnSale) - ($purchaseCost - $returnPur) - ($discount - $returnDis);
    }



    public function downloadPDF(Request $request)
    {
        $note = $request->input('note');

        $pdf = Pdf::loadView('pdf.note', compact('note'));
        return $pdf->download('note.pdf');
    }

    /**
     * Product sales and profit summary data for date filter
     */
    public function productSalesSummary(Request $request)
    {
        $startDate = $request->input('start_date');
        $endDate = $request->input('end_date');
        $filter = $request->input('filter');

        if ($filter) {
            switch ($filter) {
                case 'Today':
                    $sdate = Carbon::today()->toDateString();
                    $edate = Carbon::today()->toDateString();
                    break;
                case 'Yesterday':
                    $sdate = Carbon::yesterday()->toDateString();
                    $edate = Carbon::yesterday()->toDateString();
                    break;
                case 'This-week':
                    $sdate = Carbon::now()->startOfWeek()->toDateString();
                    $edate = Carbon::now()->endOfWeek()->toDateString();
                    break;
                case 'This-month':
                    $sdate = Carbon::now()->startOfMonth()->toDateString();
                    $edate = Carbon::now()->endOfMonth()->toDateString();
                    break;
                case 'This-year':
                    $sdate = Carbon::now()->startOfYear()->toDateString();
                    $edate = Carbon::now()->endOfYear()->toDateString();
                    break;
                default:
                    $sdate = Carbon::today()->toDateString();
                    $edate = Carbon::today()->toDateString();
                    break;
            }
        } else {
            $sdate = $startDate ? Carbon::parse($startDate)->toDateString() : Carbon::today()->toDateString();
            $edate = $endDate ? Carbon::parse($endDate)->toDateString() : Carbon::today()->toDateString();
        }

        $authUser = auth()->user();
        $isSalesman = $authUser->role && in_array(strtolower(trim($authUser->role->slug)), ['salesman', 'sales-person', 'sales_man', 'staff']);

        $userBranchId = $authUser->branch_id;
        $filterBranchId = session('branch_filter_id', null);
        $branchId = ($userBranchId == 1 && $filterBranchId) ? $filterBranchId : ($userBranchId == 1 ? null : $userBranchId);

        $itemsQuery = InvoiceItem::with(['product'])
            ->whereBetween('date', [$sdate, $edate]);

        $returnsQuery = ReturnItem::with(['product'])
            ->whereBetween('date', [$sdate, $edate]);

        $invDiscountQuery = Invoice::query()->whereBetween('date', [$sdate, $edate]);

        if ($isSalesman) {
            $itemsQuery->whereHas('invoice', fn($q) => $q->where('created_by', $authUser->id));
            $returnsQuery->whereHas('invoice', fn($q) => $q->where('created_by', $authUser->id));
            $invDiscountQuery->where('created_by', $authUser->id);
        } else {
            if ($branchId) {
                $itemsQuery->where('branch_id', $branchId);
                $returnsQuery->where('branch_id', $branchId);
                $invDiscountQuery->where('branch_id', $branchId);
            }
        }

        $allInvoiceItems = InvoiceItem::filterByFakeSale($itemsQuery);
        $allReturnItems = ReturnItem::filterByFakeSale($returnsQuery);
        $grandTotalDiscount = (float) Invoice::getFakeSum($invDiscountQuery, 'discount_amount');

        $salesGrouped = $allInvoiceItems->groupBy('product_id');
        $returnsGrouped = $allReturnItems->groupBy('product_id');
        $allProductIds = $salesGrouped->keys()->concat($returnsGrouped->keys())->unique();

        $summary = [];
        $grandTotalQty = 0;
        $grandTotalReturnQty = 0;
        $grandTotalReturnAmount = 0;
        $grandTotalSaleAmount = 0;
        $grandTotalProductDiscount = 0;
        $grandTotalCostAmount = 0;
        $grandTotalProfit = 0;

        foreach ($allProductIds as $productId) {
            $items = $salesGrouped->get($productId, collect());
            $retItems = $returnsGrouped->get($productId, collect());

            $product = $items->first()?->product ?? $retItems->first()?->product;
            if (!$product) continue;

            $totalQty = (float)$items->sum('main_qty');
            $returnQty = (float)$retItems->sum('main_qty');
            $totalSale = (float)$items->sum('inv_subtotal');
            $returnSale = (float)$retItems->sum('subtotal');
            $productDiscount = (float)$items->sum(fn($i) => $i->discount_amount ?? 0);
            $totalCost = (float)$items->sum('pur_subtotal');
            $returnCost = (float)$retItems->sum('pur_subtotal');

            $netSale = $totalSale - $returnSale;
            $netCost = $totalCost - $returnCost;
            $totalProfit = $netSale - $netCost;

            $summaryItem = [
                'product_id' => $productId,
                'name' => $product->name,
                'code' => $product->barcode ?: $product->id,
                'return_qty' => $returnQty,
                'return_amount' => $returnSale,
                'discount' => $productDiscount,
                'total_qty' => $totalQty,
                'total_sale' => $totalSale,
            ];

            if (!$isSalesman) {
                $summaryItem['total_cost'] = $totalCost;
                $summaryItem['total_profit'] = $totalProfit;
            }

            $summary[] = $summaryItem;

            $grandTotalQty += $totalQty;
            $grandTotalReturnQty += $returnQty;
            $grandTotalReturnAmount += $returnSale;
            $grandTotalSaleAmount += $totalSale;
            $grandTotalProductDiscount += $productDiscount;
            $grandTotalCostAmount += $totalCost;
            $grandTotalProfit += $totalProfit;
        }

        usort($summary, function($a, $b) {
            return $b['total_sale'] <=> $a['total_sale'];
        });

        $grandTotalNetSale = max(0, $grandTotalSaleAmount - $grandTotalReturnAmount - $grandTotalDiscount);

        $responseData = [
            'success' => true,
            'sdate' => $sdate,
            'edate' => $edate,
            'summary' => $summary,
            'grand_qty' => $grandTotalQty,
            'grand_return_qty' => $grandTotalReturnQty,
            'grand_return_amount' => $grandTotalReturnAmount,
            'grand_sale' => $grandTotalSaleAmount,
            'grand_net_sale' => $grandTotalNetSale,
            'grand_discount' => $grandTotalDiscount,
            'grand_product_discount' => $grandTotalProductDiscount,
            'is_salesman' => $isSalesman,
        ];

        if (!$isSalesman) {
            $responseData['grand_cost'] = $grandTotalCostAmount;
            $responseData['grand_profit'] = $grandTotalProfit;
        }

        return response()->json($responseData);
    }

    /**
     * Printable view for product sales and profit summary
     */
    public function printProductSalesSummary(Request $request)
    {
        $startDate = $request->input('start_date');
        $endDate = $request->input('end_date');
        $filter = $request->input('filter');

        if ($filter) {
            switch ($filter) {
                case 'Today':
                    $sdate = Carbon::today()->toDateString();
                    $edate = Carbon::today()->toDateString();
                    break;
                case 'Yesterday':
                    $sdate = Carbon::yesterday()->toDateString();
                    $edate = Carbon::yesterday()->toDateString();
                    break;
                case 'This-week':
                    $sdate = Carbon::now()->startOfWeek()->toDateString();
                    $edate = Carbon::now()->endOfWeek()->toDateString();
                    break;
                case 'This-month':
                    $sdate = Carbon::now()->startOfMonth()->toDateString();
                    $edate = Carbon::now()->endOfMonth()->toDateString();
                    break;
                case 'This-year':
                    $sdate = Carbon::now()->startOfYear()->toDateString();
                    $edate = Carbon::now()->endOfYear()->toDateString();
                    break;
                default:
                    $sdate = Carbon::today()->toDateString();
                    $edate = Carbon::today()->toDateString();
                    break;
            }
        } else {
            $sdate = $startDate ? Carbon::parse($startDate)->toDateString() : Carbon::today()->toDateString();
            $edate = $endDate ? Carbon::parse($endDate)->toDateString() : Carbon::today()->toDateString();
        }

        $authUser = auth()->user();
        $isSalesman = $authUser->role && in_array(strtolower(trim($authUser->role->slug)), ['salesman', 'sales-person', 'sales_man', 'staff']);

        $userBranchId = $authUser->branch_id;
        $filterBranchId = session('branch_filter_id', null);
        $branchId = ($userBranchId == 1 && $filterBranchId) ? $filterBranchId : ($userBranchId == 1 ? null : $userBranchId);

        $itemsQuery = InvoiceItem::with(['product'])
            ->whereBetween('date', [$sdate, $edate]);

        $returnsQuery = ReturnItem::with(['product'])
            ->whereBetween('date', [$sdate, $edate]);

        $invDiscountQuery = Invoice::query()->whereBetween('date', [$sdate, $edate]);

        if ($isSalesman) {
            $itemsQuery->whereHas('invoice', fn($q) => $q->where('created_by', $authUser->id));
            $returnsQuery->whereHas('invoice', fn($q) => $q->where('created_by', $authUser->id));
            $invDiscountQuery->where('created_by', $authUser->id);
        } else {
            if ($branchId) {
                $itemsQuery->where('branch_id', $branchId);
                $returnsQuery->where('branch_id', $branchId);
                $invDiscountQuery->where('branch_id', $branchId);
            }
        }

        $allInvoiceItems = InvoiceItem::filterByFakeSale($itemsQuery);
        $allReturnItems = ReturnItem::filterByFakeSale($returnsQuery);
        $grandTotalDiscount = (float) Invoice::getFakeSum($invDiscountQuery, 'discount_amount');

        $salesGrouped = $allInvoiceItems->groupBy('product_id');
        $returnsGrouped = $allReturnItems->groupBy('product_id');
        $allProductIds = $salesGrouped->keys()->concat($returnsGrouped->keys())->unique();

        $summary = [];
        $grandTotalQty = 0;
        $grandTotalReturnQty = 0;
        $grandTotalReturnAmount = 0;
        $grandTotalSaleAmount = 0;
        $grandTotalProductDiscount = 0;
        $grandTotalCostAmount = 0;
        $grandTotalProfit = 0;

        foreach ($allProductIds as $productId) {
            $items = $salesGrouped->get($productId, collect());
            $retItems = $returnsGrouped->get($productId, collect());

            $product = $items->first()?->product ?? $retItems->first()?->product;
            if (!$product) continue;

            $totalQty = (float)$items->sum('main_qty');
            $returnQty = (float)$retItems->sum('main_qty');
            $totalSale = (float)$items->sum('inv_subtotal');
            $returnSale = (float)$retItems->sum('subtotal');
            $productDiscount = (float)$items->sum(fn($i) => $i->discount_amount ?? 0);
            $totalCost = (float)$items->sum('pur_subtotal');
            $returnCost = (float)$retItems->sum('pur_subtotal');

            $netSale = $totalSale - $returnSale;
            $netCost = $totalCost - $returnCost;
            $totalProfit = $netSale - $netCost;

            $summary[] = [
                'product_id' => $productId,
                'name' => $product->name,
                'code' => $product->barcode ?: $product->id,
                'return_qty' => $returnQty,
                'return_amount' => $returnSale,
                'discount' => $productDiscount,
                'total_qty' => $totalQty,
                'total_sale' => $totalSale,
                'total_cost' => $totalCost,
                'total_profit' => $totalProfit,
            ];

            $grandTotalQty += $totalQty;
            $grandTotalReturnQty += $returnQty;
            $grandTotalReturnAmount += $returnSale;
            $grandTotalSaleAmount += $totalSale;
            $grandTotalProductDiscount += $productDiscount;
            $grandTotalCostAmount += $totalCost;
            $grandTotalProfit += $totalProfit;
        }

        usort($summary, function($a, $b) {
            return $b['total_sale'] <=> $a['total_sale'];
        });

        $grandTotalNetSale = max(0, $grandTotalSaleAmount - $grandTotalReturnAmount - $grandTotalDiscount);
        $branch = $branchId ? \App\Models\Branch::find($branchId) : null;

        return view('backend.pages.dashboard.summary_print', compact(
            'summary', 'sdate', 'edate', 
            'grandTotalQty', 'grandTotalReturnQty', 'grandTotalReturnAmount',
            'grandTotalSaleAmount', 'grandTotalNetSale', 'grandTotalProductDiscount', 'grandTotalCostAmount', 'grandTotalProfit', 
            'grandTotalDiscount', 'branch', 'isSalesman', 'authUser'
        ));
    }

    /**
     * Download or stream PDF for product sales and profit summary
     */
    public function downloadProductSalesSummaryPDF(Request $request)
    {
        $startDate = $request->input('start_date');
        $endDate = $request->input('end_date');
        $filter = $request->input('filter');

        if ($filter) {
            switch ($filter) {
                case 'Today':
                    $sdate = Carbon::today()->toDateString();
                    $edate = Carbon::today()->toDateString();
                    break;
                case 'Yesterday':
                    $sdate = Carbon::yesterday()->toDateString();
                    $edate = Carbon::yesterday()->toDateString();
                    break;
                case 'This-week':
                    $sdate = Carbon::now()->startOfWeek()->toDateString();
                    $edate = Carbon::now()->endOfWeek()->toDateString();
                    break;
                case 'This-month':
                    $sdate = Carbon::now()->startOfMonth()->toDateString();
                    $edate = Carbon::now()->endOfMonth()->toDateString();
                    break;
                case 'This-year':
                    $sdate = Carbon::now()->startOfYear()->toDateString();
                    $edate = Carbon::now()->endOfYear()->toDateString();
                    break;
                default:
                    $sdate = Carbon::today()->toDateString();
                    $edate = Carbon::today()->toDateString();
                    break;
            }
        } else {
            $sdate = $startDate ? Carbon::parse($startDate)->toDateString() : Carbon::today()->toDateString();
            $edate = $endDate ? Carbon::parse($endDate)->toDateString() : Carbon::today()->toDateString();
        }

        $authUser = auth()->user();
        $isSalesman = $authUser->role && in_array(strtolower(trim($authUser->role->slug)), ['salesman', 'sales-person', 'sales_man', 'staff']);

        $userBranchId = $authUser->branch_id;
        $filterBranchId = session('branch_filter_id', null);
        $branchId = ($userBranchId == 1 && $filterBranchId) ? $filterBranchId : ($userBranchId == 1 ? null : $userBranchId);

        $itemsQuery = InvoiceItem::with(['product'])
            ->whereBetween('date', [$sdate, $edate]);

        $returnsQuery = ReturnItem::with(['product'])
            ->whereBetween('date', [$sdate, $edate]);

        $invDiscountQuery = Invoice::query()->whereBetween('date', [$sdate, $edate]);

        if ($isSalesman) {
            $itemsQuery->whereHas('invoice', fn($q) => $q->where('created_by', $authUser->id));
            $returnsQuery->whereHas('invoice', fn($q) => $q->where('created_by', $authUser->id));
            $invDiscountQuery->where('created_by', $authUser->id);
        } else {
            if ($branchId) {
                $itemsQuery->where('branch_id', $branchId);
                $returnsQuery->where('branch_id', $branchId);
                $invDiscountQuery->where('branch_id', $branchId);
            }
        }

        $allInvoiceItems = InvoiceItem::filterByFakeSale($itemsQuery);
        $allReturnItems = ReturnItem::filterByFakeSale($returnsQuery);
        $grandTotalDiscount = (float) Invoice::getFakeSum($invDiscountQuery, 'discount_amount');

        $salesGrouped = $allInvoiceItems->groupBy('product_id');
        $returnsGrouped = $allReturnItems->groupBy('product_id');
        $allProductIds = $salesGrouped->keys()->concat($returnsGrouped->keys())->unique();

        $summary = [];
        $grandTotalQty = 0;
        $grandTotalReturnQty = 0;
        $grandTotalReturnAmount = 0;
        $grandTotalSaleAmount = 0;
        $grandTotalProductDiscount = 0;
        $grandTotalCostAmount = 0;
        $grandTotalProfit = 0;

        foreach ($allProductIds as $productId) {
            $items = $salesGrouped->get($productId, collect());
            $retItems = $returnsGrouped->get($productId, collect());

            $product = $items->first()?->product ?? $retItems->first()?->product;
            if (!$product) continue;

            $totalQty = (float)$items->sum('main_qty');
            $returnQty = (float)$retItems->sum('main_qty');
            $totalSale = (float)$items->sum('inv_subtotal');
            $returnSale = (float)$retItems->sum('subtotal');
            $productDiscount = (float)$items->sum(fn($i) => $i->discount_amount ?? 0);
            $totalCost = (float)$items->sum('pur_subtotal');
            $returnCost = (float)$retItems->sum('pur_subtotal');

            $netSale = $totalSale - $returnSale;
            $netCost = $totalCost - $returnCost;
            $totalProfit = $netSale - $netCost;

            $summary[] = [
                'product_id' => $productId,
                'name' => $product->name,
                'code' => $product->barcode ?: $product->id,
                'return_qty' => $returnQty,
                'return_amount' => $returnSale,
                'discount' => $productDiscount,
                'total_qty' => $totalQty,
                'total_sale' => $totalSale,
                'total_cost' => $totalCost,
                'total_profit' => $totalProfit,
            ];

            $grandTotalQty += $totalQty;
            $grandTotalReturnQty += $returnQty;
            $grandTotalReturnAmount += $returnSale;
            $grandTotalSaleAmount += $totalSale;
            $grandTotalProductDiscount += $productDiscount;
            $grandTotalCostAmount += $totalCost;
            $grandTotalProfit += $totalProfit;
        }

        usort($summary, function($a, $b) {
            return $b['total_sale'] <=> $a['total_sale'];
        });

        $grandTotalNetSale = max(0, $grandTotalSaleAmount - $grandTotalReturnAmount - $grandTotalDiscount);
        $branch = $branchId ? \App\Models\Branch::find($branchId) : null;

        $pdf = Pdf::loadView('backend.pages.dashboard.summary_pdf', compact(
            'summary', 'sdate', 'edate', 
            'grandTotalQty', 'grandTotalReturnQty', 'grandTotalReturnAmount',
            'grandTotalSaleAmount', 'grandTotalNetSale', 'grandTotalProductDiscount', 'grandTotalCostAmount', 'grandTotalProfit', 
            'grandTotalDiscount', 'branch', 'isSalesman', 'authUser'
        ))->setPaper('a4', 'portrait');

        $fileName = 'sales_summary_' . $sdate . '_to_' . $edate . '.pdf';

        if ($request->has('download')) {
            return $pdf->download($fileName);
        }

        return $pdf->stream($fileName);
    }
}
