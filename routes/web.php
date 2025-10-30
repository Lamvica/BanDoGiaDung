<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Http\Request;
use Illuminate\Foundation\Auth\EmailVerificationRequest;
use Illuminate\Support\Facades\Log;

use App\Http\Controllers\CategoryController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\Admin\AdminDashboardController;
use App\Http\Controllers\Admin\AdminCategoryController;
use App\Http\Controllers\Admin\AdminProductController;
use App\Http\Controllers\Admin\AdminProfileController;
use App\Http\Controllers\Admin\OrderController as AdminOrderController;
use App\Http\Controllers\Admin\ReportController;
use App\Http\Controllers\User\UserHomeController;
use App\Http\Controllers\User\UserProductController;
use App\Http\Controllers\User\CartController;
use App\Http\Controllers\User\CouponController;
use App\Http\Controllers\User\OrderController;
use App\Http\Controllers\ReviewController;
use App\Http\Controllers\ChatController;
use App\Http\Controllers\Admin\AdminChatController;
use App\Http\Controllers\Admin\AdminFaqController;
use App\Http\Controllers\ProfileController;

// Public routes
Route::get('/', [UserHomeController::class, 'index'])->name('home');

// Chat routes (public)
Route::prefix('chat')->name('chat.')->group(function () {
    Route::get('/faqs', [ChatController::class, 'getFaqs'])->name('faqs');
    Route::get('/faq/{id}', [ChatController::class, 'getFaqAnswer'])->name('faq');
    Route::post('/send', [ChatController::class, 'sendMessage'])->name('send');
    Route::get('/check-reply/{id}', [ChatController::class, 'checkReply'])->name('check-reply');
    Route::get('/history/{id}', [ChatController::class, 'getChatHistory'])->name('history');
});

// Auth routes
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login']);
Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
Route::post('/register', [AuthController::class, 'register']);
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// User routes
Route::prefix('user')->name('user.')->middleware('prevent.admin')->group(function () {
    Route::get('/', [UserHomeController::class, 'index'])->name('home');
    Route::get('/products', [UserProductController::class, 'index'])->name('products.index');
    Route::get('/products/{id}', [UserProductController::class, 'show'])->name('products.show');
});

// Cart routes (database-based, require login)
Route::middleware(['auth', 'prevent.admin'])->group(function () {
    Route::get('/cart', [CartController::class, 'index'])->name('cart.index');
    Route::post('/cart/add/{id}', [CartController::class, 'add'])->name('cart.add');
    Route::post('/cart/update/{id}', [CartController::class, 'update'])->name('cart.update');
    Route::post('/cart/remove/{id}', [CartController::class, 'remove'])->name('cart.remove');
    Route::post('/cart/clear', [CartController::class, 'clear'])->name('cart.clear');
    Route::get('/cart/count', [CartController::class, 'count'])->name('cart.count');
    // Coupons apply/remove
    Route::post('/coupon/apply', [CouponController::class, 'apply'])->name('coupon.apply');
    Route::post('/coupon/remove', [CouponController::class, 'remove'])->name('coupon.remove');
    // Wishlist routes
    Route::get('/wishlist', [\App\Http\Controllers\User\WishlistController::class, 'index'])->name('wishlist.index');
    Route::post('/wishlist/toggle', [\App\Http\Controllers\User\WishlistController::class, 'toggle'])->name('wishlist.toggle');
    Route::delete('/wishlist/{id}', [\App\Http\Controllers\User\WishlistController::class, 'remove'])->name('wishlist.remove');
});

// Order routes (require login)
Route::middleware(['auth', 'prevent.admin'])->group(function () {
    Route::get('/orders', [OrderController::class, 'index'])->name('user.orders.index');
    Route::get('/orders/{order}', [OrderController::class, 'show'])->name('user.orders.show');
    Route::get('/checkout', [OrderController::class, 'checkout'])->name('user.orders.checkout');
    Route::post('/orders', [OrderController::class, 'store'])->name('user.orders.store');
});

