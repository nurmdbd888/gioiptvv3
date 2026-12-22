<?php

use App\Http\Controllers\Admin;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\CronController;
use App\Http\Controllers\CheckoutController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\PageController;
use App\Http\Controllers\TicketController;
use App\Http\Controllers\MaintenanceController;
use Illuminate\Support\Facades\Route;

// ---- Public ----
Route::get('/', [PageController::class, 'home'])->name('home');
Route::get('/pricing', [PageController::class, 'pricing'])->name('pricing');
Route::get('/checkout', [CheckoutController::class, 'show'])->name('checkout');
Route::post('/checkout', [CheckoutController::class, 'store'])->middleware('throttle:5,1');
Route::get('/blog', [PageController::class, 'blog'])->name('blog');
Route::get('/blog/{slug}', [PageController::class, 'post'])->name('blog.show');
Route::get('/credentials/{token}', [PageController::class, 'credentials'])->name('credentials');
Route::get('/maintenance', [MaintenanceController::class, 'index'])->name('maintenance');
Route::post('/maintenance/unlock', [MaintenanceController::class, 'unlock'])->middleware('throttle:5,1')->name('maintenance.unlock');
Route::post('/maintenance/migrate', [MaintenanceController::class, 'migrate'])->middleware('throttle:5,1')->name('maintenance.migrate');
Route::post('/maintenance/clear-caches', [MaintenanceController::class, 'clearCaches'])->middleware('throttle:10,1')->name('maintenance.clear-caches');
Route::get('/sitemap.xml', [PageController::class, 'sitemap']);
Route::get('/cron/daily', [CronController::class, 'daily']);

// ---- Auth ----
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->middleware('throttle:10,1');
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register'])->middleware('throttle:10,1');
    Route::get('/forgot-password', [AuthController::class, 'showForgot'])->name('password.request');
    Route::post('/forgot-password', [AuthController::class, 'sendReset'])->middleware('throttle:5,1')->name('password.email');
    Route::get('/reset-password/{token}', [AuthController::class, 'showReset'])->name('password.reset');
    Route::post('/reset-password', [AuthController::class, 'reset'])->name('password.update');
});
Route::post('/logout', [AuthController::class, 'logout'])->middleware('auth')->name('logout');

// ---- Customer dashboard ----
Route::middleware('auth')->prefix('dashboard')->group(function () {
    Route::get('/', [DashboardController::class, 'index'])->name('dashboard');
    Route::get('/subscriptions', [DashboardController::class, 'subscriptions'])->name('dashboard.subscriptions');
    Route::get('/orders/{order}', [DashboardController::class, 'order'])->name('dashboard.order');
    Route::post('/subscriptions/{order}/payment-reference', [DashboardController::class, 'submitPaymentReference'])->middleware('throttle:10,1')->name('dashboard.payment-reference');
    Route::get('/credentials/{order}', [DashboardController::class, 'credentials'])->name('dashboard.credentials');
    Route::post('/credentials/{order}/resend', [DashboardController::class, 'resend'])->middleware('throttle:5,1')->name('dashboard.credentials.resend');
    Route::get('/profile', [DashboardController::class, 'profile'])->name('dashboard.profile');
    Route::put('/profile', [DashboardController::class, 'updateProfile'])->name('dashboard.profile.update');

    Route::get('/tickets', [TicketController::class, 'index'])->name('dashboard.tickets');
    Route::get('/tickets/new', [TicketController::class, 'create'])->name('dashboard.tickets.create');
    Route::post('/tickets', [TicketController::class, 'store'])->middleware('throttle:10,1')->name('dashboard.tickets.store');
    Route::get('/tickets/{ticket}', [TicketController::class, 'show'])->name('dashboard.tickets.show');
    Route::post('/tickets/{ticket}/reply', [TicketController::class, 'reply'])->middleware('throttle:10,1')->name('dashboard.tickets.reply');
});

