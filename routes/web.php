<?php

use App\Http\Controllers\AccountController;
use App\Http\Controllers\Admin;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\BlogController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\CheckoutController;
use App\Http\Controllers\EnquiryController;
use App\Http\Controllers\PageController;
use App\Http\Controllers\RazorpayPaymentController;
use App\Http\Controllers\SeoController;
use App\Http\Controllers\ShopController;
use App\Support\Programs;
use Illuminate\Support\Facades\Route;

/* ---------------- Public website ---------------- */
Route::get('/', [PageController::class, 'home'])->name('home');
Route::get('/about', [PageController::class, 'about'])->name('about');
Route::get('/about/dr-vrushali-maisekar', [PageController::class, 'doctor'])->name('about.doctor');

Route::get('/panchabhoutik-chikitsa', [PageController::class, 'panchabhoutik'])->name('treatments.panchabhoutik');
Route::permanentRedirect('/treatments/panchabhoutik-chikitsa', '/panchabhoutik-chikitsa'); // its address before it became its own section
Route::get('/treatments/panchakarma', [PageController::class, 'panchakarma'])->name('treatments.panchakarma');
Route::get('/treatments/yoga-therapy', [PageController::class, 'yoga'])->name('treatments.yoga');
Route::get('/programs/{program}', [PageController::class, 'program'])->whereIn('program', array_keys(Programs::ALL))->name('programs.show');
Route::get('/services/{service:slug}', [PageController::class, 'service'])->name('services.show');

Route::get('/skinergy', [PageController::class, 'skinergy'])->name('skinergy.index');
Route::get('/skinergy/{page}', [PageController::class, 'skinergyPage'])->whereIn('page', ['skin-treatments', 'hair-treatments', 'facilities'])->name('skinergy.page');
Route::get('/hair-regain', [PageController::class, 'hairRegain'])->name('hair-regain.index');
Route::get('/hair-regain/{page}', [PageController::class, 'hairRegainPage'])
    ->whereIn('page', ['hair-loss-treatments', 'hair-wigs', 'hair-patches', 'hair-bonding', 'hair-extensions'])->name('hair-regain.page');

Route::get('/gallery', [PageController::class, 'gallery'])->name('gallery');
Route::get('/reviews', [PageController::class, 'reviews'])->name('reviews');
Route::get('/policies/{page}', [PageController::class, 'legal'])
    ->whereIn('page', ['privacy-policy', 'terms-and-conditions', 'shipping-policy', 'refund-policy'])->name('legal');

/* ---------------- Enquiries ---------------- */
Route::get('/contact', [EnquiryController::class, 'contact'])->name('contact');
Route::get('/book-appointment', [EnquiryController::class, 'appointment'])->name('appointment.create');
Route::middleware('throttle:forms')->group(function () {
    Route::post('/contact', [EnquiryController::class, 'storeContact'])->name('contact.store');
    Route::post('/book-appointment', [EnquiryController::class, 'storeAppointment'])->name('appointment.store');
    Route::post('/wig-enquiry', [EnquiryController::class, 'storeWig'])->name('wig-enquiry.store');
});
Route::get('/enquiry-received/{type}', [EnquiryController::class, 'thanks'])->whereIn('type', ['appointment', 'wig', 'contact'])->name('enquiry.thanks');

/* ---------------- Shop ---------------- */
Route::get('/shop', [ShopController::class, 'index'])->name('shop.index');
Route::get('/shop/collection/{collection}', [ShopController::class, 'collection'])->name('shop.collection');
Route::get('/shop/category/{category:slug}', [ShopController::class, 'category'])->name('shop.category');
Route::get('/product/{product:slug}', [ShopController::class, 'show'])->name('shop.product');

Route::get('/cart', [CartController::class, 'index'])->name('cart.index');
Route::get('/cart/data', [CartController::class, 'data'])->name('cart.data');
Route::middleware('throttle:cart')->group(function () {
    Route::post('/cart/add', [CartController::class, 'add'])->name('cart.add');
    Route::patch('/cart/items/{item}', [CartController::class, 'update'])->name('cart.update');
    Route::delete('/cart/items/{item}', [CartController::class, 'remove'])->name('cart.remove');
    Route::post('/cart/coupon', [CartController::class, 'applyCoupon'])->name('cart.coupon');
    Route::delete('/cart/coupon', [CartController::class, 'removeCoupon'])->name('cart.coupon.remove');
    Route::post('/buy-now', [CartController::class, 'buyNow'])->name('cart.buy-now');
});

