<?php

use App\Http\Controllers\Admin\AdminCampaignController;
use App\Http\Controllers\Admin\AdminDashboardController;
use App\Http\Controllers\Admin\AdminFinanceController;
use App\Http\Controllers\Admin\AdminOperationsController;
use App\Http\Controllers\Admin\AdminTempleController;
use App\Http\Controllers\Auth\AuthenticatedSessionController;
use App\Http\Controllers\Auth\EmailVerificationController;
use App\Http\Controllers\Auth\PasswordResetController;
use App\Http\Controllers\Auth\RegisteredUserController;
use App\Http\Controllers\BlogController;
use App\Http\Controllers\CampaignController;
use App\Http\Controllers\ContentPageController;
use App\Http\Controllers\DonationCheckoutController;
use App\Http\Controllers\DonorDashboardController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\PaymentWebhookController;
use App\Http\Controllers\ReceiptController;
use App\Http\Controllers\TempleController;
use Illuminate\Support\Facades\Route;

// Public pages
Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/locale/{locale}', [HomeController::class, 'switchLocale'])->name('locale.switch');
Route::get('/sitemap.xml', [HomeController::class, 'sitemap'])->name('sitemap');
Route::get('/blog', [BlogController::class, 'index'])->name('blog.index');
Route::get('/blog/{slug}', [BlogController::class, 'show'])->name('blog.show');

Route::get('/temples', [TempleController::class, 'index'])->name('temples.index');
Route::get('/temples/{temple:slug}', [TempleController::class, 'show'])->name('temples.show');
Route::post('/temples/{temple:slug}/report', [TempleController::class, 'reportIssue'])
    ->middleware('throttle:support')
    ->name('temples.report');

Route::get('/donations', [CampaignController::class, 'index'])->name('campaigns.index');
Route::get('/donations/{campaign:slug}', [CampaignController::class, 'show'])->name('campaigns.show');

// Checkout & payment handoff
Route::get('/donate/{campaign:slug}', [DonationCheckoutController::class, 'show'])->name('donations.checkout');
Route::post('/donate/{campaign:slug}', [DonationCheckoutController::class, 'store'])
    ->middleware('throttle:checkout')
    ->name('donations.store');
Route::get('/checkout/{order:reference}/gateway', [DonationCheckoutController::class, 'gateway'])->name('donations.gateway');
Route::post('/checkout/{order:reference}/sandbox-simulate', [DonationCheckoutController::class, 'simulateSandboxOutcome'])
    ->name('donations.sandbox-simulate');
Route::get('/checkout/{order:reference}/result', [DonationCheckoutController::class, 'result'])->name('donations.result');
Route::post('/checkout/{order:reference}/retry', [DonationCheckoutController::class, 'retry'])
    ->middleware('throttle:checkout')
    ->name('donations.retry');

// Payment webhook (CSRF-exempt in bootstrap/app.php, cryptographically verified in controller)
Route::post('/webhooks/payment/{provider}', [PaymentWebhookController::class, 'handle'])
    ->name('webhooks.payment');

// Signed receipt download
Route::get('/receipts/{receipt}/signed-download', [ReceiptController::class, 'signedDownload'])
    ->middleware('signed')
    ->name('receipts.signed-download');

// Informational & policy pages
Route::get('/contact', [ContentPageController::class, 'contact'])->name('contact');
Route::post('/contact', [ContentPageController::class, 'submitContact'])
    ->middleware('throttle:support')
    ->name('contact.submit');

Route::get('/pages/{slug}', [ContentPageController::class, 'show'])->name('pages.show');

// Authentication routes
Route::middleware('guest')->group(function () {
    Route::get('/register', [RegisteredUserController::class, 'create'])->name('register');
    Route::post('/register', [RegisteredUserController::class, 'store'])->middleware('throttle:login');
    Route::get('/login', [AuthenticatedSessionController::class, 'create'])->name('login');
    Route::post('/login', [AuthenticatedSessionController::class, 'store'])->middleware('throttle:login');
    Route::get('/admin/login', [AuthenticatedSessionController::class, 'createAdmin'])->name('admin.login');
    Route::post('/admin/login', [AuthenticatedSessionController::class, 'storeAdmin'])
        ->middleware('throttle:login')
        ->name('admin.login.store');
    Route::get('/forgot-password', [PasswordResetController::class, 'requestForm'])->name('password.request');
    Route::post('/forgot-password', [PasswordResetController::class, 'sendResetLink'])->middleware('throttle:login')->name('password.email');
    Route::get('/reset-password/{token}', [PasswordResetController::class, 'resetForm'])->name('password.reset');
    Route::post('/reset-password', [PasswordResetController::class, 'reset'])->middleware('throttle:login')->name('password.update');
});

