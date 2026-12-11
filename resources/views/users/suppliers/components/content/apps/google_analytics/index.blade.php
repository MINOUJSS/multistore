<div class="container-fluid py-3 px-3 px-md-4">
    @php
        $plan_id = get_supplier_data(auth()->user()->tenant_id)->plan_subscription->plan_id;
        $google_analytics = get_user_data(auth()->user()->tenant_id)->google_analytics;
        $apps_count = $google_analytics->count();
    @endphp

    <!-- Hero Welcome Banner -->
    <div class="ga-hero-banner">
        <div class="row align-items-center position-relative" style="z-index: 2;">
            <div class="col-lg-8 mb-3 mb-lg-0">
                <div class="d-inline-flex flex-wrap align-items-center gap-2 px-3 py-1 rounded-pill bg-white text-dark small fw-semibold mb-3 shadow-sm">
                    <i class="fab fa-google text-navy"></i>
                    <span>{{ __('dashboard.badge_google_analytics_supplier') }}</span>
                    <span class="opacity-50">|</span>
                    <span class="text-muted fw-normal">{{ now()->locale('ar')->translatedFormat('l, j F Y') }}</span>
                </div>
                <h1 class="fw-bold mb-2 text-white text-start fs-3 fs-md-2">
                    {{ __('dashboard.google_analytics_wholesale_header') }}
                </h1>
                <p class="text-white-50 mb-0 fs-6" style="max-width: 580px; line-height: 1.6;">
                    {{ __('dashboard.google_analytics_wholesale_desc') }}
                </p>
            </div>
            <div class="col-lg-4 text-lg-end">
                <div class="d-flex flex-wrap gap-2 justify-content-lg-end">
                    <a href="{{ route('supplier.apps') }}"
                        class="btn btn-light text-dark fw-bold px-4 py-2 rounded-pill border-0 shadow-sm d-inline-flex align-items-center justify-content-center gap-2 flex-fill flex-lg-grow-0">
                        <i class="fas fa-arrow-right text-navy"></i>
                        <span>{{ __('dashboard.back_to_apps') }}</span>
                    </a>
                    <button
                        class="btn btn-warning text-dark fw-bold px-4 py-2 rounded-pill border-0 shadow-sm d-inline-flex align-items-center justify-content-center gap-2 flex-fill flex-lg-grow-0"
                        data-bs-toggle="modal" data-bs-target="#addanalyticsModal"
                        @if ($plan_id == 1 || ($plan_id == 2 && $apps_count >= 1) || ($plan_id == 3 && $apps_count >= 2)) disabled @endif>
                        <i class="fas fa-plus"></i>
                        <span>{{ __('dashboard.add_new_account') }}</span>
                    </button>
                </div>
            </div>
        </div>
    </div>

    <!-- Statistical Indicator Cards Grid -->
    <div class="row g-3 mb-4">
        <!-- 1. Total Configured Analytics -->
        <div class="col-6 col-md-3">
            <div class="card border-0 shadow-sm rounded-4 h-100 bg-white hover-lift transition-all">
                <div class="card-body p-3.5">
                    <div class="d-flex align-items-center justify-content-between mb-3">
                        <span class="avatar avatar-md rounded-3 bg-navy-subtle text-navy fw-bold">
                            <i class="fab fa-google fs-5"></i>
                        </span>
                        <span class="badge bg-light text-secondary rounded-pill small">{{ __('dashboard.all') }}</span>
                    </div>
                    <h3 class="fw-bold mb-1 text-dark fs-4">{{ $analytics->count() }}</h3>
                    <p class="text-muted small mb-0 fw-semibold">{{ __('dashboard.total_accounts_added') }}</p>
                </div>
            </div>
        </div>

        <!-- 2. Active Analytics -->
        <div class="col-6 col-md-3">
            <div class="card border-0 shadow-sm rounded-4 h-100 bg-white hover-lift transition-all">
                <div class="card-body p-3.5">
                    <div class="d-flex align-items-center justify-content-between mb-3">
                        <span class="avatar avatar-md rounded-3 bg-success-subtle text-success fw-bold">
                            <i class="fa-solid fa-circle-check fs-5"></i>
                        </span>
                        <span class="badge bg-success-subtle text-success rounded-pill small">{{ __('dashboard.active') }}</span>
                    </div>
                    <h3 class="fw-bold mb-1 text-dark fs-4">{{ $analytics->where('status', 'active')->count() }}</h3>
                    <p class="text-muted small mb-0 fw-semibold">{{ __('dashboard.active_analytics_accounts') }}</p>
                </div>
            </div>
        </div>

        <!-- 3. Inactive Analytics -->
        <div class="col-6 col-md-3">
            <div class="card border-0 shadow-sm rounded-4 h-100 bg-white hover-lift transition-all">
                <div class="card-body p-3.5">
                    <div class="d-flex align-items-center justify-content-between mb-3">
                        <span class="avatar avatar-md rounded-3 bg-secondary-subtle text-secondary fw-bold">
                            <i class="fa-solid fa-circle-pause fs-5"></i>
                        </span>
                        <span class="badge bg-secondary-subtle text-secondary rounded-pill small">{{ __('dashboard.disabled') }}</span>
                    </div>
                    <h3 class="fw-bold mb-1 text-dark fs-4">{{ $analytics->where('status', '!=', 'active')->count() }}</h3>
                    <p class="text-muted small mb-0 fw-semibold">{{ __('dashboard.disabled_analytics_accounts') }}</p>
                </div>
            </div>
        </div>

        <!-- 4. Plan Limit -->
        <div class="col-6 col-md-3">
            <div class="card border-0 shadow-sm rounded-4 h-100 bg-white hover-lift transition-all">
                <div class="card-body p-3.5">
                    <div class="d-flex align-items-center justify-content-between mb-3">
                        <span class="avatar avatar-md rounded-3 bg-info-subtle text-info fw-bold">
                            <i class="fa-solid fa-layer-group fs-5"></i>
                        </span>
                        <span class="badge bg-info-subtle text-info rounded-pill small">{{ __('dashboard.plan_limit') }}</span>
                    </div>
                    <h3 class="fw-bold mb-1 text-dark fs-4">
                        {{ $plan_id == 1 ? '0' : ($plan_id == 2 ? '1' : '2') }}
                    </h3>
                    <p class="text-muted small mb-0 fw-semibold">{{ __('dashboard.max_allowed_in_plan') }}</p>
                </div>
            </div>
        </div>
    </div>

    <!-- Analytics Data Table Card -->
    <div class="card border-0 shadow-sm rounded-4 overflow-hidden mb-4 bg-white">
        <div
            class="card-header bg-white border-0 py-3.5 px-3 px-md-4 d-flex flex-wrap align-items-center justify-content-between gap-2 border-bottom border-light">
            <div class="d-flex flex-wrap align-items-center gap-2">
                <span class="avatar avatar-md rounded-3 bg-navy-subtle text-navy fw-bold me-1"
                    style="width: 38px; height: 38px; display: inline-flex; align-items: center; justify-content: center;">
                    <i class="fab fa-google fs-6"></i>
                </span>
                <h5 class="fw-bold mb-0 text-dark fs-6">{{ __('dashboard.google_analytics_wholesale_list') }}</h5>
            </div>
            <button
                class="btn btn-supplier-primary rounded-3 px-3 py-2 fs-6 fw-bold shadow-sm d-inline-flex align-items-center gap-2"
                data-bs-toggle="modal" data-bs-target="#addanalyticsModal"
                @if ($plan_id == 1 || ($plan_id == 2 && $apps_count >= 1) || ($plan_id == 3 && $apps_count >= 2)) disabled @endif>
                <i class="fas fa-plus"></i>
                <span>{{ __('dashboard.add_new_account') }}</span>
            </button>
        </div>
        <div class="card-body p-0 p-md-3">
            <div class="table-responsive google-analytics-table-responsive custom-table-scroll">
                <table class="table table-hover align-middle mb-0 google-analytics-table">
                    <thead class="bg-light-subtle text-secondary small text-uppercase fw-bold border-bottom">
                        <tr>
                            <th width="60" class="ps-4 text-nowrap">#</th>
                            <th class="text-nowrap">{{ __('dashboard.tracking_id') }}</th>
                            <th width="140" class="text-center text-nowrap">{{ __('dashboard.status') }}</th>
                            <th width="180" class="text-center pe-4 text-nowrap">{{ __('dashboard.action') }}</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($analytics as $index => $analitic)
                            <tr id="row-{{ $analitic->id }}">
                                <td scope="row" data-label="#" class="ps-md-4 fw-bold text-secondary">
                                    {{ $index + 1 }}
                                </td>
                                <td data-label="{{ __('dashboard.tracking_id') }}">
                                    <div class="d-flex align-items-center gap-2">
                                        <span class="avatar avatar-xs rounded-circle bg-navy-subtle text-navy fw-bold me-1"
                                            style="width: 28px; height: 28px; display: inline-flex; align-items: center; justify-content: center; font-size: 11px;">
                                            <i class="fab fa-google"></i>
                                        </span>
                                        <span class="fw-bold text-dark font-monospace fs-6">
                                            {{ json_decode($analitic->data)->tracking_id }}
                                        </span>
                                    </div>
                                </td>
                                <td data-label="{{ __('dashboard.status') }}" class="text-center">
                                    <span
                                        class="badge {{ $analitic->status === 'active' ? 'bg-success-subtle text-success border border-success' : 'bg-secondary-subtle text-secondary border border-secondary' }} rounded-pill px-3 py-1.5 fw-semibold">
                                        {{ $analitic->status === 'active' ? __('dashboard.enabled') : __('dashboard.disabled') }}
                                    </span>
                                </td>
                                <td data-label="{{ __('dashboard.action') }}" class="text-center pe-md-4">
                                    <div class="d-flex align-items-center justify-content-center gap-2">
                                        <!-- زر التعديل -->
                                        <button
                                            class="btn btn-warning btn-sm rounded-3 px-3 py-1.5 edit-btn d-inline-flex align-items-center gap-1"
                                            data-id="{{ $analitic->id }}"
                                            data-tracking_id="{{ json_decode($analitic->data)->tracking_id }}"
                                            data-status="{{ $analitic->status }}">
                                            <i class="fas fa-edit"></i>
                                            <span>{{ __('dashboard.edit') }}</span>
                                        </button>

                                        <!-- زر الحذف -->
                                        <button
                                            class="btn btn-danger btn-sm rounded-3 px-3 py-1.5 delete-btn d-inline-flex align-items-center gap-1"
                                            data-id="{{ $analitic->id }}">
                                            <i class="fas fa-trash"></i>
                                            <span>{{ __('dashboard.delete') }}</span>
                                        </button>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<!-- مودال (نموذج إضافة الإعدادات) -->
