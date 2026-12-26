<div class="container-fluid py-3 px-3 px-md-4">
    <!-- Hero Welcome Banner -->
    <div class="sub-confirm-hero-banner">
        <div class="row align-items-center position-relative" style="z-index: 2;">
            <div class="col-lg-8 mb-3 mb-lg-0">
                <div class="d-inline-flex flex-wrap align-items-center gap-2 px-3 py-1 rounded-pill bg-white text-dark small fw-semibold mb-3 shadow-sm">
                    <i class="fa-solid fa-address-card text-navy"></i>
                    <span>{{ __('dashboard.confirm_subscription') }}</span>
                    <span class="opacity-50">|</span>
                    <span class="text-muted fw-normal">{{ now()->locale(app()->getLocale())->translatedFormat('l, j F Y') }}</span>
                </div>
                <h1 class="fw-bold mb-2 text-white text-start fs-3 fs-md-2">
                    {{ __('dashboard.confirm_subscription') }} 💳
                </h1>
                <p class="text-white-50 mb-0 fs-6" style="max-width: 580px; line-height: 1.6;">
                    {{ __('dashboard.wholesale_plans_desc') }}
                </p>
            </div>
            <div class="col-lg-4 text-lg-end">
                <div class="d-flex flex-wrap gap-2 justify-content-lg-end">
                    <a href="{{ route('supplier.subscription') }}"
                        class="btn btn-light text-dark fw-bold px-4 py-2 rounded-pill border-0 shadow-sm d-inline-flex align-items-center justify-content-center gap-2 w-100 w-lg-auto">
                        <i class="fas fa-arrow-right text-navy"></i>
                        <span>{{ __('dashboard.back_to_plans') }}</span>
                    </a>
                </div>
            </div>
        </div>
    </div>

    <!-- Main Wizard Card Container -->
    <div class="row justify-content-center">
        <div class="col-12 col-lg-10 col-xl-9">
            <div class="card border-0 shadow-sm rounded-4 overflow-hidden bg-white p-4 p-md-5 mb-4">
                <!-- Wizard Steps Indicator -->
                <div id="steps_indicator" class="d-flex justify-content-center align-items-center gap-3 mb-4 pb-3 border-bottom">
                    <span class="step active">1</span>
                    <span class="step-line"></span>
                    <span class="step">2</span>
                    <span class="step-line"></span>
                    <span class="step">3</span>
                    <span class="step-line"></span>
                    <span class="step">4</span>
                </div>

                <form id="regForm" action="{{ route('supplier.payment.redirect') }}" method="POST">
                    @csrf

                    <!-- STEP 1: Select Plan -->
                    <div class="tab" style="display:block">
                        <div class="d-flex align-items-center gap-2 mb-3">
                            <span class="avatar avatar-sm rounded-circle bg-navy-subtle text-navy fw-bold me-1"
                                style="width: 32px; height: 32px; display: inline-flex; align-items: center; justify-content: center;">
                                <i class="fa-solid fa-layer-group fs-6"></i>
                            </span>
                            <h5 class="fw-bold mb-0 text-dark">{{ __('dashboard.subscription_plans_desc') }}:</h5>
                        </div>

                        <div class="row g-3">
                            @foreach ($plans as $plan)
                                <div class="col-12 col-md-6">
                                    <div class="option-card p-3.5 rounded-3 border bg-light-subtle transition-all h-100 position-relative">
                                        <div class="form-check d-flex align-items-center gap-3">
                                            <input class="form-check-input flex-shrink-0 fs-5 mt-0" type="radio" name="plan" id="plan_radio_{{ $plan->id }}"
                                                value="{{ $plan->id }}"
                                                @if($plan->name == get_supplier_plan_data(get_supplier_data(Auth::user()->tenant->id)->plan_subscription->plan_id)->name) checked @endif
                                                onclick="get_selected_plan();remiz_a_zero_sub_plan_id();get_plan_authorizations({{ $plan->id }})">
                                            <label class="form-check-label w-100 cursor-pointer text-start" for="plan_radio_{{ $plan->id }}">
                                                <span class="fw-bold text-dark d-block fs-6 mb-1">{{ __('dashboard.plan') }} {{ $plan->name }}</span>
                                                <span class="text-navy fw-bold fs-5">
                                                    {{ number_format($plan->price, 2) }} <sup>{{ __('dashboard.currency_dzd') }}</sup>
                                                </span>
                                                <span class="text-muted small"> / {{ $plan->price == 0 ? __('dashboard.lifetime') : '30 ' . __('dashboard.days') }}</span>
                                            </label>
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </div>

                    <!-- STEP 2: Plan Pricing & Duration -->
                    <div id="plan_pricing">
                        <div id="plan-pricing-step" class="tab" style="display:none">
                            <div class="d-flex align-items-center gap-2 mb-3">
                                <span class="avatar avatar-sm rounded-circle bg-navy-subtle text-navy fw-bold me-1"
                                    style="width: 32px; height: 32px; display: inline-flex; align-items: center; justify-content: center;">
                                    <i class="fa-solid fa-clock-rotate-left fs-6"></i>
                                </span>
                                <h5 class="fw-bold mb-0 text-dark">{{ __('dashboard.choose_plan_duration') }}:</h5>
                            </div>

                            <div class="row g-3" id="pricing-details">
                                <div class="col-12 col-md-6">
                                    <div class="option-card p-3.5 rounded-3 border bg-light-subtle transition-all h-100">
                                        <div class="form-check d-flex align-items-center gap-3">
                                            <input class="form-check-input flex-shrink-0 fs-5 mt-0" type="radio" name="plan_price" id="pricing_default"
                                                data-sub-plan-id="0"
                                                value="{{ get_supplier_plan_data(get_supplier_data(Auth::user()->tenant->id)->plan_subscription->plan_id)->price }}<sup>{{ __('dashboard.currency_dzd') }}</sup>/شهر"
                                                checked onclick="print_plan_price();">
                                            <input type="hidden" name="pre_sub_plan_id" value="0">
                                            <label class="form-check-label w-100 cursor-pointer text-start" for="pricing_default">
                                                <span class="fw-bold text-dark d-block mb-1">{{ __('dashboard.basic_option_30_days') }}</span>
                                                <span class="text-navy fw-bold fs-5">
                                                    {{ number_format(get_supplier_plan_data(get_supplier_data(Auth::user()->tenant->id)->plan_subscription->plan_id)->price, 2) }} <sup>{{ __('dashboard.currency_dzd') }}</sup>
                                                </span>
                                                <span class="text-muted small"> / 30 {{ __('dashboard.days') }}</span>
                                            </label>
                                        </div>
                                    </div>
                                </div>

                                @foreach (get_supplier_plan_data(get_supplier_data(Auth::user()->tenant->id)->plan_subscription->plan_id)->pricing as $index => $price)
                                    <div class="col-12 col-md-6">
                                        <div class="option-card p-3.5 rounded-3 border bg-light-subtle transition-all h-100">
                                            <div class="form-check d-flex align-items-center gap-3">
                                                <input class="form-check-input flex-shrink-0 fs-5 mt-0" type="radio" name="plan_price" id="pricing_opt_{{ $price->id }}"
                                                    data-sub-plan-id="{{ $price->id }}"
                                                    value="{{ $price->price }}<sup>{{ __('dashboard.currency_dzd') }}</sup>/{{ $price->duration }} يوم"
                                                    @if($price->duration == get_supplier_data(Auth::user()->tenant->id)->plan_subscription->duration) checked @endif
                                                    onclick="print_plan_price();">
                                                <input type="hidden" name="pre_sub_plan_id" value="{{ $price->id }}">
                                                <label class="form-check-label w-100 cursor-pointer text-start" for="pricing_opt_{{ $price->id }}">
                                                    <span class="fw-bold text-dark d-block mb-1">{{ __('dashboard.extended_plan') }} ({{ $price->duration }} {{ __('dashboard.days') }})</span>
                                                    <span class="text-navy fw-bold fs-5">
                                                        {{ number_format($price->price, 2) }} <sup>{{ __('dashboard.currency_dzd') }}</sup>
                                                    </span>
                                                    <span class="text-muted small"> / {{ $price->duration }} {{ __('dashboard.days') }}</span>
                                                </label>
                                            </div>
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    </div>

                    <!-- STEP 3: Payment Method -->
                    <div id="payment-method-step" class="tab" style="display:none">
                        <div class="d-flex align-items-center gap-2 mb-3">
                            <span class="avatar avatar-sm rounded-circle bg-navy-subtle text-navy fw-bold me-1"
                                style="width: 32px; height: 32px; display: inline-flex; align-items: center; justify-content: center;">
                                <i class="fa-solid fa-credit-card fs-6"></i>
                            </span>
                            <h5 class="fw-bold mb-0 text-dark">{{ __('dashboard.preferred_payment_method') }}:</h5>
                        </div>

                        <div id="non_methode" style="display:none" class="alert alert-info border-0 bg-info-subtle text-info-emphasis rounded-3 p-3 mb-0">
                            <i class="fa-solid fa-circle-info me-1"></i> {{ __('dashboard.free_plan_no_payment_needed') }}
                        </div>

                        <div id="the_methods" style="display:block" class="row g-3">
                            <div class="col-12">
                                <div class="option-card p-3.5 rounded-3 border bg-light-subtle transition-all">
                                    <div class="form-check d-flex align-items-center gap-3">
                                        <input class="form-check-input flex-shrink-0 fs-5 mt-0" type="radio" name="pay_method" id="pay_method_cib"
                                            value="algerian_credit_card" checked onclick="print_payment_method();">
                                        <label class="form-check-label w-100 cursor-pointer text-start" for="pay_method_cib">
                                            <span class="fw-bold text-dark d-block">{{ __('dashboard.pay_via_cib_title') }}</span>
                                            <span class="text-muted small">{{ __('dashboard.instant_payment_chargily_desc') }}</span>
                                        </label>
                                    </div>
                                </div>
                            </div>

                            <div class="col-12">
                                <div class="option-card p-3.5 rounded-3 border bg-light-subtle transition-all">
                                    <div class="form-check d-flex align-items-center gap-3">
                                        <input class="form-check-input flex-shrink-0 fs-5 mt-0" type="radio" name="pay_method" id="pay_method_slick_pay"
                                            value="slick_pay" onclick="print_payment_method();">
                                        <label class="form-check-label w-100 cursor-pointer text-start" for="pay_method_slick_pay">
                                            <span class="fw-bold text-dark d-block">{{ __('dashboard.pay_via_slick_pay_title') }} (EDAHABIA / CIB)</span>
                                            <span class="text-muted small">{{ __('dashboard.instant_payment_slick_pay_desc') }}</span>
                                        </label>
                                    </div>
                                </div>
                            </div>

                            <div class="col-12">
                                <div class="option-card p-3.5 rounded-3 border bg-light-subtle transition-all">
                                    <div class="form-check d-flex align-items-center gap-3">
                                        <input class="form-check-input flex-shrink-0 fs-5 mt-0" type="radio" name="pay_method" id="pay_method_baridi"
                                            value="baridimob" onclick="print_payment_method();">
                                        <label class="form-check-label w-100 cursor-pointer text-start" for="pay_method_baridi">
                                            <span class="fw-bold text-dark d-block">{{ __('dashboard.pay_via_baridimob_title') }} (BaridiMob)</span>
                                            <span class="text-muted small">{{ __('dashboard.transfer_and_upload_receipt_desc') }}</span>
                                        </label>
                                    </div>
                                </div>
                            </div>

                            <div class="col-12">
                                <div class="option-card p-3.5 rounded-3 border bg-light-subtle transition-all">
                                    <div class="form-check d-flex align-items-center gap-3">
                                        <input class="form-check-input flex-shrink-0 fs-5 mt-0" type="radio" name="pay_method" id="pay_method_ccp"
                                            value="ccp" onclick="print_payment_method();">
                                        <label class="form-check-label w-100 cursor-pointer text-start" for="pay_method_ccp">
                                            <span class="fw-bold text-dark d-block">{{ __('dashboard.pay_via_ccp_title') }}</span>
                                            <span class="text-muted small">{{ __('dashboard.postal_transfer_ccp_desc') }}</span>
                                        </label>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- STEP 4: Subscription Info Summary -->
                    <div id="subscription_info" class="tab" style="display:none">
                        <div class="d-flex align-items-center gap-2 mb-3">
                            <span class="avatar avatar-sm rounded-circle bg-navy-subtle text-navy fw-bold me-1"
                                style="width: 32px; height: 32px; display: inline-flex; align-items: center; justify-content: center;">
                                <i class="fa-solid fa-clipboard-check fs-6"></i>
                            </span>
                            <h5 class="fw-bold mb-0 text-dark">{{ __('dashboard.subscription_review_and_info') }}:</h5>
                        </div>

                        <div class="bg-light-subtle rounded-4 p-4 border text-start">
                            <div class="mb-3 border-bottom pb-2" id="plan-name">
                                <b>{{ __('dashboard.plan') }}: {{ get_supplier_plan_data(get_supplier_data(Auth::user()->tenant->id)->plan_subscription->plan_id)->name }}</b>
                            </div>
                            <div class="mb-2 text-navy fs-5 fw-bold border-bottom pb-2" id="plan-price">
                                {{ get_supplier_plan_data(get_supplier_data(Auth::user()->tenant->id)->plan_subscription->plan_id)->price }}<sup>{{ __('dashboard.currency_dzd') }}</sup>/{{ get_supplier_data(Auth::user()->tenant->id)->plan_subscription->duration }} {{ __('dashboard.days') }}
                            </div>
                            <div class="mb-2" id="plan-authorizations"></div>
                            <div class="mb-2" id="plan-duration"></div>
                            <div class="mb-2 text-muted fw-semibold" id="plan-pay-method">{{ __('dashboard.pay_via_cib_title') }}</div>
                            <div class="text-success font-monospace fw-bold" id="plan-expiration-date"></div>
                        </div>
                    </div>

                    <!-- Wizard Navigation Control Buttons -->
                    <div class="d-flex justify-content-between align-items-center mt-4 pt-3 border-top">
                        <button class="btn btn-light text-dark fw-bold px-4 py-2.5 rounded-3 border" type="button" id="prevBtn" onclick="nextPrev(-1)" style="display:none">
                            <i class="fa-solid fa-arrow-right me-1"></i> {{ __('dashboard.previous') }}
                        </button>
                        <button class="btn btn-supplier-primary fw-bold px-4 py-2.5 rounded-3 ms-auto" type="button" id="nextBtn" onclick="nextPrev(1)">
                            {{ __('dashboard.next') }} <i class="fa-solid fa-arrow-left ms-1"></i>
                        </button>
                    </div>

                    <input id="sub_plan_id" type="hidden" name="sub_plan_id" value="0"/>
                </form>
            </div>
        </div>
    </div>
