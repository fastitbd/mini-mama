<?php

namespace App\Http\Controllers\Backend;

use App\Models\Unit;
use App\Models\Brand;
use App\Models\Branch;
use App\Models\Product;
use App\Models\ProductImage;
use App\Models\Category;
use App\Models\SubCategory;
use App\Models\Purchase;
use App\Models\Supplier;
use App\Models\Variation;
use App\Models\BranchBrand;
use App\Models\Rack;
use App\Models\BranchRack;
use App\Models\ProductSize;
use App\Models\ProductColor;
use App\Models\PurchaseItem;
use Illuminate\Http\Request;
use App\Models\BranchProduct;
use App\Models\BranchCategory;
use App\Models\BusinessSetting;
use App\Models\StoreSection;
use App\Models\ProductVariation;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;

class ProductController extends Controller
{
    public function index(Request $request)
    {
        $userBranchId = auth()->user()->branch_id;
        $filterBranchId = session('branch_filter_id', auth()->user()->branch_id);
        $data['product_id'] = $request->product_id;
        $data['category_id'] = $request->category_id;
        $data['sub_category_id'] = $request->sub_category_id;
        $data['barcode'] = $request->barcode;
        $data['subCategories'] = $request->category_id
            ? SubCategory::select('id', 'name')->where('category_id', $request->category_id)->orderBy('name', 'asc')->get()
            : SubCategory::select('id', 'name')->orderBy('name', 'asc')->get();

        $query = Product::with(['brand:id,name', 'category:id,name', 'subCategory:id,name', 'unit:id,name,related_unit_id,related_value', 'unit.related_unit:id,name', 'product_variations.size:id,size', 'product_variations.color:id,color'])
            ->where('is_service', 0);

        if ($userBranchId == 1) {
            if ($filterBranchId && empty($request->barcode) && empty($request->product_id)) {
                $branchProdSub = DB::table('branch_products')->where('branch_id', $filterBranchId)->select('product_id');
                $branchCatSub = DB::table('branch_categories')->where('branch_id', $filterBranchId)->select('category_id');
                $query->whereIn('id', $branchProdSub);
                $data['produc'] = Product::select('id', 'name')->whereIn('id', $branchProdSub)->where('is_service', 0)->orderBy('name', 'asc')->get();
                $data['categories'] = Category::select('id', 'name')->whereIn('id', $branchCatSub)->orderBy('name', 'asc')->get();
            } else {
                $data['produc'] = Product::select('id', 'name')->where('is_service', 0)->orderBy('name', 'asc')->get();
                $data['categories'] = Category::select('id', 'name')->orderBy('name', 'asc')->get();
            }
        } else {
            $branchProdSub = DB::table('branch_products')->where('branch_id', $userBranchId)->select('product_id');
            $branchCatSub = DB::table('branch_categories')->where('branch_id', $userBranchId)->select('category_id');
            $query->whereIn('id', $branchProdSub);
            $data['produc'] = Product::select('id', 'name')->whereIn('id', $branchProdSub)->where('is_service', 0)->orderBy('name', 'asc')->get();
            $data['categories'] = Category::select('id', 'name')->whereIn('id', $branchCatSub)->orderBy('name', 'asc')->get();
        }

        $data['com'] = null;

        if ($request->product_id != null) {
            $query->where('id', $request->product_id);
        }
        if ($request->filled('barcode')) {
            $barcodeVal = trim($request->barcode);
            $resolved = function_exists('resolveProductAndVariationFromBarcode') ? resolveProductAndVariationFromBarcode($barcodeVal) : ['product_id' => null];
            if ($resolved['product_id']) {
                $query->where('id', $resolved['product_id']);
            } else {
                $query->where(function($q) use ($barcodeVal) {
                    $q->where('barcode', $barcodeVal)
                      ->orWhere('barcode', 'like', "%{$barcodeVal}%")
                      ->orWhere('name', 'like', "%{$barcodeVal}%")
                      ->orWhereHas('product_variations', function($vq) use ($barcodeVal) {
                          $vq->where('barcode', $barcodeVal)->orWhere('barcode', 'like', "%{$barcodeVal}%");
                      });
                });
            }
        }
        if ($request->category_id != null) {
            $query->where('category_id', $request->category_id);
        }
        if ($request->sub_category_id != null) {
            $query->where('sub_category_id', $request->sub_category_id);
        }
        if ($request->filled('section')) {
            if ($request->section === 'none') {
                $query->whereNull('section');
            } else {
                $query->where('section', $request->section);
            }
        }
        $data['section'] = $request->section;
        $data['storeSections'] = StoreSection::ordered()->get();
        $data['storeSectionsMap'] = $data['storeSections']->keyBy('key');
        $data['products'] = $query
            ->orderBy('created_at', 'DESC')
            ->paginate(15)->appends($request->all());

        // Precompute invoice & purchase item counts for the current page in 2 bulk queries (replaces 30+ N+1 queries)
        $pageProductIds = $data['products']->getCollection()->pluck('id')->all();
        if (!empty($pageProductIds)) {
            $data['invoiceItemCounts'] = DB::table('invoice_items')
                ->whereIn('product_id', $pageProductIds)
                ->selectRaw('product_id, COUNT(*) as cnt')
                ->groupBy('product_id')
                ->pluck('cnt', 'product_id')
                ->toArray();

            $data['purchaseItemCounts'] = DB::table('purchase_items')
                ->whereIn('product_id', $pageProductIds)
                ->selectRaw('product_id, COUNT(*) as cnt')
                ->groupBy('product_id')
                ->pluck('cnt', 'product_id')
                ->toArray();
        } else {
            $data['invoiceItemCounts'] = [];
            $data['purchaseItemCounts'] = [];
        }

        return view('backend.pages.product.index', $data);
    }

