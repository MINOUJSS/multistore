@php
    // $tenantDomain = get_tenant_data(Auth::user()->tenant_id)->domains[0]->domain ?? request()->getHost();
    // $webhookUrl = url(request()->server('REQUEST_SCHEME').'://'.$tenantDomain) . '/api/chargily-pay/webhook';
    $webhookUrl = route('chargilypay.webhook_endpoint');

    $isCashActive = ($paymentMethods['Cash']['status'] ?? 'inactive') === 'active';
    $isChargilyActive = ($paymentMethods['Chargily_Pay']['status'] ?? 'inactive') === 'active';
    $isSlickPayActive = ($paymentMethods['Slick_Pay']['status'] ?? 'inactive') === 'active';
    $isBankActive =
        ($paymentMethods['Ccp']['status'] ?? 'inactive') === 'active' ||
        ($paymentMethods['BaridiMob']['status'] ?? 'inactive') === 'active';

    $activeCount =
        ($isCashActive ? 1 : 0) + ($isChargilyActive ? 1 : 0) + ($isSlickPayActive ? 1 : 0) + ($isBankActive ? 1 : 0);
@endphp

<div class="container-fluid py-3 px-3 px-md-4">

    <!-- Hero Welcome Banner -->
    <div class="payment-methods-hero-banner">
        <div class="row align-items-center position-relative" style="z-index: 2;">
            <div class="col-lg-8 mb-3 mb-lg-0">
                <div
                    class="d-inline-flex flex-wrap align-items-center gap-2 px-3 py-1 rounded-pill bg-white text-dark small fw-semibold mb-3 shadow-sm">
                    <i class="fa-solid fa-credit-card text-plum"></i>
                    <span>{{ __('dashboard.electronic_payment_gateways') }}</span>
                    <span class="opacity-50">|</span>
                    <span class="text-muted fw-normal">{{ $activeCount }} {{ __('dashboard.from_unit') }} 4
                        {{ __('dashboard.currently_active_methods') }}</span>
                </div>
                <h1 class="fs-3 fs-md-2 fw-bold mb-2 text-white text-start">
                    {{ __('dashboard.approved_payment_methods') }}
                </h1>
                <p class="text-white-50 mb-0 fs-6" style="max-width: 580px; line-height: 1.6;">
                    {{ __('dashboard.approved_payment_methods_desc') }}
                </p>
            </div>
            <div class="col-lg-4 text-lg-end">
                <div class="d-flex flex-wrap gap-2 justify-content-lg-end">
                    <a href="{{ route('seller.settings') }}"
                        class="btn btn-light text-dark fw-bold px-4 py-2 rounded-pill border-0 shadow-sm d-inline-flex align-items-center justify-content-center gap-2 w-100 w-lg-auto">
                        <i class="fa-solid fa-gear text-plum"></i>
                        <span>{{ __('dashboard.general_store_settings') }}</span>
                    </a>
                </div>
            </div>
        </div>
    </div>

    <!-- Alert Notifications -->
    @if (session('success'))
        <div class="alert alert-success alert-dismissible fade show border-0 shadow-sm rounded-3 p-3 mb-4 d-flex align-items-center gap-3"
            role="alert">
            <i class="fa-solid fa-circle-check fs-4 text-success"></i>
            <div class="fw-semibold">{{ session('success') }}</div>
            <button type="button" class="btn-close ms-auto" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    @if (session('error'))
        <div class="alert alert-danger alert-dismissible fade show border-0 shadow-sm rounded-3 p-3 mb-4 d-flex align-items-center gap-3"
            role="alert">
            <i class="fa-solid fa-circle-exclamation fs-4 text-danger"></i>
            <div class="fw-semibold">{{ session('error') }}</div>
            <button type="button" class="btn-close ms-auto" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    @if ($errors->any())
        <div class="alert alert-danger alert-dismissible fade show border-0 shadow-sm rounded-3 p-3 mb-4"
            role="alert">
            <div class="d-flex align-items-center gap-2 mb-2 fw-bold">
                <i class="fa-solid fa-triangle-exclamation"></i>
                <span>{{ __('dashboard.please_review_errors') }}</span>
            </div>
            <ul class="mb-0 ps-3">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    <!-- Payment Methods Cards Grid -->
    <div class="row g-4">

        <!-- ==========================================
             1. CHARGILY PAY GATEWAY (CIB / EDAHABIA)
        ========================================== -->
        <div class="col-12 col-xl-6">
            <div class="card border-0 shadow-sm rounded-4 h-100 bg-white overflow-hidden payment-card">
                <div
                    class="card-header bg-white border-bottom border-light p-3 p-md-4 d-flex flex-column flex-sm-row align-items-start align-items-sm-center justify-content-between gap-2.5">
                    <div class="d-flex align-items-center gap-3">
                        <div class="stat-icon-wrapper rounded-3 text-white shadow-sm"
                            style="background: linear-gradient(135deg, #0088cc 0%, #005f9e 100%);">
                            <i class="fa-solid fa-credit-card fs-5"></i>
                        </div>
                        <div>
                            <div class="d-flex align-items-center gap-2 mb-1 flex-wrap">
                                <h5 class="fw-bold text-dark mb-0">{{ __('dashboard.chargily_pay_title') }}</h5>
                                @if ($isChargilyActive)
                                    <span
                                        class="badge bg-success-subtle text-success rounded-pill px-2.5 py-1 small fw-bold">
                                        <i class="fa-solid fa-circle-check me-1"></i> {{ __('dashboard.enabled') }}
                                    </span>
                                @else
                                    <span
                                        class="badge bg-secondary-subtle text-secondary rounded-pill px-2.5 py-1 small fw-bold">
                                        <i class="fa-solid fa-circle-pause me-1"></i> {{ __('dashboard.disabled') }}
                                    </span>
                                @endif
                            </div>
                            <p class="text-muted small mb-0">{{ __('dashboard.chargily_pay_desc') }}</p>
                        </div>
                    </div>
                    <div class="align-self-start align-self-sm-center">
                        @if ($chargilyAuthorized)
                            <span
                                class="badge bg-primary-subtle text-primary rounded-pill px-2.5 py-1 small fw-semibold"
                                title="{{ __('dashboard.available_in_plan_title') }}">
                                <i class="fa-solid fa-award me-1"></i> {{ __('dashboard.available_in_plan') }}
                            </span>
                        @else
                            <a href="{{ route('seller.subscription') }}"
                                class="badge bg-warning-subtle text-warning border border-warning-subtle rounded-pill px-2.5 py-1 text-decoration-none small fw-semibold"
                                title="{{ __('dashboard.click_to_upgrade') }}">
                                <i class="fa-solid fa-crown me-1"></i> {{ __('dashboard.requires_plan_upgrade') }}
                            </a>
                        @endif
                    </div>
                </div>

                <div class="card-body p-3 p-md-4">
                    <!-- Webhook Alert / Instruction -->
                    <div class="alert alert-light border shadow-2xs rounded-3 p-3 mb-4 bg-light">
                        <div class="d-flex align-items-start gap-2.5">
                            <i class="fa-solid fa-circle-info text-primary mt-1 fs-5"></i>
                            <div class="flex-grow-1">
                                <div class="fw-bold text-dark small mb-1">{{ __('dashboard.webhook_url_label') }}</div>
                                <p class="text-muted small mb-2" style="font-size: 0.8rem;">
                                    {{ __('dashboard.webhook_instructions') }}
                                </p>
                                <div class="input-group input-group-sm">
                                    <input type="text" id="chargilyWebhookUrl"
                                        class="form-control font-monospace bg-white text-dark small text-start border"
                                        value="{{ $webhookUrl }}" readonly>
                                    <button class="btn btn-outline-primary fw-semibold px-3" type="button"
                                        onclick="copyWebhookUrl()">
                                        <i class="fa-regular fa-copy me-1"></i> {{ __('dashboard.copy_link') }}
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Chargily Settings Form -->
                    <form action="{{ route('seller.payment_methods.chargily.update') }}" method="POST">
                        @csrf

                        <!-- Toggle Switch -->
                        <div
                            class="d-flex align-items-center justify-content-between p-3 rounded-3 border bg-light mb-4 gap-2">
                            <div>
                                <label class="fw-bold text-dark mb-0 cursor-pointer" for="chargily_status_toggle">
                                    {{ __('dashboard.enable_chargily_in_store') }}
                                </label>
                                <div class="text-muted small" style="font-size: 0.8rem;">
                                    {{ __('dashboard.enable_chargily_in_store_desc') }}</div>
                            </div>
                            <div class="form-check form-switch fs-5 m-0 p-0 d-flex align-items-center flex-shrink-0">
                                <input class="form-check-input ms-0 me-2" type="checkbox" role="switch"
                                    id="chargily_status_toggle" name="chargily_status" value="active"
                                    {{ $isChargilyActive ? 'checked' : '' }}>
                            </div>
                        </div>

                        <!-- Mode Switch (Test vs Live) -->
                        <div class="mb-3">
                            <label
                                class="form-label fw-bold text-dark small">{{ __('dashboard.mode_environment') }}</label>
                            <div class="row g-2">
                                <div class="col-6">
                                    <div
                                        class="form-check card-radio p-3 border rounded-3 h-100 {{ ($chargilySettings?->mode ?? 'test') == 'test' ? 'border-primary bg-primary-subtle' : 'bg-light' }}">
                                        <input class="form-check-input" type="radio" name="mode" id="mode_test"
                                            value="test"
                                            {{ ($chargilySettings?->mode ?? 'test') == 'test' ? 'checked' : '' }}>
                                        <label class="form-check-label fw-semibold text-dark small cursor-pointer"
                                            for="mode_test">
                                            <i class="fa-solid fa-flask text-secondary me-1"></i>
                                            {{ __('dashboard.test_mode') }}
                                        </label>
                                    </div>
                                </div>
                                <div class="col-6">
                                    <div
                                        class="form-check card-radio p-3 border rounded-3 h-100 {{ ($chargilySettings?->mode ?? '') == 'live' ? 'border-success bg-success-subtle' : 'bg-light' }}">
                                        <input class="form-check-input" type="radio" name="mode" id="mode_live"
                                            value="live"
                                            {{ ($chargilySettings?->mode ?? '') == 'live' ? 'checked' : '' }}>
                                        <label class="form-check-label fw-semibold text-dark small cursor-pointer"
                                            for="mode_live">
                                            <i class="fa-solid fa-bolt text-warning me-1"></i>
                                            {{ __('dashboard.live_mode') }}
                                        </label>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Public Key -->
                        <div class="mb-3">
                            <label for="chargily_public_key" class="form-label fw-bold text-dark small">
                                {{ __('dashboard.public_key') }} <span class="text-danger">*</span>
                            </label>
                            <input type="text" class="form-control rounded-3 font-monospace small"
                                id="chargily_public_key" name="public_key"
                                value="{{ old('public_key', $chargilySettings?->public_key) }}"
                                placeholder="test_pk_... {{ __('dashboard.or_word') }} live_pk_..." required>
                        </div>

                        <!-- Secret Key -->
                        <div class="mb-4">
                            <label for="chargily_secret_key" class="form-label fw-bold text-dark small">
                                {{ __('dashboard.secret_key') }} <span class="text-danger">*</span>
                            </label>
                            <div class="input-group">
                                <input type="password" class="form-control rounded-start-3 font-monospace small"
                                    id="chargily_secret_key" name="secret_key"
                                    value="{{ old('secret_key', $chargilySettings?->secret_key) }}"
                                    placeholder="test_sk_... {{ __('dashboard.or_word') }} live_sk_..." required>
                                <button class="btn btn-outline-secondary rounded-end-3" type="button"
                                    onclick="toggleSecretVisibility('chargily_secret_key', this)">
                                    <i class="fa-solid fa-eye"></i>
                                </button>
                            </div>
                        </div>

                        <div class="d-flex justify-content-stretch justify-content-sm-end">
                            <button type="submit"
                                class="btn btn-primary fw-bold px-4 py-2.5 rounded-3 d-inline-flex align-items-center justify-content-center gap-2 shadow-sm w-100 w-sm-auto">
                                <i class="fa-solid fa-floppy-disk"></i>
                                <span>{{ __('dashboard.save_chargily_settings') }}</span>
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        <!-- ==========================================
             1B. SLICK PAY GATEWAY (CIB / EDAHABIA)
        ========================================== -->
        @include('users.components.payments.slick_pay_settings_card', ['role' => 'seller'])

        <!-- ==========================================
             2. BANK TRANSFER / CCP / BARIDIMOB
        ========================================== -->
        <div class="col-12 col-xl-6">
            <div class="card border-0 shadow-sm rounded-4 h-100 bg-white overflow-hidden payment-card">
                <div
                    class="card-header bg-white border-bottom border-light p-3 p-md-4 d-flex flex-column flex-sm-row align-items-start align-items-sm-center justify-content-between gap-2.5">
                    <div class="d-flex align-items-center gap-3">
                        <div class="stat-icon-wrapper rounded-3 text-white shadow-sm"
                            style="background: linear-gradient(135deg, #059669 0%, #047857 100%);">
                            <i class="fa-solid fa-building-columns fs-5"></i>
                        </div>
                        <div>
                            <div class="d-flex align-items-center gap-2 mb-1 flex-wrap">
                                <h5 class="fw-bold text-dark mb-0">{{ __('dashboard.bank_transfer_title') }}</h5>
                                @if ($isBankActive)
                                    <span
                                        class="badge bg-success-subtle text-success rounded-pill px-2.5 py-1 small fw-bold">
                                        <i class="fa-solid fa-circle-check me-1"></i> {{ __('dashboard.enabled') }}
                                    </span>
                                @else
                                    <span
                                        class="badge bg-secondary-subtle text-secondary rounded-pill px-2.5 py-1 small fw-bold">
                                        <i class="fa-solid fa-circle-pause me-1"></i> {{ __('dashboard.disabled') }}
                                    </span>
                                @endif
                            </div>
                            <p class="text-muted small mb-0">{{ __('dashboard.bank_transfer_desc') }}</p>
                        </div>
                    </div>
                    <div class="align-self-start align-self-sm-center">
                        @if ($bankAuthorized)
                            <span
                                class="badge bg-success-subtle text-success rounded-pill px-2.5 py-1 small fw-semibold"
                                title="{{ __('dashboard.available_in_plan_title') }}">
                                <i class="fa-solid fa-award me-1"></i> {{ __('dashboard.available_in_plan') }}
                            </span>
                        @else
                            <a href="{{ route('seller.subscription') }}"
                                class="badge bg-warning-subtle text-warning border border-warning-subtle rounded-pill px-2.5 py-1 text-decoration-none small fw-semibold"
                                title="{{ __('dashboard.click_to_upgrade') }}">
                                <i class="fa-solid fa-crown me-1"></i> {{ __('dashboard.requires_pro_plan') }}
                            </a>
                        @endif
                    </div>
                </div>

                <div class="card-body p-3 p-md-4">
                    <!-- Instruction Alert -->
                    <div class="alert alert-light border shadow-2xs rounded-3 p-3 mb-4 bg-light">
                        <div class="d-flex align-items-start gap-2.5">
                            <i class="fa-solid fa-circle-info text-success mt-1 fs-5"></i>
                            <div class="flex-grow-1">
                                <div class="fw-bold text-dark small mb-1">
                                    {{ __('dashboard.how_bank_transfer_works') }}</div>
                                <p class="text-muted small mb-0" style="font-size: 0.8rem;">
                                    {{ __('dashboard.bank_transfer_info_desc') }}
                                </p>
                            </div>
                        </div>
                    </div>

                    <!-- Bank Settings Form -->
                    <form action="{{ route('seller.payment_methods.bank.update') }}" method="POST">
                        @csrf

                        <!-- Toggle Switch -->
                        <div
                            class="d-flex align-items-center justify-content-between p-3 rounded-3 border bg-light mb-4 gap-2">
                            <div>
                                <label class="fw-bold text-dark mb-0 cursor-pointer" for="bank_status_toggle">
                                    {{ __('dashboard.enable_bank_transfer_in_store') }}
                                </label>
                                <div class="text-muted small" style="font-size: 0.8rem;">
                                    {{ __('dashboard.enable_bank_transfer_in_store_desc') }}</div>
                            </div>
                            <div class="form-check form-switch fs-5 m-0 p-0 d-flex align-items-center flex-shrink-0">
                                <input class="form-check-input ms-0 me-2" type="checkbox" role="switch"
                                    id="bank_status_toggle" name="bank_status" value="active"
                                    {{ $isBankActive ? 'checked' : '' }}>
                            </div>
                        </div>

                        <!-- Bank Name -->
                        <div class="mb-3">
                            <label for="bank_name" class="form-label fw-bold text-dark small">
                                {{ __('dashboard.bank_name_label') }} <span class="text-danger">*</span>
                            </label>
                            <input type="text" class="form-control rounded-3 small" id="bank_name"
                                name="bank_name"
                                value="{{ old('bank_name', $bankSettings?->bank_name ?? __('dashboard.default_bank_name_value')) }}"
                                placeholder="{{ __('dashboard.bank_name_placeholder') }}" required>
                        </div>

                        <!-- Account Holder Name -->
                        <div class="mb-3">
                            <label for="account_holder_name" class="form-label fw-bold text-dark small">
                                {{ __('dashboard.account_holder_name_label') }} <span class="text-danger">*</span>
                            </label>
                            <input type="text" class="form-control rounded-3 small" id="account_holder_name"
                                name="name" value="{{ old('name', $bankSettings?->name) }}"
                                placeholder="{{ __('dashboard.account_holder_name_placeholder') }}" required>
                        </div>

                        <!-- Account Number / CCP / RIP -->
                        <div class="mb-4">
                            <label for="account_number" class="form-label fw-bold text-dark small">
                                {{ __('dashboard.account_number_label') }} <span class="text-danger">*</span>
                            </label>
                            <input type="text" class="form-control rounded-3 font-monospace small"
                                id="account_number" name="account_number"
                                value="{{ old('account_number', $bankSettings?->account_number) }}"
                                placeholder="{{ __('dashboard.account_number_placeholder') }}" required>
                        </div>

                        <div class="d-flex justify-content-stretch justify-content-sm-end">
                            <button type="submit"
                                class="btn btn-success fw-bold px-4 py-2.5 rounded-3 d-inline-flex align-items-center justify-content-center gap-2 shadow-sm text-white w-100 w-sm-auto">
                                <i class="fa-solid fa-floppy-disk"></i>
                                <span>{{ __('dashboard.save_bank_settings') }}</span>
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        <!-- ==========================================
             3. CASH ON DELIVERY (COD)
        ========================================== -->
        <div class="col-12">
            <div class="card border-0 shadow-sm rounded-4 bg-white overflow-hidden payment-card">
                <div class="card-body p-3 p-md-4">
                    <div class="row align-items-center g-3">
                        <div class="col-lg-8 mb-2 mb-lg-0">
                            <div class="d-flex align-items-center gap-3">
                                <div class="stat-icon-wrapper rounded-3 text-white shadow-sm"
                                    style="background: linear-gradient(135deg, #d97706 0%, #b45309 100%);">
                                    <i class="fa-solid fa-money-bill-wave fs-5"></i>
                                </div>
                                <div>
                                    <div class="d-flex align-items-center gap-2 mb-1 flex-wrap">
                                        <h5 class="fw-bold text-dark mb-0">
                                            {{ __('dashboard.cash_on_delivery_title') }}</h5>
                                        @if ($isCashActive)
                                            <span
                                                class="badge bg-success-subtle text-success rounded-pill px-2.5 py-1 small fw-bold">
                                                <i class="fa-solid fa-circle-check me-1"></i>
                                                {{ __('dashboard.enabled') }}
                                            </span>
                                        @else
                                            <span
                                                class="badge bg-secondary-subtle text-secondary rounded-pill px-2.5 py-1 small fw-bold">
                                                <i class="fa-solid fa-circle-pause me-1"></i>
                                                {{ __('dashboard.disabled') }}
                                            </span>
                                        @endif
                                        <span
                                            class="badge bg-light text-secondary rounded-pill small">{{ __('dashboard.free_all_plans') }}</span>
                                    </div>
                                    <p class="text-muted small mb-0">
                                        {{ __('dashboard.cod_desc') }}
                                    </p>
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-4 text-lg-end">
                            <form action="{{ route('seller.payment_methods.toggle') }}" method="POST"
                                class="d-inline-flex align-items-center justify-content-start justify-content-lg-end gap-3 w-100">
                                @csrf
                                <input type="hidden" name="method" value="Cash">
                                <input type="hidden" name="status"
                                    value="{{ $isCashActive ? 'inactive' : 'active' }}">

                                @if ($isCashActive)
                                    <button type="submit"
                                        class="btn btn-outline-danger fw-bold px-3.5 py-2 rounded-3 d-inline-flex align-items-center justify-content-center gap-2 w-100 w-sm-auto"
                                        onclick="return confirm('{{ __('dashboard.confirm_disable_cod') }}')">
                                        <i class="fa-solid fa-power-off"></i>
                                        <span>{{ __('dashboard.disable_cod') }}</span>
                                    </button>
                                @else
                                    <button type="submit"
                                        class="btn btn-outline-success fw-bold px-3.5 py-2 rounded-3 d-inline-flex align-items-center justify-content-center gap-2 w-100 w-sm-auto">
                                        <i class="fa-solid fa-circle-check"></i>
                                        <span>{{ __('dashboard.enable_cod') }}</span>
                                    </button>
                                @endif
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>

    </div>

