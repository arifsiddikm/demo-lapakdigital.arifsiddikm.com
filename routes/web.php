<?php

use App\Http\Controllers\Auth\AuthController;
use App\Http\Controllers\PublicController;
use App\Http\Controllers\Seller\SellerController;
use App\Http\Controllers\Buyer\BuyerController;
use App\Http\Controllers\Admin\AdminController;
use App\Http\Controllers\Payment\PaymentController;
use Illuminate\Support\Facades\Route;

/* ═══════════════════════════════════════
   PUBLIC
═══════════════════════════════════════ */
Route::get('/',            [PublicController::class, 'home'])->name('home');
Route::get('/explore',     [PublicController::class, 'explore'])->name('explore');
Route::get('/cari',        [PublicController::class, 'search'])->name('search');
Route::get('/api/suggest', [PublicController::class, 'searchSuggest'])->name('search.suggest');

Route::get('/toko/{username}',        [PublicController::class, 'store'])->name('store.show');
Route::get('/toko/{username}/{slug}', [PublicController::class, 'productDetail'])->name('store.product');
Route::get('/link/{linkId}',          [PublicController::class, 'linkRedirect'])->name('link.redirect');

/* ═══════════════════════════════════════
   AUTH
═══════════════════════════════════════ */
Route::middleware('guest')->group(function () {
    Route::get('/masuk',   [AuthController::class, 'showLogin'])->name('login');
    Route::post('/masuk',  [AuthController::class, 'login']);
    Route::get('/daftar',  [AuthController::class, 'showRegister'])->name('register');
    Route::post('/daftar', [AuthController::class, 'register']);
});
Route::post('/keluar', [AuthController::class, 'logout'])->middleware('auth')->name('logout');

Route::get('/api/check-username', [AuthController::class, 'checkUsername'])->name('api.check-username');

/* ═══════════════════════════════════════
   PAYMENT
═══════════════════════════════════════ */
Route::get('/checkout/{username}/{slug}',         [PaymentController::class, 'checkout'])->name('checkout');
Route::post('/checkout/{username}/{slug}/proses', [PaymentController::class, 'processCheckout'])->name('checkout.process');
Route::post('/payment/midtrans/notification',     [PaymentController::class, 'notification'])->name('payment.notification');
Route::get('/payment/finish-redirect',            [PaymentController::class, 'finishRedirect'])->name('payment.finish-redirect');
Route::get('/download/{token}',                   [PaymentController::class, 'downloadFile'])->name('download.file');
Route::get('/api/order/{code}/status',            [PaymentController::class, 'checkStatus'])->name('payment.check-status');

/* ═══════════════════════════════════════
   BUYER
═══════════════════════════════════════ */
Route::prefix('akun')->name('buyer.')->middleware('auth')->group(function () {
    Route::get('/dashboard', [BuyerController::class, 'dashboard'])->name('dashboard');
});

/* ═══════════════════════════════════════
   SELLER  (URL: /seller/...)
═══════════════════════════════════════ */
Route::prefix('seller')->name('seller.')->middleware('auth')->group(function () {
    Route::get('/dashboard',             [SellerController::class, 'dashboard'])->name('dashboard');
    Route::get('/produk',                [SellerController::class, 'products'])->name('products');
    Route::get('/produk/tambah',         [SellerController::class, 'createProduct'])->name('products.create');
    Route::post('/produk/tambah',        [SellerController::class, 'storeProduct'])->name('products.store');
    Route::get('/produk/{product}/edit', [SellerController::class, 'editProduct'])->name('products.edit');
    Route::put('/produk/{product}',      [SellerController::class, 'updateProduct'])->name('products.update');
    Route::delete('/produk/{product}',   [SellerController::class, 'deleteProduct'])->name('products.delete');
    Route::post('/produk/reorder',       [SellerController::class, 'reorderProducts'])->name('products.reorder');
    Route::get('/pesanan',               [SellerController::class, 'orders'])->name('orders');
    Route::get('/saldo',                 [SellerController::class, 'withdrawals'])->name('withdrawals');
    Route::post('/saldo/tarik',          [SellerController::class, 'requestWithdrawal'])->name('withdrawals.request');
    Route::get('/link-saya',             [SellerController::class, 'links'])->name('links');
    Route::post('/link-saya',            [SellerController::class, 'storeLink'])->name('links.store');
    Route::put('/link-saya/{link}',      [SellerController::class, 'updateLink'])->name('links.update');
    Route::delete('/link-saya/{link}',   [SellerController::class, 'deleteLink'])->name('links.delete');
    Route::post('/link-saya/reorder',    [SellerController::class, 'reorderLinks'])->name('links.reorder');
    Route::get('/pengaturan-toko',       [SellerController::class, 'storeSettings'])->name('settings');
    Route::post('/pengaturan-toko',      [SellerController::class, 'updateStoreSettings'])->name('settings.update');
    Route::post('/akun',                 [SellerController::class, 'updateAccount'])->name('account.update');
    Route::post('/akun/password',        [SellerController::class, 'updatePassword'])->name('password.update');
});

