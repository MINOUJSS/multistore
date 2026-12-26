<?php

namespace App\Http\Controllers;

use App\Models\Admin;
use App\Models\BalanceTransaction;
use App\Models\FinancialLedger;
use App\Models\Seller\SellerOrders;
use App\Models\Seller\SellerPlan;
use App\Models\Seller\SellerPlanOrder;
use App\Models\Seller\SellerPlanPrices;
use App\Models\Seller\SellerPlanSubscription;
use App\Models\SellerServicePurchase;
use App\Models\SlickPayPayment;
use App\Models\SlickPayPaymentForTenants;
use App\Models\SlickPaySettingForTenants;
use App\Models\Supplier\SupplierOrders;
use App\Models\Supplier\SupplierPlan;
use App\Models\Supplier\SupplierPlanOrder;
use App\Models\Supplier\SupplierPlanPrices;
use App\Models\Supplier\SupplierPlanSubscription;
use App\Models\User;
use App\Models\UserBalance;
use App\Models\UserInvoice;
use App\Services\Payments\SlickPayService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;

class SlickPayController extends Controller
{
    public function __construct(protected SlickPayService $slickPayService)
    {
    }

    /**
     * Create a Slick Pay invoice and redirect the user/customer to the SATIM gateway.
     */
    public function redirect(Request $request)
    {
        $type = (string) $request->input('payment_type', '');
        $isTenantOrder = in_array($type, ['seller_order', 'supplier_order'], true);

        try {
            if ($isTenantOrder) {
                return $this->redirectTenantOrder($request, $type);
            }

            return $this->redirectPlatformPayment($request, $type);
        } catch (\Throwable $e) {
            Log::error('SlickPay redirect exception', [
                'type' => $type,
                'message' => $e->getMessage(),
            ]);

            return redirect()->back()->with('error', 'تعذر بدء عملية الدفع عبر Slick Pay: '.$e->getMessage());
        }
    }

    /**
     * Handle user return URL after Slick Pay checkout.
     */
    public function back(Request $request, ?string $scope = null, ?string $paymentId = null)
    {
        $scope = $scope ?: ($request->query('scope') ?? $request->query('amp;scope') ?? 'platform');
        $paymentId = $paymentId ?: ($request->query('payment_id') ?? $request->query('amp;payment_id'));

        if ($scope === 'tenant') {
            $payment = $paymentId ? SlickPayPaymentForTenants::find($paymentId) : null;
            if (!$payment) {
                return redirect()->route('tenant.products')->with('payment_error', 'تعذر العثور على بيانات عملية الدفع أو تم إلغاؤها.');
            }

            $settings = SlickPaySettingForTenants::where('user_id', $payment->user_id)->first();
            $isPaid = $this->syncTenantPaymentStatus(
                $payment,
                $settings?->public_key,
                $settings ? ($settings->mode === 'sandbox') : null
            );

            if ($isPaid) {
                return redirect()->route('tenant.thanks')->with([
                    'success' => 'تمت عملية الدفع بنجاح',
                    'order_id' => $payment->payment_reference_id,
                ]);
            }

            return redirect()->route('tenant.repayment')->with([
                'payment_error' => 'فشل في عملية الدفع يرجى إعادة المحاولة',
                'order_id' => $payment->payment_reference_id,
            ]);
        }

        $payment = $paymentId ? SlickPayPayment::find($paymentId) : null;
        if (!$payment) {
            return redirect()->route('site.index')->with('error', 'تعذر العثور على بيانات عملية الدفع أو تم إلغاؤها.');
        }

        $isPaid = $this->syncPlatformPaymentStatus($payment);
        $user = User::find($payment->user_id);

        return $this->redirectPlatformAfterBack($payment, $user, $isPaid);
    }