    public function create()
    {

        $userBranchId = auth()->user()->branch_id;
        $filterBranchId = session('branch_filter_id', auth()->user()->branch_id);

        if ($userBranchId == 1) {
            if ($filterBranchId) {
                $productIds = BranchProduct::where('branch_id', $filterBranchId)->pluck('product_id');
                $categoryds = BranchCategory::where('branch_id', $filterBranchId)->pluck('category_id');
                $brandids = BranchBrand::where('branch_id', $filterBranchId)->pluck('brand_id');
                $data['products'] = Product::whereIn('id', $productIds)->orderBy('id', 'desc')->paginate(20);
                $data['allProduct'] = Product::whereIn('id', $productIds)->orderBy('id', 'desc')->get();
                $data['categories'] = Category::whereIn('id', $categoryds)->orderBy('id', 'desc')->get();
                $data['brands'] = Brand::whereIn('id', $brandids)->orderBy('id', 'desc')->get();
            } else {
                $data['allProduct'] = Product::orderBy('id', 'desc')->get();
                $data['products']  = Product::orderBy('id', 'desc')->paginate(20);
                $data['categories'] = Category::orderBy('id', 'desc')->get();
                $data['brands'] = Brand::orderBy('id', 'desc')->get();
            }
        } else {
            $categoryds = BranchCategory::where('branch_id', $userBranchId)->pluck('category_id');
            $brandids = BranchBrand::where('branch_id', $userBranchId)->pluck('brand_id');
            $productIds = BranchProduct::where('branch_id', $userBranchId)->pluck('product_id');
            $data['products']  = Product::whereIn('id', $productIds)->orderBy('id', 'desc')->paginate(20);
            $data['allProduct'] = Product::whereIn('id', $productIds)->orderBy('id', 'desc')->get();
            $data['categories'] = Category::whereIn('id', $categoryds)->orderBy('id', 'desc')->get();
            $data['brands'] = Brand::whereIn('id', $brandids)->orderBy('id', 'desc')->get();
        }

        // $brands = Brand::all();
        // $categories = Category::all();
        $data['subCategories'] = SubCategory::orderBy('name', 'asc')->get();
        $data['warranties'] = \App\Models\Warranty::where('status', 1)->orderBy('id', 'asc')->get();
        $variations = Variation::all();
        $sizes = ProductSize::all();
        $colors = ProductColor::all();
        $units = Unit::all();
        $suppliers = Supplier::all();
        $allBranch = Branch::get();
        $warranties = $data['warranties'];
        return view('backend.pages.product.create', $data, compact('allBranch', 'sizes', 'colors', 'variations', 'units', 'suppliers', 'warranties'));
    }

    function generateUniqueBarcode()
    {
        do {
            // always 6 digit (leading zero সহ)
            $barcode = str_pad(rand(0, 999999), 6, '0', STR_PAD_LEFT);

            $exists = \App\Models\Product::where('barcode', $barcode)->exists();
        } while ($exists);

        return $barcode;
    }

