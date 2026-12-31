<?php

use App\Http\Controllers\CategoryController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\CustomerController;
use App\Http\Controllers\CustomerDueController;
use App\Http\Controllers\CustomerRequestController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\DuePaymentController;
use App\Http\Controllers\ExpenseController;
use App\Http\Controllers\MaintenanceRecordController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\SaleController;
use App\Http\Controllers\SettingsController;
use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Route;

Route::middleware('guest')->group(function (): void {
    Route::get('/login', [AuthController::class, 'create'])->name('login');
    Route::post('/login', [AuthController::class, 'store'])->middleware('throttle:6,1')->name('login.store');
});

Route::middleware(['auth', 'active'])->group(function (): void {
    Route::post('/logout', [AuthController::class, 'destroy'])->name('logout');
    Route::get('/', [DashboardController::class, 'index'])->name('dashboard');
    Route::resource('sales', SaleController::class)->only(['index', 'create', 'store', 'show']);
    Route::resource('customers', CustomerController::class)->except(['show']);
    Route::resource('customer-dues', CustomerDueController::class)
        ->parameters(['customer-dues' => 'customerDue']);
    Route::post('customer-dues/{customerDue}/payments', [DuePaymentController::class, 'store'])->name('customer-dues.payments.store');
    Route::resource('customer-requests', CustomerRequestController::class)->except(['show']);
});

Route::middleware(['auth', 'active', 'role:admin'])->group(function (): void {
    Route::resource('expenses', ExpenseController::class)->except(['show']);
    Route::resource('maintenance-records', MaintenanceRecordController::class)->except(['show']);
    Route::get('settings', [SettingsController::class, 'edit'])->name('settings.edit');
    Route::put('settings', [SettingsController::class, 'update'])->name('settings.update');
    Route::resource('products', ProductController::class)->except(['show']);
    Route::resource('categories', CategoryController::class)->except(['show']);
    Route::resource('users', UserController::class)->except(['show']);
});