    /**
     * Handle Slick Pay server-to-server webhook callback.
     */
    public function webhook(Request $request, ?string $scope = null, ?string $paymentId = null)
    {
        $scope = $scope ?: ($request->query('scope') ?? $request->query('amp;scope') ?? 'platform');
        $paymentId = $paymentId ?: ($request->query('payment_id') ?? $request->query('amp;payment_id'));
        $invoiceId = $request->input('id') ?? $request->input('data.id') ?? $request->input('invoice.id');

        Log::info('SlickPay webhook received', [
            'scope' => $scope,
            'payment_id' => $paymentId,
            'invoice_id' => $invoiceId,
        ]);

        try {
            if ($scope === 'tenant') {
                $payment = $paymentId
                    ? SlickPayPaymentForTenants::find($paymentId)
                    : ($invoiceId ? SlickPayPaymentForTenants::where('slickpay_invoice_id', (string) $invoiceId)->first() : null);

                if (!$payment) {
                    return response()->json(['status' => 'ignored'], 200);
                }

                $settings = SlickPaySettingForTenants::where('user_id', $payment->user_id)->first();
                $this->syncTenantPaymentStatus(
                    $payment,
                    $settings?->public_key,
                    $settings ? ($settings->mode === 'sandbox') : null
                );

                return response()->json(['status' => 'ok'], 200);
            }

            $payment = $paymentId
                ? SlickPayPayment::find($paymentId)
                : ($invoiceId ? SlickPayPayment::where('slickpay_invoice_id', (string) $invoiceId)->first() : null);

            if (!$payment) {
                return response()->json(['status' => 'ignored'], 200);
            }

            $this->syncPlatformPaymentStatus($payment);

            return response()->json(['status' => 'ok'], 200);
        } catch (\Throwable $e) {
            Log::error('SlickPay webhook error', ['message' => $e->getMessage()]);

            return response()->json(['status' => 'error'], 500);
        }
    }

    /**
     * Initiate a central platform Slick Pay checkout session (wallet, invoice, subscription).
     */
    private function redirectPlatformPayment(Request $request, string $type)
    {
        $user = auth()->user();
        if (!$user) {
            abort(403);
        }

        [$amount, $referenceId, $itemLabel] = $this->preparePlatformOrderAndAmount($request, $user, $type);

        if ($amount <= 0) {
            return redirect()->back()->with('error', 'قيمة الدفع غير صالحة.');
        }

        $payment = SlickPayPayment::create([
            'user_id' => $user->id,
            'status' => 'pending',
            'currency' => 'dzd',
            'amount' => $amount,
            'payment_type' => $type,
            'payment_reference_id' => $referenceId,
        ]);

        $backRoute = $user->type === 'supplier' ? 'supplier.slickpay.back' : 'seller.slickpay.back';
        $returnUrl = route($backRoute, ['scope' => 'platform', 'payment_id' => $payment->id]);
        $webhookUrl = rtrim((string) config('app.url'), '/').'/slickpay/webhook/platform/'.$payment->id;
        $profile = $user->type === 'supplier' ? $user->supplier : $user->seller;
        $contactPayload = $this->buildContactPayload(
            fullName: $profile?->full_name ?: $user->name,
            firstName: $profile?->first_name,
            lastName: $profile?->last_name,
            phone: $user->phone,
            email: $profile?->email ?: $user->email,
            address: $profile?->address,
        );

        $invoice = $this->slickPayService->createInvoice(array_merge([
            'amount' => (float) $amount,
            'url' => $returnUrl,
            'webhook_url' => $webhookUrl,
            'items' => [
                [
                    'name' => $itemLabel,
                    'price' => (float) $amount,
                    'quantity' => 1,
                ],
            ],
        ], $contactPayload));

        $payment->update([
            'slickpay_invoice_id' => $invoice['invoice_id'],
            'checkout_url' => $invoice['url'],
            'payload' => $invoice['raw'],
        ]);

        return redirect()->away($invoice['url']);
    }

