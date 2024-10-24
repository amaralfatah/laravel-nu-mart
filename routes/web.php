<?php

use App\Http\Controllers\AdminGudang\ArticleController;
use App\Http\Controllers\AdminGudang\BannerController;
use App\Http\Controllers\AdminGudang\BuyingSuppliesController;
use App\Http\Controllers\AdminGudang\CollectionController;
use App\Http\Controllers\AdminGudang\DashboardController;
use App\Http\Controllers\AdminGudang\DiscountController;
use App\Http\Controllers\AdminGudang\ProductController;
use App\Http\Controllers\AdminGudang\SettingStoreController;
use App\Http\Controllers\AdminGudang\StockChangeController;
use App\Http\Controllers\AdminGudang\StockReportController;
use App\Http\Controllers\Auth\ForgotPasswordController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\RegisterController;
use App\Http\Controllers\Auth\ResetPasswordController;
use App\Http\Controllers\Investor\DashboardController as InvestorDashboardController;
use App\Http\Controllers\Kasir\CashierController;
use App\Http\Controllers\Kasir\DashboardController as KasirDashboardController;
use App\Http\Controllers\Kasir\OrderController;
use App\Http\Controllers\Kasir\SalesReportController;
use App\Http\Controllers\Keuangan\DashboardController as KeuanganDashboardController;
use App\Http\Controllers\Keuangan\FinancialAccountController;
use App\Http\Controllers\Keuangan\ProfitLossController;
use App\Http\Controllers\Keuangan\TransactionController;
use App\Http\Controllers\Manajer\DashboardController as ManajerDashboardController;
use App\Http\Controllers\Manajer\UserController;
use App\Http\Controllers\Pemasok\DashboardController as PemasokDashboardController;
use App\Http\Controllers\Pemasok\ProductSupplierController;
use App\Http\Controllers\ProfileController;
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
    return redirect(route('login.index'));
});

// authentication
Route::prefix('auth')->group(function () {
    //login
    Route::get('/login', [LoginController::class, 'index'])->name('login.index');
    Route::post('/login', [LoginController::class, 'handleLogin'])->name('login.process');

    // lupa password
    Route::get('/forgot-password', [ForgotPasswordController::class, 'index'])->name('forgotPassword.index');
    Route::post('/forgot-password', [ForgotPasswordController::class, 'handleForgotPassword'])->name('forgotPassword.process');

    //reset password
    Route::get('/reset-password', [ResetPasswordController::class, 'index'])->name('resetPassword.index');
    Route::post('/reset-password', [ResetPasswordController::class, 'handleResetPassword'])->name('resetPassword.process');

    // register
    Route::get('/register', [RegisterController::class, 'index'])->name('register.index');
    Route::post('/register', [RegisterController::class, 'handleRegister'])->name('register.process');
});

//  admin gudang
Route::prefix('admin')->group(function () {
    Route::get('/', function () {
        return redirect(route('admin.index'));
    });

    // dashboard
    Route::get('/dashboard', DashboardController::class)->name('admin.index');

    // products
    Route::resource('products', ProductController::class);

    // collections
    Route::resource('collections', CollectionController::class)->except(['show', 'edit', 'create']);

    //buyying supplies atau membeli persediaan
    Route::resource('buying-supplies', BuyingSuppliesController::class);
    Route::get('/buying-supplies/{id}/invoice', [BuyingSuppliesController::class, 'invoice'])->name('buying-supplies.invoice');

    // stock report
    Route::resource('stock-report', StockReportController::class)->except(['edit', 'create']);

    // histori perubahan stok
    Route::resource('stock-changes', StockChangeController::class)->only(['index', 'store']);

    // diskon
    Route::resource('discounts', DiscountController::class)->except(['create']);
    Route::get('discounts/create/product', [DiscountController::class, 'createDiscountProduct'])->name('discounts.create.product');
    Route::get('discounts/create/voucher', [DiscountController::class, 'createDiscountVoucher'])->name('discounts.create.voucher');

    //content artikel
    Route::resource('articles', ArticleController::class);

    // banner
    Route::resource('banners', BannerController::class);

    // setting toko
    Route::get('/setting-store', [SettingStoreController::class, 'edit'])->name('setting-store.edit');
    Route::put('/setting-store', [SettingStoreController::class, 'update'])->name('setting-store.update');

    // edit my profil
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
});


