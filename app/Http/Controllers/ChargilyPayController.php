<?php

namespace App\Http\Controllers;

use App\Models\Seller\SellerOrderItems;
use App\Models\Seller\SellerOrders;
use App\Models\Seller\SellerPlan;
use App\Models\Seller\SellerPlanOrder;
use App\Models\Seller\SellerPlanPrices;
use App\Models\Seller\SellerPlanSubscription;
use App\Models\Supplier\SupplierOrderItems;
use App\Models\Supplier\SupplierOrders;
use App\Models\Supplier\SupplierPlan;
use App\Models\Supplier\SupplierPlanOrder;
use App\Models\Supplier\SupplierPlanPrices;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\URL;
use Illuminate\Support\Str;

class ChargilyPayController extends Controller
{
    /**
     * The client will be redirected to the ChargilyPay payment page.
     */
    public function redirect(Request $request)
    {
        $user = auth()->user();
        $currency = 'dzd';
        $amount = $request->amount;
        $type = $request->payment_type; // 'invoice' | 'subscription' | 'other'
        $referenceId = $request->reference_id;

        // validation
        if ($type == 'wallet_topup') {
            $validated = $request->validate([
                'amount' => 'required|numeric|min:50',
            ]);
        } elseif ($type == 'new_supplier_subscription') {
            // get plan data
            $plan = SupplierPlan::findOrFail($request->plan_id);
            $amount = $plan->price;
            $duration = '30';
            if ($request->sub_plan_id != 0) {
                $sub_plan = SupplierPlanPrices::find($request->sub_plan_id);
                if ($sub_plan) {
                    $amount = $sub_plan->price;
                    $duration = $sub_plan->duration;
                }
            }
            // التحقق من وجود طلب سابق معلق
            $existingOrder = SupplierPlanOrder::where('supplier_id', $referenceId)
            ->where('status', 'pending')
            ->first();
            if ($existingOrder) {
                // حذف الطلب السابق
                $existingOrder->delete();
            }
            // create order
            $order = SupplierPlanOrder::create([
                'plan_id' => $plan->id,
                'supplier_id' => get_supplier_data($user->tenant_id)->id,
                'duration' => $duration,
                'price' => $amount,
                'discount' => 0,
                'payment_method' => 'chargily',
                'status' => 'pending',
                'payment_status' => 'unpaid',
                'start_date' => now(),
                'end_date' => now()->addDays($duration),
            ]);
        } elseif ($type == 'supplier_subscription') {
            $old_subscription = \App\Models\Supplier\SupplierPlanSubscription::where('supplier_id', $request->reference_id)->first();
            $rest_days = $old_subscription->duration - appDiffInDays(now(), $old_subscription->subscription_start_date);
            $order = SupplierPlanOrder::findOrFail($request->order_id);
            $new_plan = SupplierPlan::findOrFail($order->plan_id);
            // $amount=$new_plan->price;
            $duration = '30';
            if ($request->sub_plan_id != 0) {
                $sub_plan = SupplierPlanPrices::find($request->sub_plan_id);
                if ($sub_plan) {
                    // $amount=$sub_plan->price;
                    $duration = $sub_plan->duration;
                }
            }
            // التحقق من وجود طلب سابق معلق
            $existingOrder = SupplierPlanOrder::where('supplier_id', $referenceId)
            ->where('status', 'pending')
            ->first();
            if ($existingOrder) {
                // حذف الطلب السابق
                $existingOrder->delete();
                // // إلغاء الطلب السابق
                // $existingOrder->update([
                //     'payment_status' => 'failed',
                //     'status' => 'cancelled',
                // ]);
            }

            // If switching from basic plan (1) to plan 2 or 3, apply full new plan price
            if ($old_subscription->plan_id == 1 && in_array($new_plan->id, [2, 3])) {
                if (empty($request->sub_plan_id) || $request->sub_plan_id == 0) {
                    $amount = $new_plan->price;
                } else {
                    $sub_plan = SupplierPlanPrices::findOrFail($request->sub_plan_id);
                    $amount = $sub_plan->price;
                }
            } elseif ($old_subscription->plan_id == 2 && $new_plan->id == 3) {
                $rest = get_rest_off_current_supplier_plan(
                    $request->reference_id,
                    $old_subscription->plan_id,
                    $new_plan->id,
                    $rest_days
                );
                // $amount = $new_plan->price - $rest;
                $amount = $new_plan->price - $rest;
            } else {
                $amount = 0;
            }

            // create order
            $order = SupplierPlanOrder::create([
                'plan_id' => $order->plan_id,
                'supplier_id' => get_supplier_data($user->tenant_id)->id,
                'duration' => $duration,
                'price' => $amount,
                'discount' => 0,
                'payment_method' => 'chargily',
                'status' => 'pending',
                'payment_status' => 'unpaid',
                'start_date' => now(),
                'end_date' => now()->addDays($duration),
            ]);
        } elseif ($type == 'supplier_order') {
            $order = SupplierOrders::findOrfail($request->reference_id);
            $order_items = SupplierOrderItems::where('order_id', $order->id)->get();
            $amount = $order->total_price;
            $user_id = get_user_data($request->tenant_id)->id;
            // check if payment exist
            $payment_exist = \App\Models\ChargilyPaymentForTenants::where('user_id', $user_id)->where('payment_type', 'supplier_order')->where('status', 'pending')->where('payment_reference_id', $order->id)->first();
            if ($payment_exist) {
                $payment_exist->delete();
            }
            $payment = \App\Models\ChargilyPaymentForTenants::create([
                'user_id' => $user_id,
                'status' => 'pending',
                'currency' => $currency,
                'amount' => $amount,
                'payment_type' => $type,
                'payment_reference_id' => $referenceId,
            ]);

            if ($payment) {
                $checkout = $this->chargilyPayForTenantsInstance($request->tenant_id)->checkouts()->create([
                    'metadata' => [
                        'payment_id' => $payment->id,
                        'payment_type' => $type,
                        'reference_id' => $referenceId,
                        'tenant_id' => $request->tenant_id,
                    ],
                    'locale' => 'ar',
                    'amount' => $payment->amount,
                    'currency' => $payment->currency,
                    'description' => "دفع من نوع {$type} رقم {$referenceId}",
                    'success_url' => route('tenant.chargilypay.back'),
                    'failure_url' => route('tenant.chargilypay.back'),
                    'webhook_endpoint' => route('chargilypay.webhook_endpoint', ['tenant_id' => $request->tenant_id]),
                ]);
                if ($checkout) {
                    // update checkout url
                    $payment->update([
                        'checkout_url' => $checkout->getUrl(),
                    ]);

                    return redirect($checkout->getUrl());
                }
            }
        }
        // start for seller
        elseif ($type == 'new_seller_subscription') {
            // get plan data
            $plan = SellerPlan::findOrFail($request->plan_id);
            $amount = $plan->price;
            $duration = '30';
            if ($request->sub_plan_id != 0) {
                $sub_plan = SellerPlanPrices::find($request->sub_plan_id);
                if ($sub_plan) {
                    $amount = $sub_plan->price;
                    $duration = $sub_plan->duration;
                }
            }
            // التحقق من وجود طلب سابق معلق
            $existingOrder = SellerPlanOrder::where('seller_id', $referenceId)
            ->where('status', 'pending')
            ->first();
            if ($existingOrder) {
                // حذف الطلب السابق
                $existingOrder->delete();
            }
            // create order
            $order = SellerPlanOrder::create([
                'plan_id' => $plan->id,
                'seller_id' => get_seller_data($user->tenant_id)->id,
                'duration' => $duration,
                'price' => $amount,
                'discount' => 0,
                'payment_method' => 'chargily',
                'status' => 'pending',
                'payment_status' => 'unpaid',
                'start_date' => now(),
                'end_date' => now()->addDays($duration),
            ]);
        } elseif ($type == 'seller_subscription') {
            $old_subscription = SellerPlanSubscription::where('seller_id', $request->reference_id)->first();
            $rest_days = $old_subscription->duration - appDiffInDays(now(), $old_subscription->subscription_start_date);
            $order = SellerPlanOrder::findOrFail($request->order_id);
            $new_plan = SellerPlan::findOrFail($order->plan_id);
            // $amount=$new_plan->price;
            $duration = '30';
            if ($request->sub_plan_id != 0) {
                $sub_plan = SellerPlanPrices::find($request->sub_plan_id);
                if ($sub_plan) {
                    // $amount=$sub_plan->price;
                    $duration = $sub_plan->duration;
                }
            }
            // التحقق من وجود طلب سابق معلق
            $existingOrder = SellerPlanOrder::where('seller_id', $referenceId)
            ->where('status', 'pending')
            ->first();
            if ($existingOrder) {
                // حذف الطلب السابق
                $existingOrder->delete();
                // // إلغاء الطلب السابق
                // $existingOrder->update([
                //     'payment_status' => 'failed',
                //     'status' => 'cancelled',
                // ]);
            }

            // If switching from basic plan (1) to plan 2 or 3, apply full new plan price
            if ($old_subscription->plan_id == 1 && in_array($new_plan->id, [2, 3])) {
                if (empty($request->sub_plan_id) || $request->sub_plan_id == 0) {
                    $amount = $new_plan->price;
                } else {
                    $sub_plan = SellerPlanPrices::findOrFail($request->sub_plan_id);
                    $amount = $sub_plan->price;
                }
            } elseif ($old_subscription->plan_id == 2 && $new_plan->id == 3) {
                $rest = get_rest_off_current_seller_plan(
                    $request->reference_id,
                    $old_subscription->plan_id,
                    $new_plan->id,
                    $rest_days
                );
                // $amount = $new_plan->price - $rest;
                $amount = $new_plan->price - $rest;
            } else {
                $amount = 0;
            }

            // create order
            $order = SellerPlanOrder::create([
                'plan_id' => $order->plan_id,
                'seller_id' => get_seller_data($user->tenant_id)->id,
                'duration' => $duration,
                'price' => $amount,
                'discount' => 0,
                'payment_method' => 'chargily',
                'status' => 'pending',
                'payment_status' => 'unpaid',
                'start_date' => now(),
                'end_date' => now()->addDays($duration),
            ]);
        } elseif ($type == 'seller_order') {
            $order = SellerOrders::findOrfail($request->reference_id);
            $order_items = SellerOrderItems::where('order_id', $order->id)->get();
            $amount = $order->total_price;
            $user_id = get_user_data($request->tenant_id)->id;
            // check if payment exist
            $payment_exist = \App\Models\ChargilyPaymentForTenants::where('user_id', $user_id)->where('payment_type', 'supplier_order')->where('status', 'pending')->where('payment_reference_id', $order->id)->first();
            if ($payment_exist) {
                $payment_exist->delete();
            }
            $payment = \App\Models\ChargilyPaymentForTenants::create([
                'user_id' => $user_id,
                'status' => 'pending',
                'currency' => $currency,
                'amount' => $amount,
                'payment_type' => $type,
                'payment_reference_id' => $referenceId,
            ]);

            if ($payment) {
                $checkout = $this->chargilyPayForTenantsInstance($request->tenant_id)->checkouts()->create([
                    'metadata' => [
                        'payment_id' => $payment->id,
                        'payment_type' => $type,
                        'reference_id' => $referenceId,
                        'tenant_id' => $request->tenant_id,
                    ],
                    'locale' => 'ar',
                    'amount' => $payment->amount,
                    'currency' => $payment->currency,
                    'description' => "دفع من نوع {$type} رقم {$referenceId}",
                    'success_url' => route('tenant.chargilypay.back'),
                    'failure_url' => route('tenant.chargilypay.back'),
                    'webhook_endpoint' => route('chargilypay.webhook_endpoint', ['tenant_id' => $request->tenant_id]),
                ]);
                if ($checkout) {
                    // update checkout url
                    $payment->update([
                        'checkout_url' => $checkout->getUrl(),
                    ]);

                    return redirect($checkout->getUrl());
                }
            }
        }
        // end for seller

        if ($user !== null) {
            $payment = \App\Models\ChargilyPayment::create([
                'user_id' => $user->id,
                'status' => 'pending',
                'currency' => $currency,
                'amount' => $amount,
                'payment_type' => $type,
                'payment_reference_id' => $referenceId,
            ]);
            // get user type
            if ($user->type == 'seller') {
                $success_url = route('seller.chargilypay.back');
                $failure_url = route('seller.chargilypay.back');
            } else {
                $success_url = route('supplier.chargilypay.back');
                $failure_url = route('supplier.chargilypay.back');
            }

            if ($payment) {
                $checkout = $this->chargilyPayInstance()->checkouts()->create([
                    'metadata' => [
                        'payment_id' => $payment->id,
                        'payment_type' => $type,
                        'reference_id' => $referenceId,
                    ],
                    'locale' => 'ar',
                    'amount' => $payment->amount,
                    'currency' => $payment->currency,
                    'description' => "دفع من نوع {$type} رقم {$referenceId}",
                    'success_url' => $success_url,
                    'failure_url' => $failure_url,
                    'webhook_endpoint' => route('chargilypay.webhook_endpoint'),
                ]);
                if ($checkout) {
                    // update checkout url
                    $payment->update([
                        'checkout_url' => $checkout->getUrl(),
                    ]);

                    return redirect($checkout->getUrl());
                }
            }
        }

        return dd('Redirection failed');
    }