    /**
     * Initiate a tenant storefront customer order checkout via that store's Slick Pay keys.
     */
    private function redirectTenantOrder(Request $request, string $type)
    {
        $tenantId = $request->input('tenant_id') ?: tenant('id');
        $tenantUser = $tenantId ? get_user_data($tenantId) : null;

        if (!$tenantUser) {
            return redirect()->back()->with('error', 'المتجر غير موجود.');
        }

        $settings = SlickPaySettingForTenants::where('user_id', $tenantUser->id)->first();
        if (!$settings || empty($settings->public_key)) {
            return redirect()->back()->with('error', 'إعدادات Slick Pay غير مكتملة لهذا المتجر.');
        }

        $order = $type === 'supplier_order'
            ? SupplierOrders::findOrFail($request->input('reference_id'))
            : SellerOrders::findOrFail($request->input('reference_id'));

        $amount = (float) $order->total_price;
        if ($amount <= 0) {
            return redirect()->back()->with('error', 'قيمة الطلب غير صالحة.');
        }

        $payment = SlickPayPaymentForTenants::where('user_id', $tenantUser->id)
            ->where('payment_type', $type)
            ->where('payment_reference_id', $order->id)
            ->where('status', 'pending')
            ->first();

        if (!$payment) {
            $payment = SlickPayPaymentForTenants::create([
                'user_id' => $tenantUser->id,
                'status' => 'pending',
                'currency' => 'dzd',
                'amount' => $amount,
                'payment_type' => $type,
                'payment_reference_id' => $order->id,
            ]);
        }

        $returnUrl = route('tenant.slickpay.back', ['scope' => 'tenant', 'payment_id' => $payment->id]);
        $webhookUrl = rtrim((string) config('app.url'), '/').'/slickpay/webhook/tenant/'.$payment->id;
        $contactPayload = $this->buildContactPayload(
            fullName: $order->customer_name,
            firstName: null,
            lastName: null,
            phone: $order->phone,
            email: $order->email ?? $tenantUser->email,
            address: $order->shipping_address ?: $order->billing_address,
        );

        $invoice = $this->slickPayService->createInvoice(
            array_merge([
                'amount' => $amount,
                'url' => $returnUrl,
                'webhook_url' => $webhookUrl,
                'items' => [
                    [
                        'name' => 'Order #'.($order->order_number ?? $order->id),
                        'price' => $amount,
                        'quantity' => 1,
                    ],
                ],
            ], $contactPayload),
            $settings->public_key,
            $settings->mode === 'sandbox'
        );

        $payment->update([
            'slickpay_invoice_id' => $invoice['invoice_id'],
            'checkout_url' => $invoice['url'],
            'payload' => $invoice['raw'],
        ]);

        return redirect()->away($invoice['url']);
    }

    /**
     * Calculate amount and reference server-side for platform payments.
     */
    private function preparePlatformOrderAndAmount(Request $request, User $user, string $type): array
    {
        if ($type === 'wallet_topup') {
            $validated = $request->validate(['amount' => 'required|numeric|min:50']);

            // return [(float) $validated['amount'], $user->id, 'Wallet Top-Up'];
            return [(float) $validated['amount'], $user->id, 'wallet_topup'];
        }

        if ($type === 'user_invoice') {
            $invoice = UserInvoice::where('user_id', $user->id)->findOrFail($request->input('reference_id'));

            return [(float) $invoice->amount, $invoice->id, 'Invoice #'.($invoice->invoice_number ?? $invoice->id)];
        }

        if ($type === 'new_seller_subscription') {
            return $this->createPendingSubscriptionOrder($request, $user, 'seller', true);
        }

        if ($type === 'seller_subscription') {
            return $this->createPendingSubscriptionOrder($request, $user, 'seller', false);
        }

        if ($type === 'new_supplier_subscription') {
            return $this->createPendingSubscriptionOrder($request, $user, 'supplier', true);
        }

        if ($type === 'supplier_subscription') {
            return $this->createPendingSubscriptionOrder($request, $user, 'supplier', false);
        }

        abort(422, 'Unsupported payment type.');
    }

