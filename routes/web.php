<?php

use App\Http\Controllers\AdminGudang\BuyingSuppliesController;
use App\Http\Controllers\AdminGudang\CollectionController;
use App\Http\Controllers\AdminGudang\DashboardController;
use App\Http\Controllers\AdminGudang\ProductController;
use App\Http\Controllers\AdminGudang\StockChangeController;
use App\Http\Controllers\AdminGudang\StockReportController;
use App\Http\Controllers\AdminGudang\SettingStoreController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\ResetPasswordController;
use App\Http\Controllers\Auth\ForgotPasswordController;
use Illuminate\Support\Facades\Route;


Route::middleware('sesiFalse')->group(function () {
    Route::get('/', [LoginController::class, 'index'])->name('login.index');
    Route::post('/', [LoginController::class, 'handleLogin'])->name('login.process');
    Route::prefix('lupa-password')->group(function () {
        Route::get('/', [ForgotPasswordController::class, 'index'])->name('forgotPassword.index');
        Route::post('/', [ForgotPasswordController::class, 'handleForgotPassword'])->name('forgotPassword.process');
        Route::prefix('reset')->group(function () {
            Route::get('{token}', [ResetPasswordController::class, 'index'])->name('resetPassword.index');
            Route::post('{token}', [ResetPasswordController::class, 'handleResetPassword'])->name('resetPassword.process');
        });
    });
});

Route::middleware('role:admingudang')->group(function () {
    Route::prefix('admingudang')->group(function () {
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
                    Route::prefix('varian-json')->group(function () {
                        Route::put('{id}', [ProductController::class, 'varianJsonPut'])->name('admingudang.produk.varian-json.put');
                        Route::delete('{id}', [ProductController::class, 'varianJsonDelete'])->name('admingudang.produk.varian-json.delete');
                    });
                });
            });
            Route::prefix('koleksi')->group(function () {
                Route::get('/', [CollectionController::class, 'index'])->name('admingudang.koleksi');
                Route::post('/', [CollectionController::class, 'post'])->name('admingudang.koleksi.post');
                Route::put('{id}', [CollectionController::class, 'update'])->name('admingudang.koleksi.update');
                Route::delete('{id}', [CollectionController::class, 'delete'])->name('admingudang.koleksi.delete');
            });
        });
        Route::prefix('pengaturan')->group(function () {
            Route::prefix('diskon')->group(function () {
                //
            });
            Route::prefix('konten')->group(function () {
                //
            });
            Route::prefix('banner-promosi')->group(function () {
                //
            });
            // AMAR
            Route::prefix('toko')->group(function () {
                Route::get('/', [SettingStoreController::class, 'get'])->name('admingudang.pengaturan.toko');
                Route::post('/', [SettingStoreController::class, 'post'])->name('admingudang.pengaturan.toko.post');
                Route::put('{id}', [SettingStoreController::class, 'put'])->name('admingudang.pengaturan.toko.put');
                Route::get('/wilayah', [SettingStoreController::class, 'getWilayah'])->name('admingudang.pengaturan.toko.wilayah');
                route::delete('/rekening/{id}', [SettingStoreController::class, 'deleteRekening'])->name('admingudang.pengaturan.toko.rekening.delete');
            });
        });

        // Fahmy
        // inventori pembelian ke pemasok
        Route::resource('pembelian-pemasok', BuyingSuppliesController::class);
        Route::get('/get-products-by-supplier/{id}', [BuyingSuppliesController::class, 'getProductBySupplier'])->name('get-products-by-supplier');
        Route::get('/get-variant-by-product/{id}', [BuyingSuppliesController::class, 'getVariantByProduct'])->name('get-variant-by-product');
        Route::get('/get-sub-variant-by-variant/{id}', [BuyingSuppliesController::class, 'getSubVariantByVariant'])->name('get-sub-variant-by-variant');
        Route::get('/get-prices-by-subvariant/{id}', [BuyingSuppliesController::class, 'getPricesBySubvariant'])->name('get-prices-by-subvariant');

        // laporan stok
        Route::resource('laporan-stok', StockReportController::class)->except(['edit', 'create']);


        // histori perubahan stok
        Route::resource('penyesuaian-stok', StockChangeController::class)->only(['index', 'store', 'update']);
    });
});

Route::middleware('role:admin')->group(function () {});

Route::middleware('role:manager')->group(function () {});

Route::middleware('role:kasir')->group(function () {});

Route::middleware('role:keuangan')->group(function () {});

Route::middleware('role:investor')->group(function () {});

Route::middleware('role:supplier')->group(function () {});

Route::middleware('role:user')->group(function () {});

Route::get('logout', [LoginController::class, 'handleLogout']);
