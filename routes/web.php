<?php

use App\Http\Controllers\AiRecipeController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\BusinessController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\FixedCostController;
use App\Http\Controllers\IngredientController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\SaleLogController;
use Illuminate\Support\Facades\Route;

Route::middleware('guest')->group(function () {
    Route::get('/', fn () => view('welcome'))->name('home');
    Route::get('/masuk', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/masuk', [AuthController::class, 'login'])->name('login.store');
    Route::get('/daftar', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/daftar', [AuthController::class, 'register'])->name('register.store');
});

Route::middleware(['auth', 'business'])->group(function () {
    Route::post('/keluar', [AuthController::class, 'logout'])->name('logout');
    Route::get('/dashboard', DashboardController::class)->name('dashboard');
    Route::resource('fixed-costs', FixedCostController::class)
        ->only(['index', 'store', 'update', 'destroy']);
    Route::resource('ingredients', IngredientController::class)
        ->only(['index', 'store', 'update', 'destroy']);
    Route::resource('products', ProductController::class);
    Route::get('/usaha', [BusinessController::class, 'index'])->name('businesses.index');
    Route::post('/usaha', [BusinessController::class, 'store'])->name('businesses.store');
    Route::post('/usaha/{business}/pilih', [BusinessController::class, 'switch'])
        ->name('businesses.switch');
    Route::delete('/usaha/{business}', [BusinessController::class, 'destroy'])
        ->name('businesses.destroy');
    Route::view('/premium', 'pricing')->name('pricing');
    Route::middleware('premium')->group(function () {
        Route::resource('sales', SaleLogController::class)
            ->only(['index', 'store', 'destroy']);
    });
    Route::post('/ai/parse-recipe', AiRecipeController::class)
        ->middleware('throttle:10,1')
        ->name('ai.parse-recipe');
});
