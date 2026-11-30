<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('payment_methods', function (Blueprint $table): void {
            $table->string('environment')->default('test');
            $table->text('api_key')->nullable();
            $table->text('api_secret')->nullable();
            $table->text('webhook_secret')->nullable();
            $table->string('merchant_id')->nullable();
            $table->string('api_endpoint')->nullable()->default('https://api.razorpay.com/v1');
            $table->boolean('is_api_connected')->default(false);
        });

        Schema::table('delivery_methods', function (Blueprint $table): void {
            $table->string('environment')->default('live');
            $table->text('api_key')->nullable();
            $table->text('api_secret')->nullable();
            $table->text('webhook_secret')->nullable();
            $table->string('pickup_pincode')->nullable()->default('302022');
            $table->string('warehouse_code')->nullable()->default('AACHHO-JPR-01');
            $table->string('api_endpoint')->nullable();
            $table->boolean('auto_create_shipment')->default(true);
            $table->boolean('is_api_connected')->default(false);
        });

        Schema::table('orders', function (Blueprint $table): void {
            $table->string('razorpay_order_id')->nullable();
            $table->string('razorpay_payment_id')->nullable();
            $table->string('razorpay_signature')->nullable();
            $table->string('courier_shipment_id')->nullable();
            $table->string('courier_api_status')->nullable();
        });
    }

    public function down(): void
    {
        Schema::table('payment_methods', function (Blueprint $table): void {
            $table->dropColumn([
                'environment',
                'api_key',
                'api_secret',
                'webhook_secret',
                'merchant_id',
                'api_endpoint',
                'is_api_connected',
            ]);
        });

        Schema::table('delivery_methods', function (Blueprint $table): void {
            $table->dropColumn([
                'environment',
                'api_key',
                'api_secret',
                'webhook_secret',
                'pickup_pincode',
                'warehouse_code',
                'api_endpoint',
                'auto_create_shipment',
                'is_api_connected',
            ]);
        });

        Schema::table('orders', function (Blueprint $table): void {
            $table->dropColumn([
                'razorpay_order_id',
                'razorpay_payment_id',
                'razorpay_signature',
                'courier_shipment_id',
                'courier_api_status',
            ]);
        });
    }
};
