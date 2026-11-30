<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('site_settings', function (Blueprint $table): void {
            $table->id();
            $table->string('key')->unique();
            $table->text('value')->nullable();
            $table->string('group')->default('general');
            $table->string('label')->nullable();
            $table->string('type')->default('text');
            $table->timestamps();
        });

        Schema::create('categories', function (Blueprint $table): void {
            $table->id();
            $table->string('name');
            $table->string('slug')->unique();
            $table->foreignId('parent_id')->nullable()->constrained('categories')->nullOnDelete();
            $table->string('menu_group')->nullable();
            $table->text('image_url')->nullable();
            $table->text('banner_url')->nullable();
            $table->text('description')->nullable();
            $table->string('badge_text')->nullable();
            $table->boolean('show_in_top_nav')->default(false);
            $table->boolean('show_in_slide_menu')->default(true);
            $table->integer('sort_order')->default(0);
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });

        Schema::create('homepage_sections', function (Blueprint $table): void {
            $table->id();
            $table->string('section_key')->unique();
            $table->string('title');
            $table->string('section_type');
            $table->text('header_image_url')->nullable();
            $table->text('banner_image_url')->nullable();
            $table->string('target_link')->nullable();
            $table->string('collection_slug')->nullable();
            $table->string('bg_color')->default('#ffffff');
            $table->integer('grid_columns')->default(1);
            $table->json('items_json')->nullable();
            $table->integer('sort_order')->default(0);
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });

        Schema::create('products', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('category_id')->nullable()->constrained('categories')->nullOnDelete();
            $table->string('title');
            $table->string('slug')->unique();
            $table->string('sku')->unique();
            $table->string('vendor')->default('Aachho');
            $table->decimal('price', 10, 2);
            $table->decimal('compare_at_price', 10, 2)->nullable();
            $table->integer('discount_percent')->default(0);
            $table->string('badge')->nullable();
            $table->boolean('is_ready_to_ship')->default(true);
            $table->boolean('is_new_arrival')->default(false);
            $table->boolean('is_bestseller')->default(false);
            $table->boolean('is_on_sale')->default(true);
            $table->boolean('is_featured')->default(false);
            $table->text('primary_image');
            $table->text('hover_image')->nullable();
            $table->json('gallery_images')->nullable();
            $table->json('sizes')->nullable();
            $table->json('rts_sizes')->nullable();
            $table->string('color')->nullable();
            $table->string('fabric')->nullable();
            $table->string('technique')->nullable();
            $table->string('occasion')->nullable();
            $table->string('neckline')->nullable();
            $table->string('sleeve')->nullable();
            $table->string('pattern')->nullable();
            $table->json('specifications')->nullable();
            $table->longText('description')->nullable();
            $table->longText('shipping_info')->nullable();
            $table->decimal('rating', 3, 2)->default(4.77);
            $table->integer('reviews_count')->default(48);
            $table->integer('stock_quantity')->default(50);
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });

        Schema::create('product_reviews', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('product_id')->nullable()->constrained('products')->cascadeOnDelete();
            $table->string('customer_name');
            $table->string('customer_email')->nullable();
            $table->integer('rating')->default(5);
            $table->string('title')->nullable();
            $table->text('comment');
            $table->string('size_purchased')->nullable();
            $table->string('city')->nullable();
            $table->boolean('is_verified')->default(true);
            $table->boolean('is_featured')->default(true);
            $table->timestamps();
        });

        Schema::create('coupons', function (Blueprint $table): void {
            $table->id();
            $table->string('code')->unique();
            $table->string('title');
            $table->text('description')->nullable();
            $table->string('discount_type')->default('percentage');
            $table->decimal('discount_value', 10, 2);
            $table->decimal('min_order_amount', 10, 2)->default(0);
            $table->decimal('max_discount_amount', 10, 2)->nullable();
            $table->boolean('is_prepaid_only')->default(false);
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });

        Schema::create('payment_methods', function (Blueprint $table): void {
            $table->id();
            $table->string('code')->unique();
            $table->string('name');
            $table->string('provider')->default('GoKwik / Razorpay');
            $table->text('description')->nullable();
            $table->string('badge_text')->nullable();
            $table->decimal('extra_discount_percent', 5, 2)->default(0);
            $table->decimal('fee_amount', 10, 2)->default(0);
            $table->decimal('min_order_amount', 10, 2)->default(0);
            $table->decimal('max_order_amount', 10, 2)->nullable();
            $table->string('icon_name')->nullable();
            $table->integer('sort_order')->default(0);
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });

        Schema::create('delivery_methods', function (Blueprint $table): void {
            $table->id();
            $table->string('code')->unique();
            $table->string('name');
            $table->string('courier_partner');
            $table->string('estimated_days');
            $table->decimal('charge', 10, 2)->default(0);
            $table->decimal('free_above', 10, 2)->default(0);
            $table->boolean('is_rts_eligible')->default(true);
            $table->boolean('is_cod_supported')->default(true);
            $table->string('zones_covered')->default('All India (29,000+ Pincodes)');
            $table->integer('sort_order')->default(0);
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });

        Schema::create('orders', function (Blueprint $table): void {
            $table->id();
            $table->string('order_number')->unique();
            $table->string('customer_name');
            $table->string('customer_email');
            $table->string('customer_phone');
            $table->text('shipping_address');
            $table->string('city');
            $table->string('state');
            $table->string('pincode');
            $table->string('country')->default('India');
            $table->decimal('subtotal', 10, 2);
            $table->decimal('discount_amount', 10, 2)->default(0);
            $table->decimal('prepaid_discount_amount', 10, 2)->default(0);
            $table->decimal('shipping_amount', 10, 2)->default(0);
            $table->decimal('total_amount', 10, 2);
            $table->string('coupon_code')->nullable();
            $table->string('payment_method')->default('upi');
            $table->string('payment_status')->default('paid');
            $table->string('order_status')->default('confirmed');
            $table->foreignId('delivery_method_id')->nullable()->constrained('delivery_methods')->nullOnDelete();
            $table->string('courier_name')->nullable();
            $table->string('awb_number')->nullable();
            $table->date('estimated_delivery_date')->nullable();
            $table->timestamp('dispatched_at')->nullable();
            $table->timestamp('delivered_at')->nullable();
            $table->text('order_notes')->nullable();
            $table->json('tracking_history')->nullable();
            $table->timestamps();
        });

        Schema::create('order_items', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('order_id')->constrained('orders')->cascadeOnDelete();
            $table->foreignId('product_id')->nullable()->constrained('products')->nullOnDelete();
            $table->string('product_title');
            $table->string('product_sku')->nullable();
            $table->text('product_image')->nullable();
            $table->string('size')->default('M');
            $table->boolean('is_rts')->default(true);
            $table->decimal('unit_price', 10, 2);
            $table->decimal('compare_at_price', 10, 2)->nullable();
            $table->integer('quantity')->default(1);
            $table->decimal('line_total', 10, 2);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('order_items');
        Schema::dropIfExists('orders');
        Schema::dropIfExists('delivery_methods');
        Schema::dropIfExists('payment_methods');
        Schema::dropIfExists('coupons');
        Schema::dropIfExists('product_reviews');
        Schema::dropIfExists('products');
        Schema::dropIfExists('homepage_sections');
        Schema::dropIfExists('categories');
        Schema::dropIfExists('site_settings');
    }
};