Route::get('/checkout', [CheckoutController::class, 'create'])->name('checkout.create');
Route::post('/checkout', [CheckoutController::class, 'store'])->middleware('throttle:checkout')->name('checkout.store');
Route::get('/order/{order:order_number}/confirmation', [CheckoutController::class, 'confirmation'])->name('checkout.confirmation');

// Razorpay: payment page + Checkout callbacks (owner or order token), and the server-to-server webhook (CSRF-exempt, signature-checked).
Route::get('/order/{order:order_number}/pay', [RazorpayPaymentController::class, 'show'])->name('payment.show');
Route::middleware('throttle:payment')->group(function () {
    Route::post('/order/{order:order_number}/pay/verify', [RazorpayPaymentController::class, 'verify'])->name('payment.verify');
    Route::post('/order/{order:order_number}/pay/failed', [RazorpayPaymentController::class, 'failed'])->name('payment.failed');
    Route::post('/order/{order:order_number}/pay/cancel', [RazorpayPaymentController::class, 'cancel'])->name('payment.cancel');
});
Route::post('/webhooks/razorpay', [RazorpayPaymentController::class, 'webhook'])->middleware('throttle:120,1')->name('webhooks.razorpay');

/* ---------------- Blog ---------------- */
Route::get('/blog', [BlogController::class, 'index'])->name('blog.index');
Route::get('/blog/category/{category:slug}', [BlogController::class, 'category'])->name('blog.category');
Route::get('/blog/{post:slug}', [BlogController::class, 'show'])->name('blog.show');

/* ---------------- SEO ---------------- */
Route::get('/sitemap.xml', [SeoController::class, 'sitemap'])->name('sitemap');
Route::get('/robots.txt', [SeoController::class, 'robots']);

/* ---------------- Customer auth & account ---------------- */
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->middleware('throttle:login');
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register'])->middleware('throttle:forms');
    Route::get('/forgot-password', [AuthController::class, 'showForgot'])->name('password.request');
    Route::post('/forgot-password', [AuthController::class, 'sendResetLink'])->middleware('throttle:forms')->name('password.email');
    Route::get('/reset-password/{token}', [AuthController::class, 'showReset'])->name('password.reset');
    Route::post('/reset-password', [AuthController::class, 'resetPassword'])->middleware('throttle:forms')->name('password.update');
});
Route::post('/logout', [AuthController::class, 'logout'])->middleware('auth')->name('logout');

Route::middleware('auth')->prefix('account')->name('account.')->group(function () {
    Route::get('/', [AccountController::class, 'index'])->name('index');
    Route::put('/profile', [AccountController::class, 'updateProfile'])->name('profile');
    Route::put('/password', [AccountController::class, 'updatePassword'])->name('password');
    Route::get('/orders', [AccountController::class, 'orders'])->name('orders');
    Route::get('/orders/{order:order_number}', [AccountController::class, 'order'])->name('orders.show');
    Route::post('/orders/{order:order_number}/cancel', [AccountController::class, 'cancelOrder'])->name('orders.cancel');
    Route::get('/wishlist', [AccountController::class, 'wishlist'])->name('wishlist');
    Route::post('/wishlist/{product}', [AccountController::class, 'toggleWishlist'])->name('wishlist.toggle');
});

