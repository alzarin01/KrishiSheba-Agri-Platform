<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\MarketplaceController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\CheckoutController;
use App\Http\Controllers\FarmerDashboardController;
use App\Http\Controllers\BuyerDashboardController;
use App\Http\Controllers\ExpertDashboardController;
use App\Http\Controllers\AdminDashboardController;
use App\Http\Controllers\SuppliesController;
use App\Http\Controllers\ArticleController;
use App\Http\Controllers\ChatController;
use App\Http\Controllers\PaymentController;
use App\Http\Controllers\NotificationController;
use App\Http\Controllers\AdminMarketPriceController;

/*
|--------------------------------------------------------------------------
| Web Routes - KrishiSheba (কৃষিসেবা)
|--------------------------------------------------------------------------
*/

// Language Switcher
Route::get('/lang/{locale}', [HomeController::class, 'setLocale'])->name('lang.switch');

// Public Pages
Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/weather', [HomeController::class, 'weather'])->name('weather');
Route::post('/weather', [HomeController::class, 'storeWeather'])->middleware('throttle:30,1')->name('weather.store');
Route::get('/market-prices', [HomeController::class, 'marketPrices'])->name('market.prices');
Route::view('/photo-credits', 'photo-credits')->name('photo.credits');
Route::get('/ai-scanner', [HomeController::class, 'aiScanner'])->name('ai.scanner');
Route::post('/ai-scanner', [HomeController::class, 'processAiScan'])->middleware('throttle:20,1')->name('ai.scan.process');

// Marketplace
Route::get('/marketplace', [MarketplaceController::class, 'index'])->name('marketplace.index');
Route::get('/marketplace/{id}', [MarketplaceController::class, 'show'])->name('marketplace.show');

// Farming Supplies
Route::get('/supplies', [SuppliesController::class, 'index'])->name('supplies.index');
Route::get('/supplies/{id}', [SuppliesController::class, 'show'])->name('supplies.show');

// Knowledge Hub & Articles
Route::get('/articles', [ArticleController::class, 'index'])->name('articles.index');
Route::middleware('auth')->group(function () {
    Route::get('/articles/{id}', [ArticleController::class, 'show'])->name('articles.show');
    Route::get('/articles/{id}/download', [ArticleController::class, 'downloadGuide'])->name('articles.download');
});

// Shopping Cart
Route::get('/cart', [CartController::class, 'index'])->name('cart.index');
Route::post('/cart/add', [CartController::class, 'add'])->name('cart.add');
Route::post('/cart/update/{id}', [CartController::class, 'update'])->name('cart.update');
Route::post('/cart/remove/{id}', [CartController::class, 'remove'])->name('cart.remove');
Route::post('/cart/clear', [CartController::class, 'clear'])->name('cart.clear');

// Authentication
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->middleware('throttle:10,1');
Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
Route::post('/register', [AuthController::class, 'register']);
Route::get('/forgot-password', [AuthController::class, 'showForgotPassword'])->name('password.request');
Route::post('/forgot-password', [AuthController::class, 'sendResetLink'])->middleware('throttle:5,1')->name('password.email');
Route::get('/reset-password/{token}', [AuthController::class, 'showResetPassword'])->name('password.reset');
Route::post('/reset-password', [AuthController::class, 'resetPassword'])->middleware('throttle:10,1')->name('password.update');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// Payment gateway callbacks: posted by SSLCommerz from another site, so they run without
// session or CSRF. PaymentController re-checks every payment with SSLCommerz.
Route::post('/payment/callback/{result}', [PaymentController::class, 'callback'])
    ->whereIn('result', ['success', 'fail', 'cancel', 'ipn'])
    ->withoutMiddleware('web')
    ->name('payment.callback');