// ---- Admin ----
Route::middleware(['auth', 'admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/', [Admin\DashboardController::class, 'index'])->name('dashboard');

    Route::get('/orders', [Admin\OrderController::class, 'index'])->name('orders.index');
    Route::get('/orders/export', [Admin\OrderController::class, 'export'])->name('orders.export');
    Route::post('/orders/bulk-update', [Admin\OrderController::class, 'bulkUpdate'])->name('orders.bulk-update');
    Route::get('/orders/create', [Admin\OrderController::class, 'create'])->name('orders.create');
    Route::post('/orders', [Admin\OrderController::class, 'store'])->name('orders.store');
    Route::get('/orders/{order}', [Admin\OrderController::class, 'show'])->name('orders.show');
    Route::put('/orders/{order}', [Admin\OrderController::class, 'update'])->name('orders.update');
    Route::delete('/orders/{order}', [Admin\OrderController::class, 'destroy'])->name('orders.destroy');
    Route::post('/orders/{order}/mark-paid', [Admin\OrderController::class, 'markPaid'])->name('orders.mark-paid');
    Route::post('/orders/{order}/renew', [Admin\OrderController::class, 'renew'])->name('orders.renew');
    Route::post('/orders/{order}/send-credentials', [Admin\OrderController::class, 'sendCredentials'])->name('orders.send');

    Route::get('/customers', [Admin\CustomerController::class, 'index'])->name('customers.index');
    Route::get('/customers/export', [Admin\CustomerController::class, 'export'])->name('customers.export');
    Route::post('/customers/bulk-status', [Admin\CustomerController::class, 'bulkStatus'])->name('customers.bulk-status');
    Route::get('/customers/search', [Admin\CustomerController::class, 'search'])->name('customers.search');
    Route::post('/customers', [Admin\CustomerController::class, 'store'])->name('customers.store');
    Route::get('/customers/{user}', [Admin\CustomerController::class, 'show'])->name('customers.show');
    Route::put('/customers/{user}', [Admin\CustomerController::class, 'update'])->name('customers.update');
    Route::delete('/customers/{user}', [Admin\CustomerController::class, 'destroy'])->name('customers.destroy');

    Route::get('/plans', [Admin\PlanController::class, 'index'])->name('plans.index');
    Route::post('/plans', [Admin\PlanController::class, 'store'])->name('plans.store');
    Route::post('/plans/bulk-status', [Admin\PlanController::class, 'bulkStatus'])->name('plans.bulk-status');
    Route::put('/plans/{plan}', [Admin\PlanController::class, 'update'])->name('plans.update');
    Route::delete('/plans/{plan}', [Admin\PlanController::class, 'destroy'])->name('plans.destroy');

    Route::get('/blog', [Admin\BlogController::class, 'index'])->name('blog.index');
    Route::get('/blog/create', [Admin\BlogController::class, 'create'])->name('blog.create');
    Route::get('/blog/import', [Admin\BlogController::class, 'importForm'])->name('blog.import');
    Route::post('/blog/import', [Admin\BlogController::class, 'import'])->name('blog.import.run');
    Route::post('/blog', [Admin\BlogController::class, 'store'])->name('blog.store');
    Route::get('/blog/{post}/edit', [Admin\BlogController::class, 'edit'])->name('blog.edit');
    Route::put('/blog/{post}', [Admin\BlogController::class, 'update'])->name('blog.update');
    Route::post('/blog/{post}/toggle', [Admin\BlogController::class, 'toggle'])->name('blog.toggle');
    Route::post('/blog/bulk-status', [Admin\BlogController::class, 'bulkStatus'])->name('blog.bulk-status');
    Route::delete('/blog/{post}', [Admin\BlogController::class, 'destroy'])->name('blog.destroy');

    Route::get('/tickets', [Admin\TicketController::class, 'index'])->name('tickets.index');
    Route::get('/tickets/{ticket}', [Admin\TicketController::class, 'show'])->name('tickets.show');
    Route::post('/tickets/{ticket}/reply', [Admin\TicketController::class, 'reply'])->name('tickets.reply');
    Route::put('/tickets/{ticket}/status', [Admin\TicketController::class, 'status'])->name('tickets.status');
    Route::delete('/tickets/{ticket}', [Admin\TicketController::class, 'destroy'])->name('tickets.destroy');

    Route::get('/seo', [Admin\SeoController::class, 'index'])->name('seo');
    Route::put('/seo/{page}', [Admin\SeoController::class, 'update'])->name('seo.update');
    Route::delete('/seo/{page}', [Admin\SeoController::class, 'destroy'])->name('seo.destroy');

    Route::get('/settings', [Admin\SettingsController::class, 'index'])->name('settings');
    Route::get('/system-health', [Admin\SystemHealthController::class, 'index'])->name('system-health');
    Route::post('/system-health/migrate', [Admin\SystemHealthController::class, 'migrate'])->name('system-health.migrate');
    Route::put('/settings', [Admin\SettingsController::class, 'update'])->name('settings.update');
    Route::post('/settings/test-email', [Admin\SettingsController::class, 'testEmail'])->name('settings.test');

    Route::get('/import', [Admin\ImportController::class, 'index'])->name('import');
    Route::post('/import/upload', [Admin\ImportController::class, 'upload'])->name('import.upload');
    Route::post('/import/run', [Admin\ImportController::class, 'run'])->name('import.run');

    Route::get('/notifications', [Admin\NotificationController::class, 'index'])->name('notifications');
    Route::post('/notifications/read-all', [Admin\NotificationController::class, 'readAll'])->name('notifications.read');
    Route::delete('/notifications/{notification}', [Admin\NotificationController::class, 'destroy'])->name('notifications.destroy');
    Route::delete('/notifications', [Admin\NotificationController::class, 'destroyRead'])->name('notifications.destroy-read');

    Route::get('/mail', [Admin\MailController::class, 'index'])->name('mail.index');
    Route::get('/mail/create', [Admin\MailController::class, 'create'])->name('mail.create');
    Route::post('/mail', [Admin\MailController::class, 'store'])->name('mail.store');
    Route::get('/mail/send', [Admin\MailController::class, 'sendForm'])->name('mail.send-form');
    Route::post('/mail/send', [Admin\MailController::class, 'send'])->name('mail.send');
    Route::get('/mail/logs', [Admin\MailController::class, 'logs'])->name('mail.logs');
    Route::post('/mail/logs/{log}/retry', [Admin\MailController::class, 'retry'])->name('mail.logs.retry');
    Route::get('/mail/{template}/edit', [Admin\MailController::class, 'edit'])->name('mail.edit');
    Route::put('/mail/{template}', [Admin\MailController::class, 'update'])->name('mail.update');
    Route::delete('/mail/{template}', [Admin\MailController::class, 'destroy'])->name('mail.destroy');
});
