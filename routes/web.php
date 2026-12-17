<?php

use App\Http\Controllers\Admin\BannerController as AdminBannerController;
use App\Http\Controllers\Admin\CategoryController as AdminCategoryController;
use App\Http\Controllers\Admin\CustomerController as AdminCustomerController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\OrderController as AdminOrderController;
use App\Http\Controllers\Admin\PaymentController as AdminPaymentController;
use App\Http\Controllers\Admin\ProductController as AdminProductController;
use App\Http\Controllers\Admin\RiderController as AdminRiderController;
use App\Http\Controllers\AttendanceController;
use App\Http\Controllers\Auth\AuthController;
use App\Http\Controllers\Rider\DashboardController as RiderDashboardController;
use App\Http\Controllers\Frontend\CartController;
use App\Http\Controllers\Frontend\CheckoutAuthController;
use App\Http\Controllers\Frontend\CheckoutController;
use App\Http\Controllers\Frontend\HomeController;
use App\Http\Controllers\Frontend\OrderController;
use App\Http\Controllers\Frontend\ProfileController;
use App\Http\Controllers\Frontend\ShopProductController;
use App\Http\Controllers\Frontend\WishlistController;
use Illuminate\Support\Facades\Route;

Route::get('/language/{locale}', function (string $locale) {
    abort_unless(in_array($locale, ['en', 'km'], true), 404);

    session(['locale' => $locale]);

    return redirect()->back();
})->name('language.switch');

Route::middleware(['not.blocked'])->group(function () {
    Route::get('/', [HomeController::class, 'index'])->name('home');

    Route::get('/products', [ShopProductController::class, 'index'])->name('products.index');
    Route::get('/products/search', [ShopProductController::class, 'search'])->name('products.search');
    Route::get('/products/{slug}', [ShopProductController::class, 'show'])->name('products.show');

    Route::get('/cart', [CartController::class, 'index'])->name('cart.index');
    Route::post('/cart/add/{product}', [CartController::class, 'add'])->name('cart.add');
    Route::patch('/cart/{cartItem}', [CartController::class, 'update'])->name('cart.update');
    Route::delete('/cart/{cartItem}', [CartController::class, 'remove'])->name('cart.remove');

    Route::get('/checkout/login', [CheckoutAuthController::class, 'showLogin'])->name('checkout.login')->middleware('guest');
    Route::post('/checkout/login', [CheckoutAuthController::class, 'login'])->name('checkout.login.post')->middleware('guest');

    Route::get('/checkout', [CheckoutController::class, 'index'])->name('checkout.index')->middleware('auth');
    Route::post('/checkout', [CheckoutController::class, 'store'])->name('checkout.store')->middleware('auth');
    Route::get('/checkout/payment/{order}/status', [CheckoutController::class, 'paymentStatus'])->name('checkout.payment.status');
    Route::get('/checkout/payment/{order}', [CheckoutController::class, 'payment'])->name('checkout.payment');

    Route::get('/orders/track/{orderNumber?}', [OrderController::class, 'track'])->name('orders.track');
    Route::post('/orders/track', [OrderController::class, 'trackSearch'])->name('orders.track.search');
    Route::post('/orders/{order}/payment/confirm', [OrderController::class, 'confirmPayment'])->name('orders.payment.confirm');
    Route::post('/orders/{order}/payment', [OrderController::class, 'uploadPayment'])->name('orders.payment.upload');

    Route::middleware('auth')->group(function () {
        Route::get('/orders', [OrderController::class, 'history'])->name('orders.history');
        Route::get('/orders/detail/{order}', [OrderController::class, 'show'])->name('orders.show');
        Route::delete('/orders/{order}', [OrderController::class, 'destroy'])->name('orders.destroy');

        Route::get('/attendance', [AttendanceController::class, 'index'])->name('attendance.index');
        Route::post('/attendance/scan', [AttendanceController::class, 'scan'])->name('attendance.scan');

        Route::get('/wishlist', [WishlistController::class, 'index'])->name('wishlist.index');
        Route::post('/wishlist/{product}', [WishlistController::class, 'toggle'])->name('wishlist.toggle');

        Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
        Route::put('/profile', [ProfileController::class, 'update'])->name('profile.update');
        Route::get('/profile/password', [ProfileController::class, 'password'])->name('profile.password');
        Route::put('/profile/password', [ProfileController::class, 'updatePassword'])->name('profile.password.update');
    });

    Route::get('/login', [AuthController::class, 'showLogin'])->name('login')->middleware('guest');
    Route::post('/login', [AuthController::class, 'login'])->middleware('guest');
    Route::get('/admin/login', [AuthController::class, 'showAdminLogin'])->name('admin.login');
    Route::post('/admin/login', [AuthController::class, 'adminLogin'])->name('admin.login.post');
    Route::get('/rider/login', [AuthController::class, 'showRiderLogin'])->name('rider.login');
    Route::post('/rider/login', [AuthController::class, 'riderLogin'])->name('rider.login.post');
    Route::post('/admin/logout', [AuthController::class, 'adminLogout'])->name('admin.logout');
    Route::post('/rider/logout', [AuthController::class, 'riderLogout'])->name('rider.logout');
    Route::get('/login/verify', [AuthController::class, 'showVerify'])->name('login.verify')->middleware('guest');
    Route::post('/login/verify', [AuthController::class, 'verifyOtp'])->name('login.verify.post')->middleware('guest');
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register')->middleware('guest');
    Route::post('/register', [AuthController::class, 'register'])->middleware('guest');
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout')->middleware('auth');
    Route::get('/forgot-password', [AuthController::class, 'showForgotPassword'])->name('password.request')->middleware('guest');
    Route::post('/forgot-password', [AuthController::class, 'sendResetLink'])->name('password.email')->middleware('guest');
    Route::get('/reset-password/{token}', [AuthController::class, 'showResetPassword'])->name('password.reset')->middleware('guest');
    Route::post('/reset-password', [AuthController::class, 'resetPassword'])->name('password.update')->middleware('guest');
});

