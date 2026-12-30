<?php
namespace App\Http\Controllers;

use App\Exceptions\CheckoutException;
use App\Models\Blog;
use App\Models\Category;
use App\Models\Coupon;
use App\Models\Faq;
use App\Models\NewsletterSubscriber;
use App\Models\Testimonial;
use App\Models\ContactMessage;
use App\Models\HomeSlider;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Page;
use App\Models\Bundle;
use App\Models\Product;
use App\Models\Setting;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class StorefrontController extends Controller
{
    private function settings()
    {
        return Setting::merged();
    }

    public function home()
    {
        $settings = $this->settings();
        $sliders = HomeSlider::where('is_active', true)->orderBy('sort_order')->get();
        $featured = Product::withRating()->with('category')->where('is_active', true)->where('is_featured', true)->latest()->take(8)->get();
        $newArrivals = Product::withRating()->with('category')->where('is_active', true)->latest()->take(8)->get();
        $categories = Category::where('is_active', true)->orderBy('sort_order')->take(8)->get();
        $testimonials = Testimonial::where('is_active', true)->orderBy('sort_order')->take(6)->get();
        $posts = Blog::published()->orderBy('sort_order')->latest('id')->take(3)->get();
        $bundles = Bundle::live()->with('items.product')->where('is_featured', true)->orderBy('sort_order')->latest('id')->take(3)->get();
        $concerns = ($settings['show_concern'] ?? 'yes') === 'no' ? [] : $this->concernStrips((array) ($settings['concerns'] ?? []));
        return view('storefront.home', compact('settings', 'sliders', 'featured', 'newArrivals', 'categories', 'testimonials', 'posts', 'bundles', 'concerns'));
    }

    /** Adds the product count, up to 3 product photos and the shop link to each "Shop by concern" strip. */
    private function concernStrips(array $items): array
    {
        $out = [];
        foreach (array_slice($items, 0, 10) as $c) {
            $title = trim((string) ($c['title'] ?? ''));
            if ($title === '') continue;
            $kw = trim((string) ($c['keyword'] ?? '')) ?: $title;
            $like = '%'.addcslashes($kw, '%_\\').'%';
            $q = Product::where('is_active', true)->where(fn ($w) => $w->where('name', 'like', $like)->orWhere('short_description', 'like', $like)->orWhere('description', 'like', $like));
            $out[] = [
                'title' => $title,
                'desc' => (string) ($c['desc'] ?? ''),
                'image' => $c['image'] ?? null,
                'count' => (clone $q)->count(),
                'thumbs' => (clone $q)->latest('id')->take(3)->get(),
                'url' => filled($c['link'] ?? '') ? \App\Support\Media::link($c['link']) : route('shop', ['q' => $kw]),
            ];
        }
        return $out;
    }

    public function bundles(Request $request)
    {
        $settings = $this->settings();
        $query = Bundle::live()->with('items.product');

        if ($q = trim((string) $request->q)) $query->where('name', 'like', '%'.addcslashes($q, '%_\\').'%');

        // Category: bundles that contain at least one product from that category.
        $currentCategory = null;
        if ($request->category) {
            $currentCategory = Category::where('slug', $request->category)->where('is_active', true)->first();
            $query->whereHas('items.product', fn ($p) => $p->whereHas('category', fn ($c) => $c->where('slug', $request->category)));
        }
        if (is_numeric($request->min_price)) $query->where('price', '>=', (float) $request->min_price);
        if (is_numeric($request->max_price)) $query->where('price', '<=', (float) $request->max_price);
        if ($request->boolean('in_stock')) {
            $query->whereDoesntHave('items.product', fn ($p) => $p->where('is_active', false)->orWhere(fn ($x) => $x->where('track_stock', true)->whereColumn('products.stock', '<', 'bundle_items.quantity')));
        }

        match ($request->sort) {
            'price_low' => $query->orderBy('price'),
            'price_high' => $query->orderByDesc('price'),
            'name' => $query->orderBy('name'),
            default => $query->orderBy('sort_order')->latest('id'),
        };
        $bundles = $query->get();

        // Sidebar: categories that actually appear in live bundles, with counts.
        $all = Bundle::live()->with('items.product')->get();
        $categories = Category::where('is_active', true)->orderBy('sort_order')->get()->map(function ($c) use ($all) {
            $c->bundles_count = $all->filter(fn ($b) => $b->items->contains(fn ($i) => $i->product?->category_id === $c->id))->count();
            return $c;
        })->filter(fn ($c) => $c->bundles_count > 0)->values();
        $priceMax = (int) ceil((float) $all->max('price'));

        return view('storefront.bundles', compact('settings', 'bundles', 'categories', 'currentCategory', 'priceMax', 'all'));
    }

    public function blogIndex()
    {
        $settings = $this->settings();
        $q = trim((string) request('q'));
        $query = Blog::published()->orderBy('sort_order')->latest('id');
        if ($q !== '') {
            $like = '%'.addcslashes($q, '%_\\').'%';
            $query->where(fn ($w) => $w->where('title', 'like', $like)->orWhere('excerpt', 'like', $like)->orWhere('content', 'like', $like));
        }
        $posts = $query->paginate(9)->withQueryString();
        return view('storefront.blog', compact('settings', 'posts', 'q'));
    }

    public function blogShow($slug)
    {
        $settings = $this->settings();
        $post = Blog::published()->where('slug', $slug)->firstOrFail();
        $more = Blog::published()->where('id', '!=', $post->id)->latest('id')->take(3)->get();
        $products = \App\Models\Product::withRating()->with('category')->where('is_active', true)->where('is_featured', true)->latest()->take(4)->get();
        return view('storefront.blog-show', compact('settings', 'post', 'more', 'products'));
    }

    public function newsletterSubscribe(Request $request)
    {
        $data = $request->validate(['email' => 'required|email|max:191']);
        NewsletterSubscriber::updateOrCreate(['email' => strtolower($data['email'])], ['is_active' => true]);
        return redirect(route('home').'#newsletter')->with('success', 'Thank you for subscribing!');
    }

    public function shop(Request $request)
    {
        $settings = $this->settings();
        $query = Product::withRating()->where('is_active', true)->with('category');

        if ($q = trim((string) $request->q)) {
            $like = '%'.addcslashes($q, '%_\\').'%';
            $query->where(fn ($w) => $w->where('name', 'like', $like)->orWhere('short_description', 'like', $like)->orWhere('description', 'like', $like));
        }

        $currentCategory = null;
        if ($request->category) {
            $currentCategory = Category::where('slug', $request->category)->where('is_active', true)->first();
            $query->whereHas('category', fn ($c) => $c->where('slug', $request->category));
        }

        // Price filter works on the price the customer actually pays (sale price when set)
        $effective = 'COALESCE(NULLIF(sale_price, 0), price)';
        if (is_numeric($request->min_price)) $query->whereRaw("$effective >= ?", [(float) $request->min_price]);
        if (is_numeric($request->max_price)) $query->whereRaw("$effective <= ?", [(float) $request->max_price]);
        if ($request->boolean('in_stock')) $query->where(fn ($w) => $w->where('track_stock', false)->orWhere('stock', '>', 0));
        if ($request->boolean('sale')) $query->whereNotNull('sale_price')->whereColumn('sale_price', '<', 'price');

        match ($request->sort) {
            'price_low' => $query->orderByRaw("$effective asc"),
            'price_high' => $query->orderByRaw("$effective desc"),
            'name' => $query->orderBy('name'),
            'featured' => $query->orderByDesc('is_featured')->latest(),
            default => $query->latest(),
        };

        $perPage = max(4, min(60, (int) ($settings['shop_per_page'] ?? 12)));
        $products = $query->paginate($perPage)->withQueryString();
        $categories = Category::where('is_active', true)->orderBy('sort_order')->get();
        $priceMax = (int) ceil((float) Product::where('is_active', true)->max('price'));
        return view('storefront.shop', compact('settings', 'products', 'categories', 'currentCategory', 'priceMax'));
    }

    public function product($slug)
    {
        $settings = $this->settings();
        $product = Product::withRating()->where('slug', $slug)->where('is_active', true)
            ->with(['category', 'approvedReviews' => fn ($q) => $q->latest()])->firstOrFail();
        $related = Product::withRating()->with('category')->where('is_active', true)->where('category_id', $product->category_id)
            ->where('id', '!=', $product->id)->take(4)->get();
        return view('storefront.product', compact('settings', 'product', 'related'));
    }

    public function submitReview(Request $request, $slug)
    {
        $product = Product::where('slug', $slug)->where('is_active', true)->firstOrFail();
        // Honeypot: real visitors never fill the hidden "website" field.
        if ($request->filled('website')) return back();
        $data = $request->validate([
            'name' => 'required|string|max:100',
            'rating' => 'required|integer|between:1,5',
            'comment' => 'nullable|string|max:1500',
        ]);
        $product->reviews()->create($data + ['is_approved' => false]);
        return redirect(route('product', $product->slug).'#reviews')->with('success', 'Thank you! Your review will appear once it has been approved.');
    }

    public function page($slug)
    {
        $settings = $this->settings();
        $page = Page::where('slug',$slug)->where('is_published',true)->firstOrFail();
        return view('storefront.page', compact('settings','page'));
    }

    public function contact()
    {
        $settings = $this->settings();
        $faqs = Faq::where('is_active', true)->orderBy('sort_order')->get();
        return view('storefront.contact', compact('settings', 'faqs'));
    }

    public function contactSubmit(Request $request)
    {
        $data = $request->validate([
            'name'=>'required|string|max:191','email'=>'nullable|email','phone'=>'nullable|string|max:50',
            'subject'=>'nullable|string|max:191','message'=>'required|string|max:2000'
        ]);
        ContactMessage::create($data);
        return back()->with('success','Thank you! Your message has been received.');
    }

    /** Units of this product a customer may buy right now (null = unlimited). */
    private function available(Product $p): ?int
    {
        return $p->track_stock ? max(0, (int) $p->stock) : null;
    }

    /**
     * Builds cart lines from the session in one query. Drops unavailable products and
     * clamps quantities to stock, returning human-readable notices for anything changed.
     * @return array{0: array, 1: float, 2: array}  [items, subtotal, notices]
     */
    private function cartLines(bool $persist = true): array
    {
        $cart = session('cart', []);
        $pids = []; $bids = [];
        foreach (array_keys($cart) as $k) { if (str_starts_with((string) $k, 'b')) $bids[] = (int) substr($k, 1); else $pids[] = (int) $k; }
        $products = Product::with('category')->whereIn('id', $pids)->where('is_active', true)->get()->keyBy('id');
        $bundles = Bundle::with('items.product')->whereIn('id', $bids)->where('is_active', true)->get()->keyBy('id');
        $items = []; $subtotal = 0; $notices = []; $clean = [];

        foreach ($cart as $key => $qty) {
            $isBundle = str_starts_with((string) $key, 'b');
            $p = $isBundle ? $bundles->get((int) substr($key, 1)) : $products->get((int) $key);
            if (!$p || ($isBundle && $p->items->isEmpty())) { $notices[] = 'An item in your cart is no longer available and was removed.'; continue; }
            $max = $isBundle ? $p->available() : $this->available($p);
            if ($max === 0) { $notices[] = "{$p->name} is out of stock and was removed from your cart."; continue; }
            $qty = max(1, (int) $qty);
            if ($max !== null && $qty > $max) {
                $notices[] = "Only {$max} of {$p->name} left in stock — quantity adjusted.";
                $qty = $max;
            }
            $clean[$key] = $qty;
            $price = $isBundle ? (float) $p->price : (float) $p->display_price;
            $items[] = [
                'key' => (string) $key, 'is_bundle' => $isBundle, 'product' => $isBundle ? null : $p, 'bundle' => $isBundle ? $p : null,
                'name' => $p->name, 'image' => $p->image,
                'url' => $isBundle ? route('bundles') : route('product', $p->slug),
                'category' => $isBundle ? 'Bundle' : ($p->category->name ?? 'Herbal Care'),
                'contents' => $isBundle ? $p->items->map(fn ($i) => $i->quantity.'× '.($i->product?->name ?? ''))->implode(', ') : null,
                'qty' => $qty, 'price' => $price, 'total' => $price * $qty, 'max' => $max,
            ];
            $subtotal += $price * $qty;
        }
        if ($persist && $clean !== $cart) session(['cart' => $clean]);
        return [$items, $subtotal, array_values(array_unique($notices))];
    }

    private function shippingFor(float $subtotal, array $settings): float
    {
        $shipping = (float) ($settings['shipping_cost'] ?? 0);
        $freeOver = (float) ($settings['free_shipping_over'] ?? 0);
        return ($freeOver > 0 && $subtotal >= $freeOver) ? 0.0 : $shipping;
    }

    /**
     * Totals for the current cart including any applied coupon. A coupon that has stopped
     * being valid (expired, below minimum after a cart change, used up) is dropped with a notice.
     * @return array{discount: float, coupon: ?Coupon, shipping: float, total: float, notice: ?string}
     */
    private function pricing(float $subtotal, array $settings): array
    {
        $coupon = null; $discount = 0.0; $notice = null;
        if ($code = session('coupon')) {
            $coupon = Coupon::findByCode($code);
            $problem = $coupon ? $coupon->problemFor($subtotal) : 'This coupon is no longer available.';
            if ($problem) { session()->forget('coupon'); $notice = $problem; $coupon = null; }
            else $discount = $coupon->discountFor($subtotal);
        }
        $after = $subtotal - $discount;
        $shipping = $this->shippingFor($after, $settings);
        return ['discount' => $discount, 'coupon' => $coupon, 'shipping' => $shipping, 'total' => $after + $shipping, 'notice' => $notice];
    }

    /** The checkout fields travel with the coupon request so the page can show them again after the reload. */
    private function checkoutFields(Request $request): array
    {
        return $request->only(['customer_name', 'customer_phone', 'customer_email', 'city', 'shipping_address', 'notes', 'payment_method', 'payment_txn']);
    }

    public function applyCoupon(Request $request)
    {
        $keep = $this->checkoutFields($request);
        $request->validate(['coupon_code' => 'required|string|max:40']);
        [$items, $subtotal] = $this->cartLines();
        if (empty($items)) return back()->with('error', 'Your cart is empty.');

        $coupon = Coupon::findByCode($request->coupon_code);
        if (!$coupon) return back()->withInput($keep + ['coupon_code' => $request->coupon_code])->with('error', 'That coupon code is not valid.');
        if ($problem = $coupon->problemFor($subtotal)) return back()->withInput($keep + ['coupon_code' => $request->coupon_code])->with('error', $problem);

        session(['coupon' => $coupon->code]);
        return back()->withInput($keep)->with('success', 'Coupon '.$coupon->code.' applied — you save Rs. '.number_format($coupon->discountFor($subtotal)).'.');
    }

    public function removeCoupon(Request $request)
    {
        session()->forget('coupon');
        return back()->withInput($this->checkoutFields($request))->with('success', 'Coupon removed.');
    }

    public function cart()
    {
        $settings = $this->settings();
        [$items, $subtotal, $notices] = $this->cartLines();
        $price = $this->pricing($subtotal, $settings);
        if ($price['notice']) $notices[] = $price['notice'];
        if ($notices) session()->now('error', implode(' ', $notices));
        return view('storefront.cart', compact('settings', 'items', 'subtotal', 'price'));
    }

    public function addToCart(Request $request)
    {
        $data = $request->validate(['product_id' => 'nullable|integer', 'bundle_id' => 'nullable|integer', 'qty' => 'nullable|integer|min:1|max:99']);
        if (!empty($data['bundle_id'])) {
            $p = Bundle::with('items.product')->where('id', $data['bundle_id'])->where('is_active', true)->first();
            if (!$p || $p->items->isEmpty()) return $this->cartResponse($request, false, 'This bundle is not available.');
            $max = $p->available(); $key = 'b'.$p->id;
        } else {
            $p = Product::where('id', $data['product_id'] ?? 0)->where('is_active', true)->first();
            if (!$p) return $this->cartResponse($request, false, 'This product is not available.');
            $max = $this->available($p); $key = (string) $p->id;
        }
        if ($max === 0) return $this->cartResponse($request, false, "{$p->name} is out of stock.");

        $cart = session('cart', []);
        $want = ($cart[$key] ?? 0) + ($data['qty'] ?? 1);
        $qty = $max === null ? $want : min($want, $max);
        $cart[$key] = $qty;
        session(['cart' => $cart]);

        if ($qty < $want) return $this->cartResponse($request, false, "Only {$max} of {$p->name} available — cart set to {$qty}.", true);
        return $this->cartResponse($request, true, 'Product added to cart.', true);
    }

    /** Cart drawer contents (HTML + counters) for AJAX refreshes. */
    public function cartDrawer()
    {
        return response()->json($this->drawerPayload());
    }

    /** @return array{ok: bool, message: ?string, html: string, count: int, subtotal: float, total: float, notices: array} */
    private function drawerPayload(array $extra = []): array
    {
        $settings = $this->settings();
        [$items, $subtotal, $notices] = $this->cartLines();
        $price = $this->pricing($subtotal, $settings);
        if ($price['notice']) $notices[] = $price['notice'];
        return array_merge([
            'ok' => true,
            'message' => null,
            'html' => view('storefront.partials.cart-drawer-body', compact('items', 'subtotal', 'price', 'settings'))->render(),
            'count' => (int) collect($items)->sum('qty'),
            'subtotal' => $subtotal,
            'total' => $price['total'],
            'notices' => array_values(array_unique($notices)),
        ], $extra);
    }

    /** Redirect with a flash message, or return the drawer payload for AJAX cart calls. */
    private function cartResponse(Request $request, bool $ok, string $message, bool $open = false)
    {
        if ($request->wantsJson()) {
            return response()->json($this->drawerPayload(['ok' => $ok, 'message' => $message, 'open' => $open]));
        }
        return back()->with($ok ? 'success' : 'error', $message);
    }

    public function updateCart(Request $request)
    {
        $cart = session('cart', []);
        $pids = array_filter(array_keys($cart), fn ($k) => !str_starts_with((string) $k, 'b'));
        $products = Product::whereIn('id', $pids)->get()->keyBy('id');
        $notices = [];
        foreach ((array) ($request->qty ?? []) as $id => $qty) {
            if (!isset($cart[$id])) continue;
            $qty = min(99, (int) $qty);
            if ($qty <= 0) { unset($cart[$id]); continue; }
            if (str_starts_with((string) $id, 'b')) {
                $p = Bundle::with('items.product')->find((int) substr($id, 1));
                $max = $p ? $p->available() : 0;
            } else {
                $max = ($p = $products->get($id)) ? $this->available($p) : 0;
            }
            if ($max !== null && $qty > $max) { $notices[] = "Only {$max} of {$p->name} available."; $qty = $max; }
            if ($qty <= 0) unset($cart[$id]); else $cart[$id] = $qty;
        }
        session(['cart' => $cart]);
        return $this->cartResponse($request, !$notices, $notices ? implode(' ', $notices) : 'Cart updated.');
    }

    public function removeFromCart(Request $request, $id)
    {
        $cart = session('cart', []);
        unset($cart[$id]);
        session(['cart' => $cart]);
        return $this->cartResponse($request, true, 'Item removed.');
    }

    public function checkout()
    {
        $settings = $this->settings();
        [$items, $subtotal, $notices] = $this->cartLines();
        if (empty($items)) return redirect()->route('cart')->with('error', $notices ? implode(' ', $notices) : 'Your cart is empty.');
        if ($notices) session()->now('error', implode(' ', $notices));
        $price = $this->pricing($subtotal, $settings);
        if ($price['notice']) session()->now('error', trim(implode(' ', $notices).' '.$price['notice']));
        $methods = \App\Support\Payments\PaymentConfig::available();
        return view('storefront.checkout', compact('settings', 'items', 'subtotal', 'price', 'methods'));
    }

    public function placeOrder(Request $request)
    {
        $data = $request->validate([
            'customer_name' => 'required|string|max:191',
            'customer_email' => 'nullable|email',
            'customer_phone' => 'required|string|max:50',
            'shipping_address' => 'required|string|max:500',
            'city' => 'nullable|string|max:100',
            'notes' => 'nullable|string|max:1000',
            'payment_method' => 'nullable|string|max:20',
            'payment_txn' => 'nullable|string|max:60',
        ]);
        // Payment: only a method that is currently offered at checkout is accepted (default = first offered).
        $offered = \App\Support\Payments\PaymentConfig::available();
        $method = $data['payment_method'] ?? array_key_first($offered);
        if (!isset($offered[$method])) $method = array_key_first($offered);
        $meta = null;
        if ($method === 'manual') {
            $txn = trim((string) ($data['payment_txn'] ?? ''));
            if ($txn === '') return back()->withInput()->withErrors(['payment_txn' => 'Please enter the transaction ID of your transfer.']);
            $meta = ['customer_txn_id' => $txn];
        }
        unset($data['payment_method'], $data['payment_txn']);
        $cart = session('cart', []);
        if (empty($cart)) return redirect()->route('cart')->with('error', 'Your cart is empty.');
        $settings = $this->settings();

        try {
            $order = DB::transaction(function () use ($cart, $data, $settings, $method, $meta) {
                // Lock every product row involved (including bundle components) so concurrent checkouts cannot both take the last unit.
                $bundleIds = []; $productIds = [];
                foreach (array_keys($cart) as $k) { if (str_starts_with((string) $k, 'b')) $bundleIds[] = (int) substr($k, 1); else $productIds[] = (int) $k; }
                $bundles = Bundle::with('items')->whereIn('id', $bundleIds)->where('is_active', true)->get()->keyBy('id');
                foreach ($bundles as $b) foreach ($b->items as $bi) $productIds[] = $bi->product_id;
                $products = Product::whereIn('id', array_unique($productIds))->orderBy('id')->lockForUpdate()->get()->keyBy('id');
                $subtotal = 0; $lines = []; $problems = [];
                $need = []; // product_id => total units needed across the whole cart

                foreach ($cart as $key => $qty) {
                    $qty = max(1, (int) $qty);
                    if (str_starts_with((string) $key, 'b')) {
                        $b = $bundles->get((int) substr($key, 1));
                        if (!$b || $b->items->isEmpty()) { $problems[] = 'A bundle in your cart is no longer available.'; continue; }
                        foreach ($b->items as $bi) $need[$bi->product_id] = ($need[$bi->product_id] ?? 0) + $bi->quantity * $qty;
                        $price = (float) $b->price;
                        $subtotal += $price * $qty;
                        $lines[] = ['row' => ['product_id' => null, 'bundle_id' => $b->id, 'product_name' => $b->name, 'price' => $price, 'quantity' => $qty, 'total' => $price * $qty]];
                        continue;
                    }
                    $p = $products->get((int) $key);
                    if (!$p || !$p->is_active) { $problems[] = 'An item in your cart is no longer available.'; continue; }
                    $need[$p->id] = ($need[$p->id] ?? 0) + $qty;
                    $price = (float) $p->display_price;
                    $subtotal += $price * $qty;
                    $lines[] = ['row' => ['product_id' => $p->id, 'product_name' => $p->name, 'price' => $price, 'quantity' => $qty, 'total' => $price * $qty]];
                }
                // Stock is checked on the combined need, so a product in the cart twice (alone and inside a bundle) cannot oversell.
                foreach ($need as $pid => $units) {
                    $p = $products->get($pid);
                    if (!$p || !$p->is_active) { $problems[] = 'An item in your cart is no longer available.'; continue; }
                    $max = $this->available($p);
                    if ($max !== null && $units > $max) $problems[] = $max === 0 ? "{$p->name} is out of stock." : "Only {$max} of {$p->name} left in stock.";
                }
                if ($problems) throw new CheckoutException(implode(' ', array_unique($problems)));

                // Re-validate the coupon under a row lock so max_uses cannot be exceeded by concurrent orders.
                $coupon = null; $discount = 0.0;
                if ($code = session('coupon')) {
                    $coupon = Coupon::where('code', Coupon::normalize($code))->lockForUpdate()->first();
                    $problem = $coupon ? ($coupon->problemFor($subtotal) ?? $coupon->problemForPhone($data['customer_phone'])) : 'The coupon is no longer available.';
                    if ($problem) { session()->forget('coupon'); throw new CheckoutException($problem); }
                    $discount = $coupon->discountFor($subtotal);
                    $coupon->increment('used_count');
                }
                $shipping = $this->shippingFor($subtotal - $discount, $settings);
                $order = Order::create(array_merge($data, [
                    'order_number' => 'NX-' . strtoupper(Str::random(8)),
                    'subtotal' => $subtotal, 'shipping_cost' => $shipping, 'discount' => $discount,
                    'coupon_code' => $coupon?->code, 'total' => $subtotal - $discount + $shipping,
                    'payment_method' => $method, 'payment_status' => 'pending', 'payment_meta' => $meta, 'status' => 'pending',
                ]));
                foreach ($lines as $l) {
                    OrderItem::create($l['row'] + ['order_id' => $order->id]); // also decrements stock
                }
                return $order;
            });
        } catch (CheckoutException $e) {
            $this->cartLines(); // clamp the cart to what is really available
            return redirect()->route('cart')->with('error', $e->getMessage().' Please review your cart.');
        }

        session()->forget(['cart', 'coupon']);
        // Online payment: go to the gateway now; emails are sent once the payment succeeds.
        if (\App\Support\Payments\PaymentConfig::isOnline($method)) return redirect()->route('payment.start', $order->order_number);
        // Email customer + admin after the response is sent so checkout stays fast.
        dispatch(fn () => \App\Support\OrderNotifier::send($order))->afterResponse();
        return redirect()->route('order.success', $order->order_number);
    }

    public function orderSuccess($orderNumber)
    {
        $settings = $this->settings();
        $order = Order::where('order_number',$orderNumber)->with('items.product','items.bundle')->firstOrFail();
        return view('storefront.order-success', compact('settings','order'));
    }

    public function trackOrder(Request $request)
    {
        $settings = $this->settings();
        $order = null;
        $searched = filled($request->order_number) || filled($request->phone);
        $phoneKey = Order::phoneKey($request->phone);
        if (filled($request->order_number) && $phoneKey !== '') {
            $order = Order::where('order_number', strtoupper(trim((string) $request->order_number)))
                ->where('phone_key', $phoneKey)
                ->with('items.product','items.bundle')->first();
        }
        return view('storefront.track-order', compact('settings', 'order', 'searched'));
    }
}
