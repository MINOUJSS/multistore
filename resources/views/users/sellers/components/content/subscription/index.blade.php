@if (session('success'))
    <script>
        Swal.fire({
            title: '{{ __('dashboard.success_alert') }}',
            text: "{{ session('success') }}",
            icon: 'success',
            confirmButtonText: '{{ __('dashboard.ok') }}'
        });
    </script>
@endif

<div class="container-fluid py-3 px-3 px-md-4">
    @php
        $sellerData = get_seller_data(auth()->user()->tenant_id);
        $currentPlanId = $sellerData->plan_subscription->plan_id ?? null;
        $currentPlan = get_seller_plan_data($currentPlanId);
    @endphp

    <!-- Hero Welcome Banner -->
    <div class="sub-hero-banner">
        <div class="row align-items-center position-relative" style="z-index: 2;">
            <div class="col-lg-8 mb-3 mb-lg-0">
                <div class="d-inline-flex flex-wrap align-items-center gap-2 px-3 py-1 rounded-pill bg-white text-dark small fw-semibold mb-3 shadow-sm">
                    <i class="fa-solid fa-gem text-plum"></i>
                    <span>{{ __('dashboard.subscription_plans_and_pricing') }}</span>
                    <span class="opacity-50">|</span>
                    <span class="text-muted fw-normal">{{ now()->locale(app()->getLocale())->translatedFormat('l, j F Y') }}</span>
                </div>
                <h1 class="fw-bold mb-2 text-white text-start fs-3 fs-md-2">
                    {{ __('dashboard.subscription_plans_and_pricing') }} 💳
                </h1>
                <p class="text-white-50 mb-0 fs-6" style="max-width: 580px; line-height: 1.6;">
                    {{ __('dashboard.subscription_plans_desc') }}
                </p>
            </div>
            <div class="col-lg-4 text-lg-end">
                @if ($currentPlan)
                    <div class="hero-highlight-card d-flex d-lg-inline-flex flex-column align-items-start align-items-lg-end text-white">
                        <span class="text-white-50 small mb-2">{{ __('dashboard.current_store_plan') }}</span>
                        <div class="d-flex align-items-center gap-2">
                            <span class="badge bg-warning text-dark fw-bold px-3 py-2 fs-6 rounded-pill shadow-sm">
                                {{ $currentPlan->name }}
                            </span>
                        </div>
                    </div>
                @endif
            </div>
        </div>
    </div>

    @if (is_seller_has_plan_order(get_seller_data(auth()->user()->tenant_id)->id) &&
            get_seller_data(auth()->user()->tenant_id)->orderPlan[0]->payment_method != null)
        <!-- Pending Plan Order Alert Card -->
        <div class="card border-0 shadow-sm rounded-4 overflow-hidden mb-4 bg-white">
            <div class="card-body p-4 text-center">
                <div class="d-inline-flex align-items-center justify-content-center avatar avatar-xl rounded-circle bg-success-subtle text-success mb-3"
                    style="width: 64px; height: 64px;">
                    <i class="fa-solid fa-clock-rotate-left fs-2"></i>
                </div>
                <h4 class="fw-bold text-dark mb-2">{{ __('dashboard.subscription_request_under_review') }}</h4>
                <div class="alert alert-success border-0 bg-success-subtle text-success-emphasis rounded-3 p-3 mb-0 d-inline-block text-start"
                    style="max-width: 650px;">
                    <div class="d-flex align-items-center gap-2">
                        <i class="fa-solid fa-circle-check fs-5 flex-shrink-0"></i>
                        <span class="fw-semibold">
                            {{ __('dashboard.subscription_request_received') }}
                            <b>{{ get_seller_plan_data(get_seller_data(auth()->user()->tenant_id)->orderPlan[0]->plan_id)->name }}</b>.
                            {{ __('dashboard.subscription_will_be_activated_soon') }}.
                        </span>
                    </div>
                </div>
            </div>
        </div>
    @else
        <!-- Available Plans Grid -->
        <div class="mb-4">
            <div class="d-flex align-items-center justify-content-between mb-4">
                <div class="d-flex align-items-center gap-2">
                    <span class="avatar avatar-md rounded-3 bg-plum-subtle text-plum fw-bold me-1"
                        style="width: 38px; height: 38px; display: inline-flex; align-items: center; justify-content: center;">
                        <i class="fa-solid fa-layer-group fs-6"></i>
                    </span>
                    <h4 class="fw-bold mb-0 text-dark fs-5">{{ __('dashboard.available_plans_for_subscription') }}</h4>
                </div>
            </div>

            <div class="row g-4">
                @foreach ($plans as $plan)
                    @php
                        $currentSubscription = get_seller_subscription_data(get_seller_data(auth()->user()->tenant_id)->id);
                        $currentPlanId = $currentSubscription->plan_id ?? null;
                        $currentPlan = get_seller_plan_data($currentPlanId);
                        $isActive = ($plan->id == $currentPlanId);
                        $isCurrentOrLower = ($currentPlanId && ($plan->id <= $currentPlanId || (float)$plan->price <= (float)($currentPlan->price ?? 0)));
                        $canUpgrade = !$isCurrentOrLower;
                        $authorizations = $plan->Authorizations;
                        $pricing = $plan->pricing;
                    @endphp
                    <div class="col-12 col-md-6 col-lg-4">
                        <div
                            class="card border-0 shadow-sm rounded-4 h-100 overflow-hidden bg-white hover-lift transition-all position-relative {{ $isActive ? 'border border-2 border-plum' : '' }}">
                            @if ($isActive)
                                <div class="position-absolute top-0 end-0 m-3 z-2">
                                    <span
                                        class="badge bg-plum-subtle text-plum border border-plum-subtle rounded-pill px-3 py-1.5 fw-bold">
                                        <i class="fa-solid fa-circle-check me-1"></i> {{ __('dashboard.current_plan') }}
                                    </span>
                                </div>
                            @endif

                            <div class="card-header bg-white border-0 pt-4 px-4 pb-3 text-center">
                                <span class="avatar avatar-lg rounded-4 bg-plum-subtle text-plum mb-3"
                                    style="width: 54px; height: 54px; display: inline-flex; align-items: center; justify-content: center;">
                                    <i
                                        class="fa-solid {{ $plan->id == 1 ? 'fa-rocket' : ($plan->id == 2 ? 'fa-bolt' : 'fa-crown') }} fs-3"></i>
                                </span>
                                <h4 class="fw-bold text-dark mb-2">{{ __('dashboard.plan') }} {{ $plan->name }}</h4>

                                <form action="{{ route('seller.subscription.order.plan', $plan->id) }}" method="POST"
                                    class="text-center">
                                    @csrf
                                    <div class="d-flex align-items-baseline justify-content-center gap-1 mb-3">
                                        <span class="display-6 fw-bold text-dark">{{ $plan->price }}</span>
                                        <span class="fw-bold text-secondary">{{ __('dashboard.currency_dzd') }}</span>
                                        <span class="text-muted small">{{ __('dashboard.per_month') }}</span>
                                    </div>

                                    @if ($pricing->count() > 0 && $canUpgrade)
                                        <div class="p-3 bg-light rounded-3 text-start mb-3">
                                            <h6 class="fw-bold text-dark mb-2 small"><i
                                                    class="fa-solid fa-tags me-1 text-plum"></i> {{ __('dashboard.subscription_offers_and_durations') }}:
                                            </h6>
                                            <div class="d-flex flex-column gap-2">
                                                <label
                                                    class="p-2 bg-white rounded-3 border d-flex align-items-center justify-content-between cursor-pointer mb-0">
                                                    <div class="d-flex align-items-center gap-2">
                                                        <input type="radio" name="sub_plan_id" value="0" checked
                                                            class="form-check-input shadow-none">
                                                        <span class="fw-semibold small text-dark">30 {{ __('dashboard.days') }}</span>
                                                    </div>
                                                    <span class="badge bg-light text-dark fw-bold">{{ $plan->price }}
                                                        {{ __('dashboard.currency_dzd') }}</span>
                                                </label>
                                                @foreach ($pricing as $price)
                                                    <label
                                                        class="p-2 bg-white rounded-3 border d-flex align-items-center justify-content-between cursor-pointer mb-0">
                                                        <div class="d-flex align-items-center gap-2">
                                                            <input type="radio" name="sub_plan_id"
                                                                value="{{ $price->id }}"
                                                                class="form-check-input shadow-none">
                                                            <span
                                                                class="fw-semibold small text-dark">{{ $price->duration }}
                                                                {{ __('dashboard.days') }}</span>
                                                        </div>
                                                        <span
                                                            class="badge bg-plum-subtle text-plum fw-bold">{{ $price->price }}
                                                            {{ __('dashboard.currency_dzd') }}</span>
                                                    </label>
                                                @endforeach
                                            </div>
                                        </div>
                                    @endif
                            </div>

                            <div class="card-body p-4 pt-0 d-flex flex-column justify-content-between">
                                <div>
                                    <h6 class="fw-bold text-secondary small mb-3 border-bottom pb-2">{{ __('dashboard.plan_features') }}:</h6>
                                    <ul class="list-unstyled mb-4 d-flex flex-column gap-2">
                                        @foreach ($authorizations as $authorization)
                                            <li class="d-flex align-items-start gap-2.5 small">
                                                @if ($authorization['is_enabled'])
                                                    <i
                                                        class="fa-solid fa-circle-check text-success fs-6 mt-0.5 flex-shrink-0"></i>
                                                    <span
                                                        class="text-dark fw-medium">{{ $authorization['description'] }}</span>
                                                @else
                                                    <i
                                                        class="fa-solid fa-circle-xmark text-danger opacity-50 fs-6 mt-0.5 flex-shrink-0"></i>
                                                    <span
                                                        class="text-muted text-decoration-line-through">{{ $authorization['description'] }}</span>
                                                    <span class="badge bg-light text-muted ms-auto small">({{ __("dashboard.unavailable") }}
                                                        )</span>
                                                @endif
                                            </li>
                                        @endforeach
                                    </ul>
                                </div>

                                @if ($canUpgrade)
                                    <button type="submit"
                                        class="btn btn-seller-primary w-100 rounded-3 py-2.5 fw-bold shadow-sm d-inline-flex align-items-center justify-content-center gap-2 mt-3">
                                        <i class="fa-solid fa-bolt"></i>
                                        <span>{{ __('dashboard.upgrade_now') }}</span>
                                    </button>
                                @endif
                                </form>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    @endif