    /**
     * Create a pending seller/supplier plan order with server-calculated pricing.
     */
    private function createPendingSubscriptionOrder(Request $request, User $user, string $role, bool $isNew): array
    {
        $isSeller = $role === 'seller';
        $entity = $isSeller ? get_seller_data($user->tenant_id) : get_supplier_data($user->tenant_id);
        $planModel = $isSeller ? SellerPlan::class : SupplierPlan::class;
        $priceModel = $isSeller ? SellerPlanPrices::class : SupplierPlanPrices::class;
        $orderModel = $isSeller ? SellerPlanOrder::class : SupplierPlanOrder::class;
        $subModel = $isSeller ? SellerPlanSubscription::class : SupplierPlanSubscription::class;
        $fk = $isSeller ? 'seller_id' : 'supplier_id';

        if ($isNew) {
            $plan = $planModel::findOrFail($request->input('plan_id'));
            $amount = (float) $plan->price;
            $duration = 30;
            if ($request->input('sub_plan_id')) {
                $subPlan = $priceModel::find($request->input('sub_plan_id'));
                if ($subPlan) {
                    $amount = (float) $subPlan->price;
                    $duration = (int) $subPlan->duration;
                }
            }
            $planId = $plan->id;
        } else {
            $oldSub = $subModel::where($fk, $entity->id)->firstOrFail();
            $restDays = max(0, $oldSub->duration - appDiffInDays(now(), $oldSub->subscription_start_date));
            $existingOrder = $orderModel::findOrFail($request->input('order_id'));
            $newPlan = $planModel::findOrFail($existingOrder->plan_id);
            $duration = 30;
            $subPrice = null;

            if ($request->input('sub_plan_id')) {
                $subPrice = $priceModel::find($request->input('sub_plan_id'));
                if ($subPrice) {
                    $duration = (int) $subPrice->duration;
                }
            }

            if ($oldSub->plan_id == 1 && in_array((int) $newPlan->id, [2, 3], true)) {
                $amount = $subPrice ? (float) $subPrice->price : (float) $newPlan->price;
            } elseif ($oldSub->plan_id == 2 && (int) $newPlan->id === 3) {
                $rest = $isSeller
                    ? get_rest_off_current_seller_plan($entity->id, $oldSub->plan_id, $newPlan->id, $restDays)
                    : get_rest_off_current_supplier_plan($entity->id, $oldSub->plan_id, $newPlan->id, $restDays);
                $amount = max(0, (float) $newPlan->price - (float) $rest);
            } else {
                $amount = 0;
            }
            $planId = $newPlan->id;
        }

        $orderModel::where($fk, $entity->id)->where('status', 'pending')->delete();

        $orderModel::create([
            'plan_id' => $planId,
            $fk => $entity->id,
            'duration' => $duration,
            'price' => $amount,
            'discount' => 0,
            'payment_method' => 'slick_pay',
            'status' => 'pending',
            'payment_status' => 'unpaid',
            'start_date' => now(),
            'end_date' => now()->addDays($duration),
        ]);

        return [$amount, $entity->id, ucfirst($role).' Plan #'.$planId];
    }

    /**
     * Verify live invoice from Slick Pay and idempotently settle a platform payment.
     */
    private function syncPlatformPaymentStatus(SlickPayPayment $payment): bool
    {
        if ($payment->status === 'paid') {
            return true;
        }

        if (empty($payment->slickpay_invoice_id)) {
            return false;
        }

        $invoiceData = $this->slickPayService->getInvoice($payment->slickpay_invoice_id);
        if (empty($invoiceData)) {
            return false;
        }

        if ($this->slickPayService->isInvoiceFailed($invoiceData)) {
            $payment->update(['status' => 'failed', 'payload' => $invoiceData]);

            return false;
        }

        if (!$this->slickPayService->isInvoicePaid($invoiceData)) {
            return false;
        }

        DB::transaction(function () use ($payment, $invoiceData) {
            $locked = SlickPayPayment::whereKey($payment->id)->lockForUpdate()->first();
            if (!$locked || $locked->status === 'paid') {
                return;
            }

            $locked->status = 'paid';
            $locked->payload = $invoiceData;
            $locked->save();

            $this->settlePlatformPayment($locked);
        });

        return true;
    }

    /**
     * Verify live invoice and idempotently settle a tenant storefront customer order.
     */
    private function syncTenantPaymentStatus(SlickPayPaymentForTenants $payment, ?string $publicKey, ?bool $sandbox): bool
    {
        if ($payment->status === 'paid') {
            return true;
        }

        if (empty($payment->slickpay_invoice_id) || empty($publicKey)) {
            return false;
        }

        $invoiceData = $this->slickPayService->getInvoice($payment->slickpay_invoice_id, $publicKey, $sandbox);
        if (empty($invoiceData)) {
            return false;
        }

        if ($this->slickPayService->isInvoiceFailed($invoiceData)) {
            $payment->update(['status' => 'failed', 'payload' => $invoiceData]);

            return false;
        }

        if (!$this->slickPayService->isInvoicePaid($invoiceData)) {
            return false;
        }

        DB::transaction(function () use ($payment, $invoiceData) {
            $locked = SlickPayPaymentForTenants::whereKey($payment->id)->lockForUpdate()->first();
            if (!$locked || $locked->status === 'paid') {
                return;
            }

            $locked->status = 'paid';
            $locked->payload = $invoiceData;
            $locked->save();

            $this->settleTenantOrder($locked);
        });

        return true;
    }

