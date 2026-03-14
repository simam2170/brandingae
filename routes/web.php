<?php

use App\Http\Controllers\SearchController;
use App\Http\Controllers\Admin\DashboardController as AdminDashboardController;
use App\Http\Controllers\Auth\AdminAuthController;
use App\Http\Controllers\Auth\MitraAuthController;
use App\Http\Controllers\Auth\MitraResetPasswordController;
use App\Http\Controllers\Auth\UserAuthController;
use App\Http\Controllers\Auth\UserResetPasswordController;
use App\Http\Controllers\Mitra\LayananController;
use App\Http\Controllers\Mitra\MitraProfileController;
use App\Mail\WelcomeMail;
use Illuminate\Support\Facades\Mail;
use App\Http\Controllers\LandingPageController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| DEFAULT REDIRECT
|--------------------------------------------------------------------------
*/

Route::get('/', [LandingPageController::class, 'index'])->name('beranda');

Route::get('/tentang-kami', function () {
    return "Halaman Tentang Kami (Placeholder)";
})->name('tentangkami');

Route::get('/layanan', function () {
    return "Halaman Layanan Public (Placeholder)";
})->name('layanan');

Route::get('/kontak', function () {
    return "Halaman Kontak (Placeholder)";
})->name('kontak');

Route::get('/search', [SearchController::class, 'index'])->name('search');

// API for real-time stats
Route::get('/api/stats', [LandingPageController::class, 'getStats'])->name('api.stats');

// Fallback 'login' route required by Laravel's auth exception handler.
// Redirects to the user login page by default.
Route::get('/login', function () {
    return redirect()->route('user.login');
})->name('login');



/*
|--------------------------------------------------------------------------
| MITRA ROUTES EXTENSION
|--------------------------------------------------------------------------
*/
// Inside mitra middleware group (dynamically added context)
// Note: I am editing the previous block to add pendapatan route
// But since I can't jump around easily, I'll add the 'beranda' name first.
// Wait, I should do two replaces to be safe.
// First replace: Add name('beranda')


/*
|--------------------------------------------------------------------------
| BERANDA (ONLY)
|--------------------------------------------------------------------------
*/
Route::get('/mitra', [LandingPageController::class, 'mitra'])->name('mitra');
Route::get('/pelanggan', [LandingPageController::class, 'pelanggan'])->name('pelanggan');


/*
|--------------------------------------------------------------------------
| ADMIN ROUTES
|--------------------------------------------------------------------------
*/
Route::prefix('admin')->name('admin.')->group(function () {

    // Guest Routes
    Route::middleware('guest:admin')->group(function () {
        Route::get('/login', [AdminAuthController::class, 'login'])->name('login');
        Route::post('/login', [AdminAuthController::class, 'authenticate'])->name('authenticate');
    });

    // Auth Routes
    Route::middleware('admin')->group(function () {
        Route::get('/dashboard', [AdminDashboardController::class, 'index'])->name('dashboard');
        Route::post('/logout', [AdminAuthController::class, 'logout'])->name('logout');

        Route::get('/mitra', [\App\Http\Controllers\Admin\MitraController::class, 'index'])->name('mitras.index');
        Route::get('/mitra/{id}', [\App\Http\Controllers\Admin\MitraController::class, 'show'])->name('mitras.show');
        Route::post('/mitra/{id}/approve', [\App\Http\Controllers\Admin\MitraController::class, 'approve'])->name('mitra.approve');
        Route::post('/mitra/{id}/reject', [\App\Http\Controllers\Admin\MitraController::class, 'reject'])->name('mitra.reject');

        // User Management
        Route::get('/users', [\App\Http\Controllers\Admin\UserController::class, 'index'])->name('users.index');
        Route::get('/users/{id}', [\App\Http\Controllers\Admin\UserController::class, 'show'])->name('users.show');
        Route::post('/users/{id}/block', [\App\Http\Controllers\Admin\UserController::class, 'block'])->name('users.block');
        Route::post('/users/{id}/unblock', [\App\Http\Controllers\Admin\UserController::class, 'unblock'])->name('users.unblock');

        // Orders
        Route::get('/orders', [\App\Http\Controllers\Admin\OrderController::class, 'index'])->name('orders.index');
        Route::get('/orders/{id}', [\App\Http\Controllers\Admin\OrderController::class, 'show'])->name('orders.show');
        Route::post('/orders/{id}/approve', [\App\Http\Controllers\Admin\OrderController::class, 'approve'])->name('orders.approve');
        Route::post('/orders/{id}/reject', [\App\Http\Controllers\Admin\OrderController::class, 'reject'])->name('orders.reject');

        // Transactions & Withdrawals
        Route::get('/transactions', [\App\Http\Controllers\Admin\TransactionController::class, 'index'])->name('transactions.index');
        Route::get('/transactions/export', [\App\Http\Controllers\Admin\TransactionController::class, 'export'])->name('transactions.export');
        Route::post('/withdrawals/{id}/approve', [\App\Http\Controllers\Admin\TransactionController::class, 'approveWithdrawal'])->name('withdrawals.approve');
        Route::post('/withdrawals/{id}/reject', [\App\Http\Controllers\Admin\TransactionController::class, 'rejectWithdrawal'])->name('withdrawals.reject');
    });

});

