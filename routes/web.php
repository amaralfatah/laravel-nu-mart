<?php

use App\Http\Controllers\AdminGudang\ArticleController;
use App\Http\Controllers\AdminGudang\BuyingSuppliesController;
use App\Http\Controllers\AdminGudang\CollectionController;
use App\Http\Controllers\AdminGudang\DashboardController;
use App\Http\Controllers\AdminGudang\DeliveryServiceController;
use App\Http\Controllers\AdminGudang\ProductController;
use App\Http\Controllers\AdminGudang\StockChangeController;
use App\Http\Controllers\AdminGudang\SettingStoreController;
use App\Http\Controllers\AdminGudang\SignatureController;
use App\Http\Controllers\AdminGudang\StockReportController;
use App\Http\Controllers\ApiController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\ResetPasswordController;
use App\Http\Controllers\Auth\ForgotPasswordController;
use App\Http\Controllers\Auth\RegisterController;
use App\Http\Controllers\Kasir\CashierController;
use App\Http\Controllers\Kasir\DashboardController as KasirDashboardController;
use App\Http\Controllers\Kasir\OrderController;
use App\Http\Controllers\Kasir\SalesReportController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\User\AccountController as UserAccountController;
use App\Http\Controllers\User\PaymentController as UserPaymentController;
use App\Http\Controllers\User\Dashboard\CollectionController as UserCollectionController;
use App\Http\Controllers\User\Dashboard\DashboardController as UserDashboardController;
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



Route::get('api/wilayah', [ApiController::class, 'getWilayah'])->name('api.wilayah');
Route::middleware('sesiFalse')->group(function () {
    Route::get('/login', [LoginController::class, 'index'])->name('login.index');
    Route::post('/auth', [LoginController::class, 'handleLogin'])->name('login.process');
    Route::prefix('register')->group(function () {
        Route::get('/', [RegisterController::class, 'index'])->name('register.index');
        Route::post('/', [RegisterController::class, 'handleRegister'])->name('register.process');
    });
    Route::prefix('lupa-password')->group(function () {
        Route::get('/', [ForgotPasswordController::class, 'index'])->name('forgotPassword.index');
        Route::post('/', [ForgotPasswordController::class, 'handleForgotPassword'])->name('forgotPassword.process');
        Route::prefix('reset')->group(function () {
            Route::get('{token}', [ResetPasswordController::class, 'index'])->name('resetPassword.index');
            Route::post('{token}', [ResetPasswordController::class, 'handleResetPassword'])->name('resetPassword.process');
        });
    });
});

// Mobile
Route::middleware('mobileApps')->group(function () {
    Route::get('/', [UserDashboardController::class, 'index'])->name('user.dashboard');
    Route::prefix('produk')->group(function () {
        Route::get('{slug}', [UserProductController::class, 'show'])->name('user.products.show');
        Route::get('koleksi/{slug}', [UserCollectionController::class, 'index'])->name('user.collections.show');
    });
    Route::get('/contents', [UserContentController::class, 'index'])->name('user.contents');
});
// end mobile

