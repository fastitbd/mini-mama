<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    use HasFactory;

    protected $guarded = [];

    public function product_variations()
    {
        return $this->hasMany(ProductVariation::class);
    }
    public function variations()
    {
        return $this->hasMany(ProductVariation::class);
    }

    public function productImages()
    {
        return $this->hasMany(ProductImage::class)->orderBy('sort_order', 'asc')->orderBy('id', 'asc');
    }

    public function galleryImages()
    {
        return $this->productImages();
    }

    public function size()
    {
        return $this->belongsTo('App\Models\ProductSize','size_id','id');
    }

    public function color()
    {
        return $this->belongsTo('App\Models\ProductColor','color_id','id');
    }

    public function product_variation()
    {
        return $this->belongsTo(ProductVariation::class);
    }

    public function brand()
    {
        return $this->belongsTo(Brand::class);
    }

    public function unit()
    {
        return $this->belongsTo(Unit::class)->withDefault([
            'id' => 1,
            'name' => 'pcs',
            'related_unit' => null,
            'related_value' => 1,
        ]);
    }

    public function category()
    {
        return $this->belongsTo(Category::class);
    }
    public function subCategory()
    {
        return $this->belongsTo(SubCategory::class, 'sub_category_id');
    }
    public function invoiceItems()
    {
        return $this->hasMany(InvoiceItem::class);
    }
    public function purchaseItems()
    {
        return $this->hasMany(PurchaseItem::class);
    }
    public function supplier()
    {
        return $this->belongsTo(Supplier::class);
    }

    public function warranty()
    {
        return $this->belongsTo(Warranty::class, 'warranty_id');
    }

    public function racks()
    {
        return $this->belongsToMany(Rack::class, 'product_rack', 'product_id', 'rack_id');
    }

    public function hasTransactions()
    {
        return \App\Models\PurchaseItem::where('product_id', $this->id)->exists() ||
               \App\Models\InvoiceItem::where('product_id', $this->id)->exists() ||
               \App\Models\TransferItem::where('product_id', $this->id)->exists() ||
               \App\Models\AdjustStockItem::where('product_id', $this->id)->exists() ||
               \App\Models\ReturnPurchaseItem::where('product_id', $this->id)->exists() ||
               \App\Models\ReturnItem::where('product_id', $this->id)->exists() ||
               \App\Models\UsedPurchaseItem::where('product_id', $this->id)->exists() ||
               \App\Models\UsedItem::where('product_id', $this->id)->exists() ||
               \App\Models\DamageItem::where('product_id', $this->id)->exists();
    }

    public static function resolveMediaUrl(?string $image): string
    {
        $image = trim((string) $image);
        if ($image !== '') {
            if (str_starts_with($image, '//')) {
                return 'https:' . $image;
            }
            if (str_starts_with($image, 'http://img.ltwebstatic.com')) {
                return str_replace('http://', 'https://', $image);
            }
            if (str_starts_with($image, 'https://') || str_starts_with($image, 'http://')) {
                return $image;
            }
            if (file_exists(public_path('uploads/products/' . $image))) {
                return asset('uploads/products/' . $image);
            }
            if (file_exists(public_path('public/uploads/products/' . $image))) {
                return asset('public/uploads/products/' . $image);
            }
            if (file_exists(base_path('uploads/products/' . $image))) {
                return asset('uploads/products/' . $image);
            }
            return asset('uploads/products/' . $image);
        }
        return asset('frontend/images/product-placeholder.svg');
    }

    public function getImageUrlAttribute()
    {
        return static::resolveMediaUrl($this->images);
    }

    public function getGalleryImageUrlsAttribute(): array
    {
        $urls = [];
        if (!empty($this->images)) {
            $urls[] = static::resolveMediaUrl($this->images);
        }
        $images = $this->relationLoaded('productImages') ? $this->productImages : $this->productImages()->get();
        foreach ($images as $img) {
            $u = $img->image_url;
            if (!in_array($u, $urls, true)) {
                $urls[] = $u;
            }
        }
        if (empty($urls)) {
            $urls[] = asset('frontend/images/product-placeholder.svg');
        }
        return $urls;
    }

    public function scopeSuperDeals($query)
    {
        return $query->where('section', 'super_deals');
    }

    public function scopeTrends($query)
    {
        return $query->where('section', 'trends');
    }

    public function scopeFeatured($query)
    {
        return $query->where('section', 'featured');
    }

    public function scopeActive($query)
    {
        return $query->where('status', 1);
    }
}
