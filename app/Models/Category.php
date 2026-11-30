<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Category extends Model
{
    protected $fillable = [
        'name',
        'slug',
        'parent_id',
        'menu_group',
        'image_url',
        'banner_url',
        'description',
        'badge_text',
        'show_in_top_nav',
        'show_in_slide_menu',
        'sort_order',
        'is_active',
    ];

    protected function casts(): array
    {
        return [
            'show_in_top_nav' => 'boolean',
            'show_in_slide_menu' => 'boolean',
            'is_active' => 'boolean',
        ];
    }

    public function parent(): BelongsTo
    {
        return $this->belongsTo(self::class, 'parent_id');
    }

    public function children(): HasMany
    {
        return $this->hasMany(self::class, 'parent_id')->orderBy('sort_order');
    }

    public function products(): HasMany
    {
        return $this->hasMany(Product::class);
    }
}
