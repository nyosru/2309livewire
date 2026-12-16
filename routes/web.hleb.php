<?php

use App\Http\Controllers\Hleb\LandingController;
use App\Http\Controllers\Hleb\ProductAdminController;
use Illuminate\Support\Facades\Route;

foreach (['hleb.local', 'xn--80ablnmob2dxa6f.xn--p1ai', 'хлебничная.рф'] as $index => $domain) {
    Route::domain($domain)->name('hleb.'.$index.'.')->group(function () {
        Route::get('/admin/hleb/login', [ProductAdminController::class, 'login'])->name('admin.login');
        Route::post('/admin/hleb/login', [ProductAdminController::class, 'authenticate'])->middleware('throttle:10,1')->name('admin.authenticate');
        Route::post('/admin/hleb/logout', [ProductAdminController::class, 'logout'])->name('admin.logout');
        Route::middleware('hleb.admin')->prefix('/admin/hleb')->name('admin.')->group(function () {
            Route::get('/', [ProductAdminController::class, 'index'])->name('index');
            Route::put('/{product}', [ProductAdminController::class, 'update'])->name('update');
            Route::delete('/{product}', [ProductAdminController::class, 'destroy'])->name('destroy');
        });
        Route::get('/', [LandingController::class, 'index'])->name('home');
        Route::view('/franchise', 'hleb.franchise')->name('franchise');
        Route::post('/requests', [LandingController::class, 'store'])->middleware('throttle:5,1')->name('requests');
        Route::fallback(function () {
            return redirect('/');
        });
    });
}
