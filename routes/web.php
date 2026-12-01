<?php

use App\Http\Controllers\AdminController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\CouponController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\InvoiceController;
use App\Http\Controllers\NotificationController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\ResellerController;
use App\Http\Controllers\SettingController;
use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Route;

Route::get('/', [HomeController::class, 'index'])->name('home');
Route::post('/verify-coupon', [HomeController::class, 'verifyCoupon'])
    ->middleware('throttle:5,1')
    ->name('coupon.verify');
Route::post('/claim-order', [HomeController::class, 'claimOrder'])
    ->middleware('throttle:10,1')
    ->name('order.claim');

Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])
        ->middleware('throttle:10,1')
        ->name('login.submit');

    Route::get('/forgot-password', [AuthController::class, 'showForgotPassword'])->name('password.request');
    Route::post('/forgot-password', [AuthController::class, 'sendResetLink'])
        ->middleware('throttle:5,1')
        ->name('password.email');

    Route::get('/reset-password/{token}', [AuthController::class, 'showResetPassword'])->name('password.reset');
    Route::post('/reset-password', [AuthController::class, 'resetPassword'])->name('password.update');
});

Route::post('/logout', [AuthController::class, 'logout'])
    ->middleware('auth')
    ->name('logout');

Route::middleware(['auth', 'role:admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/dashboard', [AdminController::class, 'dashboard'])->name('dashboard');
    Route::get('/profile', [AdminController::class, 'profile'])->name('profile');
    Route::put('/profile', [AdminController::class, 'updateProfile'])->name('profile.update');
    Route::get('/change-password', [AdminController::class, 'changePassword'])->name('password');
    Route::put('/change-password', [AdminController::class, 'updatePassword'])->name('password.update');

    Route::get('/users', [UserController::class, 'index'])->name('users.index');
    Route::get('/users/export', [UserController::class, 'exportCsv'])->name('users.export');
    Route::post('/users', [UserController::class, 'store'])->name('users.store');
    Route::put('/users/{user}', [UserController::class, 'update'])->name('users.update');
    Route::delete('/users/{user}', [UserController::class, 'destroy'])->name('users.destroy');

    Route::get('/coupons', [CouponController::class, 'index'])->name('coupons.index');
    Route::get('/coupons/export', [CouponController::class, 'exportCsv'])->name('coupons.export');
    Route::post('/coupons', [CouponController::class, 'store'])->name('coupons.store');
    Route::post('/coupons/bulk', [CouponController::class, 'bulkStore'])->name('coupons.bulk');
    Route::patch('/coupons/bulk-status', [CouponController::class, 'bulkStatus'])->name('coupons.bulk-status');
    Route::delete('/coupons/bulk-delete', [CouponController::class, 'bulkDestroy'])->name('coupons.bulk-destroy');
    Route::put('/coupons/{coupon}', [CouponController::class, 'update'])->name('coupons.update');
    Route::delete('/coupons/{coupon}', [CouponController::class, 'destroy'])->name('coupons.destroy');

    Route::get('/statistics', [AdminController::class, 'statistics'])->name('statistics');
    Route::get('/docs', [AdminController::class, 'docs'])->name('docs');

    Route::get('/invoices', [InvoiceController::class, 'index'])->name('invoices.index');
    Route::get('/invoices/{invoice}', [InvoiceController::class, 'show'])->name('invoices.show');
    Route::patch('/invoices/{invoice}/paid', [InvoiceController::class, 'markAsPaid'])->name('invoices.paid');

    Route::get('/orders', [OrderController::class, 'index'])->name('orders.index');
    Route::get('/orders/export', [OrderController::class, 'exportCsv'])->name('orders.export');
    Route::post('/orders', [OrderController::class, 'store'])->name('orders.store');
    Route::get('/orders/{order}', [OrderController::class, 'show'])->name('orders.show');
    Route::patch('/orders/{order}/status', [OrderController::class, 'updateStatus'])->name('orders.status');
    Route::put('/orders/{order}', [OrderController::class, 'update'])->name('orders.update');
    Route::delete('/orders/{order}', [OrderController::class, 'destroy'])->name('orders.destroy');

    Route::get('/settings/general', [SettingController::class, 'editGeneral'])->name('settings.general');
    Route::put('/settings/general', [SettingController::class, 'updateGeneral'])->name('settings.general.update');

    Route::get('/settings/email', [SettingController::class, 'editEmail'])->name('settings.email');
    Route::put('/settings/email', [SettingController::class, 'updateEmail'])->name('settings.email.update');
    Route::post('/settings/email/test', [SettingController::class, 'sendTestEmail'])->name('settings.email.test');

    Route::get('/settings/sms', [SettingController::class, 'editSms'])->name('settings.sms');
    Route::put('/settings/sms', [SettingController::class, 'updateSms'])->name('settings.sms.update');
    Route::post('/settings/sms/test', [SettingController::class, 'sendTestSms'])->name('settings.sms.test');

    Route::get('/notifications', [NotificationController::class, 'index'])->name('notifications.index');
    Route::patch('/notifications/{id}/read', [NotificationController::class, 'markAsRead'])->name('notifications.read');
    Route::post('/notifications/read-all', [NotificationController::class, 'markAllAsRead'])->name('notifications.read-all');
    Route::delete('/notifications/clear-read', [NotificationController::class, 'destroyRead'])->name('notifications.clear-read');
    Route::delete('/notifications/{id}', [NotificationController::class, 'destroy'])->name('notifications.destroy');
});

Route::middleware(['auth', 'role:reseller'])->prefix('reseller')->name('reseller.')->group(function () {
    Route::get('/dashboard', [ResellerController::class, 'dashboard'])->name('dashboard');
    Route::get('/coupons', [ResellerController::class, 'coupons'])->name('coupons');
    Route::get('/orders', [ResellerController::class, 'orders'])->name('orders');
    Route::get('/invoices', [ResellerController::class, 'invoices'])->name('invoices');
    Route::get('/invoices/{invoice}', [ResellerController::class, 'showInvoice'])->name('invoices.show');
    Route::get('/profile', [ResellerController::class, 'profile'])->name('profile');
    Route::put('/profile', [ResellerController::class, 'updateProfile'])->name('profile.update');
    Route::get('/change-password', [ResellerController::class, 'changePassword'])->name('password');
    Route::put('/change-password', [ResellerController::class, 'updatePassword'])->name('password.update');

    Route::get('/notifications', [NotificationController::class, 'index'])->name('notifications.index');
    Route::patch('/notifications/{id}/read', [NotificationController::class, 'markAsRead'])->name('notifications.read');
    Route::post('/notifications/read-all', [NotificationController::class, 'markAllAsRead'])->name('notifications.read-all');
    Route::delete('/notifications/clear-read', [NotificationController::class, 'destroyRead'])->name('notifications.clear-read');
    Route::delete('/notifications/{id}', [NotificationController::class, 'destroy'])->name('notifications.destroy');
});
