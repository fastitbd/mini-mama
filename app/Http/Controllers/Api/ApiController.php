<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Brand;
use App\Models\BranchBrand;
use App\Models\BranchCategory;
use App\Models\BranchProduct;
use App\Models\Category;
use App\Models\Customer;
use App\Models\Product;
use App\Models\Supplier;
use App\Services\MiniMamaDataImporter;
use Illuminate\Http\Request;

class ApiController extends Controller
{
    /**
     * Default branch ID (Must be 2 as requested)
     */
    protected int $defaultBranchId = 2;

    protected function getBranchId(Request $request): int
    {
        return (int) $request->get('branch_id', $this->defaultBranchId);
    }

    /**
     * Get products for default branch (branch_id = 2)
     */
    public function products(Request $request)
    {
        $branchId = $this->getBranchId($request);

        $productIds = BranchProduct::where('branch_id', $branchId)->pluck('product_id')->toArray();

        $query = Product::with(['category', 'brand', 'unit', 'variations.color', 'variations.size'])
            ->where(function ($q) {
                $q->where('is_service', 0)->orWhereNull('is_service');
            });

        if (!empty($productIds)) {
            $query->whereIn('id', $productIds);
        }

        $products = $query->orderBy('id', 'desc')->get();

        return response()->json([
            'status' => true,
            'message' => 'Products retrieved successfully',
            'branch_id' => $branchId,
            'count' => $products->count(),
            'data' => $products,
        ]);
    }

    /**
     * Get categories for default branch (branch_id = 2)
     */
    public function categories(Request $request)
    {
        $branchId = $this->getBranchId($request);

        $categoryIds = BranchCategory::where('branch_id', $branchId)->pluck('category_id')->toArray();

        $query = Category::query();

        if (!empty($categoryIds)) {
            $query->whereIn('id', $categoryIds);
        }

        $categories = $query->orderBy('id', 'desc')->get();

        return response()->json([
            'status' => true,
            'message' => 'Categories retrieved successfully',
            'branch_id' => $branchId,
            'count' => $categories->count(),
            'data' => $categories,
        ]);
    }

    /**
     * Get brands for default branch (branch_id = 2)
     */
    public function brands(Request $request)
    {
        $branchId = $this->getBranchId($request);

        $brandIds = BranchBrand::where('branch_id', $branchId)->pluck('brand_id')->toArray();

        $query = Brand::query();

        if (!empty($brandIds)) {
            $query->whereIn('id', $brandIds);
        }

        $brands = $query->orderBy('id', 'desc')->get();

        return response()->json([
            'status' => true,
            'message' => 'Brands retrieved successfully',
            'branch_id' => $branchId,
            'count' => $brands->count(),
            'data' => $brands,
        ]);
    }

    /**
     * Get customers for default branch (branch_id = 2)
     */
    public function customers(Request $request)
    {
        $branchId = $this->getBranchId($request);

        $customers = Customer::where(function ($q) use ($branchId) {
            $q->where('branch_id', $branchId)
              ->orWhereNull('branch_id');
        })
        ->orderBy('id', 'desc')
        ->get();

        return response()->json([
            'status' => true,
            'message' => 'Customers retrieved successfully',
            'branch_id' => $branchId,
            'count' => $customers->count(),
            'data' => $customers,
        ]);
    }

    /**
     * Get suppliers for default branch (branch_id = 2)
     */
    public function suppliers(Request $request)
    {
        $branchId = $this->getBranchId($request);

        $suppliers = Supplier::where(function ($q) use ($branchId) {
            $q->where('branch_id', $branchId)
              ->orWhereNull('branch_id');
        })
        ->orderBy('id', 'desc')
        ->get();

        return response()->json([
            'status' => true,
            'message' => 'Suppliers retrieved successfully',
            'branch_id' => $branchId,
            'count' => $suppliers->count(),
            'data' => $suppliers,
        ]);
    }

    /**
     * Preview extracted Mini & Mama source dataset (products, brands, categories, customers, suppliers)
     * GET /api/import-data/preview?type=products|categories|brands|customers|suppliers
     */
    public function previewImportData(Request $request, MiniMamaDataImporter $importer)
    {
        try {
            $data = $importer->loadSourceData();
        } catch (\Throwable $e) {
            return response()->json([
                'status' => false,
                'message' => $e->getMessage(),
            ], 404);
        }

        $type = trim((string) $request->get('type', ''));
        if ($type !== '') {
            if (!array_key_exists($type, $data)) {
                return response()->json([
                    'status' => false,
                    'message' => "Unknown type '{$type}'. Allowed: " . implode(', ', array_keys($data)),
                ], 422);
            }

            return response()->json([
                'status' => true,
                'type' => $type,
                'count' => count($data[$type]),
                'data' => $data[$type],
            ]);
        }

        $counts = [];
        foreach ($data as $key => $rows) {
            $counts[$key] = is_array($rows) ? count($rows) : 0;
        }

        return response()->json([
            'status' => true,
            'message' => 'Source import dataset loaded successfully',
            'default_branch_id' => $this->defaultBranchId,
            'counts' => $counts,
        ]);
    }

    /**
     * Sync extracted Mini & Mama dataset into target branch (default branch_id = 2)
     * POST /api/import-data/sync
     * Protected by Sanctum auth OR matching X-IMPORT-KEY header (MINIMAMA_IMPORT_KEY env)
     */
    public function syncImportData(Request $request, MiniMamaDataImporter $importer)
    {
        $configuredKey = env('MINIMAMA_IMPORT_KEY');
        $providedKey = $request->header('X-IMPORT-KEY') ?: $request->input('import_key');
        $hasValidKey = !empty($configuredKey) && !empty($providedKey) && hash_equals((string) $configuredKey, (string) $providedKey);

        if (!$request->user('sanctum') && !$hasValidKey) {
            return response()->json([
                'status' => false,
                'message' => 'Unauthorized. Authenticate via Sanctum token or provide valid X-IMPORT-KEY header (MINIMAMA_IMPORT_KEY).',
            ], 401);
        }

        $branchId = $this->getBranchId($request);

        try {
            $summary = $importer->import($branchId);
        } catch (\Throwable $e) {
            return response()->json([
                'status' => false,
                'message' => 'Import failed: ' . $e->getMessage(),
            ], 500);
        }

        return response()->json([
            'status' => true,
            'message' => "Mini & Mama data synced into Branch ID {$branchId} successfully!",
            'summary' => $summary,
        ]);
    }
}
