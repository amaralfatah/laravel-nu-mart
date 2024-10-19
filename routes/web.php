<?php

use App\Http\Controllers\AdminGudang\DashboardController;
use App\Http\Controllers\AdminGudang\ProductController;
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
        Route::prefix('produk')->group(function () {
            Route::get('/', [ProductController::class, 'index'])->name('admingudang.produk');
            Route::get('{id}', [ProductController::class, 'detail'])->name('admingudang.produk.detail');
            Route::prefix('tambah')->group(function () {
                Route::get('/', [ProductController::class, 'create'])->name('admingudang.produk.tambah');
                Route::post('/', [ProductController::class, 'post'])->name('admingudang.produk.post');
                Route::delete('{id}', [ProductController::class, 'delete'])->name('admingudang.produk.delete');
            });
        });
    });
});

Route::middleware('role:admin')->group(function () {
});

Route::middleware('role:manager')->group(function () {
});

Route::middleware('role:kasir')->group(function () {
});

Route::middleware('role:keuangan')->group(function () {
});

Route::middleware('role:investor')->group(function () {
});

Route::middleware('role:supplier')->group(function () {
});

Route::middleware('role:user')->group(function () {
});

Route::get('logout', [LoginController::class, 'handleLogout']);


Route::get('/tes', function () {
    $data = [
        "outer-group" => [
            [
                "nama_varian" => "biru",
                "inner-group" => [
                    ["nama_sub_varian" => "XL"],
                    ["nama_sub_varian" => "L"],
                    ["nama_sub_varian" => "M"],
                    ["nama_sub_varian" => "S"],
                ],
            ],
        ],
        "selling_price_variant_0" => "5.000",
        "purchase_price_variant_0" => "10.000",
        "stock_variant_0" => "100",
    ];

    $result = [];

    // Menghitung jumlah varian yang ada
    $variantCount = count($data["outer-group"]);
    $priceIndex = 0;

    foreach ($data["outer-group"] as $index => $variant) {
        $varianName = $variant["nama_varian"];
        $innerGroup = $variant["inner-group"];

        foreach ($innerGroup as $subIndex => $subVariant) {
            $result[] = [
                'nama_varian' => $varianName,
                'nama_sub_varian' => $subVariant["nama_sub_varian"],
                'selling_price' => $data["selling_price_variant_$priceIndex"],
                'purchase_price' => $data["purchase_price_variant_$priceIndex"],
                'stock' => $data["stock_variant_$priceIndex"],
            ];
        }

        $priceIndex++; // Increment index untuk varian selanjutnya
    }

    dd($result);
});