// Authenticated Common Routes
Route::middleware('auth')->group(function () {
    Route::get('/profile', [AuthController::class, 'profile'])->name('profile');
    Route::post('/profile', [AuthController::class, 'updateProfile'])->name('profile.update');
    Route::post('/marketplace/{id}/review', [MarketplaceController::class, 'storeReview'])->name('marketplace.review');

    // Checkout & Order Tracking
    Route::get('/checkout', [CheckoutController::class, 'showCheckout'])->name('checkout.index');
    Route::post('/checkout', [CheckoutController::class, 'processCheckout'])->name('checkout.process');
    Route::get('/orders/{id}/tracking', [CheckoutController::class, 'trackOrder'])->name('order.tracking');
    Route::post('/orders/{id}/cancel', [CheckoutController::class, 'cancelOrder'])->name('order.cancel');

    // Online payment
    Route::post('/orders/{id}/pay', [PaymentController::class, 'payOrder'])->name('order.pay');
    Route::get('/payment/result/{trxId}', [PaymentController::class, 'result'])->name('payment.result');

    // Notifications
    Route::get('/notifications', [NotificationController::class, 'index'])->name('notifications.index');
    Route::post('/notifications/read-all', [NotificationController::class, 'readAll'])->name('notifications.read-all');
    Route::get('/notifications/{id}', [NotificationController::class, 'open'])->name('notifications.open');

    // Live Chat AJAX & Real-time API
    Route::get('/api/chat/messages', [ChatController::class, 'getMessages'])->name('api.chat.messages');
    Route::post('/api/chat/send', [ChatController::class, 'sendMessage'])->name('api.chat.send');
    Route::post('/api/chat/read', [ChatController::class, 'markRead'])->name('api.chat.read');
    Route::get('/api/chat/unread', [ChatController::class, 'unreadSummary'])->name('api.chat.unread');
});

// Farmer Routes
Route::middleware(['auth', 'role:farmer'])->prefix('farmer')->name('farmer.')->group(function () {
    Route::get('/dashboard', [FarmerDashboardController::class, 'index'])->name('dashboard');
    Route::get('/crops', [FarmerDashboardController::class, 'crops'])->name('crops');
    Route::get('/crops/create', [FarmerDashboardController::class, 'createCrop'])->name('crops.create');
    Route::post('/crops', [FarmerDashboardController::class, 'storeCrop'])->name('crops.store');
    Route::get('/crops/{id}/edit', [FarmerDashboardController::class, 'editCrop'])->name('crops.edit');
    Route::post('/crops/{id}', [FarmerDashboardController::class, 'updateCrop'])->name('crops.update');
    Route::post('/crops/{id}/delete', [FarmerDashboardController::class, 'deleteCrop'])->name('crops.delete');
    Route::get('/orders', [FarmerDashboardController::class, 'orders'])->name('orders');
    Route::post('/orders/{orderId}/status', [FarmerDashboardController::class, 'updateOrderStatus'])->name('orders.status');
    Route::post('/order-items/{orderItemId}/status', [FarmerDashboardController::class, 'updateOrderItemStatus'])->name('order-items.status');

    // 7-Day Consultation Pass
    Route::get('/consultation/pass', [FarmerDashboardController::class, 'consultationPass'])->name('consultation.pass');
    Route::post('/consultation/pass', [FarmerDashboardController::class, 'processConsultationPass'])->name('consultation.pass.process');
    Route::post('/consultation/pass/online', [PaymentController::class, 'payPass'])->name('consultation.pass.online');
    Route::post('/consultation/{id}/rate', [FarmerDashboardController::class, 'rateExpert'])->whereNumber('id')->name('advice.rate');

    // Consultation Q&A & Live Chat
    Route::get('/consultation', [FarmerDashboardController::class, 'adviceRequests'])->name('advice');
    Route::middleware('consultation')->group(function () {
        Route::get('/consultation/ask', [FarmerDashboardController::class, 'askExpert'])->name('advice.ask');
        Route::post('/consultation/ask', [FarmerDashboardController::class, 'storeAdviceRequest'])->name('advice.store');
        Route::get('/chat', [FarmerDashboardController::class, 'chat'])->name('chat');
    });
});