    public function store(Request $request)
    {
        // dd($request->all());

        $request->validate(
            [
                'name' => 'required',
                'barcode' => 'nullable|unique:products',
                'category_id' => 'required',
                'unit_id' => is_unit_enabled() ? 'required' : 'nullable',
                'purchase_price' => 'required',
                'selling_price' => 'required',
                'status' => 'required',
                'images' => 'nullable|image|mimes:jpeg,png,jpg,webp,gif|max:5120',
                'gallery_images.*' => 'nullable|image|mimes:jpeg,png,jpg,webp,gif|max:5120',
                'color_images.*' => 'nullable|image|mimes:jpeg,png,jpg,webp,gif|max:5120',
                'variation_combo_images.*' => 'nullable|image|mimes:jpeg,png,jpg,webp,gif|max:5120',
            ],
            [
                'barcode.unique' => 'The product barcode has already been taken !',
            ]
        );

        $product = new Product();
        $product->name = $request->name;
        $product->date = date('Y-m-d');
        if (empty($request->barcode)) {
            $product->barcode = $this->generateUniqueBarcode();
        } else {
            $product->barcode = $request->barcode;
        }

        $product->is_service = 0;
        $product->category_id = $request->category_id;
        $product->sub_category_id = $request->sub_category_id;
        $product->brand_id = $request->brand_id;
        $product->unit_id = $request->unit_id ?? (is_unit_enabled() ? null : \App\Models\Unit::first()?->id);
        $product->main_qty = $request->main_qty;
        $product->has_serial = $request->has_serial;
        $product->purchase_price = $request->purchase_price !== null ? (float) $request->purchase_price : 0;
        $dis_selling_price = $request->dis_selling_price !== null ? (float) $request->dis_selling_price : 0;
        $product->dis_selling_price = $dis_selling_price;
        $discount = $request->discount;
        if (!empty($discount) && str_contains($discount, '%')) {
            $percent = (float) str_replace('%', '', $discount);
            $discount = ($dis_selling_price * $percent) / 100;
        } elseif ($discount !== null && $discount !== '') {
            $discount = (float) $discount;
        } else {
            $discount = 0;
        }
        $product->discount = $discount;
        $product->selling_price = $request->selling_price !== null ? (float) $request->selling_price : ($dis_selling_price - $discount);
        $product->status = $request->status;
        $product->section = $request->section;
        $product->badge = $request->badge;
        $product->description = $request->description;
        $product->imei = $request->imei;

        // Warranty configuration
        $product->warranty_id = $request->warranty_id ?? null;
        if ($request->filled('warranty_id')) {
            $selectedWarranty = \App\Models\Warranty::find($request->warranty_id);
            if ($selectedWarranty) {
                $product->has_warranty = 1;
                $product->warranty_value = $request->filled('warranty_value') ? $request->warranty_value : $selectedWarranty->duration;
                $product->warranty_unit = $request->filled('warranty_unit') ? $request->warranty_unit : $selectedWarranty->period;
            }
        } elseif ($request->filled('warranty_value') || $request->has_warranty == 1) {
            $product->has_warranty = 1;
            $product->warranty_value = $request->warranty_value ?? null;
            $product->warranty_unit = $request->warranty_unit ?? 'Month';
        } else {
            $product->has_warranty = 0;
            $product->warranty_value = null;
            $product->warranty_unit = null;
        }
        $product->created_by = Auth::user()->id;

        if ($product->save()) {
            if ($request->size != null || $request->color != null) {
                $sizes = $request->size ?? [null];
                $colors = $request->color ?? [null];
                foreach ($sizes as $size) {
                    foreach ($colors as $color) {
                        $product->product_variations()->create([
                            'product_id' => $product->id,
                            'size_id' => $size,
                            'color_id' => $color,
                        ]);
                    }
                }
            }
        }

        $image = $request->file('images');
        if ($image) {
            $product->images = $this->storeProductImageFile($image);
        }

        DB::transaction(function () use ($request, $product) {
            if (auth()->user()->branch_id == 1) {
                foreach ($request->branch_id as $branch_id) {
                    // Ensure the category exists in the branch
                    $categoryExists = DB::table('branch_categories')
                        ->where('branch_id', $branch_id)
                        ->where('category_id', $product->category_id)
                        ->exists();

                    if (!$categoryExists) {
                        DB::table('branch_categories')->insert([
                            'branch_id' => $branch_id,
                            'category_id' => $product->category_id,
                            'created_at' => now(),
                            'updated_at' => now(),
                        ]);
                    }

                    // Ensure the brand exists in the branch
                    if ($product->brand_id) {
                        $brandExists = DB::table('branch_brands')
                            ->where('branch_id', $branch_id)
                            ->where('brand_id', $product->brand_id)
                            ->exists();

                        if (!$brandExists) {
                            DB::table('branch_brands')->insert([
                                'branch_id' => $branch_id,
                                'brand_id' => $product->brand_id,
                                'created_at' => now(),
                                'updated_at' => now(),
                            ]);
                        }
                    }

                    // Save product to the branch
                    BranchProduct::create([
                        'product_id' => $product->id,
                        'branch_id' => $branch_id,
                    ]);
                }
            } else {
                $branch_id = auth()->user()->branch_id;

                // Ensure the category exists in the user's branch
                $categoryExists = DB::table('branch_categories')
                    ->where('branch_id', $branch_id)
                    ->where('category_id', $product->category_id)
                    ->exists();

                if (!$categoryExists) {
                    DB::table('branch_categories')->insert([
                        'branch_id' => $branch_id,
                        'category_id' => $product->category_id,
                        'created_at' => now(),
                        'updated_at' => now(),
                    ]);
                }

                // Ensure the brand exists in the user's branch
                if ($product->brand_id) {
                    $brandExists = DB::table('branch_brands')
                        ->where('branch_id', $branch_id)
                        ->where('brand_id', $product->brand_id)
                        ->exists();

                    if (!$brandExists) {
                        DB::table('branch_brands')->insert([
                            'branch_id' => $branch_id,
                            'brand_id' => $product->brand_id,
                            'created_at' => now(),
                            'updated_at' => now(),
                        ]);
                    }
                }

                // Save product to the user's branch
                BranchProduct::create([
                    'product_id' => $product->id,
                    'branch_id' => $branch_id,
                ]);
            }
        });

        $product->save();
        $this->syncGalleryAndVariationImages($request, $product);
        $product->load('category', 'brand');
        session()->flash('success', __('Product created successfully!'));
        logActivity('Create Product', "Product '{$product->name}' created", $product);
        return Redirect()->route('product.index');
    }

