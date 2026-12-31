<?php

namespace App\Services;

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;

class MiniMamaDataImporter
{
    protected array $columnCache = [];

    protected function tableColumns(string $table): array
    {
        if (!isset($this->columnCache[$table])) {
            $this->columnCache[$table] = Schema::hasTable($table)
                ? Schema::getColumnListing($table)
                : [];
        }
        return $this->columnCache[$table];
    }

    protected function filterColumns(string $table, array $payload): array
    {
        $cols = array_flip($this->tableColumns($table));
        return array_intersect_key($payload, $cols);
    }

    /**
     * Load raw extracted JSON bundle generated from fastcomm_mini_mama_db.sql
     */
    public function loadSourceData(?string $jsonPath = null): array
    {
        $path = $jsonPath ?: database_path('data/minimama_branch2_import.json');
        if (!file_exists($path)) {
            throw new \RuntimeException("Import data file not found: {$path}");
        }

        $decoded = json_decode(file_get_contents($path), true);
        if (!is_array($decoded)) {
            throw new \RuntimeException("Invalid JSON data in: {$path}");
        }

        return $decoded;
    }

    /**
     * Import categories, brands, units, colors, sizes, products, variations,
     * customers, and suppliers idempotently into the target branch.
     */
    public function import(int $branchId = 2, ?string $jsonPath = null): array
    {
        $data = $this->loadSourceData($jsonPath);
        $now = now();

        $summary = [
            'branch_id' => $branchId,
            'units' => ['inserted' => 0, 'existing' => 0],
            'categories' => ['inserted' => 0, 'existing' => 0, 'linked_branch' => 0],
            'sub_categories' => ['inserted' => 0, 'existing' => 0],
            'brands' => ['inserted' => 0, 'existing' => 0, 'linked_branch' => 0],
            'product_colors' => ['inserted' => 0, 'existing' => 0],
            'product_sizes' => ['inserted' => 0, 'existing' => 0],
            'products' => ['inserted' => 0, 'existing' => 0, 'linked_branch' => 0],
            'product_variations' => ['inserted' => 0, 'existing' => 0],
            'customers' => ['inserted' => 0, 'existing' => 0],
            'suppliers' => ['inserted' => 0, 'existing' => 0],
        ];

        DB::transaction(function () use ($data, $branchId, $now, &$summary) {
            // 0. Ensure target branch exists
            if (Schema::hasTable('branches') && !DB::table('branches')->where('id', $branchId)->exists()) {
                DB::table('branches')->insert($this->filterColumns('branches', [
                    'id' => $branchId,
                    'name' => 'Mini & Mama Branch ' . $branchId,
                    'shop_name' => 'Mini & Mama',
                    'status' => 1,
                    'created_at' => $now,
                    'updated_at' => $now,
                ]));
            }

            // Determine safe fallback created_by user ID (nullable if none)
            $defaultUserId = Schema::hasTable('users')
                ? (DB::table('users')->orderBy('id')->value('id') ?: null)
                : null;

            // 1. Units
            $unitMap = [];
            if (Schema::hasTable('units')) {
                foreach ($data['units'] ?? [] as $row) {
                    $name = trim((string)($row['name'] ?? ''));
                    if ($name === '') continue;

                    $existing = DB::table('units')
                        ->whereRaw('LOWER(name) = ?', [strtolower($name)])
                        ->first();

                    if ($existing) {
                        $unitMap[$row['id']] = $existing->id;
                        $summary['units']['existing']++;
                    } else {
                        $newId = DB::table('units')->insertGetId($this->filterColumns('units', [
                            'name' => $name,
                            'related_sign' => $row['related_sign'] ?? '*',
                            'related_value' => $row['related_value'] ?? 1,
                            'status' => $row['status'] ?? 1,
                            'created_at' => $row['created_at'] ?? $now,
                            'updated_at' => $row['updated_at'] ?? $now,
                        ]));
                        $unitMap[$row['id']] = $newId;
                        $summary['units']['inserted']++;
                    }
                }
            }

            // 2. Categories + branch_categories
            $categoryMap = [];
            $hasBranchCats = Schema::hasTable('branch_categories');
            if (Schema::hasTable('categories')) {
                foreach ($data['categories'] ?? [] as $row) {
                    $name = trim((string)($row['name'] ?? ''));
                    if ($name === '') continue;

                    $existing = DB::table('categories')
                        ->whereRaw('LOWER(name) = ?', [strtolower($name)])
                        ->first();

                    if ($existing) {
                        $catId = $existing->id;
                        $summary['categories']['existing']++;
                    } else {
                        $catId = DB::table('categories')->insertGetId($this->filterColumns('categories', [
                            'name' => $name,
                            'slug' => Str::slug($name) ?: null,
                            'status' => 1,
                            'created_at' => $row['created_at'] ?? $now,
                            'updated_at' => $row['updated_at'] ?? $now,
                        ]));
                        $summary['categories']['inserted']++;
                    }

                    $categoryMap[$row['id']] = $catId;

                    if ($hasBranchCats) {
                        $linked = DB::table('branch_categories')
                            ->where('branch_id', $branchId)
                            ->where('category_id', $catId)
                            ->exists();
                        if (!$linked) {
                            DB::table('branch_categories')->insert($this->filterColumns('branch_categories', [
                                'branch_id' => $branchId,
                                'category_id' => $catId,
                                'created_at' => $now,
                                'updated_at' => $now,
                            ]));
                            $summary['categories']['linked_branch']++;
                        }
                    }
                }
            }

            // 3. Sub-Categories (if any)
            $subCategoryMap = [];
            if (Schema::hasTable('sub_categories')) {
                foreach ($data['sub_categories'] ?? [] as $row) {
                    $name = trim((string)($row['name'] ?? ''));
                    if ($name === '') continue;
                    $mappedCatId = isset($row['category_id'], $categoryMap[$row['category_id']])
                        ? $categoryMap[$row['category_id']]
                        : null;

                    $existing = DB::table('sub_categories')
                        ->whereRaw('LOWER(name) = ?', [strtolower($name)])
                        ->where('category_id', $mappedCatId)
                        ->first();

                    if ($existing) {
                        $subCategoryMap[$row['id']] = $existing->id;
                        $summary['sub_categories']['existing']++;
                    } else {
                        $newId = DB::table('sub_categories')->insertGetId($this->filterColumns('sub_categories', [
                            'name' => $name,
                            'category_id' => $mappedCatId,
                            'created_at' => $row['created_at'] ?? $now,
                            'updated_at' => $row['updated_at'] ?? $now,
                        ]));
                        $subCategoryMap[$row['id']] = $newId;
                        $summary['sub_categories']['inserted']++;
                    }
                }
            }

            // 4. Brands + branch_brands
            $brandMap = [];
            $hasBranchBrands = Schema::hasTable('branch_brands');
            if (Schema::hasTable('brands')) {
                foreach ($data['brands'] ?? [] as $row) {
                    $name = trim((string)($row['name'] ?? ''));
                    if ($name === '') continue;

                    $existing = DB::table('brands')
                        ->whereRaw('LOWER(name) = ?', [strtolower($name)])
                        ->first();

                    if ($existing) {
                        $brandId = $existing->id;
                        $summary['brands']['existing']++;
                    } else {
                        $brandId = DB::table('brands')->insertGetId($this->filterColumns('brands', [
                            'name' => $name,
                            'slug' => $row['slug'] ?: Str::slug($name),
                            'created_at' => $row['created_at'] ?? $now,
                            'updated_at' => $row['updated_at'] ?? $now,
                        ]));
                        $summary['brands']['inserted']++;
                    }

                    $brandMap[$row['id']] = $brandId;

                    if ($hasBranchBrands) {
                        $linked = DB::table('branch_brands')
                            ->where('branch_id', $branchId)
                            ->where('brand_id', $brandId)
                            ->exists();
                        if (!$linked) {
                            DB::table('branch_brands')->insert($this->filterColumns('branch_brands', [
                                'branch_id' => $branchId,
                                'brand_id' => $brandId,
                                'created_at' => $now,
                                'updated_at' => $now,
                            ]));
                            $summary['brands']['linked_branch']++;
                        }
                    }
                }
            }

            // 5. Product Colors
            $colorMap = [];
            if (Schema::hasTable('product_colors')) {
                foreach ($data['product_colors'] ?? [] as $row) {
                    $color = trim((string)($row['color'] ?? ''));
                    if ($color === '') continue;

                    $existing = DB::table('product_colors')
                        ->whereRaw('LOWER(color) = ?', [strtolower($color)])
                        ->first();

                    if ($existing) {
                        $colorMap[$row['id']] = $existing->id;
                        $summary['product_colors']['existing']++;
                    } else {
                        $newId = DB::table('product_colors')->insertGetId($this->filterColumns('product_colors', [
                            'color' => $color,
                            'created_at' => $row['created_at'] ?? $now,
                            'updated_at' => $row['updated_at'] ?? $now,
                        ]));
                        $colorMap[$row['id']] = $newId;
                        $summary['product_colors']['inserted']++;
                    }
                }
            }

            // 6. Product Sizes
            $sizeMap = [];
            if (Schema::hasTable('product_sizes')) {
                foreach ($data['product_sizes'] ?? [] as $row) {
                    $size = trim((string)($row['size'] ?? ''));
                    if ($size === '') continue;

                    $existing = DB::table('product_sizes')
                        ->whereRaw('LOWER(size) = ?', [strtolower($size)])
                        ->first();

                    if ($existing) {
                        $sizeMap[$row['id']] = $existing->id;
                        $summary['product_sizes']['existing']++;
                    } else {
                        $newId = DB::table('product_sizes')->insertGetId($this->filterColumns('product_sizes', [
                            'size' => $size,
                            'created_at' => $row['created_at'] ?? $now,
                            'updated_at' => $row['updated_at'] ?? $now,
                        ]));
                        $sizeMap[$row['id']] = $newId;
                        $summary['product_sizes']['inserted']++;
                    }
                }
            }

            // 7. Products + branch_products
            $productMap = [];
            $hasBranchProducts = Schema::hasTable('branch_products');
            if (Schema::hasTable('products')) {
                foreach ($data['products'] ?? [] as $row) {
                    $name = trim((string)($row['name'] ?? ''));
                    if ($name === '') continue;
                    $barcode = isset($row['barcode']) && trim((string)$row['barcode']) !== ''
                        ? trim((string)$row['barcode'])
                        : null;

                    $existing = null;
                    if ($barcode !== null) {
                        $existing = DB::table('products')->where('barcode', $barcode)->first();
                    }
                    if (!$existing) {
                        $existing = DB::table('products')
                            ->whereRaw('LOWER(name) = ?', [strtolower($name)])
                            ->first();
                    }

                    if ($existing) {
                        $prodId = $existing->id;
                        $summary['products']['existing']++;
                    } else {
                        $mappedCatId = isset($row['category_id'], $categoryMap[$row['category_id']]) ? $categoryMap[$row['category_id']] : null;
                        $mappedSubCatId = isset($row['sub_category_id'], $subCategoryMap[$row['sub_category_id']]) ? $subCategoryMap[$row['sub_category_id']] : null;
                        $mappedBrandId = isset($row['brand_id'], $brandMap[$row['brand_id']]) ? $brandMap[$row['brand_id']] : null;
                        $mappedUnitId = isset($row['unit_id'], $unitMap[$row['unit_id']]) ? $unitMap[$row['unit_id']] : null;

                        $payload = [
                            'date' => $row['date'] ?? now()->toDateString(),
                            'name' => $name,
                            'barcode' => $barcode,
                            'category_id' => $mappedCatId,
                            'sub_category_id' => $mappedSubCatId,
                            'brand_id' => $mappedBrandId,
                            'unit_id' => $mappedUnitId,
                            'main_qty' => $row['main_qty'] ?? null,
                            'sub_qty' => $row['sub_qty'] ?? null,
                            'purchase_price' => $row['purchase_price'] ?? 0,
                            'dis_selling_price' => $row['dis_selling_price'] ?? 0,
                            'discount' => $row['discount'] ?? 0,
                            'selling_price' => $row['selling_price'] ?? 0,
                            'is_service' => $row['is_service'] ?? '0',
                            'has_warranty' => $row['has_warranty'] ?? 0,
                            'warranty_value' => $row['warranty_value'] ?? null,
                            'warranty_unit' => $row['warranty_unit'] ?? null,
                            'description' => $row['description'] ?? null,
                            'has_serial' => $row['has_serial'] ?? null,
                            'images' => $row['images'] ?? null,
                            'status' => $row['status'] ?? 1,
                            'imei' => $row['imei'] ?? null,
                            'created_by' => $defaultUserId,
                            'created_at' => $row['created_at'] ?? $now,
                            'updated_at' => $row['updated_at'] ?? $now,
                        ];

                        $prodId = DB::table('products')->insertGetId($this->filterColumns('products', $payload));
                        $summary['products']['inserted']++;
                    }

                    $productMap[$row['id']] = $prodId;

                    if ($hasBranchProducts) {
                        $linked = DB::table('branch_products')
                            ->where('branch_id', $branchId)
                            ->where('product_id', $prodId)
                            ->exists();
                        if (!$linked) {
                            DB::table('branch_products')->insert($this->filterColumns('branch_products', [
                                'branch_id' => $branchId,
                                'product_id' => $prodId,
                                'created_at' => $now,
                                'updated_at' => $now,
                            ]));
                            $summary['products']['linked_branch']++;
                        }
                    }
                }
            }

            // 8. Product Variations
            if (Schema::hasTable('product_variations')) {
                foreach ($data['product_variations'] ?? [] as $row) {
                    if (!isset($row['product_id'], $productMap[$row['product_id']])) {
                        continue;
                    }
                    $newProdId = $productMap[$row['product_id']];
                    $newSizeId = (isset($row['size_id']) && isset($sizeMap[$row['size_id']])) ? $sizeMap[$row['size_id']] : null;
                    $newColorId = (isset($row['color_id']) && isset($colorMap[$row['color_id']])) ? $colorMap[$row['color_id']] : null;

                    $exists = DB::table('product_variations')
                        ->where('product_id', $newProdId)
                        ->where(function ($q) use ($newSizeId) {
                            $newSizeId === null ? $q->whereNull('size_id') : $q->where('size_id', $newSizeId);
                        })
                        ->where(function ($q) use ($newColorId) {
                            $newColorId === null ? $q->whereNull('color_id') : $q->where('color_id', $newColorId);
                        })
                        ->exists();

                    if ($exists) {
                        $summary['product_variations']['existing']++;
                    } else {
                        DB::table('product_variations')->insert($this->filterColumns('product_variations', [
                            'product_id' => $newProdId,
                            'size_id' => $newSizeId,
                            'color_id' => $newColorId,
                            'created_at' => $row['created_at'] ?? $now,
                            'updated_at' => $row['updated_at'] ?? $now,
                        ]));
                        $summary['product_variations']['inserted']++;
                    }
                }
            }

            // 9. Customers (unique phone) -> target branch_id
            if (Schema::hasTable('customers')) {
                foreach ($data['customers'] ?? [] as $row) {
                    $phone = trim((string)($row['phone'] ?? ''));
                    $name = trim((string)($row['name'] ?? 'Customer'));
                    if ($phone === '') continue;

                    $existing = DB::table('customers')->where('phone', $phone)->first();
                    if ($existing) {
                        $summary['customers']['existing']++;
                        continue;
                    }

                    $isWalkIn = strtolower($name) === 'walk-in customer' && in_array($phone, ['0000000000', '00000000000'], true);

                    DB::table('customers')->insert($this->filterColumns('customers', [
                        'date' => $row['date'] ?? now()->toDateString(),
                        'member_id' => $row['member_id'] ?? null,
                        'branch_id' => $isWalkIn ? null : $branchId,
                        'name' => $name,
                        'email' => $row['email'] ?? null,
                        'phone' => $phone,
                        'card_no' => $row['card_no'] ?? null,
                        'address' => $row['address'] ?? null,
                        'birth_date' => $row['birth_date'] ?? null,
                        'due_amount' => $row['due_amount'] ?? 0,
                        'discount_type' => $row['discount_type'] ?? 'percentage',
                        'discount_value' => $row['discount_value'] ?? 0,
                        'total_point' => $row['total_point'] ?? 0,
                        'status' => $row['status'] ?? '1',
                        'customer_type' => $row['customer_type'] ?? null,
                        'created_at' => $row['created_at'] ?? $now,
                        'updated_at' => $row['updated_at'] ?? $now,
                    ]));
                    $summary['customers']['inserted']++;
                }
            }

            // 10. Suppliers -> target branch_id
            if (Schema::hasTable('suppliers')) {
                foreach ($data['suppliers'] ?? [] as $row) {
                    $name = trim((string)($row['name'] ?? 'Supplier'));
                    $phone = trim((string)($row['phone'] ?? ''));

                    $existing = DB::table('suppliers')
                        ->whereRaw('LOWER(name) = ?', [strtolower($name)])
                        ->where(function ($q) use ($phone) {
                            $phone === '' ? $q->whereNull('phone') : $q->where('phone', $phone);
                        })
                        ->first();

                    if ($existing) {
                        $summary['suppliers']['existing']++;
                        continue;
                    }

                    DB::table('suppliers')->insert($this->filterColumns('suppliers', [
                        'date' => $row['date'] ?? now()->toDateString(),
                        'branch_id' => $branchId,
                        'name' => $name,
                        'email' => $row['email'] ?? null,
                        'phone' => $phone ?: null,
                        'address' => $row['address'] ?? null,
                        'advance_amount' => $row['advance_amount'] ?? 0,
                        'due_amount' => $row['due_amount'] ?? 0,
                        'status' => $row['status'] ?? '1',
                        'created_at' => $row['created_at'] ?? $now,
                        'updated_at' => $row['updated_at'] ?? $now,
                    ]));
                    $summary['suppliers']['inserted']++;
                }
            }
        });

        return $summary;
    }
}
