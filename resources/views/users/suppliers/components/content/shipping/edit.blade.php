@if (session('success'))
    <script>
        Swal.fire({
            title: "{{ __('dashboard.success_title') }}",
            text: "{{ session('success') }}",
            icon: 'success',
            confirmButtonText: "{{ __('dashboard.ok_btn') }}"
        });
    </script>
@endif

<div class="container-fluid py-3 px-3 px-md-4">
    <!-- Hero Welcome Banner -->
    <div class="shipping-edit-hero-banner">
        <div class="row align-items-center position-relative" style="z-index: 2;">
            <div class="col-lg-8 mb-3 mb-lg-0">
                <div class="d-inline-flex flex-wrap align-items-center gap-2 px-3 py-1 rounded-pill bg-white text-dark small fw-semibold mb-3 shadow-sm">
                    <i class="fa-solid fa-map-location-dot text-navy"></i>
                    <span>{{ __('dashboard.manage_wholesale_shipping_pricing_badge') }}</span>
                    <span class="opacity-50">|</span>
                    <span class="text-muted fw-normal">{{ now()->locale(app()->getLocale())->translatedFormat('l, j F Y') }}</span>
                </div>
                <h1 class="fw-bold mb-2 text-white text-start fs-3 fs-md-2">
                    {{ __('dashboard.shipping_wholesale_wilayas_pricing_title') }}
                </h1>
                <p class="text-white-50 mb-0 fs-6" style="max-width: 580px; line-height: 1.6;">
                    {{ __('dashboard.shipping_wilayas_pricing_desc') }}
                </p>
            </div>
            <div class="col-lg-4 text-lg-end">
                <div class="d-flex flex-wrap gap-2 justify-content-lg-end">
                    <a href="{{ route('supplier.shipping') }}"
                        class="btn btn-light text-dark fw-bold px-4 py-2 rounded-pill border-0 shadow-sm d-inline-flex align-items-center justify-content-center gap-2 w-100 w-lg-auto">
                        <i class="fas fa-arrow-right text-navy"></i>
                        <span>{{ __('dashboard.back_to_shipping_companies') }}</span>
                    </a>
                </div>
            </div>
        </div>
    </div>

    <!-- Statistical Indicator Cards Grid -->
    <div class="row g-3 mb-4">
        <!-- 1. Total Wilayas -->
        <div class="col-6 col-md-3">
            <div class="card border-0 shadow-sm rounded-4 h-100 bg-white hover-lift transition-all">
                <div class="card-body p-3.5">
                    <div class="d-flex align-items-center justify-content-between mb-3">
                        <span class="avatar avatar-md rounded-3 bg-navy-subtle text-navy fw-bold">
                            <i class="fa-solid fa-map-location-dot fs-5"></i>
                        </span>
                        <span class="badge bg-light text-secondary rounded-pill small">{{ __('dashboard.all') }}</span>
                    </div>
                    <h3 class="fw-bold mb-1 text-dark fs-4">{{ count($prices) }}</h3>
                    <p class="text-muted small mb-0 fw-semibold">{{ __('dashboard.total_wilayas_count') }}</p>
                </div>
            </div>
        </div>

        <!-- 2. Active Wilayas -->
        <div class="col-6 col-md-3">
            <div class="card border-0 shadow-sm rounded-4 h-100 bg-white hover-lift transition-all">
                <div class="card-body p-3.5">
                    <div class="d-flex align-items-center justify-content-between mb-3">
                        <span class="avatar avatar-md rounded-3 bg-success-subtle text-success fw-bold">
                            <i class="fa-solid fa-circle-check fs-5"></i>
                        </span>
                        <span class="badge bg-success-subtle text-success rounded-pill small">{{ __('dashboard.enabled') }}</span>
                    </div>
                    <h3 class="fw-bold mb-1 text-dark fs-4">
                        {{ $prices->where('shipping_available_to_wilaya', 1)->count() }}</h3>
                    <p class="text-muted small mb-0 fw-semibold">{{ __('dashboard.active_shipping_wilayas') }}</p>
                </div>
            </div>
        </div>

        <!-- 3. Home Delivery Active -->
        <div class="col-6 col-md-3">
            <div class="card border-0 shadow-sm rounded-4 h-100 bg-white hover-lift transition-all">
                <div class="card-body p-3.5">
                    <div class="d-flex align-items-center justify-content-between mb-3">
                        <span class="avatar avatar-md rounded-3 bg-info-subtle text-info fw-bold">
                            <i class="fa-solid fa-house-chimney-user fs-5"></i>
                        </span>
                        <span class="badge bg-info-subtle text-info rounded-pill small">{{ __('dashboard.home_badge') }}</span>
                    </div>
                    <h3 class="fw-bold mb-1 text-dark fs-4">
                        {{ $prices->where('shipping_available_to_home', 1)->count() }}</h3>
                    <p class="text-muted small mb-0 fw-semibold">{{ __('dashboard.home_delivery_wilayas') }}</p>
                </div>
            </div>
        </div>

        <!-- 4. Desk Delivery Active -->
        <div class="col-6 col-md-3">
            <div class="card border-0 shadow-sm rounded-4 h-100 bg-white hover-lift transition-all">
                <div class="card-body p-3.5">
                    <div class="d-flex align-items-center justify-content-between mb-3">
                        <span class="avatar avatar-md rounded-3 bg-warning-subtle text-warning fw-bold">
                            <i class="fa-solid fa-building-user fs-5"></i>
                        </span>
                        <span class="badge bg-warning-subtle text-warning rounded-pill small">{{ __('dashboard.desk_badge') }}</span>
                    </div>
                    <h3 class="fw-bold mb-1 text-dark fs-4">
                        {{ $prices->where('shipping_available_to_stop_desck', 1)->count() }}</h3>
                    <p class="text-muted small mb-0 fw-semibold">{{ __('dashboard.desk_delivery_wilayas') }}</p>
                </div>
            </div>
        </div>
    </div>

    <!-- Pricing Form & Table Container -->
    <div class="card border-0 shadow-sm rounded-4 overflow-hidden mb-4 bg-white">
        <div
            class="card-header bg-white border-0 py-3.5 px-3 px-md-4 d-flex flex-wrap align-items-center justify-content-between gap-2 border-bottom border-light">
            <div class="d-flex flex-wrap align-items-center gap-2">
                <span class="avatar avatar-md rounded-3 bg-navy-subtle text-navy fw-bold me-1"
                    style="width: 38px; height: 38px; display: inline-flex; align-items: center; justify-content: center;">
                    <i class="fa-solid fa-calculator fs-6"></i>
                </span>
                <h5 class="fw-bold mb-0 text-dark fs-6">{{ __('dashboard.wholesale_shipping_wilayas_pricing_table') }}</h5>
            </div>
            <span class="badge bg-light text-dark border px-3 py-1.5 rounded-pill small fw-semibold">
                <i class="fa-solid fa-truck-moving me-1 text-navy"></i> 58 {{ __('dashboard.wilaya_unit') }}
            </span>
        </div>
        <div class="card-body p-0 p-md-3">
            <form action="{{ route('supplier.shipping.update') }}" method="POST">
                @csrf
                <div class="table-responsive shipping-edit-table-responsive custom-table-scroll">
                    <table class="table table-hover align-middle mb-0 shipping-edit-table">
                        <thead class="bg-light-subtle text-secondary small text-uppercase fw-bold border-bottom">
                            <tr>
                                <th width="50" class="ps-4 text-nowrap">#</th>
                                <th width="60" class="text-center text-nowrap">
                                    <div class="d-flex flex-column align-items-center gap-1"
                                        title="{{ __('dashboard.toggle_select_all_wilayas') }}">
                                        <span class="small opacity-75">{{ __('dashboard.wilayas') }}</span>
                                        <input class="form-check-input check-all" type="checkbox" data-column="wilaya">
                                    </div>
                                </th>
                                <th class="text-nowrap">{{ __('dashboard.wilaya_state') }}</th>
                                <th width="60" class="text-center text-nowrap">
                                    <div class="d-flex flex-column align-items-center gap-1"
                                        title="{{ __('dashboard.toggle_select_all_home') }}">
                                        <span class="small opacity-75">{{ __('dashboard.home') }}</span>
                                        <input class="form-check-input check-all" type="checkbox" data-column="home">
                                    </div>
                                </th>
                                <th class="text-nowrap">{{ __('dashboard.home_delivery_price') }}</th>
                                <th width="60" class="text-center text-nowrap">
                                    <div class="d-flex flex-column align-items-center gap-1"
                                        title="{{ __('dashboard.toggle_select_all_desk') }}">
                                        <span class="small opacity-75">{{ __('dashboard.desk') }}</span>
                                        <input class="form-check-input check-all" type="checkbox"
                                            data-column="stop_desck">
                                    </div>
                                </th>
                                <th class="text-nowrap">{{ __('dashboard.desk_delivery_price') }}</th>
                                <th width="60" class="text-center text-nowrap">
                                    <div class="d-flex flex-column align-items-center gap-1"
                                        title="{{ __('dashboard.toggle_select_all_extra_cost') }}">
                                        <span class="small opacity-75">{{ __('dashboard.extra') }}</span>
                                        <input class="form-check-input check-all" type="checkbox"
                                            data-column="additional">
                                    </div>
                                </th>
                                <th class="pe-4 text-nowrap">{{ __('dashboard.extra_communes_cost') }}</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($prices as $index => $price)
                                <tr>
                                    <td scope="row" data-label="#" class="ps-md-4 fw-bold text-secondary">
                                        {{ $index + 1 }}
                                    </td>
                                    <td data-label="{{ __('dashboard.enable_wilaya_shipping') }}" class="text-center">
                                        <input class="form-check-input check-wilaya" type="checkbox"
                                            name="wilaya_{{ $price->wilaya_id }}"
                                            {{ old("wilaya_{$price->wilaya_id}", $price->shipping_available_to_wilaya) ? 'checked' : '' }}>
                                    </td>
                                    <td data-label="{{ __('dashboard.wilaya_state') }}">
                                        <span class="fw-bold text-dark fs-6 d-inline-flex align-items-center gap-1.5">
                                            <i class="fa-solid fa-location-dot text-navy"></i>
                                            {{ get_wilaya_data($price->wilaya_id)->ar_name }}
                                        </span>
                                    </td>
                                    <td data-label="{{ __('dashboard.enable_home_delivery') }}" class="text-center">
                                        <input class="form-check-input check-home" type="checkbox"
                                            name="to_home_wilaya_{{ $price->wilaya_id }}"
                                            {{ old("to_home_wilaya_{$price->wilaya_id}", $price->shipping_available_to_home) ? 'checked' : '' }}>
                                    </td>
                                    <td data-label="{{ __('dashboard.home_delivery_price') }}">
                                        <div class="input-group input-group-sm max-w-160">
                                            <input
                                                class="form-control text-center fw-semibold rounded-start-3 shadow-none"
                                                type="number" step="any"
                                                name="to_home_w_{{ $price->wilaya_id }}"
                                                value="{{ old("to_home_w_{$price->wilaya_id}", $price->to_home_price) }}"
                                                min="0" placeholder="0.00">
                                            <span
                                                class="input-group-text bg-light text-muted small rounded-end-3">{{ __('dashboard.dzd_currency') }}</span>
                                        </div>
                                    </td>
                                    <td data-label="{{ __('dashboard.enable_desk_delivery') }}" class="text-center">
                                        <input class="form-check-input check-stop_desck" type="checkbox"
                                            name="to_stop_desck_wilaya_{{ $price->wilaya_id }}"
                                            {{ old("to_stop_desck_wilaya_{$price->wilaya_id}", $price->shipping_available_to_stop_desck) ? 'checked' : '' }}>
                                    </td>
                                    <td data-label="{{ __('dashboard.desk_delivery_price') }}">
                                        <div class="input-group input-group-sm max-w-160">
                                            <input
                                                class="form-control text-center fw-semibold rounded-start-3 shadow-none"
                                                type="number" step="any"
                                                name="to_desck_w_{{ $price->wilaya_id }}"
                                                value="{{ old("to_desck_w_{$price->wilaya_id}", $price->stop_desck_price) }}"
                                                min="0" placeholder="0.00">
                                            <span
                                                class="input-group-text bg-light text-muted small rounded-end-3">{{ __('dashboard.dzd_currency') }}</span>
                                        </div>
                                    </td>
                                    <td data-label="{{ __('dashboard.enable_extra_communes_cost') }}" class="text-center">
                                        <input class="form-check-input check-additional" type="checkbox"
                                            name="additional_wilaya_{{ $price->wilaya_id }}"
                                            {{ old("additional_wilaya_{$price->wilaya_id}", $price->additional_price_status) ? 'checked' : '' }}>
                                    </td>
                                    <td data-label="{{ __('dashboard.extra_communes_cost_amount') }}" class="pe-md-4">
                                        <div class="input-group input-group-sm max-w-160">
                                            <input
                                                class="form-control text-center fw-semibold rounded-start-3 shadow-none"
                                                type="number" step="any"
                                                name="additional_w_{{ $price->wilaya_id }}"
                                                value="{{ old("additional_w_{$price->wilaya_id}", $price->additional_price) }}"
                                                min="0" placeholder="0.00">
                                            <span
                                                class="input-group-text bg-light text-muted small rounded-end-3">{{ __('dashboard.dzd_currency') }}</span>
                                        </div>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                <div
                    class="p-3 p-md-4 bg-light border-top border-light d-flex justify-content-end align-items-center gap-2">
                    <button type="submit"
                        class="btn btn-supplier-primary rounded-3 px-4 py-2.5 fw-bold shadow-sm d-inline-flex align-items-center gap-2">
                        <i class="fa-solid fa-floppy-disk"></i>
                        <span>{{ __('dashboard.save_pricing_changes') }}</span>
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<style>
    /* Shipping Edit Hero Banner (Certified Ideal Hero Pattern - Supplier) */
    .shipping-edit-hero-banner {
        background: linear-gradient(135deg, #0f172a 0%, #1e293b 50%, #2563eb 100%);
        border-radius: 1.25rem;
        color: #ffffff;
        position: relative;
        overflow: hidden;
        box-shadow: 0 10px 30px rgba(15, 23, 42, 0.22);
        padding: 2.25rem 2rem;
        margin-bottom: 2rem;
    }

    .shipping-edit-hero-banner::before {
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

    .shipping-edit-hero-banner::after {
        content: '';
        position: absolute;
        width: 280px;
        height: 280px;
        background: radial-gradient(circle, rgba(255, 193, 7, 0.15) 0%, rgba(255, 255, 255, 0) 70%);
        bottom: -90px;
        right: -60px;
        border-radius: 50%;
        pointer-events: none;
    }

    @media (max-width: 991.98px) {
        .shipping-edit-hero-banner {
            padding: 1.75rem 1.5rem;
        }
    }

    @media (max-width: 767.98px) {
        .shipping-edit-hero-banner {
            padding: 1.35rem 1.15rem;
            border-radius: 1rem;
            margin-bottom: 1.5rem;
        }
    }

    /* ================================
       PURE CSS RESPONSIVE TABLE PROTOCOL (SAFE-UI-STYLING SKILL)
       Targeting screens up to 1024.98px (Tablets / iPad / 1024px displays)
       ================================ */
    @media (max-width: 1024.98px) {

        .shipping-edit-table-responsive table.shipping-edit-table,
        .shipping-edit-table-responsive table.shipping-edit-table tbody,
        .shipping-edit-table-responsive table.shipping-edit-table tr,
        .shipping-edit-table-responsive table.shipping-edit-table td,
        .shipping-edit-table-responsive table.shipping-edit-table th {
            display: block !important;
            width: 100% !important;
            box-sizing: border-box !important;
        }

        .shipping-edit-table-responsive table.shipping-edit-table thead {
            display: none !important;
        }

        .shipping-edit-table-responsive table.shipping-edit-table tbody tr {
            background: #ffffff !important;
            border: 1px solid #e2e8f0 !important;
            border-radius: 16px !important;
            margin-bottom: 1.25rem !important;
            padding: 0.85rem 1.15rem !important;
            box-shadow: 0 4px 14px rgba(0, 0, 0, 0.04) !important;
            transition: transform 0.2s ease, box-shadow 0.2s ease;
        }

        .shipping-edit-table-responsive table.shipping-edit-table tbody tr:hover {
            box-shadow: 0 8px 20px rgba(0, 0, 0, 0.08) !important;
        }

        .shipping-edit-table-responsive table.shipping-edit-table tbody td,
        .shipping-edit-table-responsive table.shipping-edit-table tbody th {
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

        .shipping-edit-table-responsive table.shipping-edit-table tbody td:last-child {
            border-bottom: none !important;
        }

        .shipping-edit-table-responsive table.shipping-edit-table tbody td::before,
        .shipping-edit-table-responsive table.shipping-edit-table tbody th::before {
            content: attr(data-label);
            font-weight: 700;
            color: #64748b;
            font-size: 0.85rem;
            margin-left: 1rem;
            flex-shrink: 0;
        }

        .max-w-160 {
            max-width: 170px !important;
        }
    }

    /* Responsive adjustments specifically for 768px - 1024px tablet landscape screens */
    @media (min-width: 768px) and (max-width: 1024.98px) {
        .shipping-edit-table-responsive table.shipping-edit-table tbody tr {
            display: grid !important;
            grid-template-columns: repeat(2, 1fr) !important;
            gap: 0.5rem 1.5rem !important;
            padding: 1.25rem !important;
        }

        .shipping-edit-table-responsive table.shipping-edit-table tbody td,
        .shipping-edit-table-responsive table.shipping-edit-table tbody th {
            border-bottom: 1px dashed #f1f5f9 !important;
        }

        .shipping-edit-table-responsive table.shipping-edit-table tbody th[data-label="#"] {
            grid-column: 1 / -1;
            border-bottom: 1px solid #e2e8f0 !important;
            padding-bottom: 0.5rem !important;
        }

        .shipping-edit-table-responsive table.shipping-edit-table tbody td[data-label="الولاية"], .shipping-edit-table-responsive table.shipping-edit-table tbody td[data-label="{{ __('dashboard.wilaya_state') }}"] {
            grid-column: 1 / -1;
            border-bottom: 1px solid #e2e8f0 !important;
            padding-bottom: 0.5rem !important;
        }
    }

    /* Optimization for Desktop Screens > 1024px */
    @media (min-width: 1025px) {
        .shipping-edit-table th {
            font-size: 0.82rem;
            letter-spacing: 0.3px;
            padding: 0.9rem 0.75rem;
        }

        .shipping-edit-table td,
        .shipping-edit-table th {
            padding: 0.85rem 0.75rem;
            font-size: 0.875rem;
        }

        .max-w-160 {
            max-width: 140px;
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