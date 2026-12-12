<style>
/* ================= SUPPLIER ORDER FORM MODERN STYLES ================= */
.text-navy {
    color: #2563eb !important;
}

.bg-supplier-gradient {
    background: linear-gradient(135deg, #0f172a 0%, #1e293b 50%, #2563eb 100%) !important;
}

.btn-supplier-primary {
    background: linear-gradient(135deg, #0f172a 0%, #2563eb 100%);
    color: #ffffff;
    border: none;
    transition: all 0.25s ease;
}

.btn-supplier-primary:hover {
    background: linear-gradient(135deg, #090e1a 0%, #1d4ed8 100%);
    color: #ffffff;
    transform: translateY(-1px);
    box-shadow: 0 4px 12px rgba(37, 99, 235, 0.25);
}

.pulsing-dot {
    width: 9px;
    height: 9px;
    background-color: #10b981;
    border-radius: 50%;
    display: inline-block;
    box-shadow: 0 0 0 0 rgba(16, 185, 129, 0.7);
    animation: pulse-dot 1.8s infinite;
}

@keyframes pulse-dot {
    0% {
        transform: scale(0.95);
        box-shadow: 0 0 0 0 rgba(16, 185, 129, 0.7);
    }
    70% {
        transform: scale(1);
        box-shadow: 0 0 0 7px rgba(16, 185, 129, 0);
    }
    100% {
        transform: scale(0.95);
        box-shadow: 0 0 0 0 rgba(16, 185, 129, 0);
    }
}

/* ================= STICKY PREVIEW ADJUSTMENTS ================= */
@media (min-width: 992px) {
    .sticky-preview {
        position: sticky;
        top: 20px;
        z-index: 10;
    }
}

.order-form-hero-banner {
    background: linear-gradient(135deg, #0f172a 0%, #1e293b 50%, #2563eb 100%);
    border-radius: 1.25rem;
    color: #ffffff;
    position: relative;
    overflow: hidden;
    box-shadow: 0 10px 30px rgba(15, 23, 42, 0.22);
    padding: 2.25rem 2rem;
    margin-bottom: 1.75rem;
}

.order-form-hero-banner::before {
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

.order-form-hero-banner::after {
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
    .order-form-hero-banner {
        padding: 1.75rem 1.5rem;
    }
}

@media (max-width: 767.98px) {
    .order-form-hero-banner {
        padding: 1.35rem 1.15rem;
        border-radius: 1rem;
        margin-bottom: 1.5rem;
    }
}
</style>

<div class="container-fluid px-3 px-md-4 py-3">

    <!-- Dynamic Hero Welcome Banner -->
    <div class="order-form-hero-banner">
        <div class="row align-items-center position-relative" style="z-index: 2;">
            <div class="col-lg-7 mb-3 mb-lg-0">
                <div class="d-inline-flex flex-wrap align-items-center gap-2 px-3 py-1 rounded-pill bg-white text-dark small fw-semibold mb-3 shadow-sm">
                    <i class="fa-solid fa-boxes-stacked text-navy"></i>
                    <span>{{ __('dashboard.customize_order_form_wholesale') }}</span>
                    <span class="opacity-50">|</span>
                    <span class="text-muted fw-normal">{{ now()->locale(app()->getLocale())->translatedFormat('l, j F Y') }}</span>
                </div>
                <h1 class="fw-bold mb-2 text-white text-start fs-3 fs-md-2">
                    {{ __('dashboard.order_form_wholesale_page_title') }}
                </h1>
                <p class="text-white-50 mb-0 fs-6 text-start" style="max-width: 580px; line-height: 1.6;">
                    {{ __('dashboard.order_form_wholesale_page_desc') }}
                </p>
            </div>
            <div class="col-lg-5 text-lg-end">
                <div class="d-flex flex-wrap gap-2 justify-content-lg-end">
                    <button id="saveOrderForm" type="submit"
                        class="btn btn-warning text-dark fw-bold px-4 py-2 rounded-pill border-0 shadow-sm d-inline-flex align-items-center justify-content-center gap-2 flex-fill flex-lg-grow-0">
                        <i class="fas fa-save"></i>
                        <span>{{ __('dashboard.save_changes_btn') }}</span>
                    </button>
                    <a href="{{ route('supplier.dashboard') }}"
                        class="btn btn-light text-dark fw-bold px-4 py-2 rounded-pill border-0 shadow-sm d-inline-flex align-items-center justify-content-center gap-2 flex-fill flex-lg-grow-0">
                        <i class="fas fa-arrow-right text-navy"></i>
                        <span>{{ __('dashboard.dashboard') }}</span>
                    </a>
                </div>
            </div>
        </div>
    </div>

    <!-- Alert Notifications -->
    @if (session()->has('message'))
        <div class="alert alert-info border-0 shadow-sm rounded-3 p-3 mb-4 d-flex align-items-center justify-content-between">
            <div class="d-flex align-items-center gap-2">
                <i class="fa-solid fa-circle-info fs-5"></i>
                <span class="fw-semibold">{{ session()->get('message') }}</span>
            </div>
            <button type="button" class="btn-close shadow-none" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    <!-- Main Content Area: Split 2-Columns (Controls & Live Preview) -->
    <div class="row g-4">
        <!-- قسم التحكم في الحقول والإعدادات -->
        <div class="col-12 col-lg-6">
            <div class="d-flex align-items-center gap-2 mb-3 px-1">
                <i class="fa-solid fa-sliders text-navy fs-5"></i>
                <h5 class="fw-bold mb-0 text-dark">{{ __('dashboard.order_form_wholesale_settings_fields_section') }}</h5>
            </div>
            @include('users.suppliers.components.content.pages.sections.order_form.partials.order_form_control')
        </div>
        
        <!-- قسم العرض الحي والمباشر -->
        <div class="col-12 col-lg-6">
            <div class="sticky-preview">
                <div class="d-flex align-items-center justify-content-between mb-3 px-1">
                    <div class="d-flex align-items-center gap-2">
                        <i class="fa-solid fa-mobile-screen text-navy fs-5"></i>
                        <h5 class="fw-bold mb-0 text-dark">{{ __('dashboard.order_form_live_preview_section') }}</h5>
                    </div>
                    <div class="badge bg-success-subtle text-success border border-success-subtle rounded-pill px-2.5 py-1 small fw-semibold d-inline-flex align-items-center gap-1.5">
                        <span class="pulsing-dot"></span>
                        <span>{{ __('dashboard.direct_link') }}</span>
                    </div>
                </div>

                <div id="livePreviewContainer">
                    <div class="card border-0 shadow-sm rounded-4 bg-white overflow-hidden">
                        <div class="card-header bg-light bg-opacity-50 py-3 px-4 border-bottom border-light-subtle d-flex align-items-center justify-content-between">
                            <span class="text-muted small fw-semibold">
                                <i class="fa-solid fa-eye me-1"></i> {{ __('dashboard.order_form_wholesale_client_view_hint') }}
                            </span>
                            <span class="badge bg-light text-secondary border small">Preview</span>
                        </div>
                        <div class="card-body p-4">
                            @include('users.suppliers.components.content.pages.sections.order_form.partials.order_form')
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>