</div>

<style>
    .sub-hero-banner {
        background: linear-gradient(135deg, #42042d 0%, #680847 48%, #8e0b62 100%);
        border-radius: 1.25rem;
        color: #ffffff;
        position: relative;
        overflow: hidden;
        box-shadow: 0 10px 30px rgba(91, 7, 62, 0.22);
        padding: 2.25rem 2rem;
        margin-bottom: 1.75rem;
    }

    .sub-hero-banner::before {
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

    .sub-hero-banner::after {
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

    .sub-hero-banner .hero-highlight-card {
        background: rgba(255, 255, 255, 0.12);
        backdrop-filter: blur(12px);
        -webkit-backdrop-filter: blur(12px);
        border: 1px solid rgba(255, 255, 255, 0.25);
        border-radius: 1rem;
        padding: 1.15rem 1.4rem;
        transition: transform 0.25s ease, background 0.25s ease;
    }

    .sub-hero-banner .hero-highlight-card:hover {
        transform: translateY(-2px);
        background: rgba(255, 255, 255, 0.16);
    }

    @media (max-width: 991.98px) {
        .sub-hero-banner {
            padding: 1.75rem 1.5rem;
        }
    }

    @media (max-width: 767.98px) {
        .sub-hero-banner {
            padding: 1.35rem 1.15rem;
            border-radius: 1rem;
            margin-bottom: 1.5rem;
        }

        .sub-hero-banner .hero-highlight-card {
            padding: 1rem 1.15rem;
        }
    }

    .bg-plum-subtle {
        background-color: rgba(164, 12, 114, 0.1);
    }

    .border-plum-subtle {
        border-color: rgba(164, 12, 114, 0.25) !important;
    }

    .border-plum {
        border-color: #a40c72 !important;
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

    .hover-lift {
        transition: transform 0.2s ease, box-shadow 0.2s ease;
    }

    .hover-lift:hover {
        transform: translateY(-4px);
        box-shadow: 0 10px 20px rgba(0, 0, 0, 0.08) !important;
    }

    .avatar-md {
        width: 48px;
        height: 48px;
        display: flex;
        align-items: center;
        justify-content: center;
    }

    .avatar-lg {
        width: 54px;
        height: 54px;
        display: flex;
        align-items: center;
        justify-content: center;
    }

    .avatar-xl {
        width: 64px;
        height: 64px;
        display: flex;
        align-items: center;
        justify-content: center;
    }

    .cursor-pointer {
        cursor: pointer;
    }
</style>
