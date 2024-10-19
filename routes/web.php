<?php

use App\Http\Controllers\AdminGudang\BuyingSuppliesController;
use App\Http\Controllers\AdminGudang\CollectionController;
use App\Http\Controllers\AdminGudang\DashboardController;
use App\Http\Controllers\AdminGudang\ProductController;
use App\Http\Controllers\AdminGudang\StockReportController;
use App\Http\Controllers\Auth\ForgotPasswordController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\ResetPasswordController;
use App\Http\Controllers\User\AccountController as UserAccountController;
use App\Http\Controllers\User\PaymentController as UserPaymentController;
use App\Http\Controllers\User\CollectionController as UserCollectionController;
use App\Http\Controllers\User\DashboardController as UserDashboardController;
use App\Http\Controllers\User\ProductController as UserProductController;
use App\Http\Controllers\User\CartController as UserCartController;
use App\Http\Controllers\User\CheckoutController as UserCheckoutController;
use App\Http\Controllers\User\AddressController as UserAddressController;
use App\Http\Controllers\User\ContentController as UserContentController;
use App\Http\Controllers\User\NotificationController as UserNotificationController;
use App\Http\Controllers\User\FavoriteController as UserFavoriteController;
use App\Http\Controllers\User\PromoController as UserPromoController;
use App\Http\Controllers\User\ReviewController as UserReviewController;
use App\Http\Controllers\User\TransactionController as UserTransactionController;
use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/

Route::get('/', function () {
    return view('welcome');
});
Route::get('/dashboard', function () {
    return view('dashboard');
});

// authentication
Route::prefix('auth')->group(function () {
    Route::get('/login', [LoginController::class, 'index'])->name('login.index');
    Route::post('/login', [LoginController::class, 'handleLogin'])->name('login.process');

    Route::get('/forgot-password', [ForgotPasswordController::class, 'index'])->name('forgotPassword.index');
    Route::post('/forgot-password', [ForgotPasswordController::class, 'handleForgotPassword'])->name('forgotPassword.process');

    Route::get('/reset-password', [ResetPasswordController::class, 'index'])->name('resetPassword.index');
    Route::post('/reset-password', [ResetPasswordController::class, 'handleResetPassword'])->name('resetPassword.process');
});

//  admin gudang
Route::prefix('admin')->group(function () {
    // users
    Route::resource('users', UserController::class);

    // dashboard
    Route::get('/dashboard', DashboardController::class)->name('admin.index');

    // products
    Route::resource('products', ProductController::class);

    // collections
    Route::resource('collections', CollectionController::class)->except(['show', 'edit', 'create']);

    //buyying supplies atau membeli persediaan
    Route::resource('buying-supplies', BuyingSuppliesController::class);

    // stock report
    Route::resource('stock-report', StockReportController::class)->except(['edit', 'create']);
});

// myprofile
Route::get('/profile', [UserController::class, 'profile'])->name('profile.edit');

// user - mobile
// create prefix for route user
Route::prefix('user')->group(function () {

    // DASHBOARD
    Route::get('/dashboard', [UserDashboardController::class, 'index'])->name('user.dashboard');
    Route::get('/collections', [UserCollectionController::class, 'index'])->name('user.collections');
    Route::get('/promos', [UserPromoController::class, 'index'])->name('user.promos');
    Route::get('/products/show', [UserProductController::class, 'show'])->name('user.products.show');
    Route::get('/buyer-reviews', [UserReviewController::class, 'index'])->name('user.buyer-reviews');
    Route::get('/carts', [UserCartController::class, 'index'])->name('user.carts');
    Route::get('/checkouts', [UserCheckoutController::class, 'index'])->name('user.checkouts');

    // addresses
    Route::get('/addresses', [UserAddressController::class, 'index'])->name('user.addresses');
    Route::get('/addresses/edit', [UserAddressController::class, 'edit'])->name('user.addresses.edit');
    Route::get('/addresses/edit-map', [UserAddressController::class, 'editMap'])->name('user.addresses.edit-map');

    // payment
    Route::get('/payments/waiting', [UserPaymentController::class, 'waitingPayment'])->name('user.payments.waiting');
    Route::get('/payments/procedures', [UserPaymentController::class, 'paymentProcedure'])->name('user.payments.procedures');

    // Notification
    Route::get('/notifications', [UserNotificationController::class, 'index'])->name('user.notifications');

    // Favorite
    Route::get('/favorites', [UserFavoriteController::class, 'index'])->name('user.favorites');

    // END DASHBOARD

    Route::get('/contents', [UserContentController::class, 'index'])->name('user.contents');

    // TRANSACTION
    Route::get('/transactions', [UserTransactionController::class, 'index'])->name('user.transactions');
    Route::get('/transactions/track-orders', [UserTransactionController::class, 'trackOrder'])->name('user.transactions.track-order');
    Route::get('/transactions/return-orders', [UserTransactionController::class, 'returnOrder'])->name('user.transactions.return-order');
    Route::get('/transactions/return-order-details', [UserTransactionController::class, 'returnOrderDetail'])->name('user.transactions.return-order-detail');
    Route::get('/transactions/order-details', [UserTransactionController::class, 'orderDetail'])->name('user.transactions.order-detail');
    // END TRANSACTION

    Route::get('/accounts', [UserAccountController::class, 'index'])->name('user.accounts');
    Route::get('/accounts/edit', [UserAccountController::class, 'edit'])->name('user.accounts.edit');
    Route::get('/accounts/settings', [UserAccountController::class, 'accountSetting'])->name('user.accounts.settings');
    Route::get('/accounts/settings/edit-passwords', [UserAccountController::class, 'editPassword'])->name('user.accounts.edit-passwords');
    Route::get('/accounts/settings/edit-bank-accounts', [UserAccountController::class, 'editBankAccount'])->name('user.accounts.edit-bank-accounts');
});