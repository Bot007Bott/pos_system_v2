<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Auth\AuthenticatedSessionController;

// Public Routes
Route::get('/', function () {
    return redirect()->route('login');
});

// Authentication Routes
Route::middleware('guest')->group(function () {
    Route::get('login', [AuthenticatedSessionController::class, 'create'])
        ->name('login');

    Route::post('login', [AuthenticatedSessionController::class, 'store']);
});

// Admin Routes
Route::prefix('admin')->middleware(['auth', 'admin'])->group(function () {
    Route::get('dashboard', [\App\Http\Controllers\Admin\DashboardController::class, 'index'])->name('admin.dashboard');

    // Product CRUD routes
    Route::resource('products', \App\Http\Controllers\Admin\ProductController::class)->names('admin.products');
    // Categories CRUD
    Route::resource('categories', \App\Http\Controllers\Admin\CategoryController::class)->names('admin.categories');
    // Suppliers CRUD
    Route::resource('suppliers', \App\Http\Controllers\Admin\SupplierController::class)->names('admin.suppliers');
    // Sales reports
    Route::get('reports', [\App\Http\Controllers\Admin\ReportController::class, 'index'])->name('admin.reports');
    // Sales list
    Route::get('sales', [\App\Http\Controllers\Admin\SaleController::class, 'index'])->name('admin.sales');
    // Users management
    Route::resource('users', \App\Http\Controllers\Admin\UserController::class)->names('admin.users');
});

// Cashier Routes
Route::prefix('cashier')->middleware(['auth', 'cashier'])->group(function () {
    Route::get('dashboard', [\App\Http\Controllers\Cashier\PosController::class, 'index'])->name('cashier.dashboard');
    // POS AJAX routes
    Route::post('pos/add', [\App\Http\Controllers\Cashier\PosController::class, 'addToCart'])->name('cashier.pos.add');
    Route::post('pos/update', [\App\Http\Controllers\Cashier\PosController::class, 'updateCart'])->name('cashier.pos.update');
    Route::post('pos/remove', [\App\Http\Controllers\Cashier\PosController::class, 'removeFromCart'])->name('cashier.pos.remove');
    Route::post('pos/checkout', [\App\Http\Controllers\Cashier\PosController::class, 'checkout'])->name('cashier.pos.checkout');
    // Receipt page
    Route::get('receipt/{sale}', [\App\Http\Controllers\Cashier\PosController::class, 'receipt'])->name('cashier.receipt');
});

// Logout Route
Route::post('logout', [AuthenticatedSessionController::class, 'destroy'])
    ->name('logout')
    ->middleware('auth');