    public function edit(string $id)
    {
        $data['brands'] = Brand::all();
        $data['categories'] = Category::all();
        $data['subCategories'] = SubCategory::orderBy('name', 'asc')->get();
        $data['sizes'] = ProductSize::all();
        $data['colors'] = ProductColor::all();
        $data['units'] = Unit::all();
        $data['allBranch'] = Branch::get();
        $selectedVariations = ProductVariation::with(['size', 'color'])->where('product_id', $id)->get();
        $data['existingVariations'] = $selectedVariations;
        $data['selectedColorIds'] = $selectedVariations->pluck('color_id')->filter()->unique()->values()->toArray();
        $data['selectedSizeIds'] = $selectedVariations->pluck('size_id')->filter()->unique()->values()->toArray();
        
        $lockedSizeIds = [];
        $lockedColorIds = [];
        foreach ($selectedVariations as $pv) {
            if ($pv->hasTransactions()) {
                if ($pv->size_id) {
                    $lockedSizeIds[] = $pv->size_id;
                }
                if ($pv->color_id) {
                    $lockedColorIds[] = $pv->color_id;
                }
            }
        }
        $data['lockedSizeIds'] = array_unique($lockedSizeIds);
        $data['lockedColorIds'] = array_unique($lockedColorIds);

        $productQuery = Product::with(['brand', 'category', 'unit.related_unit', 'warranty']);
        if (Schema::hasTable('product_images')) {
            $productQuery->with('productImages');
        }
        $data['data'] = $productQuery->where('id', $id)->first();
        $data['galleryImages'] = ($data['data'] && Schema::hasTable('product_images')) ? $data['data']->productImages : collect();
        $data['warranties'] = \App\Models\Warranty::where('status', 1)->orderBy('id', 'asc')->get();

        return view('backend.pages.product.edit', $data);
    }

