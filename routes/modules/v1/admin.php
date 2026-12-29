<?php

use App\Http\Controllers\Admins\Admin\AdminAppsController;
use App\Http\Controllers\Admins\Admin\AiMarketingController;
use App\Http\Controllers\Admins\Admin\AdminBankAccountController;
use App\Http\Controllers\Admins\Admin\AdminController;
use App\Http\Controllers\Admins\Admin\AdminDisputeController;
use App\Http\Controllers\Admins\Admin\AdminEmployeeController;
use App\Http\Controllers\Admins\Admin\AdminProductController;
use App\Http\Controllers\Admins\Admin\AdminSupportTicketController;
use App\Http\Controllers\Admins\Admin\ArchivesDisputesController;
use App\Http\Controllers\Admins\Admin\Auth\AuthenticatedSessionController;
use App\Http\Controllers\Admins\Admin\BackupController;
use App\Http\Controllers\Admins\Admin\BlockedCustomersController;
use App\Http\Controllers\Admins\Admin\ContactUsMessageController;
use App\Http\Controllers\Admins\Admin\EmailCampaignController;
use App\Http\Controllers\Admins\Admin\FinancialDashboardController;
use App\Http\Controllers\Admins\Admin\NotificationController;
use App\Http\Controllers\Admins\Admin\PaymentsController;
use App\Http\Controllers\Admins\Admin\PaymentsProofsRefusedController;
use App\Http\Controllers\Admins\Admin\PaymentsProofsRefusedsArchivesController;
use App\Http\Controllers\Admins\admin\ProofsRefusedChatController;
use App\Http\Controllers\Admins\Admin\SellerController;
use App\Http\Controllers\Admins\Admin\SellerPlanController;
use App\Http\Controllers\Admins\Admin\SettingController;
use App\Http\Controllers\Admins\Admin\SupplierController;
use App\Http\Controllers\Admins\Admin\SupplierPlanController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Admin Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "admin" middleware group. Make something great!
|
*/
// routes/admin.php, api.php or any other central route files you have