<div class="modal fade" id="addanalyticsModal" tabindex="-1" aria-labelledby="addanalyticsModalLabel"
    aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow-lg rounded-4 overflow-hidden">
            <div class="modal-header text-white py-3.5 px-4"
                style="background: linear-gradient(135deg, #0f172a 0%, #1e293b 100%);">
                <div class="d-flex align-items-center gap-2">
                    <span class="avatar avatar-sm rounded-3 bg-white bg-opacity-20 text-white"
                        style="width: 32px; height: 32px; display: inline-flex; align-items: center; justify-content: center;">
                        <i class="fab fa-google"></i>
                    </span>
                    <h5 class="modal-title fw-bold mb-0 fs-6 text-white" id="addanalyticsModalLabel">{{ __('dashboard.add_google_analytics_settings') }}</h5>
                </div>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"
                    aria-label="{{ __('dashboard.close') }}"></button>
            </div>
            <div class="modal-body p-4 bg-white">
                <form id="AddGoogleAnalyticsForm">
                    <input type="hidden" name="app_name" value="google_analytics">

                    <div class="mb-3.5">
                        <label class="form-label fw-bold text-dark small">{{ __('dashboard.tracking_id') }} <span
                                class="text-danger">*</span></label>
                        <div class="input-group">
                            <span class="input-group-text bg-light border-end-0 rounded-start-3 text-muted"><i
                                    class="fab fa-google"></i></span>
                            <input type="text" name="tracking_id" id="tracking_id"
                                class="form-control rounded-end-3 shadow-none border-start-0"
                                placeholder="{{ __('dashboard.google_analytics_placeholder_example') }}">
                        </div>
                        <div class="invalid-feedback d-block mt-1 small" id="error-tracking_id"></div>
                    </div>

                    <div class="p-3 bg-light rounded-3 border mb-4">
                        <div class="form-check form-switch d-flex align-items-center justify-content-between p-0 mb-0">
                            <label class="form-check-label fw-bold text-dark small mb-0" for="status">{{ __('dashboard.auto_activate_pixel') }}</label>
                            <input class="form-check-input ms-0 shadow-none" type="checkbox" name="status"
                                id="status" checked style="width: 2.5em; height: 1.25em;">
                        </div>
                    </div>

                    <button type="submit"
                        class="btn btn-supplier-primary w-100 rounded-3 py-2.5 fw-bold shadow-sm d-inline-flex align-items-center justify-content-center gap-2">
                        <i class="fa-solid fa-floppy-disk"></i>
                        <span>{{ __('dashboard.save_and_add_account') }}</span>
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>