    public function update(Request $request, string $id)
    {
        // dd($request->all());
        $request->validate([
            'name' => 'required',
            'barcode' => 'nullable|unique:products,barcode,' . $id,
            'category_id' => 'required',
            'purchase_price' => 'required',
            'selling_price' => 'required',
            'status' => 'required',
            'images' => 'nullable|image|mimes:jpeg,png,jpg,webp,gif|max:5120',
            'gallery_images.*' => 'nullable|image|mimes:jpeg,png,jpg,webp,gif|max:5120',
            'variation_images.*' => 'nullable|image|mimes:jpeg,png,jpg,webp,gif|max:5120',
            'color_images.*' => 'nullable|image|mimes:jpeg,png,jpg,webp,gif|max:5120',
            'variation_combo_images.*' => 'nullable|image|mimes:jpeg,png,jpg,webp,gif|max:5120',
        ], [
            'barcode.unique' => 'The product barcode has already been taken !',
        ]);

        $product = Product::findorfail($id);

        if ($request->has('unit_id') && $request->unit_id != $product->unit_id) {
            if ($product->hasTransactions()) {
                session()->flash('error', __('Cannot change product unit because this product already has transaction history.'));
                return back();
            }
        }

        // Check if any variation being deleted has transactions/stock
        $existing = ProductVariation::where('product_id', $product->id)->get();
        $sizes = $request->size ?? [];
        $colors = $request->color ?? [];

        // Ensure locked/transaction size & color IDs are preserved even if omitted by browser due to disabled attribute
        foreach ($existing as $old) {
            if ($old->hasTransactions()) {
                if ($old->size_id && !in_array($old->size_id, $sizes)) {
                    $sizes[] = (string)$old->size_id;
                }
                if ($old->color_id && !in_array($old->color_id, $colors)) {
                    $colors[] = (string)$old->color_id;
                }
            }
        }

        $new = collect();
        if (!empty($sizes) && !empty($colors)) {
            foreach ($sizes as $size) {
                foreach ($colors as $color) {
                    $new->push([$size, $color]);
                }
            }
        } elseif (!empty($sizes) && empty($colors)) {
            foreach ($sizes as $size) {
                $new->push([$size, null]);
            }
        } elseif (empty($sizes) && !empty($colors)) {
            foreach ($colors as $color) {
                $new->push([null, $color]);
            }
        }

        $cannotDelete = [];
        foreach ($existing as $old) {
            $exists = $new->contains(function ($v) use ($old) {
                return $v[0] == $old->size_id && $v[1] == $old->color_id;
            });

            if (!$exists && $old->hasTransactions()) {
                $sizeName = $old->size->size ?? '';
                $colorName = $old->color->color ?? '';
                $comb = [];
                if ($sizeName) $comb[] = "Size: $sizeName";
                if ($colorName) $comb[] = "Color: $colorName";
                $cannotDelete[] = implode(', ', $comb) ?: 'Default Variation';
            }
        }

        if (!empty($cannotDelete)) {
            session()->flash('error', __('Cannot remove variation(s) (:variations) because they have stock or purchase history.', ['variations' => implode(' | ', $cannotDelete)]));
            return back();
        }
        $product->name = $request->name;
        $numberBarcode = rand(000000, 999999);
        if ($product->barcode == NULL) {
            $product->barcode = $numberBarcode;
        } else {
            $product->barcode = $request->barcode;
        }
        $product->category_id = $request->category_id;
        $product->sub_category_id = $request->sub_category_id;
        $product->brand_id = $request->brand_id;
        $product->unit_id = $request->unit_id ?? $product->unit_id;
        $product->main_qty = $request->main_qty;
        $product->purchase_price = $request->purchase_price !== null ? (float) $request->purchase_price : 0;
        $discount = $request->discount;
        $dis_selling_price = $request->dis_selling_price !== null ? (float) $request->dis_selling_price : 0;
        if (!empty($discount) && str_contains($discount, '%')) {
            $percent = (float) str_replace('%', '', $discount);
            $discount = ($dis_selling_price * $percent) / 100;
        } elseif ($discount !== null && $discount !== '') {
            $discount = (float) $discount;
        } else {
            $discount = 0;
        }
        $product->discount = $discount;
        $product->dis_selling_price = $dis_selling_price;
        $product->selling_price = $request->selling_price !== null ? (float) $request->selling_price : ($dis_selling_price - $discount);
        $product->status = $request->status;
        $product->section = $request->section;
        $product->badge = $request->badge;
        $product->description = $request->description;
        $product->imei = $request->imei;

        // Warranty configuration
        $product->warranty_id = $request->warranty_id ?? null;
        if ($request->filled('warranty_id')) {
            $selectedWarranty = \App\Models\Warranty::find($request->warranty_id);
            if ($selectedWarranty) {
                $product->has_warranty = 1;
                $product->warranty_value = $request->filled('warranty_value') ? $request->warranty_value : $selectedWarranty->duration;
                $product->warranty_unit = $request->filled('warranty_unit') ? $request->warranty_unit : $selectedWarranty->period;
            }
        } elseif ($request->filled('warranty_value') || $request->has_warranty == 1) {
            $product->has_warranty = 1;
            $product->warranty_value = $request->warranty_value ?? null;
            $product->warranty_unit = $request->warranty_unit ?? 'Month';
        } else {
            $product->has_warranty = 0;
            $product->warranty_value = null;
            $product->warranty_unit = null;
        }

        if ($product->save()) {

            $sizes = $request->size ?? [];
            $colors = $request->color ?? [];

            $existing = ProductVariation::where('product_id', $product->id)->get();

            foreach ($existing as $old) {
                if ($old->hasTransactions()) {
                    if ($old->size_id && !in_array($old->size_id, $sizes)) {
                        $sizes[] = (string)$old->size_id;
                    }
                    if ($old->color_id && !in_array($old->color_id, $colors)) {
                        $colors[] = (string)$old->color_id;
                    }
                }
            }

            $new = collect();

            // CASE 1: Size + Color Both Provided
            if (!empty($sizes) && !empty($colors)) {
                foreach ($sizes as $size) {
                    foreach ($colors as $color) {
                        $new->push([$size, $color]);

                        ProductVariation::updateOrCreate(
                            [
                                'product_id' => $product->id,
                                'size_id' => $size,
                                'color_id' => $color
                            ],
                            []
                        );
                    }
                }
            }

            // CASE 2: Only Size Provided
            if (!empty($sizes) && empty($colors)) {
                foreach ($sizes as $size) {
                    $new->push([$size, null]);

                    ProductVariation::updateOrCreate(
                        [
                            'product_id' => $product->id,
                            'size_id' => $size,
                            'color_id' => null
                        ],
                        []
                    );
                }
            }

            // CASE 3: Only Color Provided
            if (empty($sizes) && !empty($colors)) {
                foreach ($colors as $color) {
                    $new->push([null, $color]);

                    ProductVariation::updateOrCreate(
                        [
                            'product_id' => $product->id,
                            'size_id' => null,
                            'color_id' => $color
                        ],
                        []
                    );
                }
            }

            // DELETE MISSING VARIATIONS
            foreach ($existing as $old) {
                $exists = $new->contains(function ($v) use ($old) {
                    return $v[0] == $old->size_id && $v[1] == $old->color_id;
                });

                if (!$exists) {
                    if (!empty($old->image)) {
                        $this->deleteProductImageFile($old->image);
                    }
                    $old->delete();
                }
            }
        }

        // if ($product->save()) {
        //     $newSizes = $request->size ?? [];
        //     $newColors = $request->color ?? [];

        //     $desiredCombinations = [];
        //     foreach ($newSizes as $sizeId) {
        //         foreach ($newColors as $colorId) {
        //             $desiredCombinations[] = ['size_id' => $sizeId, 'color_id' => $colorId];
        //         }
        //     }
        //     $existingCombinations = $product->product_variations()->get(['id', 'size_id', 'color_id']);
        //     $existingMap = [];
        //     foreach ($existingCombinations as $variation) {
        //         $existingMap[$variation->size_id . '-' . $variation->color_id] = $variation->id;
        //     }
        //     foreach ($desiredCombinations as $combo) {
        //         $key = $combo['size_id'] . '-' . $combo['color_id'];
        //         if (!isset($existingMap[$key])) {
        //             $product->product_variations()->create($combo);
        //         } else {
        //             unset($existingMap[$key]);
        //         }
        //     }
        //     if (!empty($existingMap)) {
        //         $product->product_variations()->whereIn('id', array_values($existingMap))->delete();
        //     }
        // }


        DB::transaction(function () use ($request, $product) {
            if ($product->save()) {
                if (auth()->user()->branch_id == 1) {
                    $selectedBranchIds = $request->branch_id ?? [];
                    BranchProduct::where('product_id', $product->id)
                        ->whereNotIn('branch_id', $selectedBranchIds)
                        ->delete();
                    foreach ($selectedBranchIds as $branch_id) {
                        BranchProduct::updateOrCreate(
                            [
                                'product_id' => $product->id,
                                'branch_id' => $branch_id,
                            ]
                        );
                    }
                } else {
                    $branch_id = auth()->user()->branch_id;
                    BranchProduct::updateOrCreate(
                        [
                            'product_id' => $product->id,
                            'branch_id' => $branch_id,
                        ]
                    );
                }
            }
        });

        $image = $request->file('images');
        if ($image) {
            $oldImg = $product->images;
            $product->images = $this->storeProductImageFile($image);
            $this->deleteProductImageFile($oldImg);
        } else {
            $product->images = $request->old_image;
        }
        
        $product->save();
        $this->syncGalleryAndVariationImages($request, $product);
        $product->load('category', 'brand');
        logActivity('Update Product', "Product '{$product->name}' updated", $product);

        session()->flash('success', __('Product update successfully!'));
        return Redirect()->route('product.index');
    }