    /**
     * Apply business settlement for a confirmed platform payment.
     */
    private function settlePlatformPayment(SlickPayPayment $payment): void
    {
        $amount = (float) $payment->amount;

        switch ($payment->payment_type) {
            case 'wallet_topup':
                $balance = UserBalance::firstOrCreate(
                    ['user_id' => $payment->user_id],
                    ['balance' => 0, 'outstanding_amount' => 0]
                );
                $balance->balance += $amount;
                $balance->save();

                BalanceTransaction::create([
                    'user_id' => $payment->user_id,
                    'transaction_type' => 'addition',
                    'payment_method' => 'slick_pay',
                    'amount' => $amount,
                    'description' => 'شحن الرصيد بواسطة Slick Pay - معرف العملية #'.$payment->id,
                    'status' => 'completed',
                ]);

                FinancialLedger::create([
                    'owner_type' => Admin::class,
                    'owner_id' => 1,
                    'source_type' => SlickPayPayment::class,
                    'source_id' => $payment->id,
                    'amount' => $amount,
                    'type' => 'income',
                    'category' => 'wallet_topup',
                    'note' => 'تم شحن رصيد المحفظة عبر Slick Pay بنجاح',
                ]);
                break;

            case 'user_invoice':
                $invoice = UserInvoice::find($payment->payment_reference_id);
                if ($invoice && $invoice->status !== 'paid') {
                    $invoice->update([
                        'status' => 'paid',
                        'paid_at' => now(),
                        'payment_method' => 'slick_pay',
                    ]);

                    $user = User::find($invoice->user_id);
                    if ($user && $user->balance) {
                        $user->balance()->update([
                            'balance' => max(0, $user->balance->balance - $invoice->amount),
                            'outstanding_amount' => max(0, $user->balance->outstanding_amount - $invoice->amount),
                        ]);
                    }

                    FinancialLedger::create([
                        'owner_type' => Admin::class,
                        'owner_id' => 1,
                        'source_type' => SlickPayPayment::class,
                        'source_id' => $payment->id,
                        'amount' => $amount,
                        'type' => 'income',
                        'category' => 'user_invoice',
                        'note' => 'تم دفع فاتورة مستخدم عبر Slick Pay',
                    ]);
                }
                break;

            case 'new_seller_subscription':
            case 'seller_subscription':
                $this->activateSubscription($payment, 'seller');
                break;

            case 'new_supplier_subscription':
            case 'supplier_subscription':
                $this->activateSubscription($payment, 'supplier');
                break;
        }
    }

    /**
     * Activate seller or supplier subscription order and record platform revenue.
     */
    private function activateSubscription(SlickPayPayment $payment, string $role): void
    {
        $isSeller = $role === 'seller';
        $orderModel = $isSeller ? SellerPlanOrder::class : SupplierPlanOrder::class;
        $subModel = $isSeller ? SellerPlanSubscription::class : SupplierPlanSubscription::class;
        $fk = $isSeller ? 'seller_id' : 'supplier_id';

        $order = $orderModel::where($fk, $payment->payment_reference_id)
            ->where('status', 'pending')
            ->latest()
            ->first();

        if ($order) {
            $order->update([
                'status' => 'approved',
                'payment_status' => 'paid',
                'payment_method' => 'slick_pay',
            ]);
        }

        $subscription = $subModel::where($fk, $payment->payment_reference_id)->first();
        if ($subscription) {
            $duration = $order ? (int) $order->duration : (int) ($subscription->duration ?: 30);
            $subscription->update([
                'plan_id' => $order ? $order->plan_id : $subscription->plan_id,
                'duration' => $duration,
                'price' => $payment->amount,
                'discount' => 0,
                'payment_method' => 'slick_pay',
                'payment_status' => 'paid',
                'subscription_start_date' => now(),
                'subscription_end_date' => now()->addDays($duration),
                'status' => 'paid',
            ]);

            FinancialLedger::create([
                'owner_type' => Admin::class,
                'owner_id' => 1,
                'source_type' => SlickPayPayment::class,
                'source_id' => $payment->id,
                'amount' => $payment->amount,
                'type' => 'income',
                'category' => $role.'_subscription',
                'note' => 'تم دفع اشتراك '.($isSeller ? 'بائع' : 'مورد').' عبر Slick Pay',
            ]);
        }
    }