<!-- مودال تعديل الإعدادات -->
<div class="modal fade" id="editanalyticsModal" tabindex="-1" aria-labelledby="editanalyticsModalLabel"
    aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow-lg rounded-4 overflow-hidden">
            <div class="modal-header text-white py-3.5 px-4"
                style="background: linear-gradient(135deg, #0f172a 0%, #1e293b 100%);">
                <div class="d-flex align-items-center gap-2">
                    <span class="avatar avatar-sm rounded-3 bg-white bg-opacity-20 text-white"
                        style="width: 32px; height: 32px; display: inline-flex; align-items: center; justify-content: center;">
                        <i class="fas fa-edit"></i>
                    </span>
                    <h5 class="modal-title fw-bold mb-0 fs-6 text-white" id="editanalyticsModalLabel">{{ __('dashboard.edit_google_analytics_settings') }}</h5>
                </div>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"
                    aria-label="{{ __('dashboard.close') }}"></button>
            </div>
            <div class="modal-body p-4 bg-white">
                <form id="EditGoogleAnalyticsForm">
                    <input type="hidden" name="id" id="edit_id">
                    <input type="hidden" name="app_name" value="google_analytics">

                    <div class="mb-3.5">
                        <label class="form-label fw-bold text-dark small">{{ __('dashboard.tracking_id') }} <span
                                class="text-danger">*</span></label>
                        <div class="input-group">
                            <span class="input-group-text bg-light border-end-0 rounded-start-3 text-muted"><i
                                    class="fab fa-google"></i></span>
                            <input type="text" name="tracking_id" id="edit_tracking_id"
                                class="form-control rounded-end-3 shadow-none border-start-0"
                                placeholder="G-XXXXXXXXXX">
                        </div>
                        <div class="invalid-feedback d-block mt-1 small" id="error-tracking_id"></div>
                    </div>

                    <div class="p-3 bg-light rounded-3 border mb-4">
                        <div class="form-check form-switch d-flex align-items-center justify-content-between p-0 mb-0">
                            <label class="form-check-label fw-bold text-dark small mb-0" for="edit_status">{{ __('dashboard.activate_pixel') }}</label>
                            <input class="form-check-input ms-0 shadow-none" type="checkbox" name="status"
                                id="edit_status" checked style="width: 2.5em; height: 1.25em;">
                        </div>
                    </div>

                    <button type="submit"
                        class="btn btn-supplier-primary w-100 rounded-3 py-2.5 fw-bold shadow-sm d-inline-flex align-items-center justify-content-center gap-2">
                        <i class="fa-solid fa-floppy-disk"></i>
                        <span>{{ __('dashboard.save_changes') }}</span>
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>