/* ═══════════════════════════════════════
   DASHBOARD ALIAS  (URL: /dashboard/...)
   FULL MIRROR dari seller.* — semua action GET/POST/PUT/DELETE
═══════════════════════════════════════ */
Route::prefix('dashboard')->name('dashboard.')->middleware('auth')->group(function () {
    Route::get('/',                      [SellerController::class, 'dashboard'])->name('index');

    Route::get('/produk',                [SellerController::class, 'products'])->name('products');
    Route::get('/produk/tambah',         [SellerController::class, 'createProduct'])->name('products.create');
    Route::post('/produk/tambah',        [SellerController::class, 'storeProduct'])->name('products.store');
    Route::get('/produk/{product}/edit', [SellerController::class, 'editProduct'])->name('products.edit');
    Route::put('/produk/{product}',      [SellerController::class, 'updateProduct'])->name('products.update');
    Route::delete('/produk/{product}',   [SellerController::class, 'deleteProduct'])->name('products.delete');
    Route::post('/produk/reorder',       [SellerController::class, 'reorderProducts'])->name('products.reorder');

    Route::get('/penjualan',             [SellerController::class, 'orders'])->name('orders');
    Route::get('/pembelian',             [BuyerController::class, 'dashboard'])->name('purchases');

    Route::get('/saldo',                 [SellerController::class, 'withdrawals'])->name('withdrawals');
    Route::post('/saldo/tarik',          [SellerController::class, 'requestWithdrawal'])->name('withdrawals.request');

    Route::get('/link-saya',             [SellerController::class, 'links'])->name('links');
    Route::post('/link-saya',            [SellerController::class, 'storeLink'])->name('links.store');
    Route::put('/link-saya/{link}',      [SellerController::class, 'updateLink'])->name('links.update');
    Route::delete('/link-saya/{link}',   [SellerController::class, 'deleteLink'])->name('links.delete');
    Route::post('/link-saya/reorder',    [SellerController::class, 'reorderLinks'])->name('links.reorder');

    Route::get('/pengaturan-toko',       [SellerController::class, 'storeSettings'])->name('settings');
    Route::post('/pengaturan-toko',      [SellerController::class, 'updateStoreSettings'])->name('settings.update');
    Route::post('/akun',                 [SellerController::class, 'updateAccount'])->name('account.update');
    Route::post('/akun/password',        [SellerController::class, 'updatePassword'])->name('password.update');
});

/* ═══════════════════════════════════════
   ADMIN
═══════════════════════════════════════ */
Route::prefix('admin')->name('admin.')->middleware(['auth', App\Http\Middleware\AdminMiddleware::class])->group(function () {
    Route::get('/dashboard',                      [AdminController::class, 'dashboard'])->name('dashboard');
    Route::get('/sellers',                        [AdminController::class, 'sellers'])->name('sellers');
    Route::post('/sellers/{user}/toggle',         [AdminController::class, 'toggleSeller'])->name('sellers.toggle');
    Route::get('/users',                          [AdminController::class, 'users'])->name('users');
    Route::get('/users/tambah',                   [AdminController::class, 'createUser'])->name('users.create');
    Route::post('/users/tambah',                  [AdminController::class, 'storeUser'])->name('users.store');
    Route::get('/users/{user}/edit',              [AdminController::class, 'editUser'])->name('users.edit');
    Route::put('/users/{user}',                   [AdminController::class, 'updateUser'])->name('users.update');
    Route::delete('/users/{user}',                [AdminController::class, 'deleteUser'])->name('users.delete');
    Route::get('/produk',                         [AdminController::class, 'products'])->name('products');
    Route::post('/produk/{product}/toggle',       [AdminController::class, 'toggleProduct'])->name('products.toggle');
    Route::delete('/produk/{product}',            [AdminController::class, 'deleteProduct'])->name('products.delete');
    Route::get('/pesanan',                        [AdminController::class, 'orders'])->name('orders');
    Route::get('/pesanan/{order}',                [AdminController::class, 'orderDetail'])->name('orders.detail');
    Route::post('/pesanan/{order}/mark-paid',     [AdminController::class, 'markOrderPaid'])->name('orders.mark-paid');
    Route::get('/penarikan',                      [AdminController::class, 'withdrawals'])->name('withdrawals');
    Route::get('/penarikan/{withdrawal}',         [AdminController::class, 'withdrawalDetail'])->name('withdrawals.detail');
    Route::post('/penarikan/{withdrawal}/proses', [AdminController::class, 'processWithdrawal'])->name('withdrawals.process');
    Route::get('/pengaturan',                     [AdminController::class, 'settings'])->name('settings');
    Route::post('/pengaturan',                    [AdminController::class, 'saveSettings'])->name('settings.save');
});
