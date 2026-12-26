---
name: platform-payment-methods
description: Comprehensive architectural guide and implementation blueprint for Multi-Store AI platform payment methods across Seller, Supplier, Admin, and Tenant Storefront panels (Chargily Pay, Slick Pay, BaridiMob, Algérie Poste CCP, National Banks, and Wallet), used when maintaining or adding new payment methods.
---

# Multi-Store AI — Platform Payment Methods & Extension Blueprint

This skill documents the approved payment methods, view directory architecture, controller flows, database models, and step-by-step blueprint for adding new payment methods in `resources/views/users/sellers/payments` and `resources/views/users/suppliers/payments` (and their corresponding content partials and controllers).

> **Note**: For Chargily Pay v2 SDK signature verification and webhook internals, also consult the companion [`chargily-payment`](../chargily-payment/SKILL.md) skill.

---

## 1. Approved Payment Methods Overview

The platform supports **6 active payment channels** (with a disabled `PayPal` placeholder marked "Soon" in wallet recharge modals):

| Method | Folder / Identifier | Type | Controllers / Services | Core Models / Tables |
| :--- | :--- | :--- | :--- | :--- |
| **Chargily Pay (EDAHABIA / CIB)** | `chargily_pay` (`algerian_credit_card`, `Chargily`, `credit-card`) | Instant Gateway + Webhook (`chargily/chargily-pay`) | `ChargilyPayController`, `SellerPaymentController`, `SupplierPaymentController`, `SellerSubscriptionController`, `SupplierSubscriptionController`, `SellerBillingController`, `SupplierBillingController`, `TenantsController` | `ChargilyPayment`, `ChargilySettingForTenants`, `ChargilyPaymentForTenants`, `FinancialLedger` |
| **Slick Pay (EDAHABIA / CIB)** | `slick_pay` (`SlickPay`, `slick-pay`) | Instant Gateway + Live Invoice API Verification + Webhook (Laravel `Http` via `App\Services\Payments\SlickPayService`) | `SlickPayService`, `SlickPayController`, `SellerPaymentController`, `SupplierPaymentController`, `SellerSubscriptionController`, `SupplierSubscriptionController`, `SellerBillingController`, `SupplierBillingController`, `SellerSettingController`, `SupplierSettingController`, `TenantsController` | `SlickPayPayment`, `SlickPaySettingForTenants`, `SlickPayPaymentForTenants`, `FinancialLedger` |
| **BaridiMob** | `baridimob` (`baridi-mob` on invoices) | Manual Transfer + Proof Upload + Admin Review | `SellerWalletController`, `SupplierWalletController`, `SellerSubscriptionController`, `SupplierSubscriptionController`, `SellerBillingController`, `SupplierBillingController`, `Admins\Admin\PaymentsController` | `AdminBankAccount` (`account_type = 'baridimob'`), `BalanceTransaction`, `UserInvoice`, `SellerPlanOrder` / `SupplierPlanOrder`, `FinancialLedger` |
| **Algérie Poste (CCP)** | `ccp` | Manual Transfer + Proof Upload + Admin Review | Same as BaridiMob | `AdminBankAccount` (`account_type = 'ccp'`), `BalanceTransaction`, `UserInvoice`, `SellerPlanOrder` / `SupplierPlanOrder`, `FinancialLedger` |
| **National Commercial Banks** | `bank` (via `#bankTransferModal` in Wallet Charge) | Manual Bank Transfer + Proof Upload | `SellerWalletController@payWithCcp`, `SupplierWalletController@payWithCcp`, `Admins\Admin\PaymentsController` | `AdminBankAccount` (`account_type = 'bank'`), `BalanceTransaction`, `FinancialLedger` |
| **Platform Wallet** | `wallet` | Internal Balance Top-Up & Instant Deduction | `SellerWalletController`, `SupplierWalletController`, `SellerSubscriptionController@wallet`, `SupplierSubscriptionController@wallet`, `SellerBillingController@pay_invoice`, `SupplierBillingController@pay_invoice`, `SellerServicesController` | `UserBalance`, `BalanceTransaction`, `FinancialLedger` |