    /**
     * Store an uploaded image in public/uploads/products with a collision-free filename.
     */
    protected function storeProductImageFile($file): string
    {
        $uploadDir = public_path('uploads/products');
        File::ensureDirectoryExists($uploadDir);
        $ext = strtolower($file->getClientOriginalExtension() ?: 'jpg');
        $imgName = date('YmdHis') . '_' . Str::random(8) . '.' . $ext;
        $file->move($uploadDir, $imgName);
        return $imgName;
    }

    /**
     * Safely remove a local product image file if it exists.
     */
    protected function deleteProductImageFile(?string $filename): void
    {
        $filename = trim((string) $filename);
        if ($filename === '' || str_starts_with($filename, 'http://') || str_starts_with($filename, 'https://') || str_starts_with($filename, '//')) {
            return;
        }
        $path = public_path('uploads/products/' . $filename);
        if (file_exists($path) && is_file($path)) {
            @unlink($path);
        }
    }

    /**
     * Save gallery multi-images and variation/color-wise images for a product.
     */
    protected function syncGalleryAndVariationImages(Request $request, Product $product): void
    {
        // 1. Product Gallery Multi-Images
        if (Schema::hasTable('product_images')) {
            if ($request->filled('remove_gallery_ids') && is_array($request->remove_gallery_ids)) {
                $toRemove = ProductImage::where('product_id', $product->id)
                    ->whereIn('id', $request->remove_gallery_ids)
                    ->get();
                foreach ($toRemove as $gImg) {
                    $this->deleteProductImageFile($gImg->image);
                    $gImg->delete();
                }
            }

            if ($request->hasFile('gallery_images')) {
                $maxSort = (int) ProductImage::where('product_id', $product->id)->max('sort_order');
                foreach ((array) $request->file('gallery_images') as $file) {
                    if ($file && $file->isValid()) {
                        $maxSort++;
                        ProductImage::create([
                            'product_id' => $product->id,
                            'image' => $this->storeProductImageFile($file),
                            'sort_order' => $maxSort,
                        ]);
                    }
                }
            }
        }

        // 2. Variation-wise Images (exact variation + color-level quick apply)
        if (!Schema::hasColumn('product_variations', 'image')) {
            return;
        }

        $variations = ProductVariation::where('product_id', $product->id)->get();
        if ($variations->isEmpty()) {
            return;
        }

        // Remove explicitly cleared variation images
        if ($request->filled('remove_variation_images') && is_array($request->remove_variation_images)) {
            $removeIds = array_map('intval', $request->remove_variation_images);
            foreach ($variations as $pv) {
                if (in_array((int) $pv->id, $removeIds, true) && !empty($pv->image)) {
                    $this->deleteProductImageFile($pv->image);
                    $pv->image = null;
                    $pv->save();
                }
            }
        }

        // Track which variation IDs receive an exact upload (so color-level upload won't override them)
        $exactUpdatedVarIds = [];

        // 2a. Existing variations by ID: variation_images[{variation_id}]
        if ($request->hasFile('variation_images')) {
            $byId = $variations->keyBy('id');
            foreach ((array) $request->file('variation_images') as $varId => $file) {
                if (!$file || !$file->isValid()) {
                    continue;
                }
                $pv = $byId->get((int) $varId);
                if (!$pv) {
                    continue;
                }
                $oldImg = $pv->image;
                $pv->image = $this->storeProductImageFile($file);
                $pv->save();
                $this->deleteProductImageFile($oldImg);
                $exactUpdatedVarIds[(int) $pv->id] = true;
            }
        }

        // 2b. Newly created or dynamic variations by combo key: variation_combo_images[{sizeId}_{colorId}]
        if ($request->hasFile('variation_combo_images')) {
            $byCombo = [];
            foreach ($variations as $pv) {
                $comboKey = ($pv->size_id ?: 0) . '_' . ($pv->color_id ?: 0);
                $byCombo[$comboKey] = $pv;
            }
            foreach ((array) $request->file('variation_combo_images') as $comboKey => $file) {
                if (!$file || !$file->isValid()) {
                    continue;
                }
                $pv = $byCombo[$comboKey] ?? null;
                if (!$pv) {
                    continue;
                }
                $oldImg = $pv->image;
                $pv->image = $this->storeProductImageFile($file);
                $pv->save();
                $this->deleteProductImageFile($oldImg);
                $exactUpdatedVarIds[(int) $pv->id] = true;
            }
        }

        // 2c. Color-wise quick upload: color_images[{color_id}] applies to all variations of that color
        if ($request->hasFile('color_images')) {
            foreach ((array) $request->file('color_images') as $colorId => $file) {
                if (!$file || !$file->isValid()) {
                    continue;
                }
                $cid = (int) $colorId;
                $matching = $variations->filter(function ($pv) use ($cid, $exactUpdatedVarIds) {
                    return (int) $pv->color_id === $cid && empty($exactUpdatedVarIds[(int) $pv->id]);
                });
                if ($matching->isEmpty()) {
                    continue;
                }
                $sharedFilename = $this->storeProductImageFile($file);
                foreach ($matching as $pv) {
                    $pv->image = $sharedFilename;
                    $pv->save();
                }
            }
        }
    }