// kasir
Route::prefix('cashier')->group(function () {
    Route::get('/', function () {
        return redirect(route('cashier.dashboard'));
    });

    //dashboard
    Route::get('/dashboard', KasirDashboardController::class)->name('cashier.dashboard');

    // orderan masuk
    Route::resource('orders', OrderController::class);
    Route::get('/orders/{id}/resi', [OrderController::class, 'resi'])->name('orders.resi');

    // kasir pos
    Route::get('/cashier', [CashierController::class, 'index'])->name('cashier.index');

    Route::get('/sales-report', [SalesReportController::class, 'index'])->name('sales-report.index');

    // edit my profil
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
});

// keuangan
Route::prefix('finance')->group(function () {
    Route::get('/', function () {
        return redirect(route('finance.dashboard'));
    });

    //dashboard
    Route::get('/dashboard', KeuanganDashboardController::class)->name('finance.dashboard');

    // transaksi
    Route::get('/transactions', [TransactionController::class, 'create'])->name('transactions.create');
    Route::post('/transactions', [TransactionController::class, 'store'])->name('transactions.store');

    Route::get('/transactions/sales', [TransactionController::class, 'salesTransactionReport'])->name('transactions.sales-transaction-report');
    Route::get('/transactions/incomes', [TransactionController::class, 'incomeTransactionReport'])->name('transactions.income-transaction-report');
    Route::get('/transactions/expense', [TransactionController::class, 'expenseTransactionReport'])->name('transactions.expense-transaction-report');

    // akun keuangan
    Route::get('/financial-account', [FinancialAccountController::class, 'index'])->name('financial-account.index');

    // laba rugi
    Route::get('/profit-loss', [ProfitLossController::class, 'index'])->name('profit-loss.index');

    // edit my profil
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
});

// pemasok
Route::prefix('supplier')->group(function () {
    Route::get('/', function () {
        return redirect(route('supplier.dashboard'));
    });

    //dashboard
    Route::get('/dashboard', [PemasokDashboardController::class, 'index'])->name('supplier.dashboard');
    Route::post('/withdraw', [PemasokDashboardController::class, 'withdraw'])->name('supplier.withdraw');

    Route::get('/products', ProductSupplierController::class)->name('supplier.products');

    // edit my profil
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
});

// investor
Route::prefix('investor')->group(function () {
    Route::get('/', function () {
        return redirect(route('investor.dashboard'));
    });

    //dashboard
    Route::get('/dashboard', [InvestorDashboardController::class, 'index'])->name('investor.dashboard');
    Route::post('/withdraw', [InvestorDashboardController::class, 'withdraw'])->name('investor.withdraw');


    Route::get('/sales-report', [InvestorDashboardController::class, 'salesReport'])->name('investor.sales-report');

    // edit my profil
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
});

// manajer
Route::prefix('manager')->group(function () {
    Route::get('/', function () {
        return redirect(route('manager.dashboard'));
    });

    //dashboard
    Route::get('/dashboard', ManajerDashboardController::class)->name('manager.dashboard');

    // manajemen user
    Route::resource('users', UserController::class);

    // edit my profil
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');


    // products
    Route::resource('management-products', ProductController::class)->only(['index', 'show']);

    // collections
    Route::resource('management-collections', CollectionController::class)->only(['index']);

    //buyying supplies atau membeli persediaan
    Route::resource('management-buying-supplies', BuyingSuppliesController::class)->only('index', 'show');

    // stock report
    Route::resource('management-stock-report', StockReportController::class)->only('index', 'show');

    // histori perubahan stok
    Route::resource('management-stock-changes', StockChangeController::class)->only(['index']);

    //transksi
    Route::get('/transactions', [TransactionController::class, 'create'])->name('management.transactions.create');

    // sales laporan , pemasokan laporan dan pengeluaran laporan
    Route::get('/transactions/sales', [TransactionController::class, 'salesTransactionReport'])->name('management-transactions.sales-transaction-report');
    Route::get('/transactions/incomes', [TransactionController::class, 'incomeTransactionReport'])->name('management-transactions.income-transaction-report');
    Route::get('/transactions/expense', [TransactionController::class, 'expenseTransactionReport'])->name('management-transactions.expense-transaction-report');

    // akun keuangan
    Route::get('/financial-account', [FinancialAccountController::class, 'index'])->name('management-financial-account.index');

    // laba rugi
    Route::get('/profit-loss', [ProfitLossController::class, 'index'])->name('management-profit-loss.index');
});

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