---

## 2. View Directory Architecture (Wrapper vs Content Component)

Every payment view follows a strict two-layer pattern for both `sellers` and `suppliers`:

1. **Outer Layout Wrapper**: `resources/views/users/{role}/payments/{method}/...`
   - Extends `layouts.users.dashboard.app`.
   - Defines `@section('title')`, `@section('sidbar')`, `@section('navbar')`, and `@section('content')`.
   - Includes only the inner partial via `@include('users.{role}.components.content.payments.{method}....')`.

2. **Inner UI Partial**: `resources/views/users/{role}/components/content/payments/{method}/...`
   - Uses domain colors (`#42042d -> #8e0b62` / `#a40c72` for **Seller**; `#0f172a -> #1e293b` for **Supplier**).
   - For manual transfer methods (`baridimob`, `ccp`, `bank`), renders the official platform receiving account card via:
     ```blade
     @include('users.{role}.components.content.payments.inc.admin_account_card', ['type' => '{type}'])
     ```
     which calls `get_default_admin_bank_account($type)` or `get_admin_bank_accounts('bank')` (`App\Models\AdminBankAccount`).

### Standard Context Subdirectories per Method
> **Directory Naming Note**: Existing subscription subdirectories use the literal spellings `new_subscribtion` and `subscribtion`.

1. **`{method}/index.blade.php`**: Standalone payment method landing view (`SellerPaymentController` / `SupplierPaymentController`).
2. **`{method}/new_subscribtion/index.blade.php`**: First-time plan checkout (selected from `subscription/confirmation.blade.php` via `pay_method`).
3. **`{method}/subscribtion/index.blade.php`**: Plan upgrade/renewal checkout (selected from `subscription/order_plan/checkoute.blade.php` via `paymentMethod`).
4. **`{method}/invoice/index.blade.php`**: Platform `UserInvoice` payment (selected via `SellerBillingController::invoice_redirect` / `SupplierBillingController::invoice_redirect`).
5. **`wallet/charge/index.blade.php`**: Wallet balance KPIs, charge history table (`BalanceTransaction`), `#selectPaymentMethodModal`, and per-method recharge modals (`#chargeBalanceModal`, `#baridiMobModal`, `#ccpModal`, `#bankTransferModal`).
6. **`wallet/subscribtion/index.blade.php` & `wallet/invoice/index.blade.php`**: Direct balance deduction checkout pages.

---

## 3. Controller & Route Patterns by Payment Flow

### A. Wallet Recharge (`wallet/charge`)
- **Routes (`routes/modules/v1/web_seller.php` & `routes/modules/v1/supplier.php`)**:
  - `GET /{role}-panel/wallet` -> `WalletController@index` (`{role}.wallet`)
  - `GET /{role}-panel/wallet/addition/{id}` -> `WalletController@showAddition` (`{role}.get_wallet`)
  - `POST /{role}-panel/wallet/recharge/{method}` -> `WalletController@payWith...` (`{role}.wallet.recharge.{method}`)
  - Instant gateway recharge posts to `route('{role}.chargilypay.redirect')` or `route('{role}.slickpay.redirect')` with `payment_type=wallet_topup` and `reference_id=auth()->id()`.
- **Proof Storage**:
  - Seller (`SellerWalletController`): uses `App\Services\Seller\SellerMediaService` (active R2/disk, fallback `'seller'` disk under `{$storeName}/wallet_proofs`).
  - Supplier (`SupplierWalletController`): stores on `'supplier'` disk under `{$storeName}/wallet_proofs`.
- **Transaction Creation**: creates `BalanceTransaction` with `status = 'pending'`, `payment_method`, `payment_proof`, `amount`.

