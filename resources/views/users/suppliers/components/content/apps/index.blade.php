<div class="container-fluid py-3 px-3 px-md-4">
    <!-- Hero Welcome Banner -->
    <div class="apps-hero-banner">
        <div class="row align-items-center position-relative" style="z-index: 2;">
            <div class="col-lg-8 mb-3 mb-lg-0">
                <div class="d-inline-flex flex-wrap align-items-center gap-2 px-3 py-1 rounded-pill bg-white text-dark small fw-semibold mb-3 shadow-sm">
                    <i class="fa-solid fa-cubes text-navy"></i>
                    <span>{{ __('dashboard.apps_and_integrations') }}</span>
                    <span class="opacity-50">|</span>
                    <span class="text-muted fw-normal">{{ now()->locale('ar')->translatedFormat('l, j F Y') }}</span>
                </div>
                <h1 class="fw-bold mb-2 text-white text-start fs-3 fs-md-2">
                    {{ __('dashboard.smart_apps_wholesale_heading') }}
                </h1>
                <p class="text-white-50 mb-0 fs-6" style="max-width: 580px; line-height: 1.6;">
                    {{ __('dashboard.connect_wholesale_with_apps_desc') }}
                </p>
            </div>
            <div class="col-lg-4 text-lg-end">
                <div class="d-flex flex-wrap gap-2 justify-content-lg-end">
                    <span class="stat-pill text-white fw-semibold">
                        <i class="fa-solid fa-puzzle-piece text-warning"></i>
                        <span>{{ __('dashboard.integrated_apps_count') }}</span>
                    </span>
                </div>
            </div>
        </div>
    </div>

    <!-- Statistical Indicator Cards Grid -->
    <div class="row g-3 mb-4">
        <!-- 1. Total Apps -->
        <div class="col-6 col-md-4">
            <div class="card border-0 shadow-sm rounded-4 h-100 bg-white hover-lift transition-all">
                <div class="card-body p-3.5">
                    <div class="d-flex align-items-center justify-content-between mb-3">
                        <span class="avatar avatar-md rounded-3 bg-navy-subtle text-navy fw-bold">
                            <i class="fa-solid fa-cubes-stacked fs-5"></i>
                        </span>
                        <span class="badge bg-light text-secondary rounded-pill small">{{ __('dashboard.all') }}</span>
                    </div>
                    <h3 class="fw-bold mb-1 text-dark fs-4">6</h3>
                    <p class="text-muted small mb-0 fw-semibold">{{ __('dashboard.total_available_apps') }}</p>
                </div>
            </div>
        </div>

        <!-- 2. Tracking & Analytics -->
        <div class="col-6 col-md-4">
            <div class="card border-0 shadow-sm rounded-4 h-100 bg-white hover-lift transition-all">
                <div class="card-body p-3.5">
                    <div class="d-flex align-items-center justify-content-between mb-3">
                        <span class="avatar avatar-md rounded-3 bg-info-subtle text-info fw-bold">
                            <i class="fa-solid fa-chart-line fs-5"></i>
                        </span>
                        <span class="badge bg-info-subtle text-info rounded-pill small">{{ __('dashboard.analysis_and_pixel') }}</span>
                    </div>
                    <h3 class="fw-bold mb-1 text-dark fs-4">4</h3>
                    <p class="text-muted small mb-0 fw-semibold">{{ __('dashboard.digital_tracking_analytics_tools') }}</p>
                </div>
            </div>
        </div>

        <!-- 3. Automation & Notifications -->
        <div class="col-12 col-md-4">
            <div class="card border-0 shadow-sm rounded-4 h-100 bg-white hover-lift transition-all">
                <div class="card-body p-3.5">
                    <div class="d-flex align-items-center justify-content-between mb-3">
                        <span class="avatar avatar-md rounded-3 bg-success-subtle text-success fw-bold">
                            <i class="fa-solid fa-bolt fs-5"></i>
                        </span>
                        <span class="badge bg-success-subtle text-success rounded-pill small">{{ __('dashboard.automation_and_alerts') }}</span>
                    </div>
                    <h3 class="fw-bold mb-1 text-dark fs-4">2</h3>
                    <p class="text-muted small mb-0 fw-semibold">{{ __('dashboard.sync_and_direct_alerts_tools') }}</p>
                </div>
            </div>
        </div>
    </div>

    <!-- Apps Container Section -->
    <div class="card border-0 shadow-sm rounded-4 overflow-hidden mb-4 bg-white">
        <div class="card-header bg-white border-0 py-3.5 px-3 px-md-4 d-flex align-items-center gap-2 border-bottom border-light">
            <span class="avatar avatar-md rounded-3 bg-navy-subtle text-navy fw-bold me-1" style="width: 38px; height: 38px; display: inline-flex; align-items: center; justify-content: center;">
                <i class="fa-solid fa-grip fs-6"></i>
            </span>
            <h5 class="fw-bold mb-0 text-dark fs-6">{{ __('dashboard.available_wholesale_apps_list') }}</h5>
        </div>
        <div class="card-body p-3.5 p-md-4">
            @php
                $plan_id = get_supplier_data(auth()->user()->tenant_id)->plan_subscription->plan_id;
            @endphp
            
            <div class="row g-4">
                <!-- 1. Google Analytics -->
                <div class="col-12 col-sm-6 col-lg-4 d-flex align-items-stretch">
                    <div class="card border border-light-subtle shadow-sm rounded-4 h-100 w-100 overflow-hidden bg-white hover-lift transition-all d-flex flex-column">
                        <div class="app-card-img-wrapper p-4 bg-light text-center border-bottom d-flex align-items-center justify-content-center position-relative" style="height: 170px;">
                            @if($plan_id != 1)
                                <span class="badge bg-success-subtle text-success border border-success position-absolute top-0 end-0 m-3 px-2.5 py-1 rounded-pill small fw-bold">
                                    <i class="fa-solid fa-unlock me-1"></i>{{ __('dashboard.available') }}
                                </span>
                            @else
                                <span class="badge bg-warning-subtle text-warning border border-warning position-absolute top-0 end-0 m-3 px-2.5 py-1 rounded-pill small fw-bold">
                                    <i class="fa-solid fa-lock me-1"></i>{{ __('dashboard.upgrade_plan') }}
                                </span>
                            @endif
                            <img src="{{ asset('asset/v1/users/dashboard/img/apps/google_analytics.png') }}" class="img-fluid object-fit-contain" alt="Google Analytics" style="max-height: 100px;">
                        </div>
                        <div class="card-body p-4 d-flex flex-column flex-grow-1 justify-content-between">
                            <div>
                                <div class="d-flex align-items-center gap-2 mb-2">
                                    <h5 class="card-title fw-bold text-dark mb-0 fs-5">Google Analytics</h5>
                                </div>
                                <p class="card-text text-muted small leading-relaxed mb-4">
                                    {{ __('dashboard.google_analytics_desc') }}
                                </p>
                            </div>
                            <div>
                                @if($plan_id != 1)
                                    <a href="{{ route('supplier.app.google-analytics') }}" class="btn btn-supplier-primary w-100 rounded-3 shadow-sm py-2.5 fw-bold d-inline-flex align-items-center justify-content-center gap-2">
                                        <i class="fa-solid fa-sliders"></i>
                                        <span>{{ __('dashboard.manage_settings') }}</span>
                                    </a>
                                @else
                                    <span class="btn btn-secondary w-100 rounded-3 py-2.5 disabled opacity-75 fw-semibold d-inline-flex align-items-center justify-content-center gap-2">
                                        <i class="fa-solid fa-lock"></i>
                                        <span>{{ __('dashboard.requires_plan_upgrade') }}</span>
                                    </span>
                                @endif
                            </div>
                        </div>
                    </div>
                </div>

                <!-- 2. Facebook Pixel -->
                <div class="col-12 col-sm-6 col-lg-4 d-flex align-items-stretch">
                    <div class="card border border-light-subtle shadow-sm rounded-4 h-100 w-100 overflow-hidden bg-white hover-lift transition-all d-flex flex-column">
                        <div class="app-card-img-wrapper p-4 bg-light text-center border-bottom d-flex align-items-center justify-content-center position-relative" style="height: 170px;">
                            <span class="badge bg-success-subtle text-success border border-success position-absolute top-0 end-0 m-3 px-2.5 py-1 rounded-pill small fw-bold">
                                <i class="fa-solid fa-unlock me-1"></i>{{ __('dashboard.available') }}
                            </span>
                            <img src="{{ asset('asset/v1/users/dashboard/img/apps/facebook_pixel.jpg') }}" class="img-fluid rounded-3 object-fit-cover" alt="Facebook Pixel" style="max-height: 110px; max-width: 100%;">
                        </div>
                        <div class="card-body p-4 d-flex flex-column flex-grow-1 justify-content-between">
                            <div>
                                <div class="d-flex align-items-center gap-2 mb-2">
                                    <h5 class="card-title fw-bold text-dark mb-0 fs-5">Facebook Pixel</h5>
                                </div>
                                <p class="card-text text-muted small leading-relaxed mb-4">
                                    {{ __('dashboard.facebook_pixel_desc') }}
                                </p>
                            </div>
                            <div>
                                <a href="{{ route('supplier.app.facebook-pixel') }}" class="btn btn-supplier-primary w-100 rounded-3 shadow-sm py-2.5 fw-bold d-inline-flex align-items-center justify-content-center gap-2">
                                    <i class="fa-solid fa-sliders"></i>
                                    <span>{{ __('dashboard.manage_settings') }}</span>
                                </a>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- 3. TikTok Pixel -->
                <div class="col-12 col-sm-6 col-lg-4 d-flex align-items-stretch">
                    <div class="card border border-light-subtle shadow-sm rounded-4 h-100 w-100 overflow-hidden bg-white hover-lift transition-all d-flex flex-column">
                        <div class="app-card-img-wrapper p-4 bg-light text-center border-bottom d-flex align-items-center justify-content-center position-relative" style="height: 170px;">
                            @if($plan_id != 1)
                                <span class="badge bg-success-subtle text-success border border-success position-absolute top-0 end-0 m-3 px-2.5 py-1 rounded-pill small fw-bold">
                                    <i class="fa-solid fa-unlock me-1"></i>{{ __('dashboard.available') }}
                                </span>
                            @else
                                <span class="badge bg-warning-subtle text-warning border border-warning position-absolute top-0 end-0 m-3 px-2.5 py-1 rounded-pill small fw-bold">
                                    <i class="fa-solid fa-lock me-1"></i>{{ __('dashboard.upgrade_plan') }}
                                </span>
                            @endif
                            <img src="{{ asset('asset/v1/users/dashboard/img/apps/tiktok_pixel.png') }}" class="img-fluid object-fit-contain" alt="TikTok Pixel" style="max-height: 100px;">
                        </div>
                        <div class="card-body p-4 d-flex flex-column flex-grow-1 justify-content-between">
                            <div>
                                <div class="d-flex align-items-center gap-2 mb-2">
                                    <h5 class="card-title fw-bold text-dark mb-0 fs-5">TikTok Pixel</h5>
                                </div>
                                <p class="card-text text-muted small leading-relaxed mb-4">
                                    {{ __('dashboard.tiktok_pixel_desc') }}
                                </p>
                            </div>
                            <div>
                                @if($plan_id != 1)
                                    <a href="{{ route('supplier.app.tiktok-pixel') }}" class="btn btn-supplier-primary w-100 rounded-3 shadow-sm py-2.5 fw-bold d-inline-flex align-items-center justify-content-center gap-2">
                                        <i class="fa-solid fa-sliders"></i>
                                        <span>{{ __('dashboard.manage_settings') }}</span>
                                    </a>
                                @else
                                    <span class="btn btn-secondary w-100 rounded-3 py-2.5 disabled opacity-75 fw-semibold d-inline-flex align-items-center justify-content-center gap-2">
                                        <i class="fa-solid fa-lock"></i>
                                        <span>{{ __('dashboard.requires_plan_upgrade') }}</span>
                                    </span>
                                @endif
                            </div>
                        </div>
                    </div>
                </div>

                <!-- 4. Google Sheets -->
                <div class="col-12 col-sm-6 col-lg-4 d-flex align-items-stretch">
                    <div class="card border border-light-subtle shadow-sm rounded-4 h-100 w-100 overflow-hidden bg-white hover-lift transition-all d-flex flex-column">
                        <div class="app-card-img-wrapper p-4 bg-light text-center border-bottom d-flex align-items-center justify-content-center position-relative" style="height: 170px;">
                            @if($plan_id != 1)
                                <span class="badge bg-success-subtle text-success border border-success position-absolute top-0 end-0 m-3 px-2.5 py-1 rounded-pill small fw-bold">
                                    <i class="fa-solid fa-unlock me-1"></i>{{ __('dashboard.available') }}
                                </span>
                            @else
                                <span class="badge bg-warning-subtle text-warning border border-warning position-absolute top-0 end-0 m-3 px-2.5 py-1 rounded-pill small fw-bold">
                                    <i class="fa-solid fa-lock me-1"></i>{{ __('dashboard.upgrade_plan') }}
                                </span>
                            @endif
                            <img src="{{ asset('asset/v1/users/dashboard/img/apps/google_sheet.jpg') }}" class="img-fluid rounded-3 object-fit-cover" alt="Google Sheets" style="max-height: 110px; max-width: 100%;">
                        </div>
                        <div class="card-body p-4 d-flex flex-column flex-grow-1 justify-content-between">
                            <div>
                                <div class="d-flex align-items-center gap-2 mb-2">
                                    <h5 class="card-title fw-bold text-dark mb-0 fs-5">Google Sheets</h5>
                                </div>
                                <p class="card-text text-muted small leading-relaxed mb-4">
                                    {{ __('dashboard.google_sheets_desc') }}
                                </p>
                            </div>
                            <div>
                                @if($plan_id != 1)
                                    <a href="{{ route('supplier.app.google-sheet') }}" class="btn btn-supplier-primary w-100 rounded-3 shadow-sm py-2.5 fw-bold d-inline-flex align-items-center justify-content-center gap-2">
                                        <i class="fa-solid fa-sliders"></i>
                                        <span>{{ __('dashboard.manage_settings') }}</span>
                                    </a>
                                @else
                                    <span class="btn btn-secondary w-100 rounded-3 py-2.5 disabled opacity-75 fw-semibold d-inline-flex align-items-center justify-content-center gap-2">
                                        <i class="fa-solid fa-lock"></i>
                                        <span>{{ __('dashboard.requires_plan_upgrade') }}</span>
                                    </span>
                                @endif
                            </div>
                        </div>
                    </div>
                </div>

                <!-- 5. Telegram Notifications -->
                <div class="col-12 col-sm-6 col-lg-4 d-flex align-items-stretch">
                    <div class="card border border-light-subtle shadow-sm rounded-4 h-100 w-100 overflow-hidden bg-white hover-lift transition-all d-flex flex-column">
                        <div class="app-card-img-wrapper p-4 bg-light text-center border-bottom d-flex align-items-center justify-content-center position-relative" style="height: 170px;">
                            <span class="badge bg-success-subtle text-success border border-success position-absolute top-0 end-0 m-3 px-2.5 py-1 rounded-pill small fw-bold">
                                <i class="fa-solid fa-unlock me-1"></i>{{ __('dashboard.available') }}
                            </span>
                            <img src="{{ asset('asset/v1/users/dashboard/img/apps/telegram.png') }}" class="img-fluid object-fit-contain" alt="Telegram Notifications" style="max-height: 100px;">
                        </div>
                        <div class="card-body p-4 d-flex flex-column flex-grow-1 justify-content-between">
                            <div>
                                <div class="d-flex align-items-center gap-2 mb-2">
                                    <h5 class="card-title fw-bold text-dark mb-0 fs-5">Telegram Notifications</h5>
                                </div>
                                <p class="card-text text-muted small leading-relaxed mb-4">
                                    {{ __('dashboard.telegram_notifications_desc') }}
                                </p>
                            </div>
                            <div>
                                <a href="{{ route('supplier.app.telegram-notifications') }}" class="btn btn-supplier-primary w-100 rounded-3 shadow-sm py-2.5 fw-bold d-inline-flex align-items-center justify-content-center gap-2">
                                    <i class="fa-solid fa-sliders"></i>
                                    <span>{{ __('dashboard.manage_settings') }}</span>
                                </a>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- 6. Microsoft Clarity -->
                <div class="col-12 col-sm-6 col-lg-4 d-flex align-items-stretch">
                    <div class="card border border-light-subtle shadow-sm rounded-4 h-100 w-100 overflow-hidden bg-white hover-lift transition-all d-flex flex-column">
                        <div class="app-card-img-wrapper p-4 bg-light text-center border-bottom d-flex align-items-center justify-content-center position-relative" style="height: 170px;">
                            @if($plan_id != 1)
                                <span class="badge bg-success-subtle text-success border border-success position-absolute top-0 end-0 m-3 px-2.5 py-1 rounded-pill small fw-bold">
                                    <i class="fa-solid fa-unlock me-1"></i>{{ __('dashboard.available') }}
                                </span>
                            @else
                                <span class="badge bg-warning-subtle text-warning border border-warning position-absolute top-0 end-0 m-3 px-2.5 py-1 rounded-pill small fw-bold">
                                    <i class="fa-solid fa-lock me-1"></i>{{ __('dashboard.upgrade_plan') }}
                                </span>
                            @endif
                            <img src="{{ asset('asset/v1/users/dashboard/img/apps/clarity.png') }}" class="img-fluid object-fit-contain" alt="Microsoft Clarity" style="max-height: 100px;">
                        </div>
                        <div class="card-body p-4 d-flex flex-column flex-grow-1 justify-content-between">
                            <div>
                                <div class="d-flex align-items-center gap-2 mb-2">
                                    <h5 class="card-title fw-bold text-dark mb-0 fs-5">Microsoft Clarity</h5>
                                </div>
                                <p class="card-text text-muted small leading-relaxed mb-4">
                                    {{ __('dashboard.clarity_desc') }}
                                </p>
                            </div>
                            <div>
                                @if($plan_id != 1)
                                    <a href="{{ route('supplier.app.clarity') }}" class="btn btn-supplier-primary w-100 rounded-3 shadow-sm py-2.5 fw-bold d-inline-flex align-items-center justify-content-center gap-2">
                                        <i class="fa-solid fa-sliders"></i>
                                        <span>{{ __('dashboard.manage_settings') }}</span>
                                    </a>
                                @else
                                    <span class="btn btn-secondary w-100 rounded-3 py-2.5 disabled opacity-75 fw-semibold d-inline-flex align-items-center justify-content-center gap-2">
                                        <i class="fa-solid fa-lock"></i>
                                        <span>{{ __('dashboard.requires_plan_upgrade') }}</span>
                                    </span>
                                @endif
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
    .apps-hero-banner {
        background: linear-gradient(135deg, #0f172a 0%, #1e293b 50%, #2563eb 100%);
        border-radius: 1.25rem;
        color: #ffffff;
        position: relative;
        overflow: hidden;
        box-shadow: 0 10px 30px rgba(15, 23, 42, 0.22);
        padding: 2.25rem 2rem;
        margin-bottom: 1.75rem;
    }

    .apps-hero-banner::before {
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

    .apps-hero-banner::after {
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

    .apps-hero-banner .stat-pill {
        background: rgba(255, 255, 255, 0.12);
        backdrop-filter: blur(6px);
        -webkit-backdrop-filter: blur(6px);
        border: 1px solid rgba(255, 255, 255, 0.22);
        border-radius: 50rem;
        padding: 0.6rem 1.25rem;
        font-size: 0.95rem;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 0.55rem;
    }

    @media (max-width: 991.98px) {
        .apps-hero-banner {
            padding: 1.75rem 1.5rem;
        }
    }

    @media (max-width: 767.98px) {
        .apps-hero-banner {
            padding: 1.35rem 1.15rem;
            border-radius: 1rem;
            margin-bottom: 1.5rem;
        }

        .apps-hero-banner .stat-pill {
            width: 100%;
            font-size: 0.88rem;
            padding: 0.5rem 1rem;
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
</style>