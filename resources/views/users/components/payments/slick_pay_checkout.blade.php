@php
    $isSupplier = ($role ?? 'seller') === 'supplier';
    $heroGradient = $isSupplier
        ? 'linear-gradient(135deg, #0f172a 0%, #1e293b 50%, #2563eb 100%)'
        : 'linear-gradient(135deg, #5b073e 0%, #a40c72 50%, #be0681 100%)';
    $btnClass = $isSupplier ? 'btn-supplier-primary' : 'btn-seller-primary';
    $accentTextClass = $isSupplier ? 'text-primary' : 'text-plum';
    $redirectRoute = $isSupplier ? route('supplier.slickpay.redirect') : route('seller.slickpay.redirect');
@endphp

<div class="container-fluid py-3 px-3 px-md-4">
    <!-- Hero Welcome Banner -->
    <div class="orders-hero p-4 p-md-5 mb-4 shadow-sm text-white position-relative overflow-hidden"
        style="background: {{ $heroGradient }}; border-radius: 1.25rem;">
        <div class="row align-items-center position-relative z-1">
            <div class="col-lg-8 mb-3 mb-lg-0">
                <div class="d-inline-flex align-items-center gap-2 px-3 py-1 bg-white bg-opacity-10 rounded-pill text-white small mb-3 border border-white border-opacity-15">
                    <i class="fa-solid fa-credit-card text-warning"></i>
                    <span class="fw-semibold">{{ __('dashboard.pay_via_slick_pay_badge') }}</span>
                    <span class="opacity-50">|</span>
                    <span class="opacity-90">{{ now()->locale(app()->getLocale())->translatedFormat('l, j F Y') }}</span>
                </div>
                <h1 class="display-6 fw-bold mb-2 text-white text-start">
                    {{ $heading ?? __('dashboard.pay_via_slick_pay_title') }}
                </h1>
                <p class="text-white-50 mb-0 leading-relaxed fs-6">
                    {{ $subtitle ?? __('dashboard.pay_via_slick_pay_desc') }}
                </p>
            </div>
            <div class="col-lg-4 text-lg-end">
                <a href="{{ $backUrl }}"
                    class="btn btn-light text-dark fw-bold px-3.5 py-2.5 rounded-3 border-0 shadow-sm d-inline-flex align-items-center gap-2">
                    <i class="fas fa-arrow-right"></i>
                    <span>{{ $backLabel ?? __('dashboard.back') }}</span>
                </a>
            </div>
        </div>
    </div>

    <!-- Main Payment Container -->
    <div class="row justify-content-center">
        <div class="col-12 col-lg-8 col-xl-7">
            <div class="card border-0 shadow-sm rounded-4 overflow-hidden bg-white text-center p-4 p-md-5 mb-4">
                <div class="p-3 bg-light rounded-4 mb-4 d-inline-flex align-items-center justify-content-center gap-2">
                    <i class="fa-solid fa-bolt-lightning fs-2 {{ $accentTextClass }}"></i>
                    <span class="fw-bolder fs-4 text-dark">Slick Pay</span>
                </div>
                <h4 class="fw-bold text-dark mb-2">{{ __('dashboard.pay_via_slick_pay_title') }} (EDAHABIA / CIB)</h4>
                <p class="text-muted small mb-4">{{ __('dashboard.pay_via_slick_pay_desc') }}</p>

                <!-- Summary Box -->
                <div class="text-start bg-light-subtle rounded-4 p-4 border mb-4">
                    @if ($context === 'invoice' && isset($invoice))
                        <h6 class="fw-bold {{ $accentTextClass }} mb-3 border-bottom pb-2">
                            <i class="fa-solid fa-file-invoice me-1"></i> {{ __('dashboard.invoice_info_summary') }}
                        </h6>
                        <div class="d-flex justify-content-between align-items-center mb-2.5 pb-2 border-bottom">
                            <span class="text-muted small">{{ __('dashboard.invoice_number') }}:</span>
                            <span class="fw-bold text-dark font-monospace">#{{ $invoice->invoice_number ?? __('dashboard.na') }}</span>
                        </div>
                        <div class="d-flex justify-content-between align-items-center mb-2.5 pb-2 border-bottom">
                            <span class="text-muted small">{{ __('dashboard.amount_due_colon') }}</span>
                            <span class="fw-bold text-success fs-5">{{ number_format($invoice->amount, 2) }} {{ __('dashboard.currency_dzd') }}</span>
                        </div>
                    @elseif ($context === 'new_subscription' && isset($plan))
                        <h6 class="fw-bold {{ $accentTextClass }} mb-3 border-bottom pb-2">
                            <i class="fa-solid fa-receipt me-1"></i> {{ __('dashboard.new_plan_info_colon') }}
                        </h6>
                        <div class="d-flex justify-content-between align-items-center mb-2.5 pb-2 border-bottom">
                            <span class="text-muted small">{{ __('dashboard.plan_name') }}:</span>
                            <span class="fw-bold text-dark fs-6">{{ $plan->name }}</span>
                        </div>
                        <div class="d-flex justify-content-between align-items-center mb-2.5 pb-2 border-bottom">
                            <span class="text-muted small">{{ __('dashboard.subscription_duration') }}:</span>
                            <span class="fw-bold text-dark">{{ $duration }} {{ __('dashboard.days') }}</span>
                        </div>
                        <div class="d-flex justify-content-between align-items-center">
                            <span class="text-muted small">{{ __('dashboard.amount_due_colon') }}</span>
                            <span class="fw-bold text-success fs-5">{{ number_format($price, 2) }} {{ __('dashboard.currency_dzd') }}</span>
                        </div>
                    @elseif ($context === 'subscription' && isset($order))
                        <h6 class="fw-bold {{ $accentTextClass }} mb-3 border-bottom pb-2">
                            <i class="fa-solid fa-receipt me-1"></i> {{ __('dashboard.order_subscription_info') }}
                        </h6>
                        <div class="d-flex justify-content-between align-items-center mb-2.5 pb-2 border-bottom">
                            <span class="text-muted small">{{ __('dashboard.requested_plan_colon') }}</span>
                            <span class="fw-bold text-dark fs-6">
                                {{ $isSupplier ? get_supplier_plan_data($order->plan_id)->name : get_seller_plan_data($order->plan_id)->name }}
                            </span>
                        </div>
                        <div class="d-flex justify-content-between align-items-center mb-2.5 pb-2 border-bottom">
                            <span class="text-muted small">{{ __('dashboard.subscription_duration') }}:</span>
                            <span class="fw-bold text-dark">{{ $order->duration }} {{ __('dashboard.days') }}</span>
                        </div>
                        <div class="d-flex justify-content-between align-items-center">
                            <span class="text-muted small">{{ __('dashboard.total_amount_to_pay_colon') }}</span>
                            <span class="fw-bold text-success fs-5">{{ number_format($order->price, 2) }} {{ __('dashboard.currency_dzd') }}</span>
                        </div>
                    @endif
                </div>

                @if (($context === 'invoice' && isset($invoice) && $invoice->status === 'paid') || ($context === 'subscription' && isset($order) && $order->payment_status === 'paid'))
                    <div class="alert alert-success border-0 bg-success-subtle text-success-emphasis rounded-3 p-3 mb-0">
                        <i class="fa-solid fa-circle-check me-1"></i> {{ __('dashboard.order_paid_deducted_success') }}
                    </div>
                @else
                    <form action="{{ $redirectRoute }}" method="POST" class="text-start">
                        @csrf
                        <input type="hidden" name="payment_type" value="{{ $paymentType }}">
                        @if ($context === 'invoice' && isset($invoice))
                            <input type="hidden" name="reference_id" value="{{ $invoice->id }}">
                            <input type="hidden" name="amount" value="{{ $invoice->amount }}">
                        @elseif ($context === 'new_subscription' && isset($plan))
                            <input type="hidden" name="plan_id" value="{{ $plan->id }}">
                            <input type="hidden" name="sub_plan_id" value="{{ $sub_plan_id }}">
                            <input type="hidden" name="reference_id" value="{{ $referenceId }}">
                        @elseif ($context === 'subscription' && isset($order))
                            <input type="hidden" name="order_id" value="{{ $order->id }}">
                            <input type="hidden" name="sub_plan_id" value="{{ $sub_plan_id }}">
                            <input type="hidden" name="reference_id" value="{{ $referenceId }}">
                        @else
                            <div class="mb-3">
                                <label for="slick_amount" class="form-label fw-bold text-dark small">{{ __('dashboard.enter_amount_to_charge') }} <span class="text-danger">*</span></label>
                                <input type="number" name="amount" id="slick_amount" class="form-control rounded-3" min="50" step="10" required>
                            </div>
                        @endif

                        <button type="submit"
                            class="btn {{ $btnClass }} w-100 rounded-3 py-3 fw-bold shadow-sm d-inline-flex align-items-center justify-content-center gap-2 fs-6">
                            <i class="fa-solid fa-lock"></i>
                            <span>{{ __('dashboard.proceed_to_slick_pay_button') }}</span>
                        </button>
                    </form>
                @endif
            </div>
        </div>
    </div>
</div>

<style>
    .text-plum { color: #a40c72 !important; }
    .btn-seller-primary {
        background: linear-gradient(135deg, #a40c72 0%, #be0681 100%);
        color: #ffffff !important;
        border: none;
    }
    .btn-supplier-primary {
        background: linear-gradient(135deg, #0f172a 0%, #2563eb 100%);
        color: #ffffff !important;
        border: none;
    }
</style>