/*
|--------------------------------------------------------------------------
| USER ROUTES
|--------------------------------------------------------------------------
*/
Route::prefix('user')->name('user.')->group(function () {

    // Guest Routes
    Route::middleware('guest:web')->group(function () {
        Route::get('/login', [UserAuthController::class, 'login'])->name('login');
        Route::post('/login', [UserAuthController::class, 'authenticate'])->name('authenticate');
        Route::get('/register', [UserAuthController::class, 'register'])->name('register');
        Route::post('/register', [UserAuthController::class, 'store'])->name('store');

        Route::get('/forgot-password', [UserResetPasswordController::class, 'showLinkRequestForm'])->name('password.request');
        Route::post('/forgot-password', [UserResetPasswordController::class, 'sendResetLinkEmail'])->name('password.email');
        Route::get('/reset-password/{token}', [UserResetPasswordController::class, 'showResetForm'])->name('password.reset');
        Route::post('/reset-password', [UserResetPasswordController::class, 'reset'])->name('password.update');

        // Old placeholder route removed
        // Route::get('/reset-password', function () {
        //     return view('userlogin.reset-password');
        // })->name('reset.password');
    });

    // Auth Routes
    Route::middleware('auth:web')->group(function () {
        Route::get('/dashboard', [\App\Http\Controllers\User\DashboardController::class, 'index'])->name('dashboard');

        // Layanan & Mitra
        Route::get('/mitra/{id}', [\App\Http\Controllers\User\JaringanController::class, 'show'])->name('mitra');
        Route::get('/layanan/{id}', [\App\Http\Controllers\User\LayananController::class, 'show'])->name('layanan.show');

        // Keranjang (Cart)
        Route::get('/keranjang', [\App\Http\Controllers\User\CartController::class, 'index'])->name('keranjang');
        Route::post('/cart/add', [\App\Http\Controllers\User\CartController::class, 'store'])->name('cart.add');
        Route::patch('/cart/update/{id}', [\App\Http\Controllers\User\CartController::class, 'update'])->name('cart.update');
        Route::delete('/cart/delete/{id}', [\App\Http\Controllers\User\CartController::class, 'destroy'])->name('cart.delete');

        // Checkout
        Route::get('/checkout', [\App\Http\Controllers\User\UserOrderController::class, 'checkout'])->name('checkout');
        Route::post('/checkout', [\App\Http\Controllers\User\UserOrderController::class, 'store'])->name('checkout.store');

        // Pesanan (Orders) & Invoice
        Route::get('/pesanan', [\App\Http\Controllers\User\UserOrderController::class, 'index'])->name('pesanan'); // Changed from PesananController to UserOrderController
        Route::get('/invoice/{id}', [\App\Http\Controllers\User\UserOrderController::class, 'show'])->name('invoice');
        Route::post('/payment/{id}/upload', [\App\Http\Controllers\User\UserOrderController::class, 'uploadPayment'])->name('payment.upload');
        Route::post('/order/{id}/cancel', [\App\Http\Controllers\User\UserOrderController::class, 'cancel'])->name('order.cancel');

        // Profile
        Route::get('/profile', [\App\Http\Controllers\User\ProfileController::class, 'index'])->name('profile');
        Route::put('/profile', [\App\Http\Controllers\User\ProfileController::class, 'update'])->name('profile.update');

        // Reviews
        Route::post('/review/{orderId}', [\App\Http\Controllers\User\UserReviewController::class, 'store'])->name('review.store');

        Route::post('/logout', [UserAuthController::class, 'logout'])->name('logout');
    });
});