Route::prefix('admin')->name('admin.')->middleware(['admin'])->group(function () {
    Route::get('/', [DashboardController::class, 'index'])->name('dashboard');

    Route::resource('products', AdminProductController::class)->except(['show']);
    Route::resource('categories', AdminCategoryController::class)->except(['show']);
    Route::resource('banners', AdminBannerController::class)->except(['show']);

    Route::get('orders', [AdminOrderController::class, 'index'])->name('orders.index');
    Route::get('orders/{order}', [AdminOrderController::class, 'show'])->name('orders.show');
    Route::patch('orders/{order}/status', [AdminOrderController::class, 'updateStatus'])->name('orders.status');
    Route::get('orders/{order}/invoice', [AdminOrderController::class, 'invoice'])->name('orders.invoice');

    Route::get('customers', [AdminCustomerController::class, 'index'])->name('customers.index');
    Route::get('customers/create', [AdminCustomerController::class, 'create'])->name('customers.create');
    Route::post('customers', [AdminCustomerController::class, 'store'])->name('customers.store');
    Route::get('riders', [AdminRiderController::class, 'index'])->name('riders.index');
    Route::post('riders', [AdminRiderController::class, 'store'])->name('riders.store');
    Route::get('riders/{rider}/edit', [AdminRiderController::class, 'edit'])->name('riders.edit');
    Route::put('riders/{rider}', [AdminRiderController::class, 'update'])->name('riders.update');
    Route::delete('riders/{rider}', [AdminRiderController::class, 'destroy'])->name('riders.destroy');
    Route::patch('riders/{rider}/reset-password', [AdminRiderController::class, 'resetPassword'])->name('riders.reset-password');
    Route::patch('customers/{user}/block', [AdminCustomerController::class, 'block'])->name('customers.block');
    Route::patch('customers/{user}/reset-password', [AdminCustomerController::class, 'resetPassword'])->name('customers.reset-password');
    Route::delete('customers/{user}', [AdminCustomerController::class, 'destroy'])->name('customers.destroy');

    Route::get('payments', [AdminPaymentController::class, 'index'])->name('payments.index');
    Route::get('payments/{payment}/edit', [AdminPaymentController::class, 'edit'])->name('payments.edit');
    Route::put('payments/{payment}', [AdminPaymentController::class, 'update'])->name('payments.update');
    Route::delete('payments/{payment}', [AdminPaymentController::class, 'destroy'])->name('payments.destroy');
    Route::patch('payments/{payment}/verify', [AdminPaymentController::class, 'verify'])->name('payments.verify');
});

Route::prefix('rider')->name('rider.')->middleware(['rider'])->group(function () {
    Route::get('/', [RiderDashboardController::class, 'index'])->name('dashboard');
    Route::patch('/orders/{order}/confirm', [RiderDashboardController::class, 'confirm'])->name('orders.confirm');
    Route::patch('/orders/{order}/start', [RiderDashboardController::class, 'startDelivery'])->name('orders.start');
    Route::patch('/orders/{order}/delivered', [RiderDashboardController::class, 'markDelivered'])->name('orders.delivered');
    Route::patch('/profile', [RiderDashboardController::class, 'updateProfile'])->name('profile.update');
    Route::patch('/availability', [RiderDashboardController::class, 'toggleOnline'])->name('availability.toggle');
});
