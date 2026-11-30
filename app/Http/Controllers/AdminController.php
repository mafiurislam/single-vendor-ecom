<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Coupon;
use App\Models\DeliveryMethod;
use App\Models\HomepageSection;
use App\Models\Order;
use App\Models\PaymentMethod;
use App\Models\Product;
use App\Models\ProductReview;
use App\Models\SiteSetting;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\View\View;

class AdminController extends Controller
{
    public function index(Request $request): View
    {
        $activeTab = $request->query('tab', 'overview');
        $settings = SiteSetting::allAsMap();
        $allSettings = SiteSetting::query()->orderBy('group')->orderBy('id')->get();
        $categories = Category::query()->with(['parent', 'products'])->orderBy('sort_order')->get();
        $sections = HomepageSection::query()->orderBy('sort_order')->get();
        $products = Product::query()->with('category')->latest('id')->get();
        $orders = Order::query()->with(['items', 'deliveryMethod'])->latest()->get();
        $coupons = Coupon::query()->latest()->get();
        $paymentMethods = PaymentMethod::query()->orderBy('sort_order')->get();
        $deliveryMethods = DeliveryMethod::query()->orderBy('sort_order')->get();
        $reviews = ProductReview::query()->with('product')->latest()->take(30)->get();

        // Compute comprehensive KPI & Order Metrics
        $totalOrders = $orders->count();
        $grossRevenue = (float) $orders->where('order_status', '!=', 'cancelled')->sum('subtotal');
        $netRevenue = (float) $orders->where('order_status', '!=', 'cancelled')->sum('total_amount');
        $totalDiscountGiven = (float) $orders->sum(fn (Order $o): float => $o->discount_amount + $o->prepaid_discount_amount);
        $aov = $totalOrders > 0 ? round($netRevenue / max(1, $orders->where('order_status', '!=', 'cancelled')->count()), 2) : 0.0;

        $prepaidOrdersCount = $orders->whereIn('payment_method', ['upi', 'razorpay_card', 'netbanking', 'emi', 'paypal'])->count();
        $codOrdersCount = $orders->where('payment_method', 'cod')->count();
        $prepaidRatio = $totalOrders > 0 ? round(($prepaidOrdersCount / $totalOrders) * 100, 1) : 0.0;

        $rtsProductsCount = $products->where('is_ready_to_ship', true)->count();
        $rtsCoveragePercent = $products->count() > 0 ? round(($rtsProductsCount / $products->count()) * 100, 1) : 0.0;

        $deliveredCount = $orders->where('order_status', 'delivered')->count();
        $inTransitCount = $orders->whereIn('order_status', ['dispatched', 'out_for_delivery'])->count();
        $readyToShipOrdersCount = $orders->whereIn('order_status', ['confirmed', 'processing', 'ready_to_ship'])->count();
        $cancelledCount = $orders->whereIn('order_status', ['cancelled', 'exchange_requested'])->count();

        $statusBreakdown = [
            'confirmed' => $orders->where('order_status', 'confirmed')->count(),
            'processing' => $orders->where('order_status', 'processing')->count(),
            'ready_to_ship' => $orders->where('order_status', 'ready_to_ship')->count(),
            'dispatched' => $orders->where('order_status', 'dispatched')->count(),
            'out_for_delivery' => $orders->where('order_status', 'out_for_delivery')->count(),
            'delivered' => $deliveredCount,
            'cancelled' => $orders->where('order_status', 'cancelled')->count(),
            'exchange_requested' => $orders->where('order_status', 'exchange_requested')->count(),
        ];

        $paymentBreakdown = [];
        foreach ($paymentMethods as $pm) {
            $pmOrders = $orders->where('payment_method', $pm->code);
            $paymentBreakdown[] = [
                'code' => $pm->code,
                'name' => $pm->name,
                'provider' => $pm->provider,
                'orders_count' => $pmOrders->count(),
                'revenue' => (float) $pmOrders->sum('total_amount'),
                'share_percent' => $totalOrders > 0 ? round(($pmOrders->count() / $totalOrders) * 100, 1) : 0.0,
                'is_active' => $pm->is_active,
                'is_api_connected' => $pm->is_api_connected,
            ];
        }

        $deliveryBreakdown = [];
        foreach ($deliveryMethods as $dm) {
            $dmOrders = $orders->where('delivery_method_id', $dm->id);
            $deliveryBreakdown[] = [
                'id' => $dm->id,
                'name' => $dm->name,
                'courier_partner' => $dm->courier_partner,
                'estimated_days' => $dm->estimated_days,
                'orders_count' => $dmOrders->count(),
                'revenue' => (float) $dmOrders->sum('total_amount'),
                'is_active' => $dm->is_active,
                'is_api_connected' => $dm->is_api_connected,
            ];
        }

        $kpis = [
            'gross_revenue' => $grossRevenue,
            'net_revenue' => $netRevenue,
            'total_discount' => $totalDiscountGiven,
            'total_orders' => $totalOrders,
            'aov' => $aov,
            'prepaid_orders' => $prepaidOrdersCount,
            'cod_orders' => $codOrdersCount,
            'prepaid_ratio' => $prepaidRatio,
            'rts_products' => $rtsProductsCount,
            'rts_coverage' => $rtsCoveragePercent,
            'delivered_orders' => $deliveredCount,
            'in_transit_orders' => $inTransitCount,
            'pending_fulfillment' => $readyToShipOrdersCount,
            'cancelled_or_exchange' => $cancelledCount,
            'total_products' => $products->count(),
            'total_stock' => (int) $products->sum('stock_quantity'),
            'total_categories' => $categories->count(),
            'active_sections' => $sections->where('is_active', true)->count(),
            'avg_rating' => round((float) $products->avg('rating'), 2),
            'total_reviews' => (int) $products->sum('reviews_count'),
            'connected_payment_apis' => $paymentMethods->where('is_api_connected', true)->count(),
            'connected_delivery_apis' => $deliveryMethods->where('is_api_connected', true)->count(),
        ];

        return view('admin.dashboard', [
            'activeTab' => $activeTab,
            'settings' => $settings,
            'allSettings' => $allSettings,
            'categories' => $categories,
            'sections' => $sections,
            'products' => $products,
            'orders' => $orders,
            'coupons' => $coupons,
            'paymentMethods' => $paymentMethods,
            'deliveryMethods' => $deliveryMethods,
            'reviews' => $reviews,
            'kpis' => $kpis,
            'statusBreakdown' => $statusBreakdown,
            'paymentBreakdown' => $paymentBreakdown,
            'deliveryBreakdown' => $deliveryBreakdown,
        ]);
    }

