<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DeliveryMethod extends Model
{
    protected $fillable = [
        'code',
        'name',
        'courier_partner',
        'estimated_days',
        'charge',
        'free_above',
        'is_rts_eligible',
        'is_cod_supported',
        'zones_covered',
        'sort_order',
        'is_active',
        'environment',
        'api_key',
        'api_secret',
        'webhook_secret',
        'pickup_pincode',
        'warehouse_code',
        'api_endpoint',
        'auto_create_shipment',
        'is_api_connected',
    ];

    protected function casts(): array
    {
        return [
            'charge' => 'float',
            'free_above' => 'float',
            'is_rts_eligible' => 'boolean',
            'is_cod_supported' => 'boolean',
            'is_active' => 'boolean',
            'auto_create_shipment' => 'boolean',
            'is_api_connected' => 'boolean',
        ];
    }
}