</div>

<style>
    .sub-confirm-hero-banner {
        background: linear-gradient(135deg, #0f172a 0%, #1e293b 50%, #2563eb 100%);
        border-radius: 1.25rem;
        color: #ffffff;
        position: relative;
        overflow: hidden;
        box-shadow: 0 10px 30px rgba(15, 23, 42, 0.22);
        padding: 2.25rem 2rem;
        margin-bottom: 1.75rem;
    }

    .sub-confirm-hero-banner::before {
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

    .sub-confirm-hero-banner::after {
        content: '';
        position: absolute;
        width: 280px;
        height: 280px;
        background: radial-gradient(circle, rgba(37, 99, 235, 0.22) 0%, rgba(255, 255, 255, 0) 70%);
        bottom: -90px;
        right: -60px;
        border-radius: 50%;
        pointer-events: none;
    }

    @media (max-width: 991.98px) {
        .sub-confirm-hero-banner {
            padding: 1.75rem 1.5rem;
        }
    }

    @media (max-width: 767.98px) {
        .sub-confirm-hero-banner {
            padding: 1.35rem 1.15rem;
            border-radius: 1rem;
            margin-bottom: 1.5rem;
        }
    }

    .bg-navy-subtle {
        background-color: rgba(15, 23, 42, 0.1);
    }

    .border-navy-subtle {
        border-color: rgba(15, 23, 42, 0.25) !important;
    }

    .text-navy {
        color: #0f172a !important;
    }

    .bg-supplier-header {
        background: linear-gradient(135deg, #0f172a 0%, #1e293b 100%) !important;
        color: #ffffff !important;
    }

    .btn-supplier-primary {
        background: linear-gradient(135deg, #0f172a 0%, #1e293b 100%) !important;
        color: #ffffff !important;
        border: none !important;
    }

    .btn-supplier-primary:hover {
        background: linear-gradient(135deg, #1e293b 0%, #334155 100%) !important;
        color: #ffffff !important;
    }

    /* Wizard Step Indicators Styling */
    .step {
        width: 36px;
        height: 36px;
        border-radius: 50%;
        background-color: #e2e8f0;
        color: #64748b;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        font-weight: 700;
        font-size: 0.9rem;
        transition: all 0.3s ease;
    }

    .step.active {
        background-color: #0f172a;
        color: #ffffff;
        box-shadow: 0 0 12px rgba(15, 23, 42, 0.4);
    }

    .step.finish {
        background-color: #10b981;
        color: #ffffff;
    }

    .step-line {
        height: 3px;
        width: 40px;
        background-color: #e2e8f0;
        border-radius: 2px;
    }

    .option-card {
        cursor: pointer;
        transition: transform 0.2s ease, border-color 0.2s ease, box-shadow 0.2s ease;
    }

    .option-card:hover {
        border-color: #0f172a !important;
        box-shadow: 0 4px 12px rgba(15, 23, 42, 0.1);
    }

    .cursor-pointer {
        cursor: pointer;
    }
</style>
