<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'series',
        'category_id',
        'image',
        'leather',
        'turnaround',
        'status',
        'sort_order',
        'custom_measurment',
        'custom_guide',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'custom_measurment' => 'array',
            'custom_guide' => 'array',
        ];
    }

    /**
     * The "booted" method of the model.
     */
    protected static function booted(): void
    {
        static::saved(function ($model) {
            \Illuminate\Support\Facades\Cache::forget('products_active');
        });

        static::deleted(function (Product $product) {
            // Explicitly delete related images to fire ProductImage deleting hooks
            foreach ($product->images()->get() as $productImage) {
                $productImage->delete();
            }

            // Also clean the main image column if present
            if (!empty($product->image)) {
                \App\Services\MediaService::delete($product->image);
            }
            \Illuminate\Support\Facades\Cache::forget('products_active');
        });
    }

    /**
     * Get the category this product belongs to.
     */
    public function categoryRelation()
    {
        return $this->belongsTo(Category::class, 'category_id');
    }

    /**
     * Get all images for this product.
     */
    public function images()
    {
        return $this->hasMany(ProductImage::class)->orderBy('sort_order');
    }

    /**
     * Get the primary image (first image or fallback to image column).
     */
    public function getPrimaryImageAttribute()
    {
        $firstImage = $this->images->first();
        if ($firstImage) {
            return $firstImage->image_path;
        }
        return $this->image;
    }

    /**
     * Scope: only active products.
     */
    public function scopeActive($query)
    {
        return $query->where('status', 'Active');
    }

    /**
     * Scope: ordered by sort_order then id.
     */
    public function scopeOrdered($query)
    {
        return $query->orderBy('sort_order')->orderBy('id');
    }
}
