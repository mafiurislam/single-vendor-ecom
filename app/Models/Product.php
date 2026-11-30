<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Product extends Model
{
    protected $fillable = [
        'category_id',
        'title',
        'slug',
        'sku',
        'vendor',
        'price',
        'compare_at_price',
        'discount_percent',
        'badge',
        'is_ready_to_ship',
        'is_new_arrival',
        'is_bestseller',
        'is_on_sale',
        'is_featured',
        'primary_image',
        'hover_image',
        'gallery_images',
        'sizes',
        'rts_sizes',
        'color',
        'fabric',
        'technique',
        'occasion',
        'neckline',
        'sleeve',
        'pattern',
        'specifications',
        'description',
        'shipping_info',
        'rating',
        'reviews_count',
        'stock_quantity',
        'is_active',
    ];

    protected function casts(): array
    {
        return [
            'price' => 'float',
            'compare_at_price' => 'float',
            'is_ready_to_ship' => 'boolean',
            'is_new_arrival' => 'boolean',
            'is_bestseller' => 'boolean',
            'is_on_sale' => 'boolean',
            'is_featured' => 'boolean',
            'is_active' => 'boolean',
            'gallery_images' => 'array',
            'sizes' => 'array',
            'rts_sizes' => 'array',
            'specifications' => 'array',
            'rating' => 'float',
        ];
    }

    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    public function reviews(): HasMany
    {
        return $this->hasMany(ProductReview::class)->latest();
    }
}