/* ---------------- Admin ---------------- */
Route::prefix('admin')->name('admin.')->group(function () {
    Route::middleware('guest')->group(function () {
        Route::get('/login', [Admin\AuthController::class, 'show'])->name('login');
        Route::post('/login', [Admin\AuthController::class, 'login'])->middleware('throttle:login');
    });

    Route::middleware(['auth', 'staff'])->group(function () {
        Route::post('/logout', [Admin\AuthController::class, 'logout'])->name('logout');
        Route::get('/', [Admin\DashboardController::class, 'index'])->middleware('can.access:dashboard')->name('dashboard');

        Route::middleware('can.access:products')->group(function () {
            Route::resource('products', Admin\ProductController::class)->except('show');
            Route::post('products/{product}/restore', [Admin\ProductController::class, 'restore'])->name('products.restore')->withTrashed();
            Route::delete('product-images/{image}', [Admin\ProductController::class, 'destroyImage'])->name('product-images.destroy');
            Route::post('products/{product}/images/{image}/primary', [Admin\ProductController::class, 'makePrimaryImage'])->name('products.images.primary');
        });
        Route::middleware('can.access:categories')->group(function () {
            Route::resource('categories', Admin\CategoryController::class)->except('show');
            Route::post('categories/{category}/restore', [Admin\CategoryController::class, 'restore'])->name('categories.restore')->withTrashed();
            Route::post('categories/reorder', [Admin\CategoryController::class, 'reorder'])->name('categories.reorder');
        });
        Route::middleware('can.access:inventory')->group(function () {
            Route::get('inventory', [Admin\InventoryController::class, 'index'])->name('inventory.index');
            Route::post('inventory/adjust', [Admin\InventoryController::class, 'adjust'])->name('inventory.adjust');
        });
        Route::middleware('can.access:orders')->group(function () {
            Route::get('orders', [Admin\OrderController::class, 'index'])->name('orders.index');
            Route::get('orders/{order}', [Admin\OrderController::class, 'show'])->name('orders.show');
            Route::put('orders/{order}', [Admin\OrderController::class, 'update'])->name('orders.update');
            Route::post('orders/{order}/cancel', [Admin\OrderController::class, 'cancel'])->name('orders.cancel');
            Route::post('orders/{order}/payments', [Admin\OrderController::class, 'recordPayment'])->name('orders.payments');
            Route::post('orders/{order}/shipments', [Admin\OrderController::class, 'saveShipment'])->name('orders.shipments');
            Route::post('orders/{order}/refunds', [Admin\OrderController::class, 'recordRefund'])->name('orders.refunds');
            Route::post('orders/{order}/razorpay/sync', [Admin\OrderController::class, 'syncRazorpay'])->name('orders.razorpay.sync');
            Route::post('orders/{order}/razorpay/refunds', [Admin\OrderController::class, 'refundRazorpay'])->name('orders.razorpay.refund');
            Route::post('orders/{order}/refunds/{refund}/refresh', [Admin\OrderController::class, 'refreshRefund'])->name('orders.refunds.refresh');
        });
        Route::middleware('can.access:customers')->group(function () {
            Route::get('customers', [Admin\CustomerController::class, 'index'])->name('customers.index');
            Route::get('customers/{customer}', [Admin\CustomerController::class, 'show'])->name('customers.show');
            Route::put('customers/{customer}', [Admin\CustomerController::class, 'update'])->name('customers.update');
        });
        Route::middleware('can.access:coupons')->resource('coupons', Admin\CouponController::class)->except('show');

        Route::middleware('can.access:enquiries')->group(function () {
            Route::get('enquiries/{type}', [Admin\EnquiryController::class, 'index'])->whereIn('type', ['appointments', 'wigs', 'contacts'])->name('enquiries.index');
            Route::get('enquiries/{type}/{id}', [Admin\EnquiryController::class, 'show'])->whereIn('type', ['appointments', 'wigs', 'contacts'])->name('enquiries.show');
            Route::put('enquiries/{type}/{id}', [Admin\EnquiryController::class, 'update'])->whereIn('type', ['appointments', 'wigs', 'contacts'])->name('enquiries.update');
            Route::get('enquiries-export/{type}', [Admin\EnquiryController::class, 'export'])->whereIn('type', ['appointments', 'wigs', 'contacts'])->name('enquiries.export');
        });

        Route::middleware('can.access:blog')->group(function () {
            Route::resource('blog', Admin\BlogPostController::class)->parameters(['blog' => 'post'])->except('show');
            Route::resource('blog-categories', Admin\BlogCategoryController::class)->parameters(['blog-categories' => 'blogCategory'])->except('show', 'create', 'edit');
        });
        Route::middleware('can.access:testimonials')->resource('testimonials', Admin\TestimonialController::class)->except('show');
        Route::middleware('can.access:gallery')->resource('gallery', Admin\GalleryController::class)->parameters(['gallery' => 'item'])->except('show');
        Route::middleware('can.access:services')->resource('services', Admin\ServiceController::class)->except('show');
        Route::middleware('can.access:faqs')->resource('faqs', Admin\FaqController::class)->except('show');
        Route::middleware('can.access:banners')->resource('banners', Admin\BannerController::class)->except('show');

        Route::middleware('can.access:content')->group(function () {
            Route::get('content', [Admin\ContentController::class, 'index'])->name('content.index');
            Route::put('content', [Admin\ContentController::class, 'update'])->name('content.update');
        });
        Route::middleware('can.access:settings')->group(function () {
            Route::get('settings', [Admin\SettingController::class, 'index'])->name('settings.index');
            Route::put('settings', [Admin\SettingController::class, 'update'])->name('settings.update');
        });
        Route::middleware('can.access:users')->group(function () {
            Route::resource('users', Admin\UserController::class)->except('show');
        });
    });
});