    /**
     * Mark a tenant storefront order paid upon verified Slick Pay settlement.
     */
    private function settleTenantOrder(SlickPayPaymentForTenants $payment): void
    {
        if ($payment->payment_type === 'supplier_order') {
            $order = SupplierOrders::find($payment->payment_reference_id);
            if ($order) {
                $order->update([
                    'payment_status' => 'paid',
                    'payment_method' => 'slick_pay',
                    'confirmation_status' => 'confirmed',
                    'confirmed_by_user_id' => $payment->user_id,
                    'confirmed_at' => now(),
                    'status' => 'processing',
                ]);
            }

            return;
        }

        $order = SellerOrders::with('items')->find($payment->payment_reference_id);
        if (!$order) {
            return;
        }

        $isDigitalSingleItem = $order->items->count() === 1 && $order->items->first()->product_type === 'digital';

        $order->payment_status = 'paid';
        $order->payment_method = 'slick_pay';
        $order->confirmation_status = 'confirmed';
        $order->confirmed_by_user_id = $payment->user_id;
        $order->confirmed_at = now();

        if ($isDigitalSingleItem) {
            $order->status = 'delivered';
            $order->max_downloads = 3;
            $order->download_token = (string) Str::uuid();
            $order->download_expires_at = now()->addHours(24);

            $seller = get_seller_data_from_id($order->seller_id);
            $planId = $seller?->plan_subscription?->plan_id;
            if ($seller && ($planId == 1 || !in_array((int) $planId, [2, 3], true))) {
                $servicePurchase = SellerServicePurchase::where('user_id', $payment->user_id)
                    ->where('status', 'active')
                    ->where('orders_remaining', '>', 0)
                    ->whereHas('service', fn ($q) => $q->where('category', 'payment'))
                    ->orderBy('id', 'asc')
                    ->first();

                if ($servicePurchase) {
                    $servicePurchase->consumeOrder();
                }
            }
        } else {
            $order->status = 'processing';
        }

        $order->save();
    }

    /**
     * Redirect platform users back to the exact Chargily-equivalent dashboard page.
     */
    private function redirectPlatformAfterBack(SlickPayPayment $payment, ?User $user, bool $isPaid)
    {
        $prefix = $user?->type === 'supplier' ? 'supplier' : 'seller';
        $flashKey = $isPaid ? 'success' : 'error';
        $flashMessage = $isPaid
            ? 'تمت عملية الدفع بنجاح'
            : 'فشل في عملية الدفع أو تم إلغاؤها';

        if ($payment->payment_type === 'wallet_topup') {
            return redirect()->route("{$prefix}.wallet")->with($flashKey, $flashMessage);
        }

        if ($payment->payment_type === 'user_invoice') {
            return redirect()->route("{$prefix}.billing.invoice.show", $payment->payment_reference_id)->with($flashKey, $flashMessage);
        }

        return redirect()->route("{$prefix}.dashboard")->with($flashKey, $flashMessage);
    }

    /**
     * Build Slick Pay inline contact fields required when no saved contact UUID is passed.
     */
    private function buildContactPayload(
        ?string $fullName,
        ?string $firstName,
        ?string $lastName,
        ?string $phone,
        ?string $email,
        ?string $address
    ): array {
        $resolvedFirst = trim((string) $firstName);
        $resolvedLast = trim((string) $lastName);

        if ($resolvedFirst === '' || $resolvedLast === '') {
            $parts = preg_split('/\s+/', trim((string) $fullName), 2, PREG_SPLIT_NO_EMPTY) ?: [];
            $resolvedFirst = $resolvedFirst !== '' ? $resolvedFirst : ($parts[0] ?? 'Customer');
            $resolvedLast = $resolvedLast !== '' ? $resolvedLast : ($parts[1] ?? $resolvedFirst);
        }

        return [
            'firstname' => $resolvedFirst,
            'lastname' => $resolvedLast,
            'phone' => trim((string) $phone) !== '' ? trim((string) $phone) : '0550000000',
            'email' => filter_var(trim((string) $email), FILTER_VALIDATE_EMAIL) ? trim((string) $email) : 'customer@dzora.net',
            'address' => trim((string) $address) !== '' ? trim((string) $address) : 'Algeria',
        ];
    }
}
