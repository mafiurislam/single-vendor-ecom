<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class HomepageSection extends Model
{
    protected $fillable = [
        'section_key',
        'title',
        'section_type',
        'header_image_url',
        'banner_image_url',
        'target_link',
        'collection_slug',
        'bg_color',
        'grid_columns',
        'items_json',
        'sort_order',
        'is_active',
    ];

    protected function casts(): array
    {
        return [
            'items_json' => 'array',
            'is_active' => 'boolean',
        ];
    }
}
