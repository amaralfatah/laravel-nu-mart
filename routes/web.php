<?php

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

Route::middleware('role:superadmin')->group(function () {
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



// ===============================================================================================================
// Route::get('/dashboard', function () {
//     return view('dashboard');
// });

// // authentication
// Route::prefix('auth')->group(function () {
//     Route::get('/login', [LoginController::class, 'index'])->name('login.index');
//     Route::post('/login', [LoginController::class, 'handleLogin'])->name('login.process');

//     Route::get('/forgot-password', [ForgotPasswordController::class, 'index'])->name('forgotPassword.index');
//     Route::post('/forgot-password', [ForgotPasswordController::class, 'handleForgotPassword'])->name('forgotPassword.process');

//     Route::get('/reset-password', [ResetPasswordController::class, 'index'])->name('resetPassword.index');
//     Route::post('/reset-password', [ResetPasswordController::class, 'handleResetPassword'])->name('resetPassword.process');
// });

// //  admin gudang
// Route::prefix('admin')->group(function () {
//     // users
//     Route::resource('users', UserController::class);

//     // dashboard
//     Route::get('/dashboard', DashboardController::class)->name('admin.index');

//     // products
//     Route::resource('products', ProductController::class);

//     // collections
//     Route::resource('collections', CollectionController::class)->except(['show', 'edit', 'create']);

//     //buyying supplies atau membeli persediaan
//     Route::resource('buying-supplies', BuyingSuppliesController::class);

//     // stock report
//     Route::resource('stock-report', StockReportController::class)->except(['edit', 'create']);
// });
