<?php

use App\Http\Controllers\Auth\EmailVerificationController;
use App\Http\Controllers\Auth\ForgotPasswordController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\RegisterController;
use App\Http\Controllers\Auth\ResetPasswordController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\CheckoutController;
use App\Http\Controllers\FavoriteController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\LocaleController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\ProductVariantController;
use App\Http\Controllers\StorefrontPageController;
use App\Http\Controllers\Admin\AdminPanelController;
use App\Http\Controllers\Admin\ProductManageController;
use App\Http\Controllers\Admin\SuperAdminPanelController;
use Illuminate\Support\Facades\Route;

Route::get('/locale/{locale}', [LocaleController::class, 'switch'])->name('locale.switch');

Route::view('/welcome', 'welcome')->name('welcome');

Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/pages/{page}', [StorefrontPageController::class, 'show'])->name('pages.show');
Route::post('/newsletter/subscribe', [StorefrontPageController::class, 'subscribe'])->name('newsletter.subscribe');
Route::get('/products', [ProductController::class, 'index'])->name('products.index');
Route::get('/recently-added', [ProductController::class, 'recentlyAdded'])->name('products.recent');
Route::get('/products/{slug}', [ProductController::class, 'show'])->name('products.show');
Route::get('/products/{slug}/variants', [ProductVariantController::class, 'showBySlug'])->name('products.variants');
Route::get('/categories/{slug}', [CategoryController::class, 'show'])->name('categories.show');

Route::middleware('guest')->group(function () {
    Route::get('/register', [RegisterController::class, 'showForm'])->name('register');
    Route::post('/register', [RegisterController::class, 'register']);

    Route::get('/login', [LoginController::class, 'showForm'])->name('login');
    Route::post('/login', [LoginController::class, 'login'])->middleware('throttle:8,1');

    Route::get('/forgot-password', [ForgotPasswordController::class, 'showLinkRequestForm'])->name('password.request');
    Route::post('/forgot-password', [ForgotPasswordController::class, 'sendResetLinkEmail'])->middleware('throttle:3,1')->name('password.email');
    Route::get('/reset-password/{token}', [ResetPasswordController::class, 'showResetForm'])->name('password.reset');
    Route::post('/reset-password', [ResetPasswordController::class, 'reset'])->middleware('throttle:5,1')->name('password.update');
});

Route::post('/logout', [LoginController::class, 'logout'])->name('logout')->middleware('auth');

Route::middleware(['auth', 'active_user'])->group(function () {
    Route::get('/profile', [ProfileController::class, 'show'])->name('profile.show');
    Route::get('/profile/orders/{order}', [ProfileController::class, 'showOrder'])->name('profile.orders.show');
    Route::patch('/profile', [ProfileController::class, 'updateInfo'])->name('profile.update');
    Route::patch('/profile/password', [ProfileController::class, 'updatePassword'])->name('profile.password');

    Route::get('/cart', [CartController::class, 'index'])->name('cart.index');
    Route::post('/cart', [CartController::class, 'add'])->name('cart.add');
    Route::patch('/cart/{cart}', [CartController::class, 'update'])->name('cart.update');
    Route::delete('/cart/{cart}', [CartController::class, 'remove'])->name('cart.remove');
    Route::post('/cart/clear', [CartController::class, 'clear'])->name('cart.clear');
    Route::post('/cart/promo', [CartController::class, 'applyPromo'])->name('cart.promo');

    Route::get('/checkout', [CheckoutController::class, 'show'])->name('checkout.show');
    Route::post('/checkout', [CheckoutController::class, 'store'])->name('checkout.store');
    Route::get('/checkout/success/{order}', [CheckoutController::class, 'success'])->name('checkout.success');

    Route::get('/favorites', [FavoriteController::class, 'index'])->name('favorites.index');
    Route::post('/favorites/{product}', [FavoriteController::class, 'store'])->name('favorites.store');
    Route::delete('/favorites/{product}', [FavoriteController::class, 'destroy'])->name('favorites.destroy');

    Route::get('/verify-email', [EmailVerificationController::class, 'notice'])->name('verification.notice');
    Route::get('/verify-email/{id}/{hash}', [EmailVerificationController::class, 'verify'])
        ->middleware(['signed', 'throttle:6,1'])
        ->name('verification.verify');
    Route::post('/email/verification-notification', [EmailVerificationController::class, 'send'])
        ->middleware('throttle:6,1')
        ->name('verification.send');
});