    /**
     * Your client you will redirected to this link after payment is completed ,failed or canceled.
     */
    public function back(Request $request)
    {
        $user = null;
        $checkout_id = $request->input('checkout_id');
        $checkout = null;

        if ($checkout_id) {
            try {
                if (function_exists('tenant') && tenant('id')) {
                    $checkout = $this->chargilyPayForTenantsInstance(tenant('id'))->checkouts()->get($checkout_id);
                } else {
                    $checkout = $this->chargilyPayInstance()->checkouts()->get($checkout_id);
                }
            } catch (\Exception $e) {
                Log::error('Chargily back checkout fetch error: '.$e->getMessage());
            }
        }

        $payment = null;
        if ($checkout) {
            $metadata = $checkout->getMetadata();
            if (isset($metadata['payment_type']) && ($metadata['payment_type'] == 'supplier_order' || $metadata['payment_type'] == 'seller_order')) {
                $payment = \App\Models\ChargilyPaymentForTenants::find($metadata['payment_id'] ?? null);
            } elseif (isset($metadata['payment_id'])) {
                $payment = \App\Models\ChargilyPayment::find($metadata['payment_id']);
            }
        }

        // في حال لم يتم العثور على سجل الدفع
        if (!$payment) {
            if (function_exists('tenant') && tenant('id')) {
                return redirect()->route('tenant.store')->with('payment_error', 'تعذر العثور على بيانات عملية الدفع أو تم إلغاؤها.');
            }

            return redirect()->route('site.index')->with('error', 'تعذر العثور على بيانات عملية الدفع أو تم إلغاؤها.');
        }

        $isPaid = ($payment->status == 'paid') || ($checkout && $checkout->getStatus() == 'paid');

        if ($isPaid) {
            // get user type
            if ($payment->payment_type == 'wallet_topup') {
                $user = get_user_data_from_id($payment->payment_reference_id);
                if ($user && $user->type == 'seller') {
                    return redirect()->route('seller.wallet')->with('success', 'تمت عملية الدفع بنجاح');
                } elseif ($user && $user->type == 'supplier') {
                    return redirect()->route('supplier.wallet')->with('success', 'تمت عملية الدفع بنجاح');
                }
            }
            if ($payment->payment_type == 'user_invoice') {
                Log::info($payment->payment_reference_id);
                $user = get_user_data_from_invoice_id($payment->payment_reference_id);
                Log::info($user);
                if ($user && $user->type == 'seller') {
                    return redirect()->route('seller.billing.invoice.show', $payment->payment_reference_id)->with('success', 'تمت عملية الدفع بنجاح');
                } elseif ($user && $user->type == 'supplier') {
                    return redirect()->route('supplier.billing.invoice.show', $payment->payment_reference_id)->with('success', 'تمت عملية الدفع بنجاح');
                }
            }
            if ($payment->payment_type == 'new_supplier_subscription' || $payment->payment_type == 'supplier_subscription' || ($user !== null && $user->type == 'supplier')) {
                return redirect()->route('supplier.dashboard')->with('success', 'تمت عملية الدفع بنجاح');
            } elseif ($payment->payment_type == 'supplier_order') {
                return redirect()->route('tenant.thanks')->with('success', 'تمت عملية الدفع بنجاح');
            } elseif ($payment->payment_type == 'new_seller_subscription' || $payment->payment_type == 'seller_subscription' || ($user !== null && $user->type == 'seller')) {
                return redirect()->route('seller.dashboard')->with('success', 'تمت عملية الدفع بنجاح');
            } elseif ($payment->payment_type == 'seller_order') {
                return redirect()->route('tenant.thanks')->with([
                    'success' => 'تمت عملية الدفع بنجاح',
                    'order_id' => $payment->payment_reference_id,
                ]);
            }

            return redirect()->route('site.index')->with('success', 'تمت عملية الدفع بنجاح');
        } else {
            if ($payment->payment_type == 'wallet_topup') {
                $user = get_user_data_from_id($payment->payment_reference_id);
                if ($user && $user->type == 'seller') {
                    return redirect()->route('seller.wallet')->with('error', 'تم إلغاء أو فشل عملية شحن الرصيد');
                } elseif ($user && $user->type == 'supplier') {
                    return redirect()->route('supplier.wallet')->with('error', 'تم إلغاء أو فشل عملية شحن الرصيد');
                }
            } elseif ($payment->payment_type == 'user_invoice') {
                $user = get_user_data_from_invoice_id($payment->payment_reference_id);
                if ($user && $user->type == 'seller') {
                    return redirect()->route('seller.billing.invoice.show', $payment->payment_reference_id)->with('error', 'تم إلغاء أو فشل عملية دفع الفاتورة');
                } elseif ($user && $user->type == 'supplier') {
                    return redirect()->route('supplier.billing.invoice.show', $payment->payment_reference_id)->with('error', 'تم إلغاء أو فشل عملية دفع الفاتورة');
                }
            } elseif ($payment->payment_type == 'new_supplier_subscription' || $payment->payment_type == 'supplier_subscription') {
                return redirect()->route('supplier.dashboard')->with('error', 'فشل في عملية الدفع');
            } elseif ($payment->payment_type == 'new_seller_subscription' || $payment->payment_type == 'seller_subscription') {
                return redirect()->route('seller.dashboard')->with('error', 'فشل في عملية الدفع');
            } elseif ($payment->payment_type == 'supplier_order') {
                return redirect()->route('tenant.thanks')->with('payment_error', 'فشل في عملية الدفع');
            } elseif ($payment->payment_type == 'seller_order') {
                return redirect()->route('tenant.repayment')->with([
                    'payment_error' => 'فشل في عملية الدفع يرجى إعادة المحاولة',
                    'order_id' => $payment->payment_reference_id,
                ]);
            }

            return redirect()->route('site.index')->with('error', 'فشل في عملية الدفع');
        }
    }

