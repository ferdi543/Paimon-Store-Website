<?php

use App\Http\Controllers\Admin\BoosterController as AdminBoosterController;
use App\Http\Controllers\Admin\CategoryController as AdminCategoryController;
use App\Http\Controllers\Admin\DashboardController as AdminDashboardController;
use App\Http\Controllers\Admin\GameController as AdminGameController;
use App\Http\Controllers\Admin\OrderController as AdminOrderController;
use App\Http\Controllers\Admin\ServiceController as AdminServiceController;
use App\Http\Controllers\GameController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\StatusController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/games/{game:slug}', [GameController::class, 'show'])->name('games.show');
Route::get('/status-pengerjaan', [StatusController::class, 'index'])->name('status.index');
Route::get('/status-pengerjaan/feed', [StatusController::class, 'feed'])->name('status.feed');

Route::get('/dashboard', function (Request $request) {
    return $request->user()->isAdmin()
        ? redirect()->route('admin.dashboard')
        : redirect()->route('home');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::post('/games/{game:slug}/orders', [OrderController::class, 'store'])->name('orders.store');
    Route::get('/orders', [OrderController::class, 'index'])->name('orders.index');
    Route::get('/orders/{order:invoice}', [OrderController::class, 'show'])->name('orders.show');
    Route::get('/orders/{order:invoice}/receipt', [OrderController::class, 'receipt'])->name('orders.receipt');

    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

Route::middleware(['auth', 'admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/', [AdminDashboardController::class, 'index'])->name('dashboard');
    Route::resource('games', AdminGameController::class)->only(['index', 'store', 'update', 'destroy']);
    Route::resource('services', AdminServiceController::class)->only(['index', 'store', 'update', 'destroy']);
    Route::resource('categories', AdminCategoryController::class)->only(['store', 'update', 'destroy']);
    Route::resource('boosters', AdminBoosterController::class)->only(['index', 'store', 'update', 'destroy']);
    Route::get('/orders', [AdminOrderController::class, 'index'])->name('orders.index');
    Route::patch('/orders/{order}', [AdminOrderController::class, 'update'])->name('orders.update');
});

require __DIR__.'/auth.php';