### B. New Subscription & Plan Upgrade (`new_subscribtion` / `subscribtion`)
- **New Subscription**:
  - Entry: `SellerPaymentController@redirect` / `SupplierPaymentController@redirect` (`pay_method` -> renders `{method}.new_subscribtion.index`).
  - Submission:
    - Gateway: `POST route('{role}.chargilypay.redirect')` or `POST route('{role}.slickpay.redirect')` with `payment_type=new_{role}_subscription`, `plan_id`, `sub_plan_id`, `reference_id`.
    - Manual proof: `POST route('{role}.new.subscription.payment.{method}')` -> creates pending `SellerPlanOrder` / `SupplierPlanOrder` with `payment_proof` stored on `'public'` disk.
- **Upgrade / Renewal**:
  - Entry: `SellerSubscriptionController` / `SupplierSubscriptionController` (`match($request->paymentMethod)` -> renders `{method}.subscribtion.index`).
  - Submission:
    - Gateway: `POST route('{role}.chargilypay.redirect')` or `POST route('{role}.slickpay.redirect')` with `payment_type={role}_subscription`.
    - Manual proof: `POST route('{role}.subscription.payment.{method}')` -> attaches `payment_proof` and `payment_method` to `SellerPlanOrder` / `SupplierPlanOrder`.
    - Wallet: `POST route('{role}.subscription.payment.wallet')` -> verifies balance, deducts inside `DB::transaction`, logs `BalanceTransaction` + `FinancialLedger`, activates subscription immediately.

### C. Invoice Payment (`invoice`)
- **Entry**: `SellerBillingController@invoice_redirect` / `SupplierBillingController@invoice_redirect`.
- **Submission**:
  - Gateway: `POST route('{role}.chargilypay.redirect')` or `POST route('{role}.slickpay.redirect')` with `payment_type=user_invoice`, `reference_id=$invoice->id`, `amount=$invoice->amount`.
  - Manual proof: `POST route('{role}.billing.invoice.pay')` -> stores `payment_proof`, sets `UserInvoice.status = 'under_review'`.
  - Wallet: `POST route('{role}.billing.invoice.pay')` (`payment_method=wallet`) -> verifies `balance >= outstanding_amount`, deducts balance and `outstanding_amount`, sets `UserInvoice.status = 'paid'`.

### D. Admin Verification & Ledger (`Admins\Admin\PaymentsController`)
- Manual recharge (`recharge_requests`): filters `BalanceTransaction` with `status = 'pending'` -> approves (`approve_recharge`) by crediting `UserBalance` and inserting `FinancialLedger` income, or rejects (`unapprove_recharge`).
- Manual invoices (`invoices_payments`): filters `UserInvoice` with `status = 'under_review'` -> `approve_invoice_payment` adjusts `UserBalance`, marks invoice `paid`, and inserts `FinancialLedger` income.
- Manual subscriptions (`sellers_subscribes_payments` / `suppliers_subscribes_payments`): approves `SellerPlanOrder` / `SupplierPlanOrder`, activates `SellerPlanSubscription` / `SupplierPlanSubscription`, and records `FinancialLedger` income.

### E. Storefront Settings & Customer Checkout (`متاجر الزبائن` — Chargily Pay & Slick Pay)
- **Seller / Supplier Store Settings (`payment_methods/index.blade.php`)**:
  - `SellerSettingController` / `SupplierSettingController` manage `store_payment_methods` JSON in `UserStoreSetting` (keys: `Cash`, `Chargily_Pay`, `Slick_Pay`, `Ccp`, `BaridiMob`) and tenant gateway credentials in `ChargilySettingForTenants` / `SlickPaySettingForTenants`.
  - Shared UI partial `resources/views/users/components/payments/slick_pay_settings_card.blade.php` renders the Slick Pay public key (`user_key`) & sandbox toggle card.
- **Helpers (`Functions.php` / `Supplier/functions.php`)**:
  - `is_chargily_settings_exists($tenant_id)`, `is_seller_chargily_authorized($tenant_id)`.
  - `is_slick_pay_settings_exists($tenant_id)`, `is_seller_slick_pay_authorized($tenant_id)`.
