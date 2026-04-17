<?php

use App\Http\Controllers\Auth\AuthController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\CategoryController;
use App\Http\Controllers\Admin\ProductController as AdminProductController;
use App\Http\Controllers\Admin\BannerController;
use App\Http\Controllers\Admin\OrderController;
use App\Http\Controllers\Shop\HomeController;
use App\Http\Controllers\Shop\ProductController;
use App\Http\Controllers\Shop\CartController;
use App\Http\Controllers\Shop\CheckoutController;
use Illuminate\Support\Facades\Route;

// ─── Frontend ─────────────────────────────────────────────────────────────────
Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/produto/{slug}', [ProductController::class, 'show'])->name('shop.product');
Route::get('/categoria/{slug}', [ProductController::class, 'category'])->name('shop.category');

// ─── Carrinho ─────────────────────────────────────────────────────────────────
Route::get('/carrinho', [CartController::class, 'index'])->name('cart.index');
Route::post('/carrinho/adicionar', [CartController::class, 'add'])->name('cart.add');
Route::patch('/carrinho/{productId}', [CartController::class, 'update'])->name('cart.update');
Route::delete('/carrinho/{productId}', [CartController::class, 'remove'])->name('cart.remove');
Route::delete('/carrinho', [CartController::class, 'clear'])->name('cart.clear');

// ─── Checkout ─────────────────────────────────────────────────────────────────
Route::middleware('auth')->group(function () {
    Route::get('/checkout', [CheckoutController::class, 'index'])->name('checkout.index');
    Route::post('/checkout', [CheckoutController::class, 'process'])->name('checkout.process');
    Route::get('/checkout/sucesso/{order}', [CheckoutController::class, 'success'])->name('checkout.success');
});

// ─── Webhook Mercado Pago (sem CSRF) ──────────────────────────────────────────
Route::post('/webhook/mercadopago', [CheckoutController::class, 'webhook'])->name('webhook.mp');

// ─── Área do cliente ──────────────────────────────────────────────────────────
Route::middleware('auth')->group(function () {
    Route::get('/perfil', fn() => view('welcome'))->name('profile.index');
    Route::get('/meus-pedidos', fn() => view('welcome'))->name('orders.index');
});

// ─── Autenticação ─────────────────────────────────────────────────────────────
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('auth.login');
    Route::post('/login', [AuthController::class, 'login'])->name('auth.login.post');
    Route::get('/register', [AuthController::class, 'showRegister'])->name('auth.register');
    Route::post('/register', [AuthController::class, 'register'])->name('auth.register.post');

    Route::get('/verificar-email', [AuthController::class, 'showOtpForm'])->name('auth.otp.form');
    Route::post('/verificar-email', [AuthController::class, 'verifyOtp'])->name('auth.otp.verify');
    Route::post('/reenviar-codigo', [AuthController::class, 'resendOtp'])->name('auth.otp.resend');

    Route::get('/auth/google', [AuthController::class, 'googleRedirect'])->name('auth.google');
    Route::get('/auth/google/callback', [AuthController::class, 'googleCallback'])->name('auth.google.callback');
});

Route::post('/logout', [AuthController::class, 'logout'])->name('auth.logout')->middleware('auth');

// ─── Admin ────────────────────────────────────────────────────────────────────
Route::prefix('admin')->name('admin.')->middleware(['auth', 'admin'])->group(function () {

    Route::get('/', fn() => redirect()->route('admin.dashboard'));
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    Route::resource('categories', CategoryController::class)->except(['show']);

    Route::delete('/products/images/{image}', [AdminProductController::class, 'destroyImage'])->name('products.images.destroy');
    Route::resource('products', AdminProductController::class)->except(['show']);

    Route::get('/banners', [BannerController::class, 'index'])->name('banners.index');
    Route::post('/banners', [BannerController::class, 'store'])->name('banners.store');
    Route::delete('/banners/{banner}', [BannerController::class, 'destroy'])->name('banners.destroy');
    Route::patch('/banners/{banner}/toggle', [BannerController::class, 'toggleActive'])->name('banners.toggle');

    Route::get('/orders', [OrderController::class, 'index'])->name('orders.index');
    Route::get('/orders/{order}', [OrderController::class, 'show'])->name('orders.show');
    Route::patch('/orders/{order}/status', [OrderController::class, 'updateStatus'])->name('orders.status');
});

// ─── API interna: status do pedido (para polling do PIX) ─────────────────────
Route::get('/api/order-status/{order}', function (App\Models\Order $order) {
    if ($order->user_id !== auth()->id()) {
        abort(403);
    }
    return response()->json(['status' => $order->status]);
})->middleware('auth')->name('api.order.status');