Route::middleware('auth')->group(function () {
    Route::post('/logout', [AuthenticatedSessionController::class, 'destroy'])->name('logout');

    Route::get('/email/verify', [EmailVerificationController::class, 'notice'])->name('verification.notice');
    Route::get('/email/verify/{id}/{hash}', [EmailVerificationController::class, 'verify'])
        ->middleware(['signed', 'throttle:6,1'])
        ->name('verification.verify');
    Route::post('/email/verification-notification', [EmailVerificationController::class, 'send'])
        ->middleware('throttle:6,1')
        ->name('verification.send');

    // Donor dashboard & isolated receipts
    Route::prefix('donor')->name('donor.')->group(function () {
        Route::get('/dashboard', [DonorDashboardController::class, 'index'])->name('dashboard');
        Route::put('/profile', [DonorDashboardController::class, 'updateProfile'])->name('profile.update');
        Route::post('/deactivate', [DonorDashboardController::class, 'deactivate'])->name('deactivate');
    });

    Route::get('/receipts/{receipt}', [ReceiptController::class, 'show'])->name('receipts.show');
    Route::get('/receipts/{receipt}/download', [ReceiptController::class, 'download'])->name('receipts.download');
});

// Admin & Finance Operations
Route::prefix('admin')
    ->name('admin.')
    ->middleware(['auth', 'admin.timeout', 'permission:admin.dashboard.view'])
    ->group(function () {
        Route::get('/dashboard', [AdminDashboardController::class, 'index'])->name('dashboard');

        Route::middleware('permission:temples.view')->group(function () {
            Route::get('/temples', [AdminTempleController::class, 'index'])->name('temples.index');
        });
        Route::middleware('permission:temples.create')->group(function () {
            Route::get('/temples/create', [AdminTempleController::class, 'create'])->name('temples.create');
            Route::post('/temples', [AdminTempleController::class, 'store'])->name('temples.store');
        });
        Route::middleware('permission:temples.update')->group(function () {
            Route::get('/temples/{temple}/edit', [AdminTempleController::class, 'edit'])->name('temples.edit');
            Route::put('/temples/{temple}', [AdminTempleController::class, 'update'])->name('temples.update');
        });

        Route::middleware('permission:campaigns.view')->group(function () {
            Route::get('/campaigns', [AdminCampaignController::class, 'index'])->name('campaigns.index');
        });
        Route::middleware('permission:campaigns.create')->group(function () {
            Route::get('/campaigns/create', [AdminCampaignController::class, 'create'])->name('campaigns.create');
            Route::post('/campaigns', [AdminCampaignController::class, 'store'])->name('campaigns.store');
        });
        Route::middleware('permission:campaigns.update')->group(function () {
            Route::get('/campaigns/{campaign}/edit', [AdminCampaignController::class, 'edit'])->name('campaigns.edit');
            Route::put('/campaigns/{campaign}', [AdminCampaignController::class, 'update'])->name('campaigns.update');
        });

        Route::middleware('permission:donations.view,donations.view_limited')->group(function () {
            Route::get('/donations', [AdminOperationsController::class, 'donations'])->name('donations.index');
        });
        Route::post('/receipts/{receipt}/resend', [AdminOperationsController::class, 'resendReceipt'])
            ->middleware('permission:donations.resend_receipt')
            ->name('receipts.resend');

        Route::middleware('permission:finance.view')->group(function () {
            Route::get('/finance', [AdminFinanceController::class, 'index'])->name('finance.index');
        });
        Route::post('/finance/{payment}/reconcile', [AdminFinanceController::class, 'reconcile'])
            ->middleware('permission:finance.reconcile')
            ->name('finance.reconcile');
        Route::post('/finance/{payment}/refund', [AdminFinanceController::class, 'refund'])
            ->middleware('permission:finance.refund')
            ->name('finance.refund');
        Route::get('/finance/export', [AdminFinanceController::class, 'exportCsv'])
            ->middleware('permission:finance.export')
            ->name('finance.export');

        Route::middleware('permission:content.manage')->group(function () {
            Route::get('/content', [AdminOperationsController::class, 'contentIndex'])->name('content.index');
            Route::put('/content/{page}', [AdminOperationsController::class, 'contentUpdate'])->name('content.update');
        });

        Route::middleware('permission:support.view')->group(function () {
            Route::get('/support', [AdminOperationsController::class, 'supportIndex'])->name('support.index');
        });
        Route::put('/support/{ticket}', [AdminOperationsController::class, 'supportUpdate'])
            ->middleware('permission:support.manage')
            ->name('support.update');

        Route::get('/users', [AdminOperationsController::class, 'rolesAndUsers'])
            ->middleware('permission:users.manage')
            ->name('users.index');
        Route::get('/audit-logs', [AdminOperationsController::class, 'auditLogs'])
            ->middleware('permission:audit.view')
            ->name('audit.index');
        Route::get('/health', [AdminOperationsController::class, 'systemHealth'])
            ->middleware('permission:system.health.view')
            ->name('health');
    });