Route::middleware(['auth', 'active_user', 'admin'])->prefix('admin')->group(function () {
    Route::get('/', [ProductManageController::class, 'dashboard'])->name('admin.dashboard');

    Route::get('/attributes', [AdminPanelController::class, 'attributes'])->name('admin.attributes');
    Route::post('/attributes', [AdminPanelController::class, 'storeAttribute'])->name('admin.attributes.store');
    Route::patch('/attributes/{attribute}', [AdminPanelController::class, 'updateAttribute'])->name('admin.attributes.update');
    Route::delete('/attributes/{attribute}', [AdminPanelController::class, 'destroyAttribute'])->name('admin.attributes.destroy');
    Route::post('/attributes/{attribute}/values', [AdminPanelController::class, 'storeAttributeValue'])->name('admin.attribute-values.store');
    Route::patch('/attribute-values/{attributeValue}', [AdminPanelController::class, 'updateAttributeValue'])->name('admin.attribute-values.update');
    Route::delete('/attribute-values/{attributeValue}', [AdminPanelController::class, 'destroyAttributeValue'])->name('admin.attribute-values.destroy');

    Route::get('/categories', [AdminPanelController::class, 'categories'])->name('admin.categories');
    Route::post('/categories', [AdminPanelController::class, 'storeCategory'])->name('admin.categories.store');
    Route::patch('/categories/{category}', [AdminPanelController::class, 'updateCategory'])->name('admin.categories.update');
    Route::delete('/categories/{category}', [AdminPanelController::class, 'destroyCategory'])->name('admin.categories.destroy');

    Route::get('/orders', [AdminPanelController::class, 'orders'])->name('admin.orders');
    Route::get('/orders/export', [AdminPanelController::class, 'exportOrders'])->name('admin.orders.export');
    Route::get('/orders/{order}/invoice', [AdminPanelController::class, 'invoice'])->name('admin.orders.invoice');
    Route::get('/orders/{order}/invoice-pdf', [AdminPanelController::class, 'invoicePdf'])->name('admin.orders.invoice-pdf');
    Route::patch('/orders/{order}/status', [AdminPanelController::class, 'updateOrderStatus'])->name('admin.orders.status');

    Route::get('/users', [AdminPanelController::class, 'users'])->name('admin.users');
    Route::patch('/users/{user}/role', [AdminPanelController::class, 'updateUserRole'])->name('admin.users.role');

    Route::post('/products', [ProductManageController::class, 'store'])->name('admin.products.store');
    Route::patch('/products/{product}', [ProductManageController::class, 'update'])->name('admin.products.update');
    Route::delete('/products/{product}', [ProductManageController::class, 'destroy'])->name('admin.products.destroy');
    Route::post('/products/{product}/attribute-values', [ProductManageController::class, 'storeAttributeValue'])->name('admin.product-attribute-values.store');
    Route::patch('/product-attribute-values/{value}', [ProductManageController::class, 'updateAttributeValue'])->name('admin.product-attribute-values.update');
    Route::delete('/product-attribute-values/{value}', [ProductManageController::class, 'destroyAttributeValue'])->name('admin.product-attribute-values.destroy');
    Route::post('/products/{product}/variants', [ProductManageController::class, 'storeVariant'])->name('admin.variants.store');
    Route::patch('/variants/{variant}', [ProductManageController::class, 'updateVariant'])->name('admin.variants.update');
    Route::delete('/variants/{variant}', [ProductManageController::class, 'destroyVariant'])->name('admin.variants.destroy');
});

Route::middleware(['auth', 'active_user', 'super_admin'])->prefix('super-admin')->group(function () {
    Route::get('/', [SuperAdminPanelController::class, 'index'])->name('super-admin.dashboard');
    Route::post('/admins', [SuperAdminPanelController::class, 'storeAdmin'])->name('super-admin.admins.store');
    Route::patch('/users/{user}/role', [SuperAdminPanelController::class, 'updateRole'])->name('super-admin.users.role');
    Route::delete('/admins/{user}', [SuperAdminPanelController::class, 'destroyAdmin'])->name('super-admin.admins.destroy');
    Route::patch('/settings', [SuperAdminPanelController::class, 'updateSettings'])->name('super-admin.settings.update');
});
