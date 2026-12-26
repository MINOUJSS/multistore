<div class="container-fluid py-3 px-3 px-md-4">
    <!-- Hero Welcome Banner -->
    <div class="sub-checkout-hero-banner">
        <div class="row align-items-center position-relative" style="z-index: 2;">
            <div class="col-lg-8 mb-3 mb-lg-0">
                <div
                    class="d-inline-flex flex-wrap align-items-center gap-2 px-3 py-1 rounded-pill bg-white text-dark small fw-semibold mb-3 shadow-sm">
                    <i class="fa-solid fa-credit-card text-plum"></i>
                    <span>{{ __('dashboard.confirm_and_pay_subscription') }}</span>
                    <span class="opacity-50">|</span>
                    <span
                        class="text-muted fw-normal">{{ now()->locale(app()->getLocale())->translatedFormat('l, j F Y') }}</span>
                </div>
                <h1 class="fw-bold mb-2 text-white text-start fs-3 fs-md-2">
                    {{ __('dashboard.confirm_and_pay_subscription') }} 💳
                </h1>
                <p class="text-white-50 mb-0 fs-6" style="max-width: 580px; line-height: 1.6;">
                    {{ __('dashboard.subscription_plans_desc') }}
                </p>
            </div>
            <div class="col-lg-4 text-lg-end">
                <div class="d-flex flex-wrap gap-2 justify-content-lg-end">
                    <a href="{{ route('seller.subscription') }}"
                        class="btn btn-light text-dark fw-bold px-4 py-2 rounded-pill border-0 shadow-sm d-inline-flex align-items-center justify-content-center gap-2 w-100 w-lg-auto">
                        <i class="fas fa-arrow-right text-plum"></i>
                        <span>{{ __('dashboard.back_to_plans') }}</span>
                    </a>
                </div>
            </div>
        </div>
    </div>

    <!-- Checkout Main Content Card -->
    <div class="row justify-content-center">
        <div class="col-12 col-lg-9 col-xl-8">
            <div class="card border-0 shadow-sm rounded-4 overflow-hidden bg-white mb-4">
                <div class="card-header bg-white border-0 py-3.5 px-4 border-bottom border-light">
                    <div class="d-flex align-items-center gap-2">
                        <span class="avatar avatar-md rounded-3 bg-plum-subtle text-plum fw-bold"
                            style="width: 38px; height: 38px; display: inline-flex; align-items: center; justify-content: center;">
                            <i class="fa-solid fa-file-invoice-dollar fs-6"></i>
                        </span>
                        <h5 class="fw-bold mb-0 text-dark fs-6">{{ __('dashboard.selected_plan_info') }}</h5>
                    </div>
                </div>

                <div class="card-body p-4 p-md-5">
                    @php
                        $planData = get_seller_plan_data($order->plan_id);
                    @endphp

                    <!-- {{ __('dashboard.selected_plan_info') }} -->
                    <div class="p-4 rounded-4 bg-light-subtle border mb-4">
                        <div class="d-flex flex-wrap align-items-center justify-content-between gap-3 mb-3">
                            <div>
                                <span class="badge bg-plum-subtle text-plum fw-bold px-3 py-1.5 rounded-pill mb-2">
                                    {{ __('dashboard.selected_plan') }}
                                </span>
                                <h3 class="fw-bold text-dark mb-1">{{ __('dashboard.plan') }}: {{ $planData->name }}
                                </h3>
                                <p class="text-muted small mb-0">{{ $planData->description }}</p>
                            </div>
                            <div class="text-lg-end">
                                <span class="fs-3 fw-bold text-success">{{ $plan_price }}</span>
                                <span class="fw-bold text-success fs-6">{{ __('dashboard.currency_dzd') }}</span>
                                <div class="text-muted small">/ {{ $subscriptionDuration }} {{ __('dashboard.days') }}
                                </div>
                            </div>
                        </div>

                        <h6 class="fw-bold text-secondary small border-top pt-3 mb-2">
                            {{ __('dashboard.plan_features') }}:</h6>
                        <ul class="list-unstyled mb-0 d-grid gap-2"
                            style="grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));">
                            @foreach ($planData->authorizations as $item)
                                <li class="d-flex align-items-center gap-2 small">
                                    @if ($item->is_enabled)
                                        <i class="fa-solid fa-circle-check text-success fs-6"></i>
                                        <span class="text-dark fw-medium">{{ $item->description }}</span>
                                    @else
                                        <i class="fa-solid fa-circle-xmark text-danger opacity-50 fs-6"></i>
                                        <span
                                            class="text-muted text-decoration-line-through">{{ $item->description }}</span>
                                    @endif
                                </li>
                            @endforeach
                        </ul>
                    </div>

                    <!-- {{ __('dashboard.subscription_summary_and_calculation') }} -->
                    @php
                        $rest_days =
                            $old_subscription->duration -
                            appDiffInDays(now(), $old_subscription->subscription_start_date);
                        $subscription_rest = get_rest_off_current_seller_plan(
                            $old_subscription->seller_id,
                            $old_subscription->plan_id,
                            $order->plan_id,
                            $rest_days,
                        );
                        $total = $order->price;
                    @endphp

                    @if ($old_subscription->plan_id == 1 && in_array($order->plan_id, [2, 3]))
                        <div class="p-3.5 rounded-3 bg-plum-subtle border border-plum-subtle mb-4">
                            <h6 class="fw-bold text-plum mb-3"><i class="fa-solid fa-calculator me-1"></i>
                                {{ __('dashboard.new_subscription_summary') }}:</h6>
                            <div class="row g-2">
                                <div class="col-6">
                                    <div class="p-2.5 bg-white rounded-3 border">
                                        <span
                                            class="text-muted small d-block mb-1">{{ __('dashboard.previous_plan_remaining_duration') }}</span>
                                        <span class="fw-bold text-dark">{{ __('dashboard.lifetime') }}</span>
                                    </div>
                                </div>
                                <div class="col-6">
                                    <div class="p-2.5 bg-white rounded-3 border">
                                        <span
                                            class="text-muted small d-block mb-1">{{ __('dashboard.net_amount_due_to_pay') }}</span>
                                        <span class="fw-bold text-plum fs-5">{{ $total }}
                                            {{ __('dashboard.currency_dzd') }}</span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    @elseif ($old_subscription->plan_id == 2 && $order->plan_id == 3)
                        <div class="p-3.5 rounded-3 bg-plum-subtle border border-plum-subtle mb-4">
                            <h6 class="fw-bold text-plum mb-3"><i class="fa-solid fa-calculator me-1"></i>
                                {{ __('dashboard.subscription_summary_and_calculation') }}:</h6>
                            <div class="row g-2">
                                <div class="col-md-4">
                                    <div class="p-2.5 bg-white rounded-3 border">
                                        <span
                                            class="text-muted small d-block mb-1">{{ __('dashboard.remaining_duration') }}</span>
                                        <span class="fw-bold text-dark">{{ $rest_days }}
                                            {{ __('dashboard.days') }}</span>
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <div class="p-2.5 bg-white rounded-3 border">
                                        <span
                                            class="text-muted small d-block mb-1">{{ __('dashboard.calculated_remaining_value') }}</span>
                                        <span class="fw-bold text-success">{{ $subscription_rest }}
                                            {{ __('dashboard.currency_dzd') }}</span>
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <div class="p-2.5 bg-white rounded-3 border">
                                        <span
                                            class="text-muted small d-block mb-1">{{ __('dashboard.amount_due_to_pay') }}</span>
                                        <span class="fw-bold text-plum fs-5">{{ $total < 0 ? 0 : $total }}
                                            {{ __('dashboard.currency_dzd') }}</span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    @endif

                    <!-- {{ __('dashboard.payment_form_and_proof') }} -->
                    <form action="{{ route('seller.subscription.paymethod.redirect') }}" method="POST">
                        @csrf
                        <input type="hidden" name="order_id" value="{{ $order->id }}">
                        <input type="hidden" name="plan_id" value="{{ $order->plan_id }}">
                        <input type="hidden" name="old_plan_id" value="{{ $old_subscription->plan_id }}">
                        <input type="hidden" name="sub_plan_id"
                            value="{{ $sub_plan !== null ? $sub_plan->id : '0' }}">

                        <div class="mb-4">
                            @if ($order->price <= 0)
                                <div
                                    class="alert alert-success border-0 bg-success-subtle text-success-emphasis rounded-3 p-3 mb-0">
                                    <div class="d-flex align-items-center gap-2">
                                        <i class="fa-solid fa-circle-check fs-5 flex-shrink-0"></i>
                                        <span class="fw-semibold">
                                            {{ __('dashboard.click_confirm_to_switch_plan') }}
                                            <b>{{ $planData->name }}</b>
                                            {{ __('dashboard.and_credit_balance_with') }}:
                                            <b>{{ abs(get_plan_price_from_id_and_duration($order->plan_id, $order->duration) - $old_subscription->price) }}
                                                {{ __('dashboard.currency_dzd') }}</b>
                                        </span>
                                    </div>
                                </div>
                                <input type="hidden" name="paymentMethod" value="system">
                            @else
                                <label for="paymentMethod"
                                    class="form-label fw-bold text-dark small">{{ __('dashboard.choose_preferred_payment_method') }}
                                    <span class="text-danger">*</span></label>
                                <div class="input-group">
                                    <span class="input-group-text bg-light border-end-0 rounded-start-3 text-muted"><i
                                            class="fa-solid fa-wallet"></i></span>
                                    <select class="form-select rounded-end-3 shadow-none border-start-0 py-2.5"
                                        id="paymentMethod" name="paymentMethod" required>
                                        <option value="">--
                                            {{ __('dashboard.choose_preferred_payment_method') }} --</option>
                                        <option value="Chargily">💳 Chargily (EDAHABIA / CIB)</option>
                                        <option value="SlickPay">⚡ Slick Pay (EDAHABIA / CIB)</option>
                                        <option value="baridimob">📱 {{ __('dashboard.baridi_mob') }} BaridiMob
                                        </option>
                                        <option value="ccp">🏦 {{ __('dashboard.algerie_poste_ccp') }}</option>
                                        <option value="wallet">👛 {{ __('dashboard.wallet') }}</option>
                                    </select>
                                </div>
                            @endif
                        </div>

                        <button type="submit"
                            class="btn btn-seller-primary w-100 rounded-3 py-3 fw-bold shadow-sm d-inline-flex align-items-center justify-content-center gap-2 fs-6">
                            <i class="fa-solid fa-shield-halved"></i>
                            <span>{{ __('dashboard.confirm_and_proceed_to_payment') }}</span>
                        </button>
                    </form>

                    <!-- {{ __('dashboard.activation_note') }} -->
                    <div class="text-center mt-4">
                        <span class="badge bg-light text-muted fw-normal px-3 py-2 rounded-pill border">
                            <i class="fa-solid fa-lock text-success me-1"></i>
                            {{ __('dashboard.plan_activated_after_payment_confirmed') }}
                        </span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
    .sub-checkout-hero-banner {
        background: linear-gradient(135deg, #42042d 0%, #680847 48%, #8e0b62 100%);
        border-radius: 1.25rem;
        color: #ffffff;
        position: relative;
        overflow: hidden;
        box-shadow: 0 10px 30px rgba(91, 7, 62, 0.22);
        padding: 2.25rem 2rem;
        margin-bottom: 1.75rem;
    }

    .sub-checkout-hero-banner::before {
        content: '';
        position: absolute;
        width: 380px;
        height: 380px;
        background: radial-gradient(circle, rgba(255, 255, 255, 0.12) 0%, rgba(255, 255, 255, 0) 70%);
        top: -120px;
        left: -80px;
        border-radius: 50%;
        pointer-events: none;
    }

    .sub-checkout-hero-banner::after {
        content: '';
        position: absolute;
        width: 280px;
        height: 280px;
        background: radial-gradient(circle, rgba(255, 193, 7, 0.14) 0%, rgba(255, 255, 255, 0) 70%);
        bottom: -90px;
        right: -60px;
        border-radius: 50%;
        pointer-events: none;
    }

    @media (max-width: 991.98px) {
        .sub-checkout-hero-banner {
            padding: 1.75rem 1.5rem;
        }
    }

    @media (max-width: 767.98px) {
        .sub-checkout-hero-banner {
            padding: 1.35rem 1.15rem;
            border-radius: 1rem;
            margin-bottom: 1.5rem;
        }
    }

    .bg-plum-subtle {
        background-color: rgba(164, 12, 114, 0.1);
    }

    .border-plum-subtle {
        border-color: rgba(164, 12, 114, 0.25) !important;
    }

    .text-plum {
        color: #a40c72 !important;
    }

    .btn-seller-primary {
        background: linear-gradient(135deg, #a40c72 0%, #790b54 100%) !important;
        color: #ffffff !important;
        border: none !important;
    }

    .btn-seller-primary:hover {
        background: linear-gradient(135deg, #790b54 0%, #5b073e 100%) !important;
        color: #ffffff !important;
    }

    .avatar-md {
        width: 38px;
        height: 38px;
        display: flex;
        align-items: center;
        justify-content: center;
    }
</style>
