<?php

use App\Http\Controllers\AdminController;
use App\Http\Controllers\CafeTableController;
use App\Http\Controllers\MenuItemController;
use App\Http\Controllers\TableController;
use App\Http\Controllers\XenditWebhookController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return redirect()->route('admin.login');
});

Route::middleware('web')->group(function () {
    Route::get('/table/{code}', [TableController::class, 'show'])->name('table.show');
    Route::post('/table/{code}/cart', [TableController::class, 'addToCart'])->name('table.addToCart');
    Route::get('/table/{code}/cart', [TableController::class, 'cart'])->name('table.cart');
    Route::post('/table/{code}/cart/remove', [TableController::class, 'removeCartItem'])->name('table.cart.remove');
    Route::post('/table/{code}/checkout', [TableController::class, 'checkout'])->name('table.checkout');

    Route::get('/order/{order}/payment', [TableController::class, 'payment'])->name('order.payment');
    Route::post('/order/{order}/pay', [TableController::class, 'pay'])->name('order.pay');
    Route::get('/order/{order}/status', [TableController::class, 'status'])->name('order.status');
    Route::get('/order/{order}/thank-you', [TableController::class, 'thankYou'])->name('order.thankyou');

    Route::post('/webhooks/xendit', [XenditWebhookController::class, 'handle'])->name('webhooks.xendit');

    Route::get('/admin/login', [AdminController::class, 'loginForm'])->name('admin.login');
    Route::post('/admin/login', [AdminController::class, 'login'])->name('admin.login.submit');

    Route::middleware('admin.auth')->prefix('admin')->group(function () {
        Route::get('/', [AdminController::class, 'dashboard'])->name('admin.dashboard');
        Route::post('/logout', [AdminController::class, 'logout'])->name('admin.logout');

        // Routes both admin and cashier can access
        Route::post('/orders/{order}/pay', [AdminController::class, 'markOrderPaid'])->name('admin.orders.pay');
        Route::get('/orders/recent-json', [AdminController::class, 'recentOrdersJson'])->name('admin.orders.recent.json');
        Route::delete('/orders/{order}', [AdminController::class, 'destroyOrder'])->name('admin.orders.destroy');

        // Cashier order creation
        Route::middleware(\App\Http\Middleware\EnsureIsCashier::class)->group(function () {
            Route::get('/order/create', [AdminController::class, 'createCashierOrder'])->name('admin.cashier.order.create');
            Route::post('/order', [AdminController::class, 'storeCashierOrder'])->name('admin.cashier.order.store');
        });

        // Admin-only routes (ensure admin role)
        Route::middleware(\App\Http\Middleware\EnsureIsAdmin::class)->group(function () {
            Route::resource('menu', MenuItemController::class)->names('admin.menu');
            Route::resource('tables', CafeTableController::class)->names('admin.tables');
            Route::get('/users', [AdminController::class, 'users'])->name('admin.users.index');
            Route::get('/users/create', [AdminController::class, 'createUser'])->name('admin.users.create');
            Route::post('/users', [AdminController::class, 'storeUser'])->name('admin.users.store');
            Route::delete('/users/{user}', [AdminController::class, 'destroyUser'])->name('admin.users.destroy');
            Route::get('/reports/income', [AdminController::class, 'incomeReport'])->name('admin.reports.income');
        });
    });
});