foreach (config('tenancy.central_domains') as $domain) {
    Route::domain($domain)->group(function () {
        // your actual routes
        Route::name('admin.')->group(function () {
            Route::middleware('guest')->group(function () {
                Route::get('/ah-login', [AuthenticatedSessionController::class, 'create'])->name('login');
                Route::post('/ah-login', [AuthenticatedSessionController::class, 'login']);
            });
            Route::middleware('admin')->group(function () {
                Route::get('/ah-admin', [AdminController::class, 'index'])->name('dashboard');
                Route::post('/ah-logout', [AuthenticatedSessionController::class, 'logout'])->name('logout');
                // setting admin routes here
                Route::get('/ah-admin/settings', [SettingController::class, 'index'])->name('settings');
                Route::post('/ah-admin/settings/update-settings', [SettingController::class, 'update_settings'])->name('settings.update');
                // suppliers actions
                Route::get('/ah-admin/suppliers', [SupplierController::class, 'index'])->name('suppliers');
                Route::delete('/ah-admin/supplier/destroy/{id}', [SupplierController::class, 'destroy'])->name('supplier.destroy');
                Route::get('/ah-admin/supplier/{id}/show', [SupplierController::class, 'show'])->name('supplier.show');
                Route::post('/ah-admin/supplier/{id}/approve', [SupplierController::class, 'approve'])->name('supplier.approve');
                Route::post('/ah-admin/supplier/unapprove', [SupplierController::class, 'unapprove'])->name('supplier.unapprove');
                Route::post('/ah-admin/supplier/{id}/change-password', [SupplierController::class, 'changePassword'])->name('supplier.changePassword');
                Route::post('/ah-admin/supplier/{id}/reset-store', [SupplierController::class, 'resetStore'])->name('supplier.reset_store');
                Route::post('/ah-admin/supplier/{id}/upgrade-plan', [SupplierController::class, 'upgradePlan'])->name('supplier.upgrade_plan');
                Route::post('/ah-admin/suppliers/bulk-upgrade-plan', [SupplierController::class, 'bulkUpgradePlan'])->name('suppliers.bulk_upgrade_plan');

                // supplier plans management routes
                Route::get('/ah-admin/supplier-plans', [SupplierPlanController::class, 'index'])->name('supplier_plans.index');
                Route::get('/ah-admin/supplier-plans/create', [SupplierPlanController::class, 'create'])->name('supplier_plans.create');
                Route::post('/ah-admin/supplier-plans', [SupplierPlanController::class, 'store'])->name('supplier_plans.store');
                Route::get('/ah-admin/supplier-plans/{id}', [SupplierPlanController::class, 'show'])->name('supplier_plans.show');
                Route::get('/ah-admin/supplier-plans/{id}/edit', [SupplierPlanController::class, 'edit'])->name('supplier_plans.edit');
                Route::put('/ah-admin/supplier-plans/{id}', [SupplierPlanController::class, 'update'])->name('supplier_plans.update');
                Route::delete('/ah-admin/supplier-plans/{id}', [SupplierPlanController::class, 'destroy'])->name('supplier_plans.destroy');

                // supplier plan prices routes
                Route::post('/ah-admin/supplier-plans/{planId}/prices', [SupplierPlanController::class, 'storePrice'])->name('supplier_plans.prices.store');
                Route::put('/ah-admin/supplier-plans/prices/{priceId}', [SupplierPlanController::class, 'updatePrice'])->name('supplier_plans.prices.update');
                Route::delete('/ah-admin/supplier-plans/prices/{priceId}', [SupplierPlanController::class, 'destroyPrice'])->name('supplier_plans.prices.destroy');

                // supplier plan authorizations routes
                Route::post('/ah-admin/supplier-plans/{planId}/authorizations', [SupplierPlanController::class, 'storeAuthorization'])->name('supplier_plans.authorizations.store');
                Route::put('/ah-admin/supplier-plans/authorizations/{authId}', [SupplierPlanController::class, 'updateAuthorization'])->name('supplier_plans.authorizations.update');
                Route::patch('/ah-admin/supplier-plans/authorizations/{authId}/toggle', [SupplierPlanController::class, 'toggleAuthorization'])->name('supplier_plans.authorizations.toggle');
                Route::delete('/ah-admin/supplier-plans/authorizations/{authId}', [SupplierPlanController::class, 'destroyAuthorization'])->name('supplier_plans.authorizations.destroy');

                // sellers actions
                Route::get('/ah-admin/sellers', [SellerController::class, 'index'])->name('sellers');
                Route::delete('/ah-admin/seller/destroy/{id}', [SellerController::class, 'destroy'])->name('seller.destroy');
                Route::get('/ah-admin/seller/{id}/show', [SellerController::class, 'show'])->name('seller.show');
                Route::post('/ah-admin/seller/{id}/approve', [SellerController::class, 'approve'])->name('seller.approve');
                Route::post('/ah-admin/seller/unapprove', [SellerController::class, 'unapprove'])->name('seller.unapprove');
                Route::post('/ah-admin/seller/{id}/change-password', [SellerController::class, 'changePassword'])->name('seller.changePassword');
                Route::post('/ah-admin/seller/{id}/reset-store', [SellerController::class, 'resetStore'])->name('seller.reset_store');
                Route::post('/ah-admin/seller/{id}/reset-balance', [SellerController::class, 'resetBalance'])->name('seller.reset_balance');
                Route::post('/ah-admin/sellers/clean-offline-temp', [SellerController::class, 'cleanOfflineTemp'])->name('sellers.clean_offline_temp');
                Route::post('/ah-admin/seller/{id}/clean-temp', [SellerController::class, 'cleanSingleSellerTemp'])->name('seller.clean_temp');
                Route::post('/ah-admin/seller/{id}/add-services-and-orders', [SellerController::class, 'addServicesAndOrders'])->name('seller.add_services_orders');
                Route::post('/ah-admin/sellers/bulk-add-services-and-orders', [SellerController::class, 'bulkAddServicesAndOrders'])->name('sellers.bulk_add_services_orders');
                Route::post('/ah-admin/seller/{id}/upgrade-plan', [SellerController::class, 'upgradePlan'])->name('seller.upgrade_plan');
                Route::post('/ah-admin/sellers/bulk-upgrade-plan', [SellerController::class, 'bulkUpgradePlan'])->name('sellers.bulk_upgrade_plan');

                // seller plans management routes
                Route::get('/ah-admin/seller-plans', [SellerPlanController::class, 'index'])->name('seller_plans.index');
                Route::get('/ah-admin/seller-plans/create', [SellerPlanController::class, 'create'])->name('seller_plans.create');
                Route::post('/ah-admin/seller-plans', [SellerPlanController::class, 'store'])->name('seller_plans.store');
                Route::get('/ah-admin/seller-plans/{id}', [SellerPlanController::class, 'show'])->name('seller_plans.show');
                Route::get('/ah-admin/seller-plans/{id}/edit', [SellerPlanController::class, 'edit'])->name('seller_plans.edit');
                Route::put('/ah-admin/seller-plans/{id}', [SellerPlanController::class, 'update'])->name('seller_plans.update');
                Route::delete('/ah-admin/seller-plans/{id}', [SellerPlanController::class, 'destroy'])->name('seller_plans.destroy');

                // seller plan prices routes
                Route::post('/ah-admin/seller-plans/{planId}/prices', [SellerPlanController::class, 'storePrice'])->name('seller_plans.prices.store');
                Route::put('/ah-admin/seller-plans/prices/{priceId}', [SellerPlanController::class, 'updatePrice'])->name('seller_plans.prices.update');
                Route::delete('/ah-admin/seller-plans/prices/{priceId}', [SellerPlanController::class, 'destroyPrice'])->name('seller_plans.prices.destroy');

                // seller plan authorizations routes
                Route::post('/ah-admin/seller-plans/{planId}/authorizations', [SellerPlanController::class, 'storeAuthorization'])->name('seller_plans.authorizations.store');
                Route::put('/ah-admin/seller-plans/authorizations/{authId}', [SellerPlanController::class, 'updateAuthorization'])->name('seller_plans.authorizations.update');
                Route::patch('/ah-admin/seller-plans/authorizations/{authId}/toggle', [SellerPlanController::class, 'toggleAuthorization'])->name('seller_plans.authorizations.toggle');
                Route::delete('/ah-admin/seller-plans/authorizations/{authId}', [SellerPlanController::class, 'destroyAuthorization'])->name('seller_plans.authorizations.destroy');

                // payments Routes
                Route::get('/ah-admin/payments/rechage-requests', [PaymentsController::class, 'recharge_requests'])->name('payments.recharge_requests');
                Route::patch('/admin/payments/recharge-request/approve/{id}', [PaymentsController::class, 'approve_recharge'])->name('payments.recharge.approve');
                Route::patch('/admin/payments/recharge-request/unapprove/{id}', [PaymentsController::class, 'unapprove_recharge'])->name('payments.recharge.unapprove');
                Route::get('/ah-admin/payments/invoices-payments', [PaymentsController::class, 'invoices_payments'])->name('payments.invoices_payments');
                Route::patch('/admin/payments/invoice/approve/{id}', [PaymentsController::class, 'approve_invoice_payment'])->name('payments.invoice.approve');
                Route::get('/ah-admin/payments/subscribes-payments', [PaymentsController::class, 'subscribes_payments'])->name('payments.subscribes_payments');
                Route::get('/ah-admin/payments/suppliers/subscribes-payments', [PaymentsController::class, 'suppliers_subscribes_payments'])->name('payments.suppliers.subscribes_payments');
                Route::patch('/admin/payments/suppliers/subscribe/approve/{id}', [PaymentsController::class, 'approve_suppliers_subscribe_payment'])->name('payments.suppliers.subscribe.approve');
                Route::get('/ah-admin/payments/sellers/subscribes-payments', [PaymentsController::class, 'sellers_subscribes_payments'])->name('payments.sellers.subscribes_payments');
                Route::patch('/admin/payments/sellers/subscribe/approve/{id}', [PaymentsController::class, 'approve_sellers_subscribe_payment'])->name('payments.sellers.subscribe.approve');
                Route::patch('/admin/payments/sellers/subscribe/reject/{id}', [PaymentsController::class, 'reject_sellers_subscribe_payment'])->name('payments.sellers.subscribe.reject');

                // Admin Platform Bank Accounts (CCP, BaridiMob, Algerian Banks)
                Route::prefix('/ah-admin/bank-accounts')->name('bank_accounts.')->group(function () {
                    Route::get('/', [AdminBankAccountController::class, 'index'])->name('index');
                    Route::post('/', [AdminBankAccountController::class, 'store'])->name('store');
                    Route::get('/{id}/edit', [AdminBankAccountController::class, 'edit'])->name('edit');
                    Route::put('/{id}', [AdminBankAccountController::class, 'update'])->name('update');
                    Route::delete('/{id}', [AdminBankAccountController::class, 'destroy'])->name('destroy');
                    Route::patch('/{id}/toggle-status', [AdminBankAccountController::class, 'toggleStatus'])->name('toggle_status');
                });
                // disputes routes
                Route::get('/ah-admin/payment-proof/disputes', [AdminDisputeController::class, 'index'])->name('payment_proof.disputes');

                // Support Tickets Management Routes
                Route::get('/ah-admin/support-tickets', [AdminSupportTicketController::class, 'index'])->name('support_tickets.index');
                Route::get('/ah-admin/support-tickets/{id}', [AdminSupportTicketController::class, 'show'])->name('support_tickets.show');
                Route::post('/ah-admin/support-tickets/{id}/reply', [AdminSupportTicketController::class, 'reply'])->name('support_tickets.reply');
                Route::post('/ah-admin/support-tickets/{id}/status', [AdminSupportTicketController::class, 'updateStatus'])->name('support_tickets.update_status');
                Route::delete('/ah-admin/support-tickets/{id}', [AdminSupportTicketController::class, 'destroy'])->name('support_tickets.destroy');
                Route::get('/ah-admin/payment-proof/dispute/{id}/show', [AdminDisputeController::class, 'show'])->name('payment_proof.dispute.show');
                Route::put('/ah-admin/payment-proof/dispute/{id}/update', [AdminDisputeController::class, 'updateStatus'])->name('payment_proof.dispute.updateStatus');
                Route::post('/ah-admin/payment-proof/dispute/{id}/reply', [AdminDisputeController::class, 'reply'])->name('payment_proof.dispute.reply');
                Route::get('/ah-admin/disputes/{id}/export-pdf', [AdminDisputeController::class, 'exportPdf'])->name('payment_proof.disputes.export.pdf');
                Route::delete('/ah-admin/payment-proof/disputes/{dispute}', [AdminDisputeController::class, 'destroy'])->name('payment_proof.dispute.destroy');
                // Archived disputes routes
                Route::get('/ah-admin/payment-proof/disputes/archives', [ArchivesDisputesController::class, 'index'])->name('payment_proof.disputes.archives');
                Route::get('/ah-admin/payment-proof/disputes/archive/{id}/download', [ArchivesDisputesController::class, 'download'])->name('payment_proof.dispute.archive.download');
                Route::delete('/ah-admin/payment-proof/disputes/archive/{id}/destroy', [ArchivesDisputesController::class, 'destroy'])->name('payment_proof.dispute.archive.destroy');
                // payments proofs refused routes
                Route::get('/ah-admin/payment-proof/disputes/refused', [PaymentsProofsRefusedController::class, 'index'])->name('payment_proof.disputes.refused');
                Route::get('/ah-admin/payment-proof/dispute/{id}/refused/show', [PaymentsProofsRefusedController::class, 'show'])->name('payment_proof.dispute.refused.show');
                Route::put('/ah-admin/payment-proof/refused/{id}/update', [PaymentsProofsRefusedController::class, 'update'])->name('payment_proof.refused.update');
                Route::delete('/ah-admin/payment-proof/dispute/refused/{id}/destroy', [PaymentsProofsRefusedController::class, 'destroy'])->name('payment_proof.refused.destroy');
                // payments proofs refused archives route
                Route::get('/ah-admin/payment-proof/disputes/refused/archives', [PaymentsProofsRefusedsArchivesController::class, 'index'])->name('payment_proof.disputes.refused.archive');
                Route::get('/ah-admin/payment-proof/dispute/{id}/refused/download', [PaymentsProofsRefusedsArchivesController::class, 'download'])->name('payment_proof.dispute.refused.download');
                Route::delete('/ah-admin/payment-proof/dispute/{id}/refused/destroy', [PaymentsProofsRefusedsArchivesController::class, 'destroy'])->name('payment_proof.dispute.refused.destroy');
                // proofs refused messages routes
                Route::get('/ah-admin/payment-proof/refused/{id}/messages', [ProofsRefusedChatController::class, 'fetchMessages'])->name('payment_proof.refused.messages.fetch');
                Route::post('/ah-admin/payment-proof/refused/{id}/messages/send', [ProofsRefusedChatController::class, 'sendMessage'])->name('payment_proof.refused.messages.send');
                Route::post('/ah-admin/payment-proof/refused/{id}/messages/read', [ProofsRefusedChatController::class, 'markAsRead'])->name('payment_proof.refused.messages.read');
                Route::get('/ah-admin/payment-proof/refused/{id}/messages/get', [ProofsRefusedChatController::class, 'getMessages'])->name('payment_proof.refused.messages.get');
                // dispute messages routes
                Route::get('/ah-admin/payment-proof/dispute/{id}/messages', [AdminDisputeController::class, 'fetch'])->name('payment_proof.dispute.messages.fetch');
                Route::post('/ah-admin/payment-proof/disputes/{dispute}/messages/mark-as-read', [AdminDisputeController::class, 'markAsRead'])->name('payment_proof.disputes.messages.markAsRead');
                // notifications routes
                Route::get('/ah-admin/notifications', [NotificationController::class, 'index'])->name('notifications');
                // employees routes
                Route::middleware('ForBossOnly')->group(function () {
                    Route::get('/ah-admin/employees', [AdminEmployeeController::class, 'index'])->name('employees');
                    Route::get('/ah-admin/employees/create', [AdminEmployeeController::class, 'create'])->name('employees.create');
                    Route::post('/ah-admin/employees', [AdminEmployeeController::class, 'store'])->name('employees.store');
                    Route::get('/ah-admin/employees/{id}/edit', [AdminEmployeeController::class, 'edit'])->name('employees.edit');
                    Route::put('/ah-admin/employees/{id}', [AdminEmployeeController::class, 'update'])->name('employees.update');
                    Route::delete('/ah-admin/employees/{id}', [AdminEmployeeController::class, 'destroy'])->name('employees.destroy');
                    // backup routes
                    Route::get('/ah-admin/backups', [BackupController::class, 'index'])
                    ->name('backup.index');

                    Route::get('/ah-admin/backup/download/{file}', [BackupController::class, 'download'])
                        ->name('backup.download');

                    Route::delete('/ah-admin/backup/delete/{file}', [BackupController::class, 'delete'])
                        ->name('backup.delete');

                    Route::delete('/admin-panel/backups/delete-selected', [BackupController::class, 'deleteSelected'])
                        ->name('backup.bulk-delete');
                });
                // finacial reports routes
                Route::get('/ah-admin/financial-dashboard', [FinancialDashboardController::class, 'index'])
                ->name('financial.dashboard');
                // contact us messagesroutes
                Route::get('/ah-admin/contact-us-messages', [ContactUsMessageController::class, 'index'])->name('contact.messages');
                Route::get('/ah-admin/contact-us-message/filter-messages', [ContactUsMessageController::class, 'filter'])->name('contact.message.filter');
                Route::get('/ah-admin/contact-us-message/{id}/show', [ContactUsMessageController::class, 'show'])->name('contact.message.show');
                Route::delete('/ah-admin/contact-us-message/{id}/destroy', [ContactUsMessageController::class, 'destroy'])->name('contact.message.destroy');
                Route::post('/ah-admin/contact-us-message/{id}/reply', [ContactUsMessageController::class, 'reply'])->name('contact.message.reply');
                // ignored replys to messages routes
                Route::post('/ah-admin/contact-us-message/{id}/ignore', [ContactUsMessageController::class, 'ignore_reply'])->name('contact.message.ignore');
                // email campaigns routes
                Route::get('/ah-admin/email-campaigns', [EmailCampaignController::class, 'index'])->name('email_campaigns.index');
                Route::get('/ah-admin/email-campaigns/create', [EmailCampaignController::class, 'create'])->name('email_campaigns.create');
                Route::post('/ah-admin/email-campaigns', [EmailCampaignController::class, 'store'])->name('email_campaigns.store');
                Route::get('/ah-admin/email-campaigns/{id}', [EmailCampaignController::class, 'show'])->name('email_campaigns.show');
                Route::delete('/ah-admin/email-campaigns/{id}', [EmailCampaignController::class, 'destroy'])->name('email_campaigns.destroy');
                Route::post('/ah-admin/email-campaigns/send-test', [EmailCampaignController::class, 'sendTestMail'])->name('email_campaigns.send_test');
                Route::post('/ah-admin/email-campaigns/{id}/resend-failed', [EmailCampaignController::class, 'resendFailed'])->name('email_campaigns.resend_failed');

                // Subscriber Products & Winning Products Analytics
                Route::get('/ah-admin/products', [AdminProductController::class, 'index'])->name('products.index');
                Route::get('/ah-admin/products/{type}/{id}', [AdminProductController::class, 'show'])->name('products.show');

                // User Applications Statistics
                Route::get('/ah-admin/apps', [AdminAppsController::class, 'index'])->name('apps.index');
                Route::delete('/ah-admin/apps/{id}', [AdminAppsController::class, 'destroy'])->name('apps.destroy');

                // User Blocked Customers Management
                Route::prefix('/ah-admin/blocked-customers')->name('blocked_customers.')->group(function () {
                    Route::get('/', [BlockedCustomersController::class, 'index'])->name('index');
                    Route::post('/', [BlockedCustomersController::class, 'store'])->name('store');
                    Route::put('/{id}', [BlockedCustomersController::class, 'update'])->name('update');
                    Route::patch('/{id}/toggle-status', [BlockedCustomersController::class, 'toggleStatus'])->name('toggle_status');
                    Route::delete('/{id}', [BlockedCustomersController::class, 'destroy'])->name('destroy');
                });

                // AI Marketing Agent Routes
                Route::prefix('/ah-admin/ai-marketing')->name('ai_marketing.')->group(function () {
                    Route::get('/', [AiMarketingController::class, 'index'])->name('index');
                    Route::post('/generate', [AiMarketingController::class, 'generate'])->name('generate');
                    Route::patch('/{id}/status', [AiMarketingController::class, 'updateStatus'])->name('status');
                    Route::delete('/{id}', [AiMarketingController::class, 'destroy'])->name('destroy');
                });
            });
        });
    });
}