// Buyer Routes
Route::middleware(['auth', 'role:buyer'])->prefix('buyer')->name('buyer.')->group(function () {
    Route::get('/dashboard', [BuyerDashboardController::class, 'index'])->name('dashboard');
    Route::get('/orders', [BuyerDashboardController::class, 'orders'])->name('orders');
});

// Agricultural Expert Routes
Route::middleware(['auth', 'role:expert'])->prefix('expert')->name('expert.')->group(function () {
    Route::get('/dashboard', [ExpertDashboardController::class, 'index'])->name('dashboard');
    Route::get('/queries', [ExpertDashboardController::class, 'queries'])->name('queries');
    Route::get('/queries/{id}', [ExpertDashboardController::class, 'showQuery'])->name('queries.show');
    Route::post('/queries/{id}/reply', [ExpertDashboardController::class, 'replyQuery'])->name('queries.reply');
    Route::get('/chat', [ExpertDashboardController::class, 'chat'])->name('chat');

    Route::get('/articles', [ExpertDashboardController::class, 'articles'])->name('articles');
    Route::get('/articles/create', [ExpertDashboardController::class, 'createArticle'])->name('articles.create');
    Route::post('/articles', [ExpertDashboardController::class, 'storeArticle'])->name('articles.store');
});

// Admin Routes
Route::middleware(['auth', 'role:admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/dashboard', [AdminDashboardController::class, 'index'])->name('dashboard');
    Route::get('/crops/moderation', [AdminDashboardController::class, 'cropModeration'])->name('crops.moderation');
    Route::post('/crops/{id}/approve', [AdminDashboardController::class, 'approveCrop'])->name('crops.approve');
    Route::post('/crops/{id}/reject', [AdminDashboardController::class, 'rejectCrop'])->name('crops.reject');

    Route::get('/supplies', [AdminDashboardController::class, 'supplies'])->name('supplies');
    Route::get('/supplies/create', [AdminDashboardController::class, 'createSupply'])->name('supplies.create');
    Route::post('/supplies', [AdminDashboardController::class, 'storeSupply'])->name('supplies.store');
    Route::get('/supplies/{id}/edit', [AdminDashboardController::class, 'editSupply'])->name('supplies.edit');
    Route::post('/supplies/{id}', [AdminDashboardController::class, 'updateSupply'])->name('supplies.update');
    Route::post('/supplies/{id}/delete', [AdminDashboardController::class, 'deleteSupply'])->name('supplies.delete');

    Route::get('/orders', [AdminDashboardController::class, 'orders'])->name('orders');
    Route::post('/order-items/{id}/status', [AdminDashboardController::class, 'updateSupplyItemStatus'])->name('order-items.status');

    Route::get('/market-prices', [AdminMarketPriceController::class, 'index'])->name('market-prices');
    Route::post('/market-prices', [AdminMarketPriceController::class, 'store'])->name('market-prices.store');
    Route::post('/market-prices/{id}/delete', [AdminMarketPriceController::class, 'destroy'])->name('market-prices.delete');

    Route::get('/payments', [AdminDashboardController::class, 'payments'])->name('payments');
    Route::post('/payments/{id}/verify', [AdminDashboardController::class, 'verifyPayment'])->name('payments.verify');
    Route::post('/payments/{id}/reject', [AdminDashboardController::class, 'rejectPayment'])->name('payments.reject');
    Route::get('/users', [AdminDashboardController::class, 'users'])->name('users');
    Route::post('/users/{id}/verify', [AdminDashboardController::class, 'toggleExpertVerification'])->name('users.verify');
});

// Unknown addresses go through the web middleware too, so the 404 page keeps the language and login.
Route::fallback(fn () => abort(404));