    /**
     * This action will be processed in the background.
     */
    public function webhook(Request $request)
    {
        $webhook = null;
        $tenant_id = $request->query('tenant_id');

        // إذا لم يكن tenant_id في الرابط، نحاول استخراجه من الـ Payload
        if (!$tenant_id) {
            $rawPayload = $request->getContent();
            if ($rawPayload) {
                $payloadData = json_decode($rawPayload, true);
                $metadata = $payloadData['data']['metadata'] ?? [];
                $tenant_id = $metadata['tenant_id'] ?? null;

                // إذا كان نوع الدفع خاص بالمتاجر ولم يكن tenant_id في metadata، نبحث في جدول ChargilyPaymentForTenants
                if (!$tenant_id && isset($metadata['payment_id']) && isset($metadata['payment_type']) && in_array($metadata['payment_type'], ['supplier_order', 'seller_order'])) {
                    $tenantPayment = \App\Models\ChargilyPaymentForTenants::find($metadata['payment_id']);
                    if ($tenantPayment && $tenantPayment->user) {
                        $tenant_id = $tenantPayment->user->tenant_id;
                    }
                }
            }
        }

        // محاولة التحقق عبر الـ Tenant إذا توفر معرف المتجر
        if ($tenant_id) {
            try {
                $webhook = $this->chargilyPayForTenantsInstance($tenant_id)->webhook()->get();
            } catch (\Exception $e) {
                Log::warning("Chargily webhook verification failed for tenant [{$tenant_id}]: ".$e->getMessage());
            }
        }

        // إذا لم يكن خاصاً بمتجر أو فشل التحقق كـ Tenant، نجرب مفاتيح المنصة الرئيسية (Central)
        if (!$webhook) {
            try {
                $webhook = $this->chargilyPayInstance()->webhook()->get();
            } catch (\Exception $e) {
                Log::error('Chargily central webhook verification error: '.$e->getMessage());
            }
        }

        Log::info('chargily webhook payload:', ['webhook' => $webhook]);
        if ($webhook) {
            $checkout = $webhook->getData();
            // check webhook data is set
            // check webhook data is a checkout
            if ($checkout and $checkout instanceof \Chargily\ChargilyPay\Elements\CheckoutElement) {
                if ($checkout) {
                    $metadata = $checkout->getMetadata();
                    if ($metadata['payment_type'] == 'supplier_order' || $metadata['payment_type'] == 'seller_order') {
                        $payment = \App\Models\ChargilyPaymentForTenants::find($metadata['payment_id']);
                    } else {
                        $payment = \App\Models\ChargilyPayment::find($metadata['payment_id']);
                    }

                    if ($payment) {
                        $wasAlreadyPaid = ($payment->status === 'paid');
                        $status = $checkout->getStatus();
                        $payment->status = $status === 'paid' ? 'paid' : 'failed';
                        $payment->update();

                        // معالجة حسب نوع الدفع
                        switch ($payment->payment_type) {
                            case 'user_invoice':
                                $invoice = \App\Models\UserInvoice::find($payment->payment_reference_id);
                                if ($invoice && $status === 'paid') {
                                    $invoice->status = 'paid';
                                    $invoice->paid_at = now();
                                    $invoice->payment_method = $checkout->getPaymentMethod();
                                    $invoice->update();
                                    $user = get_user_data_from_id($invoice->user_id);
                                    $balance = $user->balance->balance - $invoice->amount;
                                    $outstanding = $user->balance->outstanding_amount - $invoice->amount;

                                    if ($user && $user->balance) {
                                        $user->balance()->update([
                                            'balance' => $balance,
                                            'outstanding_amount' => $outstanding,
                                        ]);
                                    }
                                    // insert this income in financilLedger table
                                    \App\Models\FinancialLedger::create([
                                        'owner_type' => \App\Models\Admin::class,
                                        'owner_id' => 1, // أدمن المنصة

                                        'source_type' => \App\Models\UserInvoice::class,
                                        'source_id' => $invoice->id,

                                        'amount' => $checkout->getAmount(),
                                        'type' => 'income',
                                        'category' => 'user_invoice',
                                        'note' => 'تم دفع فاتورة مستخدم',
                                    ]);
                                }
                                break;
                                // start supplier actions
                            case 'new_supplier_subscription':
                                // get pending order data
                                $order = SupplierPlanOrder::where('supplier_id', $payment->payment_reference_id)->where('status', 'pending')->latest()->first();

                                if ($status === 'paid' && !$wasAlreadyPaid) {
                                    \DB::transaction(function () use ($order, $payment, $checkout) {
                                        // update order status
                                        if ($order) {
                                            $order->status = 'approved';
                                            $order->payment_status = 'paid';
                                            $order->payment_method = $checkout->getPaymentMethod() ?? $order->payment_method ?? 'chargily';
                                            $order->update();
                                        }
                                        // update subscription status
                                        $subscription = \App\Models\Supplier\SupplierPlanSubscription::find($payment->payment_reference_id);
                                        if ($subscription) {
                                            $subscription->plan_id = $order ? $order->plan_id : $subscription->plan_id;
                                            $subscription->duration = $order ? $order->duration : $subscription->duration;
                                            $subscription->price = $checkout->getAmount();
                                            $subscription->discount = 0;
                                            $subscription->payment_method = $checkout->getPaymentMethod() ?? $subscription->payment_method ?? 'chargily';
                                            $subscription->payment_status = 'paid';
                                            $subscription->subscription_start_date = now();
                                            $subscription->subscription_end_date = now()->addDays($order ? $order->duration : 30);
                                            $subscription->status = 'paid';
                                            $subscription->update();

                                            // insert this income in financialLedger table
                                            \App\Models\FinancialLedger::create([
                                                'owner_type' => \App\Models\Admin::class,
                                                'owner_id' => 1, // أدمن المنصة

                                                'source_type' => \App\Models\Supplier\SupplierPlanSubscription::class,
                                                'source_id' => $subscription->id,

                                                'amount' => $checkout->getAmount(),
                                                'type' => 'income',
                                                'category' => 'supplier_subscription',
                                                'note' => 'تم دفع اشتراك مورد جديد',
                                            ]);
                                        }
                                    });
                                } elseif (in_array($status, ['canceled', 'failed', 'expired'])) {
                                    if ($order) {
                                        $order->status = 'cancelled';
                                        $order->payment_status = 'failed';
                                        $order->update();
                                    }
                                }
                                break;

                            case 'supplier_subscription':
                                // get pending order data
                                $order = SupplierPlanOrder::where('supplier_id', $payment->payment_reference_id)->where('status', 'pending')->latest()->first();

                                if ($status === 'paid' && !$wasAlreadyPaid) {
                                    \DB::transaction(function () use ($order, $payment, $checkout) {
                                        // update order status
                                        if ($order) {
                                            $order->status = 'approved';
                                            $order->payment_status = 'paid';
                                            $order->payment_method = $checkout->getPaymentMethod() ?? $order->payment_method ?? 'chargily';
                                            $order->update();
                                        }
                                        // update subscription status
                                        $subscription = \App\Models\Supplier\SupplierPlanSubscription::find($payment->payment_reference_id);
                                        if ($subscription) {
                                            $subscription->plan_id = $order ? $order->plan_id : $subscription->plan_id;
                                            $subscription->duration = $order ? $order->duration : $subscription->duration;
                                            $subscription->price = $checkout->getAmount();
                                            $subscription->discount = 0;
                                            $subscription->payment_method = $checkout->getPaymentMethod() ?? $subscription->payment_method ?? 'chargily';
                                            $subscription->payment_status = 'paid';
                                            $subscription->subscription_start_date = now();
                                            $subscription->subscription_end_date = now()->addDays($order ? $order->duration : 30);
                                            $subscription->status = 'paid';
                                            $subscription->update();

                                            // insert this income in financialLedger table
                                            \App\Models\FinancialLedger::create([
                                                'owner_type' => \App\Models\Admin::class,
                                                'owner_id' => 1, // أدمن المنصة

                                                'source_type' => \App\Models\Supplier\SupplierPlanSubscription::class,
                                                'source_id' => $subscription->id,

                                                'amount' => $checkout->getAmount(),
                                                'type' => 'income',
                                                'category' => 'supplier_subscription',
                                                'note' => 'تم دفع اشتراك مورد',
                                            ]);
                                        }
                                    });
                                } elseif (in_array($status, ['canceled', 'failed', 'expired'])) {
                                    if ($order) {
                                        $order->status = 'cancelled';
                                        $order->payment_status = 'failed';
                                        $order->update();
                                    }
                                }
                                break;
                            case 'supplier_order':
                                // get order data
                                $order = SupplierOrders::find($payment->payment_reference_id);
                                // update order status
                                if ($order) {
                                    $order->payment_status = $status === 'paid' ? 'paid' : 'failed';
                                    $order->payment_method = $checkout->getPaymentMethod() ?? $order->payment_method ?? 'chargily';
                                    $order->confirmation_status = $status === 'paid' ? 'confirmed' : 'pending';
                                    $order->confirmed_by_user_id = $status === 'paid' ? get_user_data(get_supplier_data_from_id($order->supplier_id)->tenant_id)->id : null;
                                    $order->confirmed_at = $status === 'paid' ? now() : null;
                                    $order->status = $status === 'paid' ? 'processing' : 'pending';
                                    $order->update();
                                }
                                // end supplier actions
                                break;
                            case 'new_seller_subscription':
                                // get pending order data
                                $order = SellerPlanOrder::where('seller_id', $payment->payment_reference_id)->where('status', 'pending')->latest()->first();

                                if ($status === 'paid' && !$wasAlreadyPaid) {
                                    \DB::transaction(function () use ($order, $payment, $checkout) {
                                        // update order status
                                        if ($order) {
                                            $order->status = 'approved';
                                            $order->payment_status = 'paid';
                                            $order->payment_method = $checkout->getPaymentMethod() ?? $order->payment_method ?? 'chargily';
                                            $order->update();
                                        }
                                        // update subscription status
                                        $subscription = SellerPlanSubscription::find($payment->payment_reference_id);
                                        if ($subscription) {
                                            $subscription->plan_id = $order ? $order->plan_id : $subscription->plan_id;
                                            $subscription->duration = $order ? $order->duration : $subscription->duration;
                                            $subscription->price = $checkout->getAmount();
                                            $subscription->discount = 0;
                                            $subscription->payment_method = $checkout->getPaymentMethod() ?? $subscription->payment_method ?? 'chargily';
                                            $subscription->payment_status = 'paid';
                                            $subscription->subscription_start_date = now();
                                            $subscription->subscription_end_date = now()->addDays($order ? $order->duration : 30);
                                            $subscription->status = 'paid';
                                            $subscription->update();

                                            // insert this income in financialLedger table
                                            \App\Models\FinancialLedger::create([
                                                'owner_type' => \App\Models\Admin::class,
                                                'owner_id' => 1, // أدمن المنصة

                                                'source_type' => SellerPlanSubscription::class,
                                                'source_id' => $subscription->id,

                                                'amount' => $checkout->getAmount(),
                                                'type' => 'income',
                                                'category' => 'seller_subscription',
                                                'note' => 'تم دفع اشتراك بائع جديد',
                                            ]);
                                        }
                                    });
                                } elseif (in_array($status, ['canceled', 'failed', 'expired'])) {
                                    if ($order) {
                                        $order->status = 'cancelled';
                                        $order->payment_status = 'failed';
                                        $order->update();
                                    }
                                }
                                break;

                            case 'seller_subscription':
                                // get pending order data
                                $order = SellerPlanOrder::where('seller_id', $payment->payment_reference_id)->where('status', 'pending')->latest()->first();

                                if ($status === 'paid' && !$wasAlreadyPaid) {
                                    \DB::transaction(function () use ($order, $payment, $checkout) {
                                        // update order status
                                        if ($order) {
                                            $order->status = 'approved';
                                            $order->payment_status = 'paid';
                                            $order->payment_method = $checkout->getPaymentMethod() ?? $order->payment_method ?? 'chargily';
                                            $order->update();
                                        }
                                        // update subscription status
                                        $subscription = SellerPlanSubscription::find($payment->payment_reference_id);
                                        if ($subscription) {
                                            $subscription->plan_id = $order ? $order->plan_id : $subscription->plan_id;
                                            $subscription->duration = $order ? $order->duration : $subscription->duration;
                                            $subscription->price = $checkout->getAmount();
                                            $subscription->discount = 0;
                                            $subscription->payment_method = $checkout->getPaymentMethod() ?? $subscription->payment_method ?? 'chargily';
                                            $subscription->payment_status = 'paid';
                                            $subscription->subscription_start_date = now();
                                            $subscription->subscription_end_date = now()->addDays($order ? $order->duration : 30);
                                            $subscription->status = 'paid';
                                            $subscription->update();

                                            // insert this income in financialLedger table
                                            \App\Models\FinancialLedger::create([
                                                'owner_type' => \App\Models\Admin::class,
                                                'owner_id' => 1, // أدمن المنصة

                                                'source_type' => SellerPlanSubscription::class,
                                                'source_id' => $subscription->id,

                                                'amount' => $checkout->getAmount(),
                                                'type' => 'income',
                                                'category' => 'seller_subscription',
                                                'note' => 'تم دفع اشتراك بائع',
                                            ]);
                                        }
                                    });
                                } elseif (in_array($status, ['canceled', 'failed', 'expired'])) {
                                    if ($order) {
                                        $order->status = 'cancelled';
                                        $order->payment_status = 'failed';
                                        $order->update();
                                    }
                                }
                                break;
                            case 'seller_order':
                                // get order data
                                $order = SellerOrders::find($payment->payment_reference_id);

                                // update order status
                                if ($order) {
                                    $order->payment_status = $status === 'paid' ? 'paid' : 'failed';
                                    $order->payment_method = $checkout->getPaymentMethod() ?? $order->payment_method ?? 'chargily';
                                    $order->confirmation_status = $status === 'paid' ? 'confirmed' : 'pending';
                                    $order->confirmed_by_user_id = $status === 'paid' ? get_user_data(get_seller_data_from_id($order->seller_id)->tenant_id)->id : null;
                                    $order->confirmed_at = $status === 'paid' ? now() : null;
                                    // check if order items has only one and the type of this item is digital product
                                    if ($status === 'paid' && count($order->items) == 1 && $order->items->first()->product_type == 'digital') {
                                        $order->status = 'delivered';
                                        $order->confirmation_status = 'confirmed';
                                        // start test
                                        // إنشاء token
                                        $download_token = Str::uuid();

                                        // إنشاء Signed URL
                                        // $download_Link = URL::temporarySignedRoute(
                                        //     'site.product.download',
                                        //     now()->addMinutes(15), // رابط قصير العمر
                                        //     ['id' => $order->items->first()->product_id, 'token' => $download_token]
                                        // );

                                        // تحديث الرابط
                                        // $order->download_link = $download_Link;
                                        $order->max_downloads = 3;
                                        $order->download_token = $download_token;
                                        $order->download_expires_at = now()->addHours(24);
                                        // $order->save();
                                        // end test

                                        // خصم حصة استخدام شارجلي (طلب واحد) إذا كان البائع على الخطة المجانية فقط
                                        if (!$wasAlreadyPaid) {
                                            $seller = get_seller_data_from_id($order->seller_id);
                                            $planId = $seller?->plan_subscription?->plan_id;

                                            // الخصم يطبق فقط إذا كان البائع على الخطة المجانية (1) وليس على الخطط المدفوعة (2 أو 3)
                                            if ($planId == 1 || !in_array($planId, [2, 3])) {
                                                $sellerUser = \App\Models\User::where('tenant_id', $seller->tenant_id)->first();
                                                if ($sellerUser) {
                                                    $servicePurchase = \App\Models\SellerServicePurchase::where('user_id', $sellerUser->id)
                                                        ->where('status', 'active')
                                                        ->where('orders_remaining', '>', 0)
                                                        ->whereHas('service', function ($q) {
                                                            $q->where('category', 'payment');
                                                        })
                                                        ->orderBy('id', 'asc')
                                                        ->first();

                                                    if ($servicePurchase) {
                                                        $servicePurchase->consumeOrder();
                                                    }
                                                }
                                            }
                                        }
                                    } else {
                                        $order->status = 'canceled';
                                        $order->confirmation_status = 'confirmed';
                                    }
                                    $order->update();
                                }
                                // end seller actions
                                break;
                            case 'wallet_topup':
                                // يتم شحن الرصيد حصراً عند نجاح الدفع (paid) ولأول مرة فقط منعاً للتكرار
                                if ($status === 'paid' && !$wasAlreadyPaid) {
                                    $user = get_user_data_from_id($payment->payment_reference_id);
                                    if ($user) {
                                        \DB::transaction(function () use ($user, $checkout, $payment) {
                                            $balance = \App\Models\UserBalance::firstOrCreate(
                                                ['user_id' => $user->id],
                                                ['balance' => 0, 'outstanding_amount' => 0]
                                            );
                                            $balance->balance = $balance->balance + $checkout->getAmount();
                                            $balance->save();

                                            // إدراج حركة الرصيد الناجحة في جدول balance_transactions
                                            \App\Models\BalanceTransaction::create([
                                                'user_id' => $user->id,
                                                'transaction_type' => 'addition',
                                                'amount' => $checkout->getAmount(),
                                                'description' => 'شحن الرصيد بواسطة '.($checkout->getPaymentMethod() ?? 'Chargily Pay').' - معرف العملية #'.$payment->id.' رابط العملية: <a href="'.$checkout->getUrl().'" target="_blank">إضغط هنا</a>',
                                                'payment_method'=> 'chargily_pay',
                                                'status' => 'completed',
                                            ]);

                                            // تسجيل الإيراد في السجل المالي للمنصة
                                            \App\Models\FinancialLedger::create([
                                                'owner_type' => \App\Models\Admin::class,
                                                'owner_id' => 1, // أدمن المنصة
                                                'source_type' => \App\Models\UserBalance::class,
                                                'source_id' => $balance->id,
                                                'amount' => $checkout->getAmount(),
                                                'type' => 'income',
                                                'category' => 'wallet_topup',
                                                'note' => 'تم شحن رصيد المحفظة عبر شارجيلي بنجاح',
                                            ]);
                                        });

                                        Log::info("Chargily wallet topup successful for user [{$user->id}], amount: {$checkout->getAmount()}");
                                    }
                                } else {
                                    Log::warning("Chargily wallet topup ignored or not paid. Status: [{$status}], Payment ID: [{$payment->id}], WasAlreadyPaid: [".($wasAlreadyPaid ? 'yes' : 'no').']');
                                }
                                break;

                            case 'other':
                                // في المستقبل يمكن إضافة أنواع أخرى هنا
                                break;
                        }

                        return response()->json(['status' => true, 'message' => 'تمت معالجة الدفع بنجاح']);
                    }

                    // $metadata = $checkout->getMetadata();
                    // $payment = \App\Models\ChargilyPayment::find($metadata['payment_id']);
                    // $supplier_subscription=\App\Models\Supplier\SupplierPlanSubscription::where('supplier_id',$metadata['supplier_id'])->first();
                    // if ($payment) {
                    //     if ($checkout->getStatus() === "paid") {
                    //         //update payment status in database
                    //         $payment->status = "paid";
                    //         $payment->update();
                    //         /////
                    //         ///// Confirm your order
                    //         $supplier_subscription->payment_status='paid';
                    //         $supplier_subscription->status='paid';
                    //         $supplier_subscription->update();
                    //         /////
                    //         return response()->json(["status" => true, "message" => "Payment has been completed"]);
                    //     } else if ($checkout->getStatus() === "failed" or $checkout->getStatus() === "canceled") {
                    //         //update payment status in database
                    //         $payment->status = "failed";
                    //         $payment->update();
                    //         /////
                    //         /////  Cancel your order
                    //         $supplier_subscription->payment_status='failed';
                    //         $supplier_subscription->status='free';
                    //         $supplier_subscription->update();
                    //         /////
                    //         return response()->json(["status" => true, "message" => "Payment has been canceled"]);
                    //     }
                    // }
                }
            }
        }

        return response()->json([
            'status' => false,
            'message' => 'Invalid Webhook request',
        ], 403);
    }

