<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;

// Controllers
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\CheckoutController;
use App\Http\Controllers\Buyer\OrderController as BuyerOrders;
use App\Http\Controllers\Buyer\ChatController as BuyerChat; // BUYER CHAT
use App\Http\Controllers\Seller\DashboardController as SellerDashboard;
use App\Http\Controllers\Seller\ProductController as SellerProduct;
use App\Http\Controllers\Seller\OrderController as SellerOrder;
use App\Http\Controllers\Seller\StoreController;
use App\Http\Controllers\Seller\ChatController as SellerChat;
use App\Http\Controllers\ShopController;
use App\Http\Controllers\Auth\GoogleAuthController;
use App\Http\Controllers\NotificationController;   // NOTIFIKASI USER
use App\Http\Controllers\ProductReviewController;  // ULASAN PRODUK

/*
|--------------------------------------------------------------------------
| LANDING / TENTANG KAMI (Frontend)
|--------------------------------------------------------------------------
|
| Halaman utama (company.blade.php). TANPA middleware auth,
| jadi bisa diakses guest maupun user login.
| Ini sekarang jadi root '/' SEKALIGUS bernama 'company'.
*/
Route::view('/', 'company')->name('company');

/*
|--------------------------------------------------------------------------
| OPTIONAL: alias /company kalau masih ada link lama
|--------------------------------------------------------------------------
*/
Route::redirect('/company', '/')->name('company.alias');

/*
|--------------------------------------------------------------------------
| CATALOG USER (Frontend) - Beranda Katalog / Jelajahi Campify
|--------------------------------------------------------------------------
|
| Ini dipakai untuk "Beranda" di navbar katalog.
| Filter pakai query string:
|   /katalog?q=...&category=...
*/
Route::get('/katalog', [ShopController::class, 'userCatalog'])
    ->name('catalog.user');

/*
|--------------------------------------------------------------------------
| AUTH (Breeze/Fortify)
|--------------------------------------------------------------------------
|
| Semua route login, register, logout, reset password, dll ada di sini.
*/
require __DIR__ . '/auth.php';

/*
|--------------------------------------------------------------------------
| GOOGLE OAUTH
|--------------------------------------------------------------------------
*/
Route::get('/auth/google/redirect', [GoogleAuthController::class, 'redirect'])
    ->name('auth.google.redirect');

Route::get('/auth/google/callback', [GoogleAuthController::class, 'callback'])
    ->name('auth.google.callback');

/*
|--------------------------------------------------------------------------
| PUBLIC Shop Routes
|--------------------------------------------------------------------------
|
| INI route CANON untuk menu "Produk" di navbar:
|   - route('shop.index')  => halaman list produk penuh (filter kiri + grid)
|   - route('shop.show')   => detail satu produk
|
| Semua link "Produk" / "Lihat semua produk" di Blade
| seharusnya diarahkan ke route('shop.index').
*/
Route::get('/shop', [ShopController::class, 'index'])->name('shop.index');
Route::get('/produk/{product}', [ShopController::class, 'show'])->name('shop.show');

/*
|--------------------------------------------------------------------------
| DASHBOARD (auth + verified)
|--------------------------------------------------------------------------
|
| Banyak stack auth redirect ke route bernama "dashboard" setelah login.
| DI SINI kita bikin CONDITIONAL:
| - Kalau user sudah punya toko -> seller.dashboard
| - Kalau belum punya toko -> company
*/
Route::get('/dashboard', function () {
    $user = Auth::user();

    // Safety: kalau entah kenapa kepanggil tanpa user, lempar ke company
    if (! $user) {
        return redirect()->route('company');
    }

    // ASUMSI: di model User ada relasi hasOne store()
    if ($user->store()->exists()) {
        return redirect()->route('seller.dashboard');
    }

    // Belum punya toko -> tetap di halaman company
    return redirect()->route('company');
})->middleware(['auth', 'verified'])->name('dashboard');