    /**
     * Master 1-Click Razorpay API Integration for the entire website.
     */
    public function saveRazorpayIntegration(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'razorpay_key_id' => ['required', 'string', 'max:255'],
            'razorpay_key_secret' => ['nullable', 'string', 'max:255'],
            'razorpay_webhook_secret' => ['nullable', 'string', 'max:255'],
            'razorpay_merchant_id' => ['nullable', 'string', 'max:120'],
            'razorpay_environment' => ['required', 'in:test,live'],
            'extra_discount_percent' => ['nullable', 'numeric', 'min:0', 'max:50'],
        ]);

        $keyId = trim($validated['razorpay_key_id']);
        $keySecret = trim((string) ($validated['razorpay_key_secret'] ?? ''));
        $webhookSecret = trim((string) ($validated['razorpay_webhook_secret'] ?? ''));
        $merchantId = trim((string) ($validated['razorpay_merchant_id'] ?? ''));
        $env = $validated['razorpay_environment'];
        $prepaidDiscount = (float) ($validated['extra_discount_percent'] ?? 5);

        $settingsToUpsert = [
            ['key' => 'razorpay_key_id', 'value' => $keyId, 'group' => 'payment_api', 'label' => 'Razorpay API Key ID', 'type' => 'text'],
            ['key' => 'razorpay_key_secret', 'value' => $keySecret, 'group' => 'payment_api', 'label' => 'Razorpay API Key Secret', 'type' => 'text'],
            ['key' => 'razorpay_webhook_secret', 'value' => $webhookSecret, 'group' => 'payment_api', 'label' => 'Razorpay Webhook Secret', 'type' => 'text'],
            ['key' => 'razorpay_merchant_id', 'value' => $merchantId, 'group' => 'payment_api', 'label' => 'Razorpay Merchant ID', 'type' => 'text'],
            ['key' => 'razorpay_environment', 'value' => $env, 'group' => 'payment_api', 'label' => 'Razorpay Mode (test/live)', 'type' => 'text'],
            ['key' => 'razorpay_connected', 'value' => '1', 'group' => 'payment_api', 'label' => 'Razorpay API Connected', 'type' => 'boolean'],
        ];

        foreach ($settingsToUpsert as $st) {
            SiteSetting::query()->updateOrCreate(['key' => $st['key']], $st);
        }

        // Sync Razorpay API credentials across all Razorpay-powered payment methods (UPI, Cards, Netbanking, EMI)
        PaymentMethod::query()
            ->whereIn('code', ['upi', 'razorpay_card', 'netbanking', 'emi'])
            ->update([
                'api_key' => $keyId,
                'api_secret' => $keySecret ?: null,
                'webhook_secret' => $webhookSecret ?: null,
                'merchant_id' => $merchantId ?: null,
                'environment' => $env,
                'api_endpoint' => 'https://api.razorpay.com/v1',
                'is_api_connected' => true,
                'is_active' => true,
                'extra_discount_percent' => $prepaidDiscount,
            ]);

        return redirect()->route('admin.dashboard', ['tab' => 'payments'])
            ->with('status', 'Razorpay API ('.$keyId.' · '.strtoupper($env).' mode) is now live and connected across your entire website checkout!');
    }

    /**
     * Master 1-Click Delivery Partner Courier API Integration (BlueDart, Delhivery, Shiprocket, DHL).
     */
    public function saveDeliveryApiIntegration(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'delivery_id' => ['nullable', 'integer'],
            'courier_partner' => ['required', 'string', 'max:150'],
            'name' => ['nullable', 'string', 'max:150'],
            'api_key' => ['required', 'string', 'max:500'],
            'api_secret' => ['nullable', 'string', 'max:500'],
            'webhook_secret' => ['nullable', 'string', 'max:255'],
            'pickup_pincode' => ['nullable', 'string', 'max:20'],
            'warehouse_code' => ['nullable', 'string', 'max:80'],
            'api_endpoint' => ['nullable', 'string', 'max:255'],
            'environment' => ['nullable', 'in:test,live'],
            'estimated_days' => ['nullable', 'string', 'max:200'],
            'charge' => ['nullable', 'numeric', 'min:0'],
        ]);

        $partner = trim($validated['courier_partner']);
        $methodName = ! empty($validated['name']) ? trim($validated['name']) : ($partner.' Express API Delivery');
        $code = Str::slug($methodName, '_');

        $payload = [
            'name' => $methodName,
            'courier_partner' => $partner,
            'estimated_days' => ($validated['estimated_days'] ?? null) ?: 'Dispatches within 24 Hours · 2–4 Working Days (API Auto-AWB)',
            'charge' => (float) ($validated['charge'] ?? 0),
            'free_above' => 0,
            'is_rts_eligible' => true,
            'is_cod_supported' => true,
            'zones_covered' => 'All India 29,500+ Pincodes (Live Courier API Connected)',
            'environment' => $validated['environment'] ?? 'live',
            'api_key' => trim($validated['api_key']),
            'api_secret' => ($validated['api_secret'] ?? null) ?: null,
            'webhook_secret' => ($validated['webhook_secret'] ?? null) ?: null,
            'pickup_pincode' => ($validated['pickup_pincode'] ?? null) ?: '302022',
            'warehouse_code' => ($validated['warehouse_code'] ?? null) ?: 'AACHHO-JPR-01',
            'api_endpoint' => ($validated['api_endpoint'] ?? null) ?: 'https://apiv2.shiprocket.in/v1/external',
            'auto_create_shipment' => $request->boolean('auto_create_shipment', true),
            'is_api_connected' => true,
            'is_active' => true,
        ];

        if (! empty($validated['delivery_id'])) {
            $dm = DeliveryMethod::query()->findOrFail($validated['delivery_id']);
            $dm->update($payload);
        } else {
            $dm = DeliveryMethod::query()->updateOrCreate(['code' => $code], array_merge($payload, ['sort_order' => 1]));
        }

        return redirect()->route('admin.dashboard', ['tab' => 'payments'])
            ->with('status', 'Delivery Partner API for "'.$dm->courier_partner.'" connected! Orders will now auto-sync AWB & shipments.');
    }

    public function updateOrder(Request $request, Order $order): RedirectResponse
    {
        $validated = $request->validate([
            'order_status' => ['required', 'string', 'max:50'],
            'payment_status' => ['required', 'string', 'max:50'],
            'courier_name' => ['nullable', 'string', 'max:120'],
            'awb_number' => ['nullable', 'string', 'max:80'],
            'estimated_delivery_date' => ['nullable', 'date'],
        ]);

        $courier = ($validated['courier_name'] ?? null) ?: ($order->courier_name ?: 'BlueDart Priority Air');
        $awb = ($validated['awb_number'] ?? null) ?: ($order->awb_number ?: 'BD782941000IN');
        $status = $validated['order_status'];

        $tracking = [
            ['status' => 'Order Confirmed', 'location' => 'Aachho Jaipur HQ (Sitapura RIICO)', 'time' => $order->created_at?->format('d M Y, h:i A') ?? now()->format('d M Y, h:i A'), 'done' => true],
            ['status' => 'Quality Check & Artisanal Packaging', 'location' => 'Jaipur Fulfillment Center', 'time' => now()->format('d M Y, h:i A'), 'done' => in_array($status, ['processing', 'ready_to_ship', 'dispatched', 'out_for_delivery', 'delivered'], true)],
            ['status' => 'Dispatched via '.$courier, 'location' => 'Jaipur Air Hub (AWB: '.$awb.')', 'time' => now()->format('d M Y, h:i A'), 'done' => in_array($status, ['dispatched', 'out_for_delivery', 'delivered'], true)],
            ['status' => 'Out for Delivery', 'location' => $order->city.' Destination Hub', 'time' => now()->format('d M Y, h:i A'), 'done' => in_array($status, ['out_for_delivery', 'delivered'], true)],
            ['status' => 'Delivered', 'location' => $order->city.' ('.$order->pincode.')', 'time' => now()->format('d M Y, h:i A'), 'done' => $status === 'delivered'],
        ];

        $order->update([
            'order_status' => $status,
            'payment_status' => $validated['payment_status'],
            'courier_name' => $courier,
            'awb_number' => $awb,
            'estimated_delivery_date' => $validated['estimated_delivery_date'] ?? $order->estimated_delivery_date,
            'dispatched_at' => in_array($status, ['dispatched', 'out_for_delivery', 'delivered'], true) ? ($order->dispatched_at ?? now()) : $order->dispatched_at,
            'delivered_at' => $status === 'delivered' ? ($order->delivered_at ?? now()) : null,
            'tracking_history' => $tracking,
        ]);

        return redirect()->route('admin.dashboard', ['tab' => 'orders'])
            ->with('status', 'Order '.$order->order_number.' updated successfully.');
    }

    public function deleteOrder(Order $order): RedirectResponse
    {
        $orderNumber = $order->order_number;
        $order->items()->delete();
        $order->delete();

        return redirect()->route('admin.dashboard', ['tab' => 'orders'])
            ->with('status', 'Order '.$orderNumber.' has been deleted.');
    }

    public function saveProduct(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'product_id' => ['nullable', 'integer'],
            'title' => ['required', 'string', 'max:255'],
            'slug' => ['nullable', 'string', 'max:255'],
            'sku' => ['nullable', 'string', 'max:80'],
            'vendor' => ['nullable', 'string', 'max:100'],
            'category_id' => ['nullable', 'exists:categories,id'],
            'price' => ['required', 'numeric', 'min:0'],
            'compare_at_price' => ['nullable', 'numeric', 'min:0'],
            'discount_percent' => ['nullable', 'integer', 'min:0', 'max:95'],
            'badge' => ['nullable', 'string', 'max:50'],
            'primary_image' => ['nullable', 'string'],
            'primary_image_file' => ['nullable', 'image', 'max:5120'],
            'hover_image' => ['nullable', 'string'],
            'gallery_images_text' => ['nullable', 'string'],
            'sizes_text' => ['nullable', 'string'],
            'rts_sizes_text' => ['nullable', 'string'],
            'color' => ['nullable', 'string', 'max:80'],
            'fabric' => ['nullable', 'string', 'max:100'],
            'technique' => ['nullable', 'string', 'max:100'],
            'occasion' => ['nullable', 'string', 'max:100'],
            'neckline' => ['nullable', 'string', 'max:100'],
            'sleeve' => ['nullable', 'string', 'max:100'],
            'pattern' => ['nullable', 'string', 'max:100'],
            'description' => ['nullable', 'string'],
            'stock_quantity' => ['nullable', 'integer', 'min:0'],
            'redirect_tab' => ['nullable', 'string', 'max:40'],
        ]);

        $primaryImage = trim((string) ($validated['primary_image'] ?? ''));
        if ($request->hasFile('primary_image_file')) {
            $file = $request->file('primary_image_file');
            $uploadDir = public_path('uploads/products');
            if (! is_dir($uploadDir)) {
                mkdir($uploadDir, 0755, true);
            }
            $filename = 'prod_'.time().'_'.random_int(100, 999).'.'.($file->getClientOriginalExtension() ?: 'jpg');
            $file->move($uploadDir, $filename);
            $primaryImage = '/uploads/products/'.$filename;
        }
        if ($primaryImage === '') {
            $primaryImage = 'https://www.aachho.com/cdn/shop/files/IMG_2195.jpg?v=1768794733&width=1080';
        }

        $vendor = ! empty($validated['vendor']) ? $validated['vendor'] : 'Aachho';
        $stockQuantity = isset($validated['stock_quantity']) ? (int) $validated['stock_quantity'] : 50;

        $slug = ! empty($validated['slug']) ? Str::slug($validated['slug']) : Str::slug($validated['title']);
        if (empty($validated['product_id']) && Product::query()->where('slug', $slug)->exists()) {
            $slug .= '-'.random_int(100, 999);
        }

        $price = (float) $validated['price'];
        $compareAt = ! empty($validated['compare_at_price']) ? (float) $validated['compare_at_price'] : round($price * 2.5, 2);
        $discount = isset($validated['discount_percent']) && $validated['discount_percent'] !== null
            ? (int) $validated['discount_percent']
            : ($compareAt > $price ? (int) round((($compareAt - $price) / $compareAt) * 100) : 0);

        $sizes = ! empty($validated['sizes_text'])
            ? array_values(array_filter(array_map('trim', explode(',', $validated['sizes_text']))))
            : ['XS', 'S', 'M', 'L', 'XL', '2XL', '3XL', '4XL', '5XL'];

        $rtsSizes = ! empty($validated['rts_sizes_text'])
            ? array_values(array_filter(array_map('trim', explode(',', $validated['rts_sizes_text']))))
            : $sizes;

        $gallery = ! empty($validated['gallery_images_text'])
            ? array_values(array_filter(array_map('trim', preg_split('/[\r\n,]+/', $validated['gallery_images_text']))))
            : [$primaryImage];

        $specs = [
            'Fabric' => $validated['fabric'] ?? 'Chanderi',
            'Neckline' => $validated['neckline'] ?? 'Round Neckline',
            'Sleeve' => $validated['sleeve'] ?? 'Three Quarter Sleeve',
            'Pattern' => $validated['pattern'] ?? 'Suit Set',
            'Color' => $validated['color'] ?? 'Pink',
            'Occasion' => $validated['occasion'] ?? 'Festive & Wedding',
            'Technique' => $validated['technique'] ?? 'Embroidered',
            'Discount' => $discount.'% Off',
            'Wash Care' => 'Dry Clean Only',
        ];

        $payload = [
            'category_id' => $validated['category_id'] ?? null,
            'title' => $validated['title'],
            'slug' => $slug,
            'sku' => ! empty($validated['sku']) ? $validated['sku'] : 'AAC-'.random_int(1000, 9999),
            'vendor' => $vendor,
            'price' => $price,
            'compare_at_price' => $compareAt,
            'discount_percent' => $discount,
            'badge' => ($validated['badge'] ?? null) ?: null,
            'is_ready_to_ship' => $request->boolean('is_ready_to_ship', true),
            'is_new_arrival' => $request->boolean('is_new_arrival', true),
            'is_bestseller' => $request->boolean('is_bestseller'),
            'is_on_sale' => $request->boolean('is_on_sale', true),
            'is_active' => $request->boolean('is_active', true),
            'primary_image' => $primaryImage,
            'hover_image' => ($validated['hover_image'] ?? null) ?: ($gallery[1] ?? $primaryImage),
            'gallery_images' => $gallery,
            'sizes' => $sizes,
            'rts_sizes' => $rtsSizes,
            'color' => ($validated['color'] ?? null) ?: 'Maroon',
            'fabric' => ($validated['fabric'] ?? null) ?: 'Chanderi',
            'technique' => ($validated['technique'] ?? null) ?: 'Embroidered',
            'occasion' => ($validated['occasion'] ?? null) ?: 'Festive',
            'neckline' => ($validated['neckline'] ?? null) ?: 'Round Neckline',
            'sleeve' => ($validated['sleeve'] ?? null) ?: 'Three Quarter Sleeve',
            'pattern' => ($validated['pattern'] ?? null) ?: 'Suit Set',
            'specifications' => $specs,
            'description' => ($validated['description'] ?? null) ?: '<p>Handcrafted in Jaipur by '.e($vendor).'.</p>',
            'stock_quantity' => $stockQuantity,
        ];

        if (! empty($validated['product_id'])) {
            $product = Product::query()->findOrFail($validated['product_id']);
            $product->update($payload);
            $msg = 'Product "'.$product->title.'" updated successfully.';
        } else {
            $product = Product::query()->create($payload);
            $msg = 'New product "'.$product->title.'" added to catalog.';
        }

        if ($product->category_id) {
            $cat = Category::query()->find($product->category_id);
            if ($cat && (empty($cat->image_url) || str_contains($cat->image_url, 'Diwali_Banner_12A.jpg'))) {
                $cat->update(['image_url' => $primaryImage]);
            }
        }

        $tab = $validated['redirect_tab'] ?? 'products';

        return redirect()->route('admin.dashboard', ['tab' => $tab])->with('status', $msg);
    }

    public function deleteProduct(Product $product): RedirectResponse
    {
        $title = $product->title;
        $product->delete();

        return redirect()->route('admin.dashboard', ['tab' => 'products'])
            ->with('status', 'Product "'.$title.'" removed.');
    }

    public function saveCategory(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'category_id' => ['nullable', 'integer'],
            'name' => ['required', 'string', 'max:150'],
            'slug' => ['nullable', 'string', 'max:150'],
            'parent_id' => ['nullable', 'integer'],
            'menu_group' => ['nullable', 'string', 'max:100'],
            'image_url' => ['nullable', 'string'],
            'image_file' => ['nullable', 'image', 'max:5120'],
            'banner_url' => ['nullable', 'string'],
            'description' => ['nullable', 'string'],
            'badge_text' => ['nullable', 'string', 'max:40'],
            'sort_order' => ['nullable', 'integer'],
        ]);

        $categoryId = ! empty($validated['category_id']) ? (int) $validated['category_id'] : null;
        $existingCategory = $categoryId ? Category::query()->find($categoryId) : null;

        $slug = ! empty($validated['slug']) ? Str::slug($validated['slug']) : Str::slug($validated['name']);
        if ($slug === '') {
            $slug = 'category-'.random_int(100, 999);
        }
        if (Category::query()->where('slug', $slug)->when($categoryId, fn ($q) => $q->where('id', '!=', $categoryId))->exists()) {
            $slug .= '-'.random_int(10, 99);
        }

        $imageUrl = trim((string) ($validated['image_url'] ?? ''));
        if ($request->hasFile('image_file')) {
            $file = $request->file('image_file');
            $uploadDir = public_path('uploads/categories');
            if (! is_dir($uploadDir)) {
                mkdir($uploadDir, 0755, true);
            }
            $filename = 'cat_'.time().'_'.random_int(100, 999).'.'.($file->getClientOriginalExtension() ?: 'jpg');
            $file->move($uploadDir, $filename);
            $imageUrl = '/uploads/categories/'.$filename;
        }
        if ($imageUrl === '') {
            $imageUrl = $existingCategory?->image_url ?: 'https://www.aachho.com/cdn/shop/files/1_beadaa65-c2a1-4f83-b7c4-45ceb0ba1c9f.jpg?v=1791445148&width=1080';
        }

        $payload = [
            'name' => trim($validated['name']),
            'slug' => $slug,
            'parent_id' => ($validated['parent_id'] ?? null) ?: null,
            'menu_group' => ($validated['menu_group'] ?? null) ?: null,
            'image_url' => $imageUrl,
            'banner_url' => ($validated['banner_url'] ?? null) ?: ($existingCategory?->banner_url ?: 'https://www.aachho.com/cdn/shop/files/Banner-2B_c8022b2a-9c1e-49e0-a33a-21594c873fb6.jpg?v=1767323315'),
            'description' => ($validated['description'] ?? null) ?: ($existingCategory?->description ?: 'Explore all products in '.$validated['name'].'.'),
            'badge_text' => ($validated['badge_text'] ?? null) ?: null,
            'show_in_top_nav' => $request->has('show_in_top_nav') ? $request->boolean('show_in_top_nav') : true,
            'show_in_slide_menu' => $request->has('show_in_slide_menu') ? $request->boolean('show_in_slide_menu') : true,
            'sort_order' => (int) ($validated['sort_order'] ?? ($existingCategory?->sort_order ?? 1)),
            'is_active' => $request->has('is_active') ? $request->boolean('is_active') : true,
        ];

        if ($existingCategory) {
            $existingCategory->update($payload);
            $category = $existingCategory;
            $msg = 'Category "'.$category->name.'" updated successfully.';
        } else {
            $category = Category::query()->create($payload);
            $msg = 'New category "'.$category->name.'" created successfully.';
        }

        return redirect()->route('admin.dashboard', ['tab' => 'categories'])->with('status', $msg);
    }

    public function deleteCategory(Category $category): RedirectResponse
    {
        $name = $category->name;
        Category::query()->where('parent_id', $category->id)->update(['parent_id' => null]);
        Product::query()->where('category_id', $category->id)->update(['category_id' => null]);
        $category->delete();

        return redirect()->route('admin.dashboard', ['tab' => 'categories'])
            ->with('status', 'Category "'.$name.'" deleted successfully.');
    }

    public function saveSection(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'section_id' => ['nullable', 'integer'],
            'title' => ['required', 'string', 'max:200'],
            'section_type' => ['required', 'string', 'max:60'],
            'header_image_url' => ['nullable', 'string'],
            'banner_image_url' => ['nullable', 'string'],
            'banner_image_file' => ['nullable', 'image', 'max:5120'],
            'target_link' => ['nullable', 'string', 'max:255'],
            'collection_slug' => ['nullable', 'string', 'max:120'],
            'bg_color' => ['nullable', 'string', 'max:30'],
            'grid_columns' => ['nullable', 'integer', 'min:1', 'max:6'],
            'items_json_text' => ['nullable', 'string'],
            'slide_badge' => ['nullable', 'string', 'max:100'],
            'slide_subtitle' => ['nullable', 'string', 'max:255'],
            'slide_cta' => ['nullable', 'string', 'max:80'],
            'sort_order' => ['nullable', 'integer'],
        ]);

        $bannerImageUrl = trim((string) ($validated['banner_image_url'] ?? ''));
        if ($request->hasFile('banner_image_file')) {
            $file = $request->file('banner_image_file');
            $uploadDir = public_path('uploads/banners');
            if (! is_dir($uploadDir)) {
                mkdir($uploadDir, 0755, true);
            }
            $filename = 'banner_'.time().'_'.random_int(100, 999).'.'.($file->getClientOriginalExtension() ?: 'jpg');
            $file->move($uploadDir, $filename);
            $bannerImageUrl = '/uploads/banners/'.$filename;
        }

        $itemsJson = null;
        if (! empty($validated['items_json_text'])) {
            $decoded = json_decode($validated['items_json_text'], true);
            if (is_array($decoded)) {
                $itemsJson = $decoded;
            }
        }

        if ($validated['section_type'] === 'hero_slide') {
            $itemsJson = array_merge(is_array($itemsJson) ? $itemsJson : [], [
                'badge' => ($validated['slide_badge'] ?? null) ?: ($itemsJson['badge'] ?? null),
                'subtitle' => ($validated['slide_subtitle'] ?? null) ?: ($itemsJson['subtitle'] ?? null),
                'cta_text' => ($validated['slide_cta'] ?? null) ?: ($itemsJson['cta_text'] ?? 'Explore Collection →'),
            ]);
            if ($bannerImageUrl === '') {
                $bannerImageUrl = 'https://www.aachho.com/cdn/shop/files/Diwali_Banner_2.jpg?v=1792836778';
            }
        }

        $payload = [
            'title' => $validated['title'],
            'section_type' => $validated['section_type'],
            'header_image_url' => ($validated['header_image_url'] ?? null) ?: null,
            'banner_image_url' => $bannerImageUrl !== '' ? $bannerImageUrl : null,
            'target_link' => ($validated['target_link'] ?? null) ?: '/collections/new-arrivals',
            'collection_slug' => ($validated['collection_slug'] ?? null) ?: null,
            'bg_color' => ($validated['bg_color'] ?? null) ?: '#ffffff',
            'grid_columns' => (int) ($validated['grid_columns'] ?? 1),
            'items_json' => $itemsJson,
            'sort_order' => (int) ($validated['sort_order'] ?? 1),
            'is_active' => $request->boolean('is_active', true),
        ];

        if (! empty($validated['section_id'])) {
            $section = HomepageSection::query()->findOrFail($validated['section_id']);
            $section->update($payload);
            $msg = 'Homepage section "'.$section->title.'" updated.';
        } else {
            $payload['section_key'] = $validated['section_type'].'_'.Str::random(6);
            $section = HomepageSection::query()->create($payload);
            $msg = 'Homepage section "'.$section->title.'" added.';
        }

        return redirect()->route('admin.dashboard', ['tab' => 'sections'])->with('status', $msg);
    }

    public function deleteSection(HomepageSection $section): RedirectResponse
    {
        $title = $section->title;
        $section->delete();

        return redirect()->route('admin.dashboard', ['tab' => 'sections'])
            ->with('status', 'Section "'.$title.'" deleted.');
    }

    public function saveDeliveryMethod(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'delivery_id' => ['nullable', 'integer'],
            'name' => ['required', 'string', 'max:150'],
            'code' => ['nullable', 'string', 'max:80'],
            'courier_partner' => ['required', 'string', 'max:150'],
            'estimated_days' => ['required', 'string', 'max:200'],
            'charge' => ['required', 'numeric', 'min:0'],
            'free_above' => ['nullable', 'numeric', 'min:0'],
            'zones_covered' => ['nullable', 'string', 'max:255'],
            'sort_order' => ['nullable', 'integer'],
            'environment' => ['nullable', 'string', 'max:20'],
            'api_key' => ['nullable', 'string', 'max:500'],
            'api_secret' => ['nullable', 'string', 'max:500'],
            'webhook_secret' => ['nullable', 'string', 'max:255'],
            'pickup_pincode' => ['nullable', 'string', 'max:20'],
            'warehouse_code' => ['nullable', 'string', 'max:80'],
            'api_endpoint' => ['nullable', 'string', 'max:255'],
        ]);

        $apiKey = trim((string) ($validated['api_key'] ?? ''));

        $payload = [
            'name' => $validated['name'],
            'code' => ! empty($validated['code']) ? Str::slug($validated['code'], '_') : Str::slug($validated['name'], '_'),
            'courier_partner' => $validated['courier_partner'],
            'estimated_days' => $validated['estimated_days'],
            'charge' => (float) $validated['charge'],
            'free_above' => (float) ($validated['free_above'] ?? 0),
            'is_rts_eligible' => $request->boolean('is_rts_eligible'),
            'is_cod_supported' => $request->boolean('is_cod_supported'),
            'zones_covered' => ($validated['zones_covered'] ?? null) ?: 'All India (29,000+ Pincodes)',
            'sort_order' => (int) ($validated['sort_order'] ?? 1),
            'is_active' => $request->boolean('is_active', true),
            'environment' => ($validated['environment'] ?? null) ?: 'live',
            'api_key' => $apiKey ?: null,
            'api_secret' => ($validated['api_secret'] ?? null) ?: null,
            'webhook_secret' => ($validated['webhook_secret'] ?? null) ?: null,
            'pickup_pincode' => ($validated['pickup_pincode'] ?? null) ?: '302022',
            'warehouse_code' => ($validated['warehouse_code'] ?? null) ?: 'AACHHO-JPR-01',
            'api_endpoint' => ($validated['api_endpoint'] ?? null) ?: 'https://apiv2.shiprocket.in/v1/external',
            'auto_create_shipment' => $request->boolean('auto_create_shipment', true),
            'is_api_connected' => $apiKey !== '',
        ];

        if (! empty($validated['delivery_id'])) {
            $dm = DeliveryMethod::query()->findOrFail($validated['delivery_id']);
            $dm->update($payload);
            $msg = 'Delivery method & Courier API "'.$dm->name.'" updated.';
        } else {
            $dm = DeliveryMethod::query()->create($payload);
            $msg = 'Delivery method & Courier API "'.$dm->name.'" added.';
        }

        return redirect()->route('admin.dashboard', ['tab' => 'delivery'])->with('status', $msg);
    }

    public function deleteDeliveryMethod(DeliveryMethod $deliveryMethod): RedirectResponse
    {
        $name = $deliveryMethod->name;
        $deliveryMethod->delete();

        return redirect()->route('admin.dashboard', ['tab' => 'delivery'])
            ->with('status', 'Delivery method "'.$name.'" deleted.');
    }

    public function savePaymentMethod(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'payment_id' => ['nullable', 'integer'],
            'name' => ['required', 'string', 'max:150'],
            'code' => ['nullable', 'string', 'max:80'],
            'provider' => ['required', 'string', 'max:120'],
            'description' => ['nullable', 'string', 'max:500'],
            'badge_text' => ['nullable', 'string', 'max:80'],
            'extra_discount_percent' => ['nullable', 'numeric', 'min:0', 'max:50'],
            'fee_amount' => ['nullable', 'numeric', 'min:0'],
            'max_order_amount' => ['nullable', 'numeric', 'min:0'],
            'sort_order' => ['nullable', 'integer'],
            'environment' => ['nullable', 'string', 'max:20'],
            'api_key' => ['nullable', 'string', 'max:500'],
            'api_secret' => ['nullable', 'string', 'max:500'],
            'webhook_secret' => ['nullable', 'string', 'max:255'],
            'merchant_id' => ['nullable', 'string', 'max:120'],
            'api_endpoint' => ['nullable', 'string', 'max:255'],
        ]);

        $apiKey = trim((string) ($validated['api_key'] ?? ''));

        $payload = [
            'name' => $validated['name'],
            'code' => ! empty($validated['code']) ? Str::slug($validated['code'], '_') : Str::slug($validated['name'], '_'),
            'provider' => $validated['provider'],
            'description' => ($validated['description'] ?? null) ?: null,
            'badge_text' => ($validated['badge_text'] ?? null) ?: null,
            'extra_discount_percent' => (float) ($validated['extra_discount_percent'] ?? 0),
            'fee_amount' => (float) ($validated['fee_amount'] ?? 0),
            'max_order_amount' => ! empty($validated['max_order_amount']) ? (float) $validated['max_order_amount'] : 500000,
            'sort_order' => (int) ($validated['sort_order'] ?? 1),
            'is_active' => $request->boolean('is_active', true),
            'environment' => ($validated['environment'] ?? null) ?: 'test',
            'api_key' => $apiKey ?: null,
            'api_secret' => ($validated['api_secret'] ?? null) ?: null,
            'webhook_secret' => ($validated['webhook_secret'] ?? null) ?: null,
            'merchant_id' => ($validated['merchant_id'] ?? null) ?: null,
            'api_endpoint' => ($validated['api_endpoint'] ?? null) ?: 'https://api.razorpay.com/v1',
            'is_api_connected' => $apiKey !== '',
        ];

        if (! empty($validated['payment_id'])) {
            $pm = PaymentMethod::query()->findOrFail($validated['payment_id']);
            $pm->update($payload);
            $msg = 'Payment method & API "'.$pm->name.'" updated.';
        } else {
            $pm = PaymentMethod::query()->updateOrCreate(['code' => $payload['code']], $payload);
            $msg = 'Payment method & API "'.$pm->name.'" created and activated on checkout.';
        }

        // If the user configured a Razorpay API key on this gateway, also store it in global site_settings so checkout JS picks it up automatically
        if ($apiKey !== '' && (str_starts_with($apiKey, 'rzp_') || stripos($payload['provider'], 'razorpay') !== false)) {
            SiteSetting::query()->updateOrCreate(
                ['key' => 'razorpay_key_id'],
                ['value' => $apiKey, 'group' => 'payment_api', 'label' => 'Razorpay API Key ID', 'type' => 'text']
            );
            SiteSetting::query()->updateOrCreate(
                ['key' => 'razorpay_connected'],
                ['value' => '1', 'group' => 'payment_api', 'label' => 'Razorpay API Connected', 'type' => 'boolean']
            );
        }

        return redirect()->route('admin.dashboard', ['tab' => 'payments'])->with('status', $msg);
    }

    public function deletePaymentMethod(PaymentMethod $paymentMethod): RedirectResponse
    {
        $name = $paymentMethod->name;
        $paymentMethod->delete();

        return redirect()->route('admin.dashboard', ['tab' => 'payments'])
            ->with('status', 'Payment method "'.$name.'" deleted.');
    }

    public function saveCoupon(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'coupon_id' => ['nullable', 'integer'],
            'code' => ['required', 'string', 'max:40'],
            'title' => ['required', 'string', 'max:150'],
            'description' => ['nullable', 'string', 'max:400'],
            'discount_type' => ['required', 'in:percentage,fixed'],
            'discount_value' => ['required', 'numeric', 'min:0'],
            'min_order_amount' => ['nullable', 'numeric', 'min:0'],
            'max_discount_amount' => ['nullable', 'numeric', 'min:0'],
        ]);

        $payload = [
            'code' => strtoupper(trim($validated['code'])),
            'title' => $validated['title'],
            'description' => ($validated['description'] ?? null) ?: null,
            'discount_type' => $validated['discount_type'],
            'discount_value' => (float) $validated['discount_value'],
            'min_order_amount' => (float) ($validated['min_order_amount'] ?? 0),
            'max_discount_amount' => ! empty($validated['max_discount_amount']) ? (float) $validated['max_discount_amount'] : null,
            'is_prepaid_only' => $request->boolean('is_prepaid_only'),
            'is_active' => $request->boolean('is_active', true),
        ];

        if (! empty($validated['coupon_id'])) {
            $coupon = Coupon::query()->findOrFail($validated['coupon_id']);
            $coupon->update($payload);
            $msg = 'Coupon "'.$coupon->code.'" updated.';
        } else {
            $coupon = Coupon::query()->updateOrCreate(['code' => $payload['code']], $payload);
            $msg = 'Coupon "'.$coupon->code.'" saved.';
        }

        return redirect()->route('admin.dashboard', ['tab' => 'payments'])->with('status', $msg);
    }

    public function deleteCoupon(Coupon $coupon): RedirectResponse
    {
        $code = $coupon->code;
        $coupon->delete();

        return redirect()->route('admin.dashboard', ['tab' => 'payments'])
            ->with('status', 'Coupon "'.$code.'" deleted.');
    }

    public function saveSettings(Request $request): RedirectResponse
    {
        $inputs = $request->except(['_token']);
        foreach ($inputs as $key => $value) {
            SiteSetting::query()->where('key', $key)->update(['value' => (string) $value]);
        }

        if (! $request->has('announcement_enabled')) {
            SiteSetting::query()->where('key', 'announcement_enabled')->update(['value' => '0']);
        }

        return redirect()->route('admin.dashboard', ['tab' => 'settings'])
            ->with('status', 'All Aachho site settings, branding, and policies saved.');
    }
}
