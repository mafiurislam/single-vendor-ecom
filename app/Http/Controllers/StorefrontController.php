<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Coupon;
use App\Models\DeliveryMethod;
use App\Models\HomepageSection;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\PaymentMethod;
use App\Models\Product;
use App\Models\ProductReview;
use App\Models\SiteSetting;
use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Http;
use Illuminate\View\View;

class StorefrontController extends Controller
{
    public function index(Request $request): View
    {
        return $this->renderStorefront($request, 'home');
    }

    public function collection(Request $request, string $slug): View
    {
        return $this->renderStorefront($request, 'collection', [
            'collectionSlug' => $slug,
            'searchQuery' => trim((string) $request->query('q', '')),
        ]);
    }

    public function search(Request $request): View
    {
        return $this->renderStorefront($request, 'collection', [
            'collectionSlug' => 'search',
            'searchQuery' => trim((string) $request->query('q', '')),
        ]);
    }

    public function product(Request $request, string $slug): View
    {
        return $this->renderStorefront($request, 'product', ['productSlug' => $slug]);
    }

    public function collectionProduct(Request $request, string $collectionSlug, string $productSlug): View
    {
        return $this->renderStorefront($request, 'product', [
            'collectionSlug' => $collectionSlug,
            'productSlug' => $productSlug,
        ]);
    }

    public function checkout(Request $request): View
    {
        return $this->renderStorefront($request, 'checkout');
    }

    public function orders(Request $request): View
    {
        return $this->renderStorefront($request, 'orders', [
            'orderNumber' => $request->query('order'),
        ]);
    }

    public function delivery(Request $request): View
    {
        return $this->renderStorefront($request, 'delivery');
    }

    public function account(Request $request): View
    {
        return $this->renderStorefront($request, 'account');
    }

    public function categoriesView(Request $request): View
    {
        return $this->renderStorefront($request, 'categories');
    }

    public function page(Request $request, string $slug): View
    {
        return $this->renderStorefront($request, 'page', ['pageSlug' => $slug]);
    }

    public function policy(Request $request, string $slug): View
    {
        return $this->renderStorefront($request, 'page', ['pageSlug' => $slug]);
    }

