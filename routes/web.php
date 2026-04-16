<?php

use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\CustomerManagementController;
use App\Http\Controllers\Admin\CouponManagementController;
use App\Http\Controllers\Admin\InventoryManagementController;
use App\Http\Controllers\Admin\OrderManagementController;
use App\Http\Controllers\Admin\ProcurementController;
use App\Http\Controllers\Admin\ProductManagementController;
use App\Http\Controllers\Admin\SettingsManagementController;
use App\Http\Controllers\Admin\SupportChatController;
use App\Http\Controllers\Web\AuthSessionController;
use App\Http\Controllers\AnalyticsController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthSessionController::class, 'create'])->name('login');
    Route::post('/login', [AuthSessionController::class, 'store'])->name('login.store');
});

Route::post('/logout', [AuthSessionController::class, 'destroy'])
    ->middleware('auth')
    ->name('logout');

Route::get('/dashboard', function () {
    return redirect()->route('admin.dashboard');
})->middleware(['auth', 'admin'])->name('dashboard');

Route::middleware(['auth', 'admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    Route::redirect('/analytics', '/admin/dashboard')->name('analytics.index');

    Route::get('/products', [ProductManagementController::class, 'index'])->name('products.index');
    Route::get('/products/create', [ProductManagementController::class, 'create'])->name('products.create');
    Route::post('/products', [ProductManagementController::class, 'store'])->name('products.store');
    Route::get('/products/{product}/edit', [ProductManagementController::class, 'edit'])->name('products.edit');
    Route::put('/products/{product}', [ProductManagementController::class, 'update'])->name('products.update');
    Route::delete('/products/{product}', [ProductManagementController::class, 'destroy'])->name('products.destroy');

    Route::get('/orders', [OrderManagementController::class, 'index'])->name('orders.index');
    Route::get('/orders/{order}', [OrderManagementController::class, 'show'])->name('orders.show');
    Route::put('/orders/{order}/status', [OrderManagementController::class, 'updateStatus'])->name('orders.updateStatus');

    Route::redirect('/inventory', '/admin/products')->name('inventory.index');
    Route::get('/procurement', [ProcurementController::class, 'index'])->name('procurement.index');
    Route::get('/customers', [CustomerManagementController::class, 'index'])->name('customers.index');

    Route::get('/coupons', [CouponManagementController::class, 'index'])->name('coupons.index');
    Route::post('/coupons', [CouponManagementController::class, 'store'])->name('coupons.store');
    Route::patch('/coupons/{id}/toggle', [CouponManagementController::class, 'toggle'])->name('coupons.toggle');
    Route::delete('/coupons/{id}', [CouponManagementController::class, 'destroy'])->name('coupons.destroy');

    Route::get('/settings', [SettingsManagementController::class, 'index'])->name('settings.index');
    Route::post('/settings', [SettingsManagementController::class, 'update'])->name('settings.update');
    Route::post('/settings/password', [SettingsManagementController::class, 'changePassword'])->name('settings.password');

    Route::get('/chats', [SupportChatController::class, 'index'])->name('chats.index');
    Route::get('/chats/{conversation}', [SupportChatController::class, 'show'])->name('chats.show');
    Route::post('/chats/{conversation}/send', [SupportChatController::class, 'send'])->name('chats.send');
    Route::post('/chats/{conversation}/mark-read', [SupportChatController::class, 'markRead'])->name('chats.markRead');
});