// Review routes (require login)
Route::middleware(['auth', 'prevent.admin'])->group(function () {
    Route::get('/products/{productId}/reviews', [ReviewController::class, 'index'])->name('reviews.index');
    Route::get('/products/{productId}/reviews/create', [ReviewController::class, 'create'])->name('reviews.create');
    Route::post('/products/{productId}/reviews', [ReviewController::class, 'store'])->name('reviews.store');
    Route::get('/reviews/{id}/edit', [ReviewController::class, 'edit'])->name('reviews.edit');
    Route::put('/reviews/{id}', [ReviewController::class, 'update'])->name('reviews.update');
    Route::delete('/reviews/{id}', [ReviewController::class, 'destroy'])->name('reviews.destroy');
    Route::post('/reviews/{id}/helpful', [ReviewController::class, 'toggleHelpful'])->name('reviews.helpful');
    
    // User reviews management
    Route::get('/user/reviews', [ReviewController::class, 'userReviews'])->name('user.reviews.index');
    
    // API routes for AJAX
    Route::get('/api/products/{productId}/reviews', [ReviewController::class, 'getProductReviews'])->name('api.reviews');
    Route::get('/api/products/{productId}/review-stats', [ReviewController::class, 'getReviewStats'])->name('api.review-stats');
});

// Profile routes (require login)
Route::middleware(['auth', 'prevent.admin'])->group(function () {
    // Thông tin cá nhân
    Route::get('/profile', [ProfileController::class, 'show'])->name('profile.show');
    Route::put('/profile', [ProfileController::class, 'update'])->name('profile.update');
    
    // Đổi mật khẩu
    Route::get('/profile/change-password', [ProfileController::class, 'showChangePassword'])->name('profile.change-password');
    Route::post('/profile/change-password', [ProfileController::class, 'changePassword'])->name('profile.change-password.store');
    
    // Quản lý địa chỉ
    Route::get('/profile/addresses', [ProfileController::class, 'addresses'])->name('profile.addresses');
    Route::get('/profile/addresses/create', [ProfileController::class, 'createAddress'])->name('profile.addresses.create');
    Route::post('/profile/addresses', [ProfileController::class, 'storeAddress'])->name('profile.addresses.store');
    Route::get('/profile/addresses/{address}/edit', [ProfileController::class, 'editAddress'])->name('profile.addresses.edit');
    Route::put('/profile/addresses/{address}', [ProfileController::class, 'updateAddress'])->name('profile.addresses.update');
    Route::delete('/profile/addresses/{address}', [ProfileController::class, 'destroyAddress'])->name('profile.addresses.destroy');
    Route::post('/profile/addresses/{address}/set-default', [ProfileController::class, 'setDefaultAddress'])->name('profile.addresses.set-default');
});

// Payment routes
Route::middleware(['auth', 'prevent.admin'])->group(function () {
    Route::get('/payment', [App\Http\Controllers\User\PaymentController::class, 'index'])->name('payment.index');
    Route::get('/payment/checkout', [App\Http\Controllers\User\PaymentController::class, 'checkout'])->name('payment.checkout');
    Route::post('/payment/process', [App\Http\Controllers\User\PaymentController::class, 'process'])->name('payment.process');
    // MoMo ATM routes
    Route::get('/payment/momo', [App\Http\Controllers\User\PaymentController::class, 'momoInit'])->name('payment.momo');
    Route::post('/payment/momo/process', [App\Http\Controllers\User\PaymentController::class, 'momoProcess'])->name('payment.momo.process');
    Route::get('/payment/momo/return', [App\Http\Controllers\User\PaymentController::class, 'momoReturn'])->name('payment.momo.return');
    Route::post('/payment/momo/ipn', [App\Http\Controllers\User\PaymentController::class, 'momoIpn'])->name('payment.momo.ipn');
    // Route for re-payment
    Route::get('/payment/momo/retry/{order}', [App\Http\Controllers\User\PaymentController::class, 'momoRetry'])->name('payment.momo.retry');
});