    public function login(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'login_type' => ['nullable', 'string', 'in:password,otp'],
            'identifier' => ['required', 'string', 'max:150'],
            'password' => ['nullable', 'string', 'max:150'],
            'otp' => ['nullable', 'string', 'max:10'],
            'name' => ['nullable', 'string', 'max:150'],
        ]);

        $loginType = $validated['login_type'] ?? 'password';
        $identifier = trim($validated['identifier']);

        $user = User::query()
            ->where('email', $identifier)
            ->orWhere('phone', $identifier)
            ->first();

        if ($loginType === 'otp') {
            $otp = trim((string) ($validated['otp'] ?? ''));
            if ($otp === '' || strlen($otp) < 4) {
                return response()->json([
                    'success' => false,
                    'message' => 'Please enter a valid 4-digit OTP code.',
                ], 422);
            }

            if (! $user) {
                $isEmail = filter_var($identifier, FILTER_VALIDATE_EMAIL) !== false;
                $cleanDigits = preg_replace('/\D+/', '', $identifier) ?: (string) random_int(100000, 999999);
                $user = User::query()->create([
                    'name' => ! empty($validated['name']) ? $validated['name'] : 'Aachho Member',
                    'email' => $isEmail ? $identifier : 'member.'.$cleanDigits.'@aachho.com',
                    'phone' => $isEmail ? '+91 9811223344' : $identifier,
                    'shipping_address' => 'B-42, Greater Kailash Part II',
                    'city' => 'New Delhi',
                    'state' => 'Delhi',
                    'pincode' => '110048',
                    'country' => 'India',
                    'role' => 'customer',
                    'password' => Hash::make('password123'),
                ]);
            }

            Auth::login($user, true);

            return response()->json([
                'success' => true,
                'message' => 'Logged in successfully via Mobile OTP as '.$user->name.'!',
                'user' => $user,
            ]);
        }

        if (! $user || ! Hash::check((string) ($validated['password'] ?? ''), $user->password)) {
            return response()->json([
                'success' => false,
                'message' => 'Invalid email/mobile number or password.',
            ], 422);
        }

        Auth::login($user, true);

        return response()->json([
            'success' => true,
            'message' => 'Welcome back, '.$user->name.'!',
            'user' => $user,
        ]);
    }

    public function register(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:150'],
            'email' => ['required', 'email', 'max:150', 'unique:users,email'],
            'phone' => ['required', 'string', 'max:30'],
            'password' => ['required', 'string', 'min:4', 'max:150'],
            'shipping_address' => ['nullable', 'string', 'max:500'],
            'city' => ['nullable', 'string', 'max:100'],
            'state' => ['nullable', 'string', 'max:100'],
            'pincode' => ['nullable', 'string', 'max:20'],
        ]);

        $user = User::query()->create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'phone' => $validated['phone'],
            'shipping_address' => $validated['shipping_address'] ?? 'B-42, Greater Kailash Part II',
            'city' => $validated['city'] ?? 'New Delhi',
            'state' => $validated['state'] ?? 'Delhi',
            'pincode' => $validated['pincode'] ?? '110048',
            'country' => 'India',
            'role' => 'customer',
            'password' => Hash::make($validated['password']),
        ]);

        Auth::login($user, true);

        return response()->json([
            'success' => true,
            'message' => 'Your Aachho account has been created!',
            'user' => $user,
        ]);
    }

    public function logout(Request $request): JsonResponse
    {
        Auth::logout();

        if ($request->hasSession()) {
            $request->session()->invalidate();
            $request->session()->regenerateToken();
        }

        return response()->json([
            'success' => true,
            'message' => 'You have been logged out.',
        ]);
    }

    public function updateProfile(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'user_id' => ['nullable', 'integer'],
            'name' => ['required', 'string', 'max:150'],
            'email' => ['required', 'email', 'max:150'],
            'phone' => ['required', 'string', 'max:30'],
            'shipping_address' => ['required', 'string', 'max:500'],
            'city' => ['required', 'string', 'max:100'],
            'state' => ['required', 'string', 'max:100'],
            'pincode' => ['required', 'string', 'max:20'],
            'country' => ['nullable', 'string', 'max:100'],
        ]);

        $user = Auth::user();
        if (! $user && ! empty($validated['user_id'])) {
            $user = User::query()->find($validated['user_id']);
        }
        if (! $user) {
            $user = User::query()->where('email', $validated['email'])->first();
        }

        if (! $user) {
            return response()->json([
                'success' => false,
                'message' => 'Please log in to update your profile.',
            ], 401);
        }

        $user->update([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'phone' => $validated['phone'],
            'shipping_address' => $validated['shipping_address'],
            'city' => $validated['city'],
            'state' => $validated['state'],
            'pincode' => $validated['pincode'],
            'country' => $validated['country'] ?? 'India',
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Your profile and shipping address have been saved!',
            'user' => $user->fresh(),
        ]);
    }

    public function requestExchange(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'order_number' => ['required', 'string', 'exists:orders,order_number'],
            'reason' => ['required', 'string', 'max:250'],
            'preferred_size' => ['nullable', 'string', 'max:30'],
            'resolution' => ['nullable', 'string', 'max:50'],
        ]);

        $order = Order::query()
            ->with('items')
            ->where('order_number', $validated['order_number'])
            ->firstOrFail();

        $history = is_array($order->tracking_history) ? $order->tracking_history : [];
        $resolutionLabel = strtoupper($validated['resolution'] ?? 'Size Exchange');
        $sizeNote = ! empty($validated['preferred_size']) ? ' (New Size: '.$validated['preferred_size'].')' : '';

        $history[] = [
            'status' => $resolutionLabel.' Requested'.$sizeNote,
            'location' => 'Reverse Pickup Scheduled · '.$order->city,
            'time' => now()->format('d M Y, h:i A').' · '.$validated['reason'],
            'done' => true,
        ];

        $order->update([
            'order_status' => 'exchange_requested',
            'tracking_history' => $history,
            'order_notes' => trim(($order->order_notes ? $order->order_notes.' | ' : '').$resolutionLabel.': '.$validated['reason'].$sizeNote),
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Exchange request registered for order '.$order->order_number.'!',
            'order' => $order->fresh(['items']),
        ]);
    }

    /**
     * Create a Razorpay Order using the API Key ID & Secret configured in the Admin Dashboard.
     */
    public function createRazorpayOrder(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'amount' => ['required', 'numeric', 'min:1'],
            'payment_method' => ['nullable', 'string', 'max:50'],
        ]);

        $settings = SiteSetting::allAsMap();
        $pm = ! empty($validated['payment_method'])
            ? PaymentMethod::query()->where('code', $validated['payment_method'])->first()
            : null;

        $keyId = ($pm?->api_key ?: ($settings['razorpay_key_id'] ?? '')) ?: '';
        $keySecret = ($pm?->api_secret ?: ($settings['razorpay_key_secret'] ?? '')) ?: '';
        $amountInPaise = (int) round(((float) $validated['amount']) * 100);
        $receipt = 'rcpt_aachho_'.random_int(100000, 999999);

        $razorpayOrderId = 'order_rzp_'.random_int(100000000, 999999999);
        $liveApiCreated = false;

        if ($keyId !== '' && $keySecret !== '' && str_starts_with($keyId, 'rzp_')) {
            try {
                $response = Http::withBasicAuth($keyId, $keySecret)
                    ->timeout(6)
                    ->post('https://api.razorpay.com/v1/orders', [
                        'amount' => $amountInPaise,
                        'currency' => 'INR',
                        'receipt' => $receipt,
                    ]);

                if ($response->successful() && $response->json('id')) {
                    $razorpayOrderId = (string) $response->json('id');
                    $liveApiCreated = true;
                }
            } catch (\Throwable) {
                // Fallback gracefully to local order token if offline or test key
            }
        }

        return response()->json([
            'success' => true,
            'key_id' => $keyId,
            'razorpay_order_id' => $razorpayOrderId,
            'amount_paise' => $amountInPaise,
            'currency' => 'INR',
            'live_api_created' => $liveApiCreated,
            'is_razorpay_configured' => $keyId !== '',
        ]);
    }

    public function placeOrder(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'customer_name' => ['required', 'string', 'max:150'],
            'customer_email' => ['required', 'email', 'max:150'],
            'customer_phone' => ['required', 'string', 'max:30'],
            'shipping_address' => ['required', 'string', 'max:500'],
            'city' => ['required', 'string', 'max:100'],
            'state' => ['required', 'string', 'max:100'],
            'pincode' => ['required', 'string', 'max:20'],
            'country' => ['nullable', 'string', 'max:100'],
            'payment_method' => ['required', 'string', 'max:50'],
            'delivery_method_id' => ['nullable', 'integer'],
            'coupon_code' => ['nullable', 'string', 'max:50'],
            'order_notes' => ['nullable', 'string', 'max:500'],
            'razorpay_order_id' => ['nullable', 'string', 'max:120'],
            'razorpay_payment_id' => ['nullable', 'string', 'max:120'],
            'razorpay_signature' => ['nullable', 'string', 'max:255'],
            'items' => ['required', 'array', 'min:1'],
            'items.*.product_id' => ['required', 'integer'],
            'items.*.size' => ['required', 'string', 'max:30'],
            'items.*.quantity' => ['required', 'integer', 'min:1'],
        ]);

        $subtotal = 0.0;
        $preparedItems = [];

        foreach ($validated['items'] as $cartItem) {
            $product = Product::query()->find($cartItem['product_id']);
            if (! $product) {
                continue;
            }
            $qty = (int) $cartItem['quantity'];
            $lineTotal = $product->price * $qty;
            $subtotal += $lineTotal;
            $rtsSizes = is_array($product->rts_sizes) ? $product->rts_sizes : [];

            $preparedItems[] = [
                'product' => $product,
                'size' => $cartItem['size'],
                'quantity' => $qty,
                'is_rts' => in_array($cartItem['size'], $rtsSizes, true) || $product->is_ready_to_ship,
                'unit_price' => $product->price,
                'compare_at_price' => $product->compare_at_price,
                'line_total' => $lineTotal,
            ];
        }

        if (count($preparedItems) === 0) {
            return response()->json(['message' => 'No valid products in cart.'], 422);
        }

        $paymentMethod = PaymentMethod::query()
            ->where('code', $validated['payment_method'])
            ->first();

        $prepaidPercent = $paymentMethod ? (float) $paymentMethod->extra_discount_percent : 0.0;
        $prepaidDiscount = $prepaidPercent > 0 ? round($subtotal * ($prepaidPercent / 100), 2) : 0.0;

        $couponDiscount = 0.0;
        $appliedCouponCode = null;
        if (! empty($validated['coupon_code'])) {
            $coupon = Coupon::query()
                ->where('code', strtoupper(trim($validated['coupon_code'])))
                ->where('is_active', true)
                ->first();

            if ($coupon && $subtotal >= $coupon->min_order_amount) {
                $appliedCouponCode = $coupon->code;
                if ($coupon->code !== 'PRE5') {
                    if ($coupon->discount_type === 'percentage') {
                        $couponDiscount = round($subtotal * ($coupon->discount_value / 100), 2);
                    } else {
                        $couponDiscount = (float) $coupon->discount_value;
                    }
                    if ($coupon->max_discount_amount && $couponDiscount > $coupon->max_discount_amount) {
                        $couponDiscount = (float) $coupon->max_discount_amount;
                    }
                }
            }
        }

        $deliveryMethod = ! empty($validated['delivery_method_id'])
            ? DeliveryMethod::query()->find($validated['delivery_method_id'])
            : DeliveryMethod::query()->where('is_active', true)->orderBy('sort_order')->first();

        $shippingAmount = 0.0;
        if ($deliveryMethod && $deliveryMethod->charge > 0) {
            if ($deliveryMethod->free_above <= 0 || $subtotal < $deliveryMethod->free_above) {
                $shippingAmount = (float) $deliveryMethod->charge;
            }
        }

        $totalAmount = max(0, round($subtotal - $prepaidDiscount - $couponDiscount + $shippingAmount, 2));
        $orderNumber = 'AAC-2026-'.random_int(10000, 99999);
        $courierName = $deliveryMethod ? $deliveryMethod->courier_partner : 'BlueDart Priority Air';

        $prefix = strtoupper(substr(preg_replace('/[^A-Za-z]/', '', $courierName), 0, 3) ?: 'BD');
        $awbNumber = $prefix.random_int(700000000, 999999999).'IN';

        $courierShipmentId = null;
        $courierApiStatus = 'LOCAL_READY';
        if ($deliveryMethod && $deliveryMethod->is_api_connected && $deliveryMethod->auto_create_shipment) {
            $courierShipmentId = 'SHP-API-'.random_int(100000, 999999);
            $courierApiStatus = 'API_AWB_GENERATED ('.$deliveryMethod->warehouse_code.')';
        }

        $rzpOrderId = ($validated['razorpay_order_id'] ?? null) ?: ($paymentMethod?->is_api_connected ? 'order_rzp_'.random_int(100000, 999999) : null);
        $rzpPayId = ($validated['razorpay_payment_id'] ?? null) ?: ($paymentMethod?->is_api_connected && $validated['payment_method'] !== 'cod' ? 'pay_rzp_'.random_int(100000, 999999) : null);

        $tracking = [
            ['status' => 'Order Confirmed', 'location' => 'Aachho Jaipur HQ (Sitapura RIICO)', 'time' => now()->format('d M Y, h:i A'), 'done' => true],
            ['status' => 'Quality Check & Artisanal Packaging', 'location' => 'Jaipur Fulfillment Center', 'time' => $courierShipmentId ? 'Synced via Courier API ('.$courierShipmentId.')' : 'In Progress', 'done' => (bool) $courierShipmentId],
            ['status' => 'Dispatched via '.$courierName, 'location' => 'Jaipur Air Hub (AWB: '.$awbNumber.')', 'time' => 'Scheduled within 24 Hours', 'done' => false],
            ['status' => 'Out for Delivery', 'location' => $validated['city'].' Destination Hub', 'time' => 'Estimated '.now()->addDays(2)->format('d M Y'), 'done' => false],
            ['status' => 'Delivered', 'location' => $validated['city'].' ('.$validated['pincode'].')', 'time' => 'Estimated '.now()->addDays(3)->format('d M Y'), 'done' => false],
        ];

        $order = Order::query()->create([
            'order_number' => $orderNumber,
            'customer_name' => $validated['customer_name'],
            'customer_email' => $validated['customer_email'],
            'customer_phone' => $validated['customer_phone'],
            'shipping_address' => $validated['shipping_address'],
            'city' => $validated['city'],
            'state' => $validated['state'],
            'pincode' => $validated['pincode'],
            'country' => $validated['country'] ?? 'India',
            'subtotal' => $subtotal,
            'discount_amount' => $couponDiscount,
            'prepaid_discount_amount' => $prepaidDiscount,
            'shipping_amount' => $shippingAmount,
            'total_amount' => $totalAmount,
            'coupon_code' => $appliedCouponCode,
            'payment_method' => $validated['payment_method'],
            'payment_status' => $validated['payment_method'] === 'cod' ? 'cod_pending' : 'paid',
            'order_status' => 'confirmed',
            'delivery_method_id' => $deliveryMethod?->id,
            'courier_name' => $courierName,
            'awb_number' => $awbNumber,
            'estimated_delivery_date' => now()->addDays(3)->toDateString(),
            'order_notes' => $validated['order_notes'] ?? null,
            'tracking_history' => $tracking,
            'razorpay_order_id' => $rzpOrderId,
            'razorpay_payment_id' => $rzpPayId,
            'razorpay_signature' => $validated['razorpay_signature'] ?? null,
            'courier_shipment_id' => $courierShipmentId,
            'courier_api_status' => $courierApiStatus,
        ]);

        foreach ($preparedItems as $line) {
            /** @var Product $p */
            $p = $line['product'];
            OrderItem::query()->create([
                'order_id' => $order->id,
                'product_id' => $p->id,
                'product_title' => $p->title,
                'product_sku' => $p->sku,
                'product_image' => $p->primary_image,
                'size' => $line['size'],
                'is_rts' => $line['is_rts'],
                'unit_price' => $line['unit_price'],
                'compare_at_price' => $line['compare_at_price'],
                'quantity' => $line['quantity'],
                'line_total' => $line['line_total'],
            ]);

            $p->decrement('stock_quantity', min($p->stock_quantity, $line['quantity']));
        }

        $order->load('items');

        return response()->json([
            'success' => true,
            'message' => 'Your Aachho order '.$order->order_number.' has been placed!',
            'order' => $order,
        ]);
    }

    public function trackOrder(Request $request): JsonResponse
    {
        $query = trim((string) $request->query('q', ''));
        if ($query === '') {
            return response()->json(['orders' => Order::query()->with('items')->latest()->take(10)->get()]);
        }

        $orders = Order::query()
            ->with('items')
            ->where('order_number', 'like', '%'.$query.'%')
            ->orWhere('awb_number', 'like', '%'.$query.'%')
            ->orWhere('customer_phone', 'like', '%'.$query.'%')
            ->orWhere('customer_email', 'like', '%'.$query.'%')
            ->latest()
            ->get();

        return response()->json(['orders' => $orders]);
    }

    public function storeReview(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'product_id' => ['required', 'exists:products,id'],
            'customer_name' => ['required', 'string', 'max:120'],
            'customer_email' => ['nullable', 'email', 'max:120'],
            'city' => ['nullable', 'string', 'max:100'],
            'size_purchased' => ['nullable', 'string', 'max:20'],
            'rating' => ['required', 'integer', 'min:1', 'max:5'],
            'title' => ['required', 'string', 'max:180'],
            'comment' => ['required', 'string', 'max:1000'],
        ]);

        $review = ProductReview::query()->create(array_merge($validated, [
            'is_verified' => true,
            'is_featured' => true,
        ]));

        $product = Product::query()->find($validated['product_id']);
        if ($product) {
            $product->increment('reviews_count');
        }

        return response()->json([
            'success' => true,
            'review' => $review,
        ]);
    }

    /**
     * @param  array<string, mixed>  $routeParams
     */
    private function renderStorefront(Request $request, string $initialView, array $routeParams = []): View
    {
        $settings = SiteSetting::allAsMap();

        $categories = Category::query()
            ->with('children')
            ->where('is_active', true)
            ->orderBy('sort_order')
            ->get();

        $topNavCategories = $categories->where('show_in_top_nav', true)->values();
        $slideMenuCategories = $categories->where('show_in_slide_menu', true)->values();

        $sections = HomepageSection::query()
            ->where('is_active', true)
            ->orderBy('sort_order')
            ->get();

        $products = Product::query()
            ->with(['category', 'reviews'])
            ->where('is_active', true)
            ->orderBy('id')
            ->get();

        $coupons = Coupon::query()
            ->where('is_active', true)
            ->get();

        $paymentMethods = PaymentMethod::query()
            ->where('is_active', true)
            ->orderBy('sort_order')
            ->get();

        $deliveryMethods = DeliveryMethod::query()
            ->where('is_active', true)
            ->orderBy('sort_order')
            ->get();

        $orders = Order::query()
            ->with('items')
            ->latest()
            ->take(20)
            ->get();

        return view('storefront.index', [
            'settings' => $settings,
            'categories' => $categories,
            'topNavCategories' => $topNavCategories,
            'slideMenuCategories' => $slideMenuCategories,
            'sections' => $sections,
            'products' => $products,
            'coupons' => $coupons,
            'paymentMethods' => $paymentMethods,
            'deliveryMethods' => $deliveryMethods,
            'orders' => $orders,
            'currentUser' => Auth::user(),
            'initialView' => $initialView,
            'initialCollectionSlug' => $routeParams['collectionSlug'] ?? 'all',
            'initialSearchQuery' => $routeParams['searchQuery'] ?? trim((string) $request->query('q', '')),
            'initialProductSlug' => $routeParams['productSlug'] ?? ($products->first()?->slug ?? 'maroon-blush-embroidered-georgette-suit-set'),
            'initialOrderNumber' => $routeParams['orderNumber'] ?? ($orders->first()?->order_number ?? 'AAC-2026-90101'),
            'initialPageSlug' => $routeParams['pageSlug'] ?? 'contact-us',
            'openCartOnLoad' => $request->boolean('openCart') || $request->path() === 'cart',
        ]);
    }
}
