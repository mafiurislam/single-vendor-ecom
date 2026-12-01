<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Order;
use App\Models\Product;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AachhoPlatformTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(DatabaseSeeder::class);
    }

    public function test_homepage_renders_only_five_top_categories_real_products_and_clean_cards(): void
    {
        $response = $this->get('/');

        $response->assertOk();
        $response->assertSee('Aachho');
        $response->assertSee('Boys Classic White Cotton Summer T-Shirt');
        $response->assertSee('Maroon Blush Embroidered Georgette Suit Set');
        $response->assertSee('Rewari Pink Handcrafted Pure Organza Saree');
        $response->assertSee('Girls Floral Chiffon Summer Midi Frock Dress');
        $response->assertSee('Kids Warm Mustard Knitted Winter Sweater');
        $response->assertDontSee('Black-Friday-1.png');
        $response->assertDontSee('new-arrival_68b918dd-efcb-4e3e-993b-2d08278645e9.png');
        $response->assertSee('homepageCategoryCirclesSection');
        $response->assertSee('homepageCategoryCirclesTrack');
        $response->assertSee('heroBannerCarouselSection');
        $response->assertSee('heroBannerSliderTrack');
        $response->assertSee('All Collections — Boys, Women&#039;s, Girls &amp; Kids', false);
        $response->assertSee('stepHeroBannerSlide(-1)');
        $response->assertSee('stepHeroBannerSlide(1)');
        $response->assertSee('Royal_Banner-1.png');

        // Strictly 5 top categories exist in order: All, Boys, Women's, Girls, Kids
        $slugs = Category::query()->orderBy('sort_order')->pluck('slug')->all();
        $this->assertSame(['all', 'boys', 'womens', 'girls', 'kids'], $slugs);

        // Each product category has 10-15 seeded products (total 50)
        $this->assertSame(13, Product::query()->whereHas('category', fn ($q) => $q->where('slug', 'boys'))->count());
        $this->assertSame(13, Product::query()->whereHas('category', fn ($q) => $q->where('slug', 'womens'))->count());
        $this->assertSame(12, Product::query()->whereHas('category', fn ($q) => $q->where('slug', 'girls'))->count());
        $this->assertSame(12, Product::query()->whereHas('category', fn ($q) => $q->where('slug', 'kids'))->count());
        $this->assertSame(50, Product::query()->count());

        // Size chips are removed from frontend product listing cards, while PDP retains size selection
        $response->assertDontSee('<div class="card-size-chips">', false);
        $response->assertSee('id="pdpSizePills"', false);
    }

    public function test_collection_search_and_product_detail_pages_render_correctly(): void
    {
        $this->get('/collections/all')->assertOk()->assertSee('All');
        $this->get('/collections/boys')->assertOk()->assertSee('Boys');
        $this->get('/collections/womens')->assertOk()->assertSee("Women's");
        $this->get('/collections/girls')->assertOk()->assertSee('Girls');
        $this->get('/collections/kids')->assertOk()->assertSee('Kids');

        // Search route supports both category searches and product name searches
        $this->get('/search?q=boys')
            ->assertOk()
            ->assertSee('performUnifiedSearch')
            ->assertSee('submitDesktopSearchQuery')
            ->assertSee('Boys Charcoal Fleece Pullover Winter Hoodie');

        $this->get('/search?q=saree')
            ->assertOk()
            ->assertSee('Rewari Pink Handcrafted Pure Organza Saree');

        $this->get('/collections/womens/products/maroon-blush-embroidered-georgette-suit-set')
            ->assertOk()
            ->assertSee('Maroon Blush Embroidered Georgette Suit Set');

        $this->get('/checkout')->assertOk();
        $this->get('/orders')->assertOk();
        $this->get('/delivery')->assertOk();
        $this->get('/account')->assertOk()->assertSee('Explore All Categories');
        $this->get('/login')->assertOk();
        $this->get('/categories')->assertOk();
        $this->get('/pages/contact-us')->assertOk();
    }

    public function test_mobile_app_customer_authentication_profile_and_order_exchange_work_end_to_end(): void
    {
        // 1. Mobile OTP Login with existing or new customer number
        $otpResponse = $this->postJson('/api/auth/login', [
            'login_type' => 'otp',
            'identifier' => '+91 9811223344',
            'otp' => '1234',
        ]);
        $otpResponse->assertOk()
            ->assertJsonPath('success', true)
            ->assertJsonPath('user.email', 'ananya.sharma@example.com');

        // 2. Update customer profile & default shipping address from Mobile App Account Hub
        $profileResponse = $this->postJson('/api/auth/profile', [
            'name' => 'Ananya Sharma Royal',
            'email' => 'ananya.sharma@example.com',
            'phone' => '+91 9811223344',
            'shipping_address' => '45 Royal Enclave, C-Scheme',
            'city' => 'Jaipur',
            'state' => 'Rajasthan',
            'pincode' => '302001',
            'country' => 'India',
        ]);
        $profileResponse->assertOk()
            ->assertJsonPath('success', true)
            ->assertJsonPath('user.city', 'Jaipur');

        $this->assertDatabaseHas('users', [
            'email' => 'ananya.sharma@example.com',
            'name' => 'Ananya Sharma Royal',
            'city' => 'Jaipur',
            'pincode' => '302001',
        ]);

        // 3. Register a brand new customer from Mobile App
        $registerResponse = $this->postJson('/api/auth/register', [
            'name' => 'Meera Rajput',
            'email' => 'meera.rajput@example.com',
            'phone' => '+91 9988776655',
            'password' => 'password123',
            'shipping_address' => '18 Civil Lines',
            'city' => 'Jaipur',
            'state' => 'Rajasthan',
            'pincode' => '302006',
        ]);
        $registerResponse->assertOk()
            ->assertJsonPath('success', true)
            ->assertJsonPath('user.email', 'meera.rajput@example.com');

        // 4. Submit a 1-Tap Order Size Exchange request from Mobile App
        $order = Order::query()->firstOrFail();
        $exchangeResponse = $this->postJson('/api/orders/exchange', [
            'order_number' => $order->order_number,
            'resolution' => 'Size Exchange',
            'preferred_size' => 'L',
            'reason' => 'Need one size larger for comfort fit',
        ]);
        $exchangeResponse->assertOk()
            ->assertJsonPath('success', true)
            ->assertJsonPath('order.order_status', 'exchange_requested');

        $this->assertDatabaseHas('orders', [
            'id' => $order->id,
            'order_status' => 'exchange_requested',
        ]);

        // 5. Logout from Mobile App
        $logoutResponse = $this->postJson('/api/auth/logout');
        $logoutResponse->assertOk()->assertJsonPath('success', true);
    }

    public function test_razorpay_and_delivery_partner_api_integration_from_admin_dashboard_works_end_to_end(): void
    {
        // 1. Admin connects Razorpay API Key ID & Secret from Admin Dashboard
        $rzpConnect = $this->post('/admin/integrations/razorpay', [
            'razorpay_key_id' => 'rzp_test_AachhoJaipurKey99',
            'razorpay_key_secret' => 'secret_aachho_998877',
            'razorpay_webhook_secret' => 'whsec_aachho_123',
            'razorpay_merchant_id' => 'MERCHANT_JPR_01',
            'razorpay_environment' => 'test',
            'extra_discount_percent' => 5,
        ]);
        $rzpConnect->assertRedirect();

        $this->assertDatabaseHas('site_settings', [
            'key' => 'razorpay_key_id',
            'value' => 'rzp_test_AachhoJaipurKey99',
        ]);
        $this->assertDatabaseHas('payment_methods', [
            'code' => 'upi',
            'api_key' => 'rzp_test_AachhoJaipurKey99',
            'is_api_connected' => 1,
        ]);

        // 2. Admin connects Delivery Partner API (Shiprocket / BlueDart) from Admin Dashboard
        $deliveryConnect = $this->post('/admin/integrations/delivery-api', [
            'courier_partner' => 'BlueDart Priority Air',
            'name' => 'BlueDart Priority API Express',
            'api_key' => 'bluedart_live_token_889900',
            'api_secret' => 'bluedart_secret_1122',
            'pickup_pincode' => '302022',
            'warehouse_code' => 'AACHHO-JPR-01',
            'environment' => 'live',
            'auto_create_shipment' => '1',
        ]);
        $deliveryConnect->assertRedirect();

        $this->assertDatabaseHas('delivery_methods', [
            'courier_partner' => 'BlueDart Priority Air',
            'api_key' => 'bluedart_live_token_889900',
            'is_api_connected' => 1,
        ]);

        // 3. Storefront initializes Razorpay Order using the Admin-configured API Key
        $rzpOrderRes = $this->postJson('/api/checkout/razorpay-order', [
            'amount' => 3425,
            'payment_method' => 'upi',
        ]);
        $rzpOrderRes->assertOk()
            ->assertJsonPath('is_razorpay_configured', true)
            ->assertJsonPath('key_id', 'rzp_test_AachhoJaipurKey99');

        // 4. Customer completes order with Razorpay & Auto-Courier API Shipment
        $product = Product::query()->where('slug', 'maroon-blush-embroidered-georgette-suit-set')->firstOrFail();

        $response = $this->postJson('/api/checkout/place-order', [
            'customer_name' => 'Riya Sen',
            'customer_email' => 'riya.sen@example.com',
            'customer_phone' => '+91 9811002200',
            'shipping_address' => '12 Park Street',
            'city' => 'Kolkata',
            'state' => 'West Bengal',
            'pincode' => '700016',
            'country' => 'India',
            'payment_method' => 'upi',
            'coupon_code' => 'PRE5',
            'razorpay_order_id' => 'order_rzp_99887766',
            'razorpay_payment_id' => 'pay_rzp_11223344',
            'items' => [
                [
                    'product_id' => $product->id,
                    'size' => 'M',
                    'quantity' => 2,
                ],
            ],
        ]);

        $response->assertOk()->assertJsonPath('success', true);
        $this->assertDatabaseHas('orders', [
            'customer_email' => 'riya.sen@example.com',
            'payment_method' => 'upi',
            'payment_status' => 'paid',
            'razorpay_order_id' => 'order_rzp_99887766',
            'razorpay_payment_id' => 'pay_rzp_11223344',
        ]);
    }

    public function test_admin_dashboard_renders_kpis_and_supports_section_product_creation_and_order_deletion(): void
    {
        $response = $this->get('/admin');

        $response->assertOk();
        $response->assertSee('Net Order Revenue');
        $response->assertSee('1-Click Razorpay Global API Integration');
        $response->assertSee('1-Click Delivery Partner & Courier API Integration');

        $category = Category::query()->where('slug', 'girls')->firstOrFail();
        $createProdResponse = $this->post('/admin/products', [
            'title' => 'Jaipur Floral Handblock Cotton Dress',
            'vendor' => 'Aachho',
            'category_id' => $category->id,
            'price' => 2499,
            'compare_at_price' => 4998,
            'discount_percent' => 50,
            'primary_image' => 'https://www.aachho.com/cdn/shop/files/1_5b27b065-3d9b-4f1a-b7e0-2e91351f8cb5.jpg?v=1768877711&width=1080',
            'stock_quantity' => 30,
            'is_ready_to_ship' => '1',
            'is_new_arrival' => '1',
            'is_active' => '1',
        ]);
        $createProdResponse->assertRedirect();
        $this->assertDatabaseHas('products', [
            'title' => 'Jaipur Floral Handblock Cotton Dress',
            'category_id' => $category->id,
        ]);

        $order = Order::query()->firstOrFail();
        $updateResponse = $this->post("/admin/orders/{$order->id}", [
            'order_status' => 'delivered',
            'payment_status' => 'paid',
            'courier_name' => 'BlueDart Priority Air',
            'awb_number' => 'BD999888777IN',
        ]);

        $updateResponse->assertRedirect();
        $this->assertDatabaseHas('orders', [
            'id' => $order->id,
            'order_status' => 'delivered',
            'awb_number' => 'BD999888777IN',
        ]);

        $deleteResponse = $this->delete("/admin/orders/{$order->id}");
        $deleteResponse->assertRedirect();
        $this->assertDatabaseMissing('orders', [
            'id' => $order->id,
        ]);
    }

    public function test_custom_business_category_and_uploaded_products_render_in_circular_showcase_and_collection(): void
    {
        $createCategoryResponse = $this->post('/admin/categories', [
            'name' => 'Luxury Smart Watches',
            'badge_text' => 'NEW',
            'is_active' => '1',
        ]);
        $createCategoryResponse->assertRedirect();

        $customCategory = Category::query()->where('slug', 'luxury-smart-watches')->firstOrFail();

        $this->post('/admin/products', [
            'title' => 'Royal Heritage Gold Edition Smartwatch',
            'vendor' => 'Aachho Luxe Tech',
            'category_id' => $customCategory->id,
            'price' => 14999,
            'compare_at_price' => 29999,
            'primary_image' => 'https://www.aachho.com/cdn/shop/files/1_beadaa65-c2a1-4f83-b7c4-45ceb0ba1c9f.jpg?v=1791445148&width=1080',
            'stock_quantity' => 25,
            'is_active' => '1',
        ])->assertRedirect();

        $this->get('/')
            ->assertOk()
            ->assertSee('Luxury Smart Watches')
            ->assertSee('Royal Heritage Gold Edition Smartwatch')
            ->assertSee('appCategoryReloadOverlay');

        $this->get('/collections/luxury-smart-watches')
            ->assertOk()
            ->assertSee('Luxury Smart Watches')
            ->assertSee('Royal Heritage Gold Edition Smartwatch');

        // Edit the category dynamically from Admin Dashboard
        $this->post('/admin/categories', [
            'category_id' => $customCategory->id,
            'name' => 'Royal Swiss Watches',
            'slug' => 'royal-swiss-watches',
            'image_url' => 'https://www.aachho.com/cdn/shop/files/IMG_2195.jpg?v=1768794733&width=1080',
            'badge_text' => 'LUXE',
            'sort_order' => 1,
            'is_active' => '1',
        ])->assertRedirect();

        $this->assertDatabaseHas('categories', [
            'id' => $customCategory->id,
            'name' => 'Royal Swiss Watches',
            'slug' => 'royal-swiss-watches',
            'badge_text' => 'LUXE',
        ]);

        $this->get('/')
            ->assertOk()
            ->assertSee('Royal Swiss Watches');

        // Delete the category dynamically from Admin Dashboard
        $this->delete("/admin/categories/{$customCategory->id}")
            ->assertRedirect();

        $this->assertDatabaseMissing('categories', [
            'id' => $customCategory->id,
        ]);
    }

    public function test_hero_sliding_banners_can_be_customized_with_branding_from_admin_dashboard(): void
    {
        $createBannerResponse = $this->post('/admin/sections', [
            'title' => 'Grand Bridal & Festive Royal Collection',
            'section_type' => 'hero_slide',
            'banner_image_url' => 'https://www.aachho.com/cdn/shop/files/Diwali_Banner_12A.jpg?v=1792837385',
            'target_link' => '/collections/lehenga-set',
            'slide_badge' => 'EXCLUSIVE BRIDAL EDIT',
            'slide_subtitle' => 'Handcrafted Zari & Gota Patti Couture with Express Worldwide Delivery.',
            'slide_cta' => 'Explore Bridal Edit →',
            'sort_order' => 1,
            'is_active' => '1',
        ]);
        $createBannerResponse->assertRedirect();

        $this->assertDatabaseHas('homepage_sections', [
            'title' => 'Grand Bridal & Festive Royal Collection',
            'section_type' => 'hero_slide',
            'target_link' => '/collections/lehenga-set',
        ]);

        $this->get('/')
            ->assertOk()
            ->assertSee('heroBannerCarouselSection')
            ->assertSee('Grand Bridal & Festive Royal Collection')
            ->assertSee('EXCLUSIVE BRIDAL EDIT')
            ->assertSee('Explore Bridal Edit →');
    }
}