/*
|--------------------------------------------------------------------------
| MITRA ROUTES
|--------------------------------------------------------------------------
*/
Route::prefix('mitra')->name('mitra.')->group(function () {

    // Registration Routes (Accessible always)
    Route::get('/register', [MitraAuthController::class, 'register'])->name('register');
    Route::post('/register', [MitraAuthController::class, 'store'])->name('store');

    // Guest Routes
    Route::middleware('guest:mitra')->group(function () {
        Route::get('/login', [MitraAuthController::class, 'login'])->name('login');
        Route::post('/login', [MitraAuthController::class, 'authenticate'])->name('authenticate');

        Route::get('/forgot-password', [MitraResetPasswordController::class, 'showLinkRequestForm'])->name('password.request');
        Route::post('/forgot-password', [MitraResetPasswordController::class, 'sendResetLinkEmail'])->name('password.email');
        Route::get('/reset-password/{token}', [MitraResetPasswordController::class, 'showResetForm'])->name('password.reset');
        Route::post('/reset-password', [MitraResetPasswordController::class, 'reset'])->name('password.update');

        // Old placeholder route removed
        // Route::get('/forgot-password', function () {
        //     return view('mitralogin.forgot-password');
        // })->name('forgot');
    });

    // Auth Routes
    Route::middleware('mitra')->group(function () {
        Route::get('/dashboard', [\App\Http\Controllers\Mitra\MitraDashboardController::class, 'index'])->name('dashboard');

        // Placeholder Routes for Dashboard Links
        Route::get('/profil', [MitraProfileController::class, 'edit'])->name('profil');
        Route::put('/profil', [MitraProfileController::class, 'update'])->name('profil.update');

        Route::get('/layanan', [LayananController::class, 'index'])->name('layanan');
        Route::post('/layanan', [LayananController::class, 'store'])->name('layanan.store');
        Route::put('/layanan/{layanan}', [LayananController::class, 'update'])->name('layanan.update');
        Route::delete('/layanan/{layanan}', [LayananController::class, 'destroy'])->name('layanan.destroy');

        Route::get('/pesanan', [\App\Http\Controllers\Mitra\PesananController::class, 'index'])->name('pesanan');
        Route::get('/pesanan/{id}', [\App\Http\Controllers\Mitra\PesananController::class, 'show'])->name('pesanan.show');
        Route::post('/pesanan/{id}/complete', [\App\Http\Controllers\Mitra\PesananController::class, 'complete'])->name('pesanan.complete');
        Route::post('/pesanan/{id}/post', [\App\Http\Controllers\Mitra\PesananController::class, 'storePost'])->name('pesanan.post');

        Route::get('/pendapatan', [\App\Http\Controllers\Mitra\PendapatanController::class, 'index'])->name('pendapatan');
        Route::post('/withdraw', [\App\Http\Controllers\Mitra\PendapatanController::class, 'withdraw'])->name('withdraw');

        // Notifikasi
        Route::post('/notifications/mark-as-read', [\App\Http\Controllers\Mitra\NotificationController::class, 'markAsRead'])->name('notifications.markAsRead');

        Route::post('/logout', [MitraAuthController::class, 'logout'])->name('logout');
    });

});


route::get('/send-welcome-mail', function () {
    Mail::to('aaa@email.com')->send(new WelcomeMail());
});

Route::get('/debug-bidang', function () {
    return \App\Models\BidangUsaha::pluck('nama');
});


// ═══════════════════════════════════════════════════════════════
// SUPPORT CHAT — PELANGGAN (web guard only)
// ═══════════════════════════════════════════════════════════════
Route::middleware(['auth:web'])->prefix('chat')->name('chat.web.')->group(function () {
    Route::get('/messages', [App\Http\Controllers\SupportChatController::class, 'userGetMessages'])->name('messages');
    Route::get('/unread', [App\Http\Controllers\SupportChatController::class, 'userGetUnread'])->name('unread');
    Route::post('/send', [App\Http\Controllers\SupportChatController::class, 'userSendMessage'])->name('send');
});

// ═══════════════════════════════════════════════════════════════
// SUPPORT CHAT — MITRA (mitra guard only)
// ═══════════════════════════════════════════════════════════════
Route::middleware(['auth:mitra'])->prefix('mitra/chat')->name('chat.mitra.')->group(function () {
    Route::get('/messages', [App\Http\Controllers\SupportChatController::class, 'mitraGetMessages'])->name('messages');
    Route::get('/unread', [App\Http\Controllers\SupportChatController::class, 'mitraGetUnread'])->name('unread');
    Route::post('/send', [App\Http\Controllers\SupportChatController::class, 'mitraSendMessage'])->name('send');
});

// ═══════════════════════════════════════════════════════════════
// ADMIN CHAT HUB (admin guard only)
// ═══════════════════════════════════════════════════════════════
Route::middleware(['auth:admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/chat-hub', [App\Http\Controllers\SupportChatController::class, 'adminIndex'])->name('chat.index');
    Route::get('/chat-hub/conversations', [App\Http\Controllers\SupportChatController::class, 'adminGetConversations'])->name('chat.conversations');
    Route::get('/chat-hub/{id}/messages', [App\Http\Controllers\SupportChatController::class, 'adminGetMessages'])->name('chat.messages');
    Route::post('/chat-hub/{id}/reply', [App\Http\Controllers\SupportChatController::class, 'adminReply'])->name('chat.reply');
    Route::get('/laporan-konten', [App\Http\Controllers\Admin\OrderPostController::class, 'index'])->name('order-posts.index');
});