    /**
     * Just a shortcut.
     */
    protected function chargilyPayInstance()
    {
        return new \Chargily\ChargilyPay\ChargilyPay(new \Chargily\ChargilyPay\Auth\Credentials([
            'mode' => config('services.chargily.mode', env('CHARGILY_MODE', 'test')),
            'public' => config('services.chargily.public_key', env('CHARGILY_PUBLIC_KEY', 'test_pk_dQD6KsE788otDQXgFrsVVzDt9wDmfo1dFupH5oKE')),
            'secret' => config('services.chargily.secret_key', env('CHARGILY_SECRET_KEY', 'test_sk_gpdoJktjYvibE4ydPsWQs6tf062lu6Rj5N4hQCo3')),
        ]));
    }

    protected function chargilyPayForTenantsInstance($tenant_id)
    {
        $user = get_user_data($tenant_id);
        if (!$user) {
            throw new \Exception("المستخدم الخاص بالمتجر ({$tenant_id}) غير موجود.");
        }

        $settings = $user->chargilySettings;
        if (!$settings || empty($settings->secret_key)) {
            throw new \Exception('لم يتم ضبط إعدادات بوابة الدفع Chargily لهذا المتجر.');
        }

        return new \Chargily\ChargilyPay\ChargilyPay(new \Chargily\ChargilyPay\Auth\Credentials([
            'mode' => $settings->mode ?? 'test',
            'public' => $settings->public_key,
            'secret' => $settings->secret_key,
        ]));
    }
}