Route::middleware('role:user')->group(function () {
    Route::prefix('transactions')->group(function () {
        Route::get('/', [UserTransactionController::class, 'index'])->name('user.transactions');
        Route::put('/', [OrderController::class, 'update'])->name('user.transactions.update');
        Route::get('/track-orders', [UserTransactionController::class, 'trackOrder'])->name('user.transactions.track-order');
        Route::get('/return-orders', [UserTransactionController::class, 'returnOrder'])->name('user.transactions.return-order');
        Route::get('/return-order-details', [UserTransactionController::class, 'returnOrderDetail'])->name('user.transactions.return-order-detail');
        Route::get('/order-details', [UserTransactionController::class, 'orderDetail'])->name('user.transactions.order-detail');
    });
    Route::prefix('checkout')->group(function () {
        Route::get('/', [UserCheckoutController::class, 'index'])->name('user.checkouts');
        Route::post('/post', [UserCheckoutController::class, 'post'])->name('user.checkouts.post');
    });
    Route::prefix('favorites')->group(function () {
        Route::get('/', [UserFavoriteController::class, 'index'])->name('user.favorites');
        Route::post('/', [UserFavoriteController::class, 'store']);
        Route::delete('{id}', [UserFavoriteController::class, 'destroy']);
    });
    Route::prefix('account')->group(function () {
        Route::get('/', [UserAccountController::class, 'index'])->name('user.accounts');
        Route::get('/accounts/edit', [UserAccountController::class, 'edit'])->name('user.accounts.edit');
        Route::put('/accounts/update', [UserAccountController::class, 'update'])->name('user.accounts.update');
        Route::prefix('settings')->group(function () {
            Route::get('/', [UserAccountController::class, 'accountSetting'])->name('user.accounts.settings');
            Route::prefix('passwords')->group(function () {
                Route::get('/', [UserAccountController::class, 'editPassword'])->name('user.accounts.password.edit');
                Route::put('/', [UserAccountController::class, 'updatePassword'])->name('user.accounts.password.update');
                Route::get('/edit-bank-accounts', [UserAccountController::class, 'editBankAccount'])->name('user.accounts.bank.edit');
            });
            Route::prefix('addresses')->group(function () {
                Route::get('/', [UserAddressController::class, 'index'])->name('user.addresses');
                Route::put('fetch/{id}', [UserAddressController::class, 'fetch']);
                Route::prefix('add')->group(function () {
                    Route::get('/', [UserAddressController::class, 'create'])->name('user.addresses.add');
                    Route::post('/', [UserAddressController::class, 'store'])->name('user.addresses.store');
                    Route::delete('/', [UserAddressController::class, 'store'])->name('user.addresses.delete');
                });
                Route::prefix('edit')->group(function () {
                    Route::get('/', [UserAddressController::class, 'edit'])->name('user.addresses.edit');
                    Route::get('/map', [UserAddressController::class, 'editMap'])->name('user.addresses.edit-map');
                });
            });
        });
    });
    Route::prefix('cart')->name('user.cart.')->group(function () {
        Route::controller(UserCartController::class)->group(function () {
            Route::get('/', 'index')->name('index');
            Route::post('/add', 'addToCart')->name('add');
            Route::patch('/items/{cartItem}/quantity', 'updateQuantity')->name('update-quantity');
            route::delete('/{cartItem}', 'removeItem')->name('remove');
        });
    });
});


Route::middleware('role:admingudang')->group(function () {
    Route::prefix('admingudang')->group(function () {
        Route::get('profile/{id}', [ProfileController::class, 'index'])->name('admingudang.profile.index');
        Route::put('profile/{id}', [ProfileController::class, 'update'])->name('admingudang.profile.update');

        Route::get('dashboard', [DashboardController::class, 'index'])->name('admingudang.dashboard');
        Route::prefix('management-produk')->group(function () {
            Route::prefix('produk')->group(function () {
                Route::get('/', [ProductController::class, 'index'])->name('admingudang.produk');
                Route::get('view/{id}', [ProductController::class, 'show'])->name('admingudang.produk.show');
                Route::prefix('tambah')->group(function () {
                    Route::get('/', [ProductController::class, 'create'])->name('admingudang.produk.tambah');
                    Route::post('/', [ProductController::class, 'post'])->name('admingudang.produk.post');
                    Route::delete('{id}', [ProductController::class, 'delete'])->name('admingudang.produk.delete');
                });
                Route::prefix('edit')->group(function () {
                    Route::get('{id}', [ProductController::class, 'edit'])->name('admingudang.produk.edit');
                    Route::put('{id}', [ProductController::class, 'update'])->name('admingudang.produk.update');
                    Route::put('json/{varian_id}/{subVarian_id}', [ProductController::class, 'varianJsonPut']);
                });
            });
            Route::prefix('koleksi')->group(function () {
                Route::get('/', [CollectionController::class, 'index'])->name('admingudang.koleksi');
                Route::post('/', [CollectionController::class, 'post'])->name('admingudang.koleksi.post');
                Route::put('{id}', [CollectionController::class, 'update'])->name('admingudang.koleksi.update');
                Route::delete('{id}', [CollectionController::class, 'delete'])->name('admingudang.koleksi.delete');
            });
        });
        Route::prefix('manajemen-inventori')->group(function () {
            // Fahmy
            Route::prefix('pembelian')->group(function () {
                Route::resource('pembelian-pemasok', BuyingSuppliesController::class);
                Route::get('/get-products-by-supplier/{id}', [BuyingSuppliesController::class, 'getProductBySupplier'])->name('get-products-by-supplier');
                Route::get('/get-variant-by-product/{id}', [BuyingSuppliesController::class, 'getVariantByProduct'])->name('get-variant-by-product');
                Route::get('/get-sub-variant-by-variant/{id}', [BuyingSuppliesController::class, 'getSubVariantByVariant'])->name('get-sub-variant-by-variant');
                Route::get('/get-prices-by-subvariant/{id}', [BuyingSuppliesController::class, 'getPricesBySubvariant'])->name('get-prices-by-subvariant');
                Route::get('/pembelian-pemasok/{id}/invoice', [BuyingSuppliesController::class, 'invoice'])->name('pembelian-pemasok.invoice');
            });
            Route::resource('penyesuaian-stok', StockChangeController::class)->only(['index', 'store', 'update']);
            Route::resource('laporan-stok', StockReportController::class)->except(['edit', 'create']);
        });
        Route::prefix('pengaturan')->group(function () {
            Route::prefix('diskon')->group(function () {
                //
            });
            Route::prefix('konten')->group(function () {
                Route::get('/', [ArticleController::class, 'get'])->name('admingudang.pengaturan.konten');
                Route::prefix('tambah')->group(function () {
                    Route::get('/', [ArticleController::class, 'create'])->name('admingudang.pengaturan.konten.tambah');
                    Route::post('/', [ArticleController::class, 'post'])->name('admingudang.pengaturan.konten.post');
                });
                Route::prefix('edit')->group(function () {
                    Route::get('{id}', [ArticleController::class, 'edit'])->name('admingudang.pengaturan.konten.edit');
                    Route::put('{id}', [ArticleController::class, 'update'])->name('admingudang.pengaturan.konten.update');
                });
                Route::get('{id}', [ArticleController::class, 'show'])->name('admingudang.pengaturan.konten.show');
                Route::delete('{id}', [ArticleController::class, 'delete'])->name('admingudang.pengaturan.konten.delete');
            });
            Route::prefix('banner-promosi')->group(function () {
                //
            });
            Route::prefix('toko')->group(function () {
                Route::get('/', [SettingStoreController::class, 'get'])->name('admingudang.pengaturan.toko');
                Route::post('/', [SettingStoreController::class, 'post'])->name('admingudang.pengaturan.toko.post');
                Route::put('{id}', [SettingStoreController::class, 'put'])->name('admingudang.pengaturan.toko.put');
                Route::get('/wilayah', [SettingStoreController::class, 'getWilayah'])->name('admingudang.pengaturan.toko.wilayah');
                route::delete('/rekening/{id}', [SettingStoreController::class, 'deleteRekening'])->name('admingudang.pengaturan.toko.rekening.delete');
            });
            Route::resource('jasa-pengiriman', DeliveryServiceController::class)->except(['edit', 'create', 'show']);
        });
        Route::resource('tanda-tangan', SignatureController::class)->except(['edit', 'create', 'show']);
    });
});