- **Tenant Checkout & Redirect Flow (`TenantsController`)**:
  - Storefront product details (`stores/{role}/components/content/products/product-details.blade.php`), seller landing page (`stores/sellers/landing/show.blade.php`), and cart checkout (`stores/{role}/components/content/checkout/index.blade.php`) display online payment radios when approved, configured, and toggled `'active'`.
  - Selecting `slick_pay` redirects from `TenantsController::order` to `tenant.payments.show_slick_pay` (protected by `SlickPayOk` middleware), rendering `stores/components/payments/slick_pay_order.blade.php`, which submits to `tenant.slickpay.redirect` and settles orders atomically inside `SlickPayController` via live `SlickPayService::getInvoice` verification and `lockForUpdate()`.

---

## 4. Blueprint Checklist: Adding a New Payment Method

When adding a new payment method `<new_method>` (for example `paypal`, `stripe`, `baridipay`, etc.), implement **both `sellers` and `suppliers`** symmetrically following strict MVC:

1. **Database & Admin Account Support (if manual or configurable)**
   - If manual transfer: ensure `admin_bank_accounts.account_type` supports the new type (`AdminBankAccount` labels/badges + `get_default_admin_bank_account` / `get_admin_bank_accounts`).
   - If gateway: store credentials via `.env` / `config/` and create a dedicated table or extend payment tracking models with an idempotency/transaction reference column.

2. **Controller Layer (`app/Http/Controllers/`)**
   - **Gateway Controller** (new `App\Http\Controllers\<Gateway>Controller`): implement `redirect(Request $request)` + `success` / `failed` + signed `webhook(Request $request)` handling all `payment_type` cases (`wallet_topup`, `user_invoice`, `new_seller_subscription`, `seller_subscription`, `new_supplier_subscription`, `supplier_subscription`) inside `DB::transaction` with duplicate-processing guards and `FinancialLedger` logging.
   - **Payment Redirect Controllers**: update `SellerPaymentController@redirect` & `SupplierPaymentController@redirect` (`new_subscribtion`), `SellerSubscriptionController` & `SupplierSubscriptionController` (`subscribtion`), and `SellerBillingController@invoice_redirect` & `SupplierBillingController@invoice_redirect` (`invoice`).
   - **Wallet Controllers**: add `payWith<NewMethod>(Request $request)` (or gateway redirect option) in `SellerWalletController` and `SupplierWalletController`.
   - **Admin Approval (`Admins\Admin\PaymentsController`)**: if the method requires manual proof review, include its `payment_method` slug in `recharge_requests()`, `invoices_payments()`, and subscription payment queries.

3. **Routes (`routes/modules/v1/`)**
   - Register routes in **both** `web_seller.php` (`seller.*`) and `supplier.php` (`supplier.*`) for:
     - `wallet.recharge.<new_method>`
     - `subscription.payment.<new_method>` & `new.subscription.payment.<new_method>`
     - Gateway webhook route (in `web.php` / `api.php` with CSRF exemption if external POST webhook).

4. **Blade Views (`users/{role}/payments/<new_method>` & `users/{role}/components/content/payments/<new_method>`)**
   - Create wrapper + content partial pairs for both `sellers` and `suppliers`:
     - `<new_method>/index.blade.php`
     - `<new_method>/new_subscribtion/index.blade.php`
     - `<new_method>/subscribtion/index.blade.php`
     - `<new_method>/invoice/index.blade.php`
   - Add `<new_method>` option to:
     - `subscription/confirmation.blade.php` (`pay_method` radio)
     - `subscription/order_plan/checkoute.blade.php` (`paymentMethod` select)
     - `payments/wallet/charge/index.blade.php` (`#selectPaymentMethodModal` + dedicated modal)
     - Billing invoice payment selector (`billing/index.blade.php` / `billing/show.blade.php`).
   - Follow `dashboard-modernizer` (Seller `#a40c72`, Supplier `#0f172a`), `safe-ui-styling`, `@csrf`, and `lang/{ar,en,fr}/dashboard.php` translations.

5. **Verification**
   - Run `php -l` on all touched controllers and `php artisan route:list` for `seller.`, `supplier.`, and webhook routes.
   - Run `php artisan view:clear` and verify Blade compilation across all newly added views.
