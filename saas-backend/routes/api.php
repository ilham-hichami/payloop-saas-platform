<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\ClientController;
use App\Http\Controllers\PaymentController;
use App\Http\Controllers\InvoiceController;
use App\Http\Controllers\PlanController;
use App\Http\Controllers\ClientSubscriptionController;
use App\Http\Controllers\ClientInvoiceController;
use App\Http\Controllers\ClientPaymentController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ExportController;
use App\Http\Controllers\NotificationController;
use App\Http\Controllers\SettingsController;


Route::post('/register', [AuthController::class, 'register']);
Route::post('/login',    [AuthController::class, 'login']);
Route::get('/public/invoices/{token}',      [ClientPaymentController::class, 'showInvoiceByToken']);
Route::post('/public/invoices/{token}/pay', [ClientPaymentController::class, 'payByToken']);

Route::middleware('auth:sanctum')->group(function () {

    /* =====================================================
       ✅ RENOUVELLEMENT ABONNEMENT PAYLOOP
    ===================================================== */
    Route::post('/subscription/renew', [SettingsController::class, 'renewSubscription']);

    /* =====================================================
       SETTINGS
    ===================================================== */
    Route::post('/settings/plan/downgrade', [SettingsController::class, 'downgradePlan']);
    Route::get('/settings/company',      [SettingsController::class, 'getCompany']);
    Route::put('/settings/company',      [SettingsController::class, 'updateCompany']);
    Route::post('/settings/password',    [SettingsController::class, 'changePassword']);
    Route::post('/settings/plan',        [SettingsController::class, 'changePlan']);
    Route::delete('/settings/account',   [SettingsController::class, 'deleteAccount']);

    /* =====================================================
       NOTIFICATIONS
    ===================================================== */
    Route::get('/notifications',              [NotificationController::class, 'index']);
    Route::post('/notifications/{id}/read',   [NotificationController::class, 'markAsRead']);
    Route::post('/notifications/read-all',    [NotificationController::class, 'markAllAsRead']);
    Route::delete('/notifications/{id}',      [NotificationController::class, 'destroy']);

    /* =====================================================
       REPORTS / EXPORTS
    ===================================================== */
    Route::get('/reports/export/clients',       [ExportController::class, 'clients']);
    Route::get('/reports/export/subscriptions', [ExportController::class, 'subscriptions']);
    Route::get('/reports/export/invoices',      [ExportController::class, 'invoices']);
    Route::get('/reports/export/payments',      [ExportController::class, 'payments']);
    Route::get('/reports/advanced', [ReportController::class, 'advanced']);

    /* =====================================================
       DASHBOARD
    ===================================================== */
    Route::get('/dashboard/stats', [DashboardController::class, 'stats']);

    /* =====================================================
       AUTH
    ===================================================== */
    Route::get('/me',      [AuthController::class, 'me']);
    Route::post('/logout', [AuthController::class, 'logout']);

    /* =====================================================
       CLIENTS
    ===================================================== */
    Route::post('/clients-with-subscription', [ClientController::class, 'storeWithSubscription']);
    Route::apiResource('clients', ClientController::class);

    /* =====================================================
       CLIENT SUBSCRIPTIONS
    ===================================================== */
    Route::apiResource('client-subscriptions', ClientSubscriptionController::class);

    /* =====================================================
       CLIENT INVOICES
    ===================================================== */
    Route::apiResource('client-invoices', ClientInvoiceController::class);
    Route::post('/client-invoices/{id}/pay', [ClientInvoiceController::class, 'markAsPaid']);

    /* =====================================================
       INVOICES (PAYLOOP → COMPANY)
    ===================================================== */
    Route::get('/invoices',      [InvoiceController::class, 'index']);
    Route::get('/invoices/{id}', [InvoiceController::class, 'show']);
    Route::post('/invoices',     [InvoiceController::class, 'store']);

    /* =====================================================
       PLANS
    ===================================================== */
    Route::get('/plans',      [PlanController::class, 'index']);
    Route::get('/plans/{id}', [PlanController::class, 'show']);

    /* =====================================================
       PAYMENTS (PAYLOOP)
    ===================================================== */
    Route::post('/pay', [PaymentController::class, 'pay']);

    /* =====================================================
       CLIENT PAYMENTS
    ===================================================== */
    Route::get('/payments',         [ClientPaymentController::class, 'index']);
    Route::post('/payments',        [ClientPaymentController::class, 'store']);
    Route::get('/payments/{id}',    [ClientPaymentController::class, 'show']);
    Route::delete('/payments/{id}', [ClientPaymentController::class, 'destroy']);
});