</div>

<!-- Custom Page Styling -->
<style>
    .payment-methods-hero-banner {
        background: linear-gradient(135deg, #42042d 0%, #680847 48%, #8e0b62 100%);
        border-radius: 1.25rem;
        color: #ffffff;
        position: relative;
        overflow: hidden;
        box-shadow: 0 10px 30px rgba(91, 7, 62, 0.22);
        padding: 2.25rem 2rem;
        margin-bottom: 1.75rem;
    }

    .payment-methods-hero-banner::before {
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

    .payment-methods-hero-banner::after {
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

    .text-plum {
        color: #a40c72 !important;
    }

    @media (max-width: 991.98px) {
        .payment-methods-hero-banner {
            padding: 1.75rem 1.5rem;
        }
    }

    @media (max-width: 767.98px) {
        .payment-methods-hero-banner {
            padding: 1.35rem 1.15rem;
            border-radius: 1rem;
            margin-bottom: 1.5rem;
        }
    }

    .payment-card {
        transition: transform 0.25s ease, box-shadow 0.25s ease;
    }

    .payment-card:hover {
        transform: translateY(-3px);
        box-shadow: 0 14px 28px rgba(0, 0, 0, 0.08) !important;
    }

    .stat-icon-wrapper {
        width: 48px;
        height: 48px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        flex-shrink: 0;
    }

    .cursor-pointer {
        cursor: pointer;
    }
</style>

<!-- Copy and UI Scripts -->
<script>
    function copyWebhookUrl() {
        const input = document.getElementById('chargilyWebhookUrl');
        if (!input) return;

        input.select();
        input.setSelectionRange(0, 99999);
        navigator.clipboard.writeText(input.value).then(function() {
            if (typeof Swal !== 'undefined') {
                Swal.fire({
                    icon: 'success',
                    title: '{{ __('dashboard.copied_exclamation') }}',
                    text: '{{ __('dashboard.webhook_copied_success') }}',
                    timer: 2000,
                    showConfirmButton: false,
                    toast: true,
                    position: 'top-end'
                });
            } else {
                alert('{{ __('dashboard.link_copied_success') }}');
            }
        });
    }

    function toggleSecretVisibility(inputId, btn) {
        const input = document.getElementById(inputId);
        const icon = btn.querySelector('i');
        if (input.type === 'password') {
            input.type = 'text';
            icon.classList.remove('fa-eye');
            icon.classList.add('fa-eye-slash');
        } else {
            input.type = 'password';
            icon.classList.remove('fa-eye-slash');
            icon.classList.add('fa-eye');
        }
    }
</script>