    /**
     * AJAX delete a gallery image from product_images.
     */
    public function deleteGalleryImage($id)
    {
        if (!Schema::hasTable('product_images')) {
            return response()->json(['success' => false, 'message' => 'Gallery table not migrated yet.'], 400);
        }

        $img = ProductImage::findOrFail($id);
        $this->deleteProductImageFile($img->image);
        $img->delete();

        return response()->json(['success' => true, 'message' => __('Gallery image deleted successfully!')]);
    }

    /**
     * AJAX delete a variation image from product_variations.
     */
    public function deleteVariationImage($id)
    {
        if (!Schema::hasColumn('product_variations', 'image')) {
            return response()->json(['success' => false, 'message' => 'Variation image column not migrated yet.'], 400);
        }

        $pv = ProductVariation::findOrFail($id);
        if (!empty($pv->image)) {
            $this->deleteProductImageFile($pv->image);
            $pv->image = null;
            $pv->save();
        }

        return response()->json(['success' => true, 'message' => __('Variation image removed successfully!')]);
    }

    public function updateRacks(Request $request, $id)
    {
        $product = Product::with('racks')->findOrFail($id);
        $rackIds = $request->rack_ids ?? [];
        $product->racks()->sync($rackIds);
        $updatedRacks = $product->racks()->get(['racks.id', 'racks.name']);

        return response()->json([
            'success' => true,
            'message' => __('Rack updated successfully for :name', ['name' => $product->name]),
            'product_id' => $product->id,
            'racks' => $updatedRacks,
        ]);
    }