/*
|--------------------------------------------------------------------------
| AUTHENTICATED USER
|--------------------------------------------------------------------------
|
| Semua route di blok ini butuh user login.
*/
Route::middleware('auth')->group(function () {

    /*
    |----------------------------------------------------------------------
    | PROFILE USER
    |----------------------------------------------------------------------
    */
    Route::get('/profile', [ProfileController::class, 'edit'])
        ->name('profile.edit');

    Route::patch('/profile', [ProfileController::class, 'update'])
        ->name('profile.update');

    Route::delete('/profile', [ProfileController::class, 'destroy'])
        ->name('profile.destroy');

    /*
    |----------------------------------------------------------------------
    | SECURITY & LOGIN (Keamanan akun)
    |----------------------------------------------------------------------
    */
    Route::get('/keamanan-login', [ProfileController::class, 'security'])
        ->name('security.index');

    /*
    |----------------------------------------------------------------------
    | BUYER CHAT (User -> Penjual)
    |----------------------------------------------------------------------
    |
    | Dipakai di Blade buyer.chat.index:
    | - route('chat.index.buyer')
    | - route('chat.send.buyer', ['thread' => $activeThread->id])
    | - (opsional) route('chat.start.buyer', ['store' => $storeId])
    */
    Route::get('/chat', [BuyerChat::class, 'index'])
        ->name('chat.index.buyer');

    // Kirim pesan pada thread yang sedang aktif
    Route::post('/chat/send/{thread}', [BuyerChat::class, 'send'])
        ->name('chat.send.buyer');

    // Opsional: mulai chat dari store (tombol "Chat Penjual" di produk/pesanan)
    Route::get('/chat/start/{store}', [BuyerChat::class, 'start'])
        ->name('chat.start.buyer');

    /*
    |----------------------------------------------------------------------
    | CART
    |----------------------------------------------------------------------
    */
    Route::post('/cart/add/{product}', [CartController::class, 'add'])
        ->name('cart.add');

    Route::get('/cart', [CartController::class, 'index'])
        ->name('cart.index');

    Route::patch('/cart/{item}', [CartController::class, 'update'])
        ->name('cart.update');

    Route::delete('/cart/{item}', [CartController::class, 'destroy'])
        ->name('cart.destroy');

    /*
    |----------------------------------------------------------------------
    | CHECKOUT & PEMBAYARAN (Step 2 & 3)
    |----------------------------------------------------------------------
    */
    Route::get('/checkout', [CheckoutController::class, 'create'])
        ->name('checkout.create');

    Route::post('/checkout', [CheckoutController::class, 'store'])
        ->name('checkout.store');

    Route::get('/checkout/payment/{order}', [CheckoutController::class, 'payment'])
        ->name('checkout.payment');

    /*
    |----------------------------------------------------------------------
    | BUYER ORDERS – "PESANAN SAYA"
    |----------------------------------------------------------------------
    */
    Route::get('/orders', [BuyerOrders::class, 'index'])
        ->name('orders.index.buyer');

    Route::get('/orders/{order}', [BuyerOrders::class, 'show'])
        ->name('orders.show.buyer');

    Route::patch('/orders/{order}/pay', [BuyerOrders::class, 'pay'])
        ->name('orders.pay.buyer');

    Route::delete('/orders/{order}', [BuyerOrders::class, 'destroy'])
        ->name('orders.destroy.buyer');

    /*
    |----------------------------------------------------------------------
    | ULASAN PRODUK
    |----------------------------------------------------------------------
    */
    Route::post('/produk/{product}/reviews', [ProductReviewController::class, 'store'])
        ->name('reviews.store');

    Route::put('/produk/{product}/reviews/{review}', [ProductReviewController::class, 'update'])
        ->name('reviews.update');

    Route::delete('/produk/{product}/reviews/{review}', [ProductReviewController::class, 'destroy'])
        ->name('reviews.destroy');

    /*
    |----------------------------------------------------------------------
    | NOTIFIKASI USER
    |----------------------------------------------------------------------
    */
    Route::get('/notifikasi', [NotificationController::class, 'index'])
        ->name('notifications.index');

    Route::post('/notifikasi/read-all', [NotificationController::class, 'markAllRead'])
        ->name('notifications.readAll');

    /*
    |----------------------------------------------------------------------
    | BUKA TOKO BARU (first time create store)
    |----------------------------------------------------------------------
    */
    Route::get('/buka-toko', [StoreController::class, 'create'])
        ->name('store.create');

    Route::post('/buka-toko', [StoreController::class, 'store'])
        ->name('store.store');
});

/*
|--------------------------------------------------------------------------
| SELLER
|--------------------------------------------------------------------------
|
| Semua yang berhubungan dengan pengelolaan toko (setelah toko ada).
| Prefix URL: /seller/...
| Nama route: seller.*
*/
Route::middleware('auth')->prefix('seller')->name('seller.')->group(function () {

    // Dashboard seller
    Route::get('/dashboard', [SellerDashboard::class, 'index'])
        ->name('dashboard');

    // Produk seller (CRUD)
    Route::resource('produk', SellerProduct::class)
        ->parameters(['produk' => 'product'])
        ->names([
            'index'   => 'products.index',
            'create'  => 'products.create',
            'store'   => 'products.store',
            'show'    => 'products.show',
            'edit'    => 'products.edit',
            'update'  => 'products.update',
            'destroy' => 'products.destroy',
        ]);

    // Pesanan ke toko
    Route::get('/orders', [SellerOrder::class, 'index'])
        ->name('orders.index');

    Route::get('/orders/{order}', [SellerOrder::class, 'show'])
        ->name('orders.show');

    Route::patch('/orders/{order}/status', [SellerOrder::class, 'updateStatus'])
        ->name('orders.updateStatus');

    // Chat seller
    Route::get('/chat', [SellerChat::class, 'index'])
        ->name('chat.index');

    /*
    |----------------------------------------------------------------------
    | PROFIL TOKO (edit/update store yang sudah ada)
    |----------------------------------------------------------------------
    */
    Route::get('/store/edit', [StoreController::class, 'edit'])
        ->name('store.edit');

    Route::put('/store/update', [StoreController::class, 'update'])
        ->name('store.update');
});

/*
|--------------------------------------------------------------------------
| FALLBACK
|--------------------------------------------------------------------------
*/
Route::fallback(function () {
    return redirect()->route('company');
});