Route::middleware('role:manager')->group(function () {});

Route::middleware('role:kasir')->group(function () {
    Route::prefix('kasir')->group(function () {
        Route::get('profile/{id}', [ProfileController::class, 'index'])->name('kasir.profile.index');
        Route::put('profile/{id}', [ProfileController::class, 'update'])->name('kasir.profile.update');

        Route::get('dashboard', [KasirDashboardController::class, '__invoke'])->name('kasir.dashboard');
        Route::prefix('management-pesanan')->group(function () {
            Route::prefix('pesanan-masuk')->group(function () {
                route::get('/', [OrderController::class, 'get'])->name('kasir.management-pesanan.pesanan-masuk.get');
                route::put('/', [OrderController::class, 'update'])->name('kasir.management-pesanan.pesanan-masuk.update');
                Route::get('detail/{id}', [OrderController::class, 'show'])->name('kasir.management-pesanan.pesanan-masuk.detail');
                Route::get('resi-print/{id}', [OrderController::class, 'resi'])->name('kasir.management-pesanan.pesanan-masuk.resi-print');
            });
            Route::prefix('pos')->group(function () {
                Route::prefix('api')->group(function () {
                    Route::get('produk/{id}', [CashierController::class, 'produk']);
                });
                Route::get('/', [CashierController::class, 'get'])->name('kasir.management-pesanan.pos.get');
            });
        });
        Route::prefix('laporan-keuangan')->group(function () {
            Route::get('/', [SalesReportController::class, 'get'])->name('kasir.laporan-keuangan.get');
        });
    });
});

Route::middleware('role:keuangan')->group(function () {});

Route::middleware('role:investor')->group(function () {});

Route::middleware('role:supplier')->group(function () {});

Route::get('logout', [LoginController::class, 'handleLogout']);


// ============================================================================
// DASHBOARD
Route::get('/collections', [UserCollectionController::class, 'index'])->name('user.collections');
Route::get('/promos', [UserPromoController::class, 'index'])->name('user.promos');
Route::get('/buyer-reviews', [UserReviewController::class, 'index'])->name('user.buyer-reviews');




// Notification
Route::get('/notifications', [UserNotificationController::class, 'index'])->name('user.notifications');

// END DASHBOARD

// payment
Route::get('/payment', [UserPaymentController::class, 'waitingPayment'])->name('user.payments.waiting');
Route::get('/payment-procedure', [UserPaymentController::class, 'paymentProcedure'])->name('user.payments.procedures');

Route::get('/notification/{id}', [UserCheckoutController::class, 'notification'])->name('notification');