    public function destroy(string $id)
    {
        $product = Product::findorfail($id);

        if ($product->hasTransactions()) {
            session()->flash('error', __('Cannot delete product because it has purchase or sales transaction history.'));
            return back();
        }
        
        // Capture info BEFORE delete
        $product->load('category', 'brand');
        logActivity('Delete Product', "Product '{$product->name}' deleted", $product);

        if (!empty($product->images)) {
            $this->deleteProductImageFile($product->images);
        }
        if (Schema::hasTable('product_images')) {
            foreach (ProductImage::where('product_id', $product->id)->get() as $gImg) {
                $this->deleteProductImageFile($gImg->image);
                $gImg->delete();
            }
        }
        if (Schema::hasColumn('product_variations', 'image')) {
            foreach (ProductVariation::where('product_id', $product->id)->whereNotNull('image')->get() as $pv) {
                $this->deleteProductImageFile($pv->image);
            }
        }
        $product->delete();
        session()->flash('success', __('Successfully Product Delete!'));
        return back();
    }

    public function multipleBarcode()
    {
        return view('backend.pages.product.multiple-barcode');
    }

    public function print(Request $request)
    {
        $productIds = $request->products;   // product id array
        $variationIds = $request->variation; // variation id array
        $qtys = $request->qty;              // qty array

        $settings = [
            'b_company' => $request->has('b_company'),
            'b_category' => $request->has('b_category'),
            'b_name' => $request->has('b_name'),
            'b_variation' => $request->has('b_variation'),
            'b_price' => $request->has('b_price'),
            'b_vat' => $request->has('b_vat'),
        ];

        $printItems = [];

        foreach ($productIds as $index => $productId) {
            $product = Product::find($productId);
            $variationId = $variationIds[$index] ?? null;
            $qty = (int)($qtys[$index] ?? 1);
            $company = get_setting('com_name');
            $currency = get_setting('com_currency');
            // Variation info load
            $variation = null;
            if ($variationId) {
                $variation = \App\Models\ProductVariation::find($variationId);
            }

            $printItems[] = [
                'company'   => $company,
                'currency'   => $currency,
                'product'   => $product,
                'variation' => $variation,
                'qty'       => $qty,
            ];
        }
        return view('backend.pages.product.print-barcode', compact('printItems', 'settings'));
    }


    public function search(Request $request)
    {
        $data['product_id'] = $request->product_id;
        $data['category_id'] = $request->category_id;

        if ($request->product_id != null) {
            $data['products'] = Product::with(['brand', 'category', 'unit.related_unit'])
                ->where('id', $request->product_id)
                ->paginate(10);
        }
        if ($request->category_id != null) {
            $data['products'] = Product::with(['brand', 'category', 'unit.related_unit'])
                ->where('category_id', $request->category_id)
                ->paginate(10);
        }
        return view('backend.pages.product.index', $data);
    }

    public function updateDescription(Request $request, $id)
    {
        $request->validate([
            'description' => 'nullable|string'
        ]);

        $product = Product::findOrFail($id);
        $product->description = $request->description;
        $product->save();

        return response()->json([
            'status' => 'success',
            'message' => __('Product description updated successfully'),
            'description' => $product->description
        ]);
    }

    public function bulkSection(Request $request)
    {
        $request->validate([
            'product_ids' => 'required|array',
            'product_ids.*' => 'integer',
            'section' => 'nullable|string',
            'badge' => 'nullable|string|max:100',
        ]);

        $section = $request->section === 'none' ? null : $request->section;
        $badge = $request->filled('badge') ? $request->badge : null;

        $updateData = ['section' => $section];
        if ($request->has('badge') && $request->filled('badge')) {
            $updateData['badge'] = $badge;
        } elseif ($request->section === 'none') {
            $updateData['badge'] = null;
        }

        Product::whereIn('id', $request->product_ids)->update($updateData);

        if ($request->ajax()) {
            return response()->json([
                'success' => true,
                'message' => __('Successfully updated ' . count($request->product_ids) . ' products section.'),
                'count' => count($request->product_ids),
                'section' => $section,
            ]);
        }

        session()->flash('success', __('Successfully updated products section.'));
        return back();
    }
}