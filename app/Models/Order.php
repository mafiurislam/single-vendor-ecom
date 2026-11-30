<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Order extends Model
{
    protected $fillable = [
        'order_number',
        'customer_name',
        'customer_email',
        'customer_phone',
        'shipping_address',
        'city',
        'state',
        'pincode',
        'country',
        'subtotal',
        'discount_amount',
        'prepaid_discount_amount',
        'shipping_amount',
        'total_amount',
        'coupon_code',
        'payment_method',
        'payment_status',
        'order_status',
        'delivery_method_id',
        'courier_name',
        'awb_number',
        'estimated_delivery_date',
        'dispatched_at',
        'delivered_at',
        'order_notes',
        'tracking_history',
        'razorpay_order_id',
        'razorpay_payment_id',
        'razorpay_signature',
        'courier_shipment_id',
        'courier_api_status',
    ];

    protected function casts(): array
    {
        return [
            'subtotal' => 'float',
            'discount_amount' => 'float',
            'prepaid_discount_amount' => 'float',
            'shipping_amount' => 'float',
            'total_amount' => 'float',
            'estimated_delivery_date' => 'date',
            'dispatched_at' => 'datetime',
            'delivered_at' => 'datetime',
            'tracking_history' => 'array',
        ];
    }

    public function items(): HasMany
    {
        return $this->hasMany(OrderItem::class);
    }

    public function deliveryMethod(): BelongsTo
    {
        return $this->belongsTo(DeliveryMethod::class);
    }
}