// Admin routes (protected by middleware) - admins do not require email verification
Route::prefix('admin')->name('admin.')->middleware(['auth', 'admin'])->group(function () {
    Route::get('/', [AdminDashboardController::class, 'index'])->name('dashboard');
    Route::resource('categories', AdminCategoryController::class);
    Route::resource('products', AdminProductController::class);
    
    // Profile routes
    Route::get('/profile', [AdminProfileController::class, 'show'])->name('profile.show');
    Route::get('/profile/edit', [AdminProfileController::class, 'edit'])->name('profile.edit');
    Route::put('/profile', [AdminProfileController::class, 'update'])->name('profile.update');
    
    
    // Order management routes
    Route::resource('orders', AdminOrderController::class)->only(['index', 'show', 'update']);
    Route::patch('/orders/{order}/status', [AdminOrderController::class, 'updateStatus'])->name('orders.update-status');
    // Coupons
    Route::resource('coupons', \App\Http\Controllers\Admin\AdminCouponController::class);
    Route::patch('/coupons/{coupon}/toggle', [\App\Http\Controllers\Admin\AdminCouponController::class, 'toggleActive'])->name('coupons.toggle');
    Route::get('/coupons/quick/free-shipping', [\App\Http\Controllers\Admin\AdminCouponController::class, 'quickFreeShippingForm'])->name('coupons.quick.free_shipping');
    Route::post('/coupons/quick/free-shipping', [\App\Http\Controllers\Admin\AdminCouponController::class, 'quickFreeShippingStore'])->name('coupons.quick.free_shipping.store');
    // Báo cáo
    Route::get('/reports', [ReportController::class, 'index'])->name('reports.index');
    Route::get('/reports/export', [ReportController::class, 'export'])->name('reports.export');
    
    // Quản lý đánh giá
    Route::get('/reviews-stats', [\App\Http\Controllers\Admin\AdminReviewController::class, 'stats'])->name('reviews.stats');
    Route::post('/reviews/{review}/mark-spam', [\App\Http\Controllers\Admin\AdminReviewController::class, 'markAsSpam'])->name('reviews.mark-spam');
    Route::resource('reviews', \App\Http\Controllers\Admin\AdminReviewController::class)->only(['index', 'show']);
    
    // Quản lý chat
    Route::resource('chat', AdminChatController::class)->only(['index', 'show', 'destroy']);
    Route::post('/chat/{id}/reply', [AdminChatController::class, 'reply'])->name('chat.reply');
    Route::patch('/chat/{id}/mark-read', [AdminChatController::class, 'markAsRead'])->name('chat.mark-read');
    Route::get('/chat/unread-count', [AdminChatController::class, 'getUnreadCount'])->name('chat.unread-count');
    Route::post('/chat/bulk-delete', [AdminChatController::class, 'bulkDelete'])->name('chat.bulk-delete');
    
    // Quản lý FAQ
    Route::resource('faq', AdminFaqController::class);
    Route::patch('/faq/{id}/toggle', [AdminFaqController::class, 'toggle'])->name('faq.toggle');
    
    // Quản lý người dùng
    Route::resource('users', \App\Http\Controllers\Admin\AdminUserController::class);
    Route::patch('/users/{user}/toggle-role', [\App\Http\Controllers\Admin\AdminUserController::class, 'toggleRole'])->name('users.toggle-role');
    Route::post('/users/{user}/reset-password', [\App\Http\Controllers\Admin\AdminUserController::class, 'resetPassword'])->name('users.reset-password');
});

// Legacy routes (redirect to admin)
Route::get('/categories', function() {
    return redirect()->route('admin.categories.index');
});
Route::get('/products', function() {
    return redirect()->route('admin.products.index');
});

//  Hiển thị thông báo xác thực email
Route::get('/email/verify', function () {
    return view('auth.verify-email');
})->middleware('auth')->name('verification.notice');

//  Xử lý link xác nhận (từ email)
Route::get('/email/verify/{id}/{hash}', function (EmailVerificationRequest $request) {
    $request->fulfill();
    return redirect()->route('home'); // Redirect về trang chủ hợp lệ
})->middleware(['auth', 'signed'])->name('verification.verify');

//  Gửi lại email xác nhận
Route::post('/email/verification-notification', function (Request $request) {
    try {
        $request->user()->sendEmailVerificationNotification();
        return back()->with('message', 'Verification link sent!');
    } catch (\Throwable $e) {
        Log::error('Failed to send verification email', [
            'user_id' => optional($request->user())->id,
            'error' => $e->getMessage(),
        ]);
        return back()->with('error', 'Không thể gửi email xác thực. Vui lòng cấu hình mail hoặc thử lại sau.');
    }
})->middleware(['auth', 'throttle:6,1'])->name('verification.send');