<style>
    /* ================================
       PURE CSS RESPONSIVE TABLE PROTOCOL (SAFE-UI-STYLING SKILL)
       Targeting screens up to 1024.98px (Tablets / iPad / 1024px displays)
       ================================ */
    @media (max-width: 1024.98px) {

        .google-analytics-table-responsive table.google-analytics-table,
        .google-analytics-table-responsive table.google-analytics-table tbody,
        .google-analytics-table-responsive table.google-analytics-table tr,
        .google-analytics-table-responsive table.google-analytics-table td,
        .google-analytics-table-responsive table.google-analytics-table th {
            display: block !important;
            width: 100% !important;
            box-sizing: border-box !important;
        }

        .google-analytics-table-responsive table.google-analytics-table thead {
            display: none !important;
        }

        .google-analytics-table-responsive table.google-analytics-table tbody tr {
            background: #ffffff !important;
            border: 1px solid #e2e8f0 !important;
            border-radius: 16px !important;
            margin-bottom: 1.25rem !important;
            padding: 0.85rem 1.15rem !important;
            box-shadow: 0 4px 14px rgba(0, 0, 0, 0.04) !important;
            transition: transform 0.2s ease, box-shadow 0.2s ease;
        }

        .google-analytics-table-responsive table.google-analytics-table tbody tr:hover {
            box-shadow: 0 8px 20px rgba(0, 0, 0, 0.08) !important;
        }

        .google-analytics-table-responsive table.google-analytics-table tbody td,
        .google-analytics-table-responsive table.google-analytics-table tbody th {
            display: flex !important;
            justify-content: space-between !important;
            align-items: center !important;
            padding: 0.75rem 0.5rem !important;
            border: none !important;
            border-bottom: 1px dashed #e2e8f0 !important;
            white-space: normal !important;
            text-align: right !important;
            font-size: 0.9rem;
        }

        .google-analytics-table-responsive table.google-analytics-table tbody td:last-child {
            border-bottom: none !important;
        }

        .google-analytics-table-responsive table.google-analytics-table tbody td::before,
        .google-analytics-table-responsive table.google-analytics-table tbody th::before {
            content: attr(data-label);
            font-weight: 700;
            color: #64748b;
            font-size: 0.85rem;
            margin-left: 1rem;
            flex-shrink: 0;
        }
    }

    /* Responsive adjustments specifically for 768px - 1024px tablet landscape screens */
    @media (min-width: 768px) and (max-width: 1024.98px) {
        .google-analytics-table-responsive table.google-analytics-table tbody tr {
            display: grid !important;
            grid-template-columns: repeat(2, 1fr) !important;
            gap: 0.5rem 1.5rem !important;
            padding: 1.25rem !important;
        }

        .google-analytics-table-responsive table.google-analytics-table tbody td,
        .google-analytics-table-responsive table.google-analytics-table tbody th {
            border-bottom: 1px dashed #f1f5f9 !important;
        }

        .google-analytics-table-responsive table.google-analytics-table tbody th[data-label="#"] {
            grid-column: 1 / -1;
            border-bottom: 1px solid #e2e8f0 !important;
            padding-bottom: 0.5rem !important;
        }

        .google-analytics-table-responsive table.google-analytics-table tbody td[data-label="الإجراء"], .google-analytics-table-responsive table.google-analytics-table tbody td[data-label="{{ __('dashboard.action') }}"] {
            grid-column: 1 / -1;
            border-bottom: none !important;
            padding-top: 0.5rem !important;
        }
    }

    /* Optimization for Desktop Screens > 1024px */
    @media (min-width: 1025px) {
        .google-analytics-table th {
            font-size: 0.82rem;
            letter-spacing: 0.3px;
            padding: 0.9rem 0.75rem;
        }

        .google-analytics-table td,
        .google-analytics-table th {
            padding: 0.85rem 0.75rem;
            font-size: 0.875rem;
        }
    }

    .card,
    .card-body {
        min-width: 0 !important;
        max-width: 100% !important;
    }

    .table-responsive {
        width: 100% !important;
        max-width: 100% !important;
        min-width: 0 !important;
        overflow-x: auto !important;
        -webkit-overflow-scrolling: touch;
        display: block;
    }

    .custom-table-scroll {
        -webkit-overflow-scrolling: touch;
        overflow-x: auto !important;
        scrollbar-width: thin;
        scrollbar-color: #cbd5e1 #f8fafc;
    }

    .custom-table-scroll::-webkit-scrollbar {
        height: 6px;
    }

    .custom-table-scroll::-webkit-scrollbar-track {
        background: #f8fafc;
        border-radius: 4px;
    }

    .custom-table-scroll::-webkit-scrollbar-thumb {
        background: #cbd5e1;
        border-radius: 4px;
    }

    .custom-table-scroll::-webkit-scrollbar-thumb:hover {
        background: #94a3b8;
    }

    .ga-hero-banner {
        background: linear-gradient(135deg, #0f172a 0%, #1e293b 50%, #2563eb 100%);
        border-radius: 1.25rem;
        color: #ffffff;
        position: relative;
        overflow: hidden;
        box-shadow: 0 10px 30px rgba(15, 23, 42, 0.22);
        padding: 2.25rem 2rem;
        margin-bottom: 1.75rem;
    }

    .ga-hero-banner::before {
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

    .ga-hero-banner::after {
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
        .ga-hero-banner {
            padding: 1.75rem 1.5rem;
        }
    }

    @media (max-width: 767.98px) {
        .ga-hero-banner {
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
