<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PaymentMethod extends Model
{
    protected $fillable = [
        'code',
        'name',
        'provider',
        'description',
        'badge_text',
        'extra_discount_percent',
        'fee_amount',
        'min_order_amount',
        'max_order_amount',
        'icon_name',
        'sort_order',
        'is_active',
        'environment',
        'api_key',
        'api_secret',
        'webhook_secret',
        'merchant_id',
        'api_endpoint',
        'is_api_connected',
    ];

    protected function casts(): array
    {
        return [
            'extra_discount_percent' => 'float',
            'fee_amount' => 'float',
            'min_order_amount' => 'float',
            'max_order_amount' => 'float',
            'is_active' => 'boolean',
            'is_api_connected' => 'boolean',
        ];
    }
}
