<div class="container-fluid py-3 px-3 px-md-4">
    <!-- Hero Welcome Banner -->
    <div class="orders-hero-banner">
        <div class="row align-items-center position-relative" style="z-index: 2;">
            <div class="col-lg-8 mb-3 mb-lg-0">
                <div class="d-inline-flex flex-wrap align-items-center gap-2 px-3 py-1 rounded-pill bg-white text-dark small fw-semibold mb-3 shadow-sm">
                    <i class="fa-solid fa-truck-ramp-box text-navy"></i>
                    <span>{{ __('dashboard.badge_supplier_orders_management') }}</span>
                    <span class="opacity-50">|</span>
                    <span class="text-muted fw-normal">{{ now()->locale(app()->getLocale())->translatedFormat('l, j F Y') }}</span>
                </div>
                <h1 class="fw-bold mb-2 text-white text-start fs-3 fs-md-2">
                    {{ __('dashboard.manage_orders_wholesale_title') }}
                </h1>
                <p class="text-white-50 mb-0 fs-6" style="max-width: 580px; line-height: 1.6;">
                    {{ __('dashboard.manage_orders_wholesale_desc') }}
                </p>
            </div>
            <div class="col-lg-4 text-lg-end">
                <div class="d-flex flex-wrap gap-2 justify-content-lg-end">
                    <button type="button" class="btn btn-light text-dark fw-bold px-4 py-2 rounded-pill border-0 shadow-sm d-inline-flex align-items-center justify-content-center gap-2 w-100 w-lg-auto" onclick="location.reload();">
                        <i class="fa-solid fa-rotate-right text-navy"></i>
                        <span>{{ __('dashboard.refresh_data') }}</span>
                    </button>
                </div>
            </div>
        </div>
    </div>

    <!-- Indicators / Stat Cards Grid -->
    <div class="row g-3 mb-4">
        <!-- Total Orders -->
        <div class="col-xl-2 col-md-4 col-6">
            <div class="card border-0 shadow-sm rounded-4 h-100 bg-white dashboard-stat-card">
                <div class="card-body p-3">
                    <div class="d-flex align-items-center justify-content-between mb-2">
                        <span class="stat-icon-wrapper bg-navy-subtle text-navy">
                            <i class="fa-solid fa-boxes-stacked fa-lg"></i>
                        </span>
                        <span class="badge bg-navy-subtle text-navy px-2 py-1 rounded-pill fw-semibold small">{{ __('dashboard.all') }}</span>
                    </div>
                    <h6 class="text-muted fw-semibold small mb-1">{{ __('dashboard.all_orders_count') }}</h6>
                    <h3 class="fw-bold mb-0 text-dark">{{ $orderStats['total'] ?? $orders->total() }}</h3>
                </div>
            </div>
        </div>

        <!-- Today's Orders -->
        <div class="col-xl-2 col-md-4 col-6">
            <div class="card border-0 shadow-sm rounded-4 h-100 bg-white dashboard-stat-card">
                <div class="card-body p-3">
                    <div class="d-flex align-items-center justify-content-between mb-2">
                        <span class="stat-icon-wrapper bg-warning-subtle text-warning">
                            <i class="fa-solid fa-calendar-day fa-lg"></i>
                        </span>
                        <span class="badge bg-warning-subtle text-warning px-2 py-1 rounded-pill fw-semibold small">{{ __('dashboard.today') }}</span>
                    </div>
                    <h6 class="text-muted fw-semibold small mb-1">{{ __('dashboard.today_orders') }}</h6>
                    <h3 class="fw-bold mb-0 text-dark">{{ $orderStats['today'] ?? 0 }}</h3>
                </div>
            </div>
        </div>

        <!-- This Week's Orders -->
        <div class="col-xl-2 col-md-4 col-6">
            <div class="card border-0 shadow-sm rounded-4 h-100 bg-white dashboard-stat-card">
                <div class="card-body p-3">
                    <div class="d-flex align-items-center justify-content-between mb-2">
                        <span class="stat-icon-wrapper bg-info-subtle text-info">
                            <i class="fa-solid fa-calendar-week fa-lg"></i>
                        </span>
                        <span class="badge bg-info-subtle text-info px-2 py-1 rounded-pill fw-semibold small">{{ __('dashboard.week') }}</span>
                    </div>
                    <h6 class="text-muted fw-semibold small mb-1">{{ __('dashboard.week_orders') }}</h6>
                    <h3 class="fw-bold mb-0 text-dark">{{ $orderStats['this_week'] ?? 0 }}</h3>
                </div>
            </div>
        </div>

        <!-- This Month's Orders -->
        <div class="col-xl-2 col-md-4 col-6">
            <div class="card border-0 shadow-sm rounded-4 h-100 bg-white dashboard-stat-card">
                <div class="card-body p-3">
                    <div class="d-flex align-items-center justify-content-between mb-2">
                        <span class="stat-icon-wrapper bg-indigo-subtle text-indigo">
                            <i class="fa-solid fa-calendar-alt fa-lg"></i>
                        </span>
                        <span class="badge bg-indigo-subtle text-indigo px-2 py-1 rounded-pill fw-semibold small">{{ __('dashboard.month') }}</span>
                    </div>
                    <h6 class="text-muted fw-semibold small mb-1">{{ __('dashboard.month_orders') }}</h6>
                    <h3 class="fw-bold mb-0 text-dark">{{ $orderStats['this_month'] ?? 0 }}</h3>
                </div>
            </div>
        </div>

        <!-- Pending Orders -->
        <div class="col-xl-2 col-md-4 col-6">
            <div class="card border-0 shadow-sm rounded-4 h-100 bg-white dashboard-stat-card">
                <div class="card-body p-3">
                    <div class="d-flex align-items-center justify-content-between mb-2">
                        <span class="stat-icon-wrapper bg-amber-subtle text-amber">
                            <i class="fa-solid fa-clock fa-lg"></i>
                        </span>
                        <span class="badge bg-amber-subtle text-amber px-2 py-1 rounded-pill fw-semibold small">{{ __('dashboard.status_pending') }}</span>
                    </div>
                    <h6 class="text-muted fw-semibold small mb-1">{{ __('dashboard.pending_orders') }}</h6>
                    <h3 class="fw-bold mb-0 text-dark">{{ $orderStats['pending'] ?? 0 }}</h3>
                </div>
            </div>
        </div>

        <!-- Delivered Orders -->
        <div class="col-xl-2 col-md-4 col-6">
            <div class="card border-0 shadow-sm rounded-4 h-100 bg-white dashboard-stat-card">
                <div class="card-body p-3">
                    <div class="d-flex align-items-center justify-content-between mb-2">
                        <span class="stat-icon-wrapper bg-emerald-subtle text-emerald">
                            <i class="fa-solid fa-circle-check fa-lg"></i>
                        </span>
                        <span class="badge bg-emerald-subtle text-emerald px-2 py-1 rounded-pill fw-semibold small">{{ __('dashboard.status_delivered') }}</span>
                    </div>
                    <h6 class="text-muted fw-semibold small mb-1">{{ __('dashboard.completed_orders') }}</h6>
                    <h3 class="fw-bold mb-0 text-dark">{{ $orderStats['delivered'] ?? 0 }}</h3>
                </div>
            </div>
        </div>
    </div>

    <!-- Filters Section -->
    <div class="card border-0 shadow-sm rounded-4 mb-4 bg-white">
        <div class="card-header bg-white border-0 pt-4 px-4 pb-0 d-flex align-items-center justify-content-between">
            <div class="d-flex align-items-center gap-2">
                <div class="filter-icon-box bg-navy-subtle text-navy rounded-3 p-2">
                    <i class="fa-solid fa-filter fs-6"></i>
                </div>
                <h5 class="fw-bold mb-0 text-dark fs-6">{{ __('dashboard.filter_and_search') }}</h5>
            </div>
        </div>
        <div class="card-body p-4">
            <div class="row g-3">
                <div class="col-md-3">
                    <label class="form-label fw-semibold text-secondary small">
                        <i class="fa-solid fa-truck me-1 text-navy"></i> {{ __('dashboard.shipping_status') }}
                    </label>
                    <select id="orderStatusFilter" class="form-select rounded-3 border-light-subtle shadow-none custom-select-styled">
                        <option value="all">{{ __('dashboard.all_statuses') }}</option>
                        <option value="pending">{{ __('dashboard.pending_status') }}</option>
                        <option value="processing">{{ __('dashboard.status_processing') }}</option>
                        <option value="shipped">{{ __('dashboard.status_shipped') }}</option>
                        <option value="delivered">{{ __('dashboard.status_delivered') }}</option>
                        <option value="canceled">{{ __('dashboard.status_cancelled') }}</option>
                    </select>
                </div>
                <div class="col-md-3">
                    <label class="form-label fw-semibold text-secondary small">
                        <i class="fa-solid fa-calendar me-1 text-navy"></i> {{ __('dashboard.order_date') }}
                    </label>
                    <input id="orderDateFilter" type="date" class="form-control rounded-3 border-light-subtle shadow-none">
                </div>
                <div class="col-md-4">
                    <label class="form-label fw-semibold text-secondary small">
                        <i class="fa-solid fa-magnifying-glass me-1 text-navy"></i> {{ __('dashboard.direct_search') }}
                    </label>
                    <input id="searchFilter" type="text" class="form-control rounded-3 border-light-subtle shadow-none" placeholder="{{ __('dashboard.search_orders_input_placeholder') }}">
                </div>
                <div class="col-md-2 d-flex align-items-end">
                    <button id="searchBtn" class="btn btn-supplier-primary w-100 rounded-3 fw-bold shadow-sm d-flex align-items-center justify-content-center gap-2 py-2">
                        <i class="fa-solid fa-magnifying-glass"></i>
                        <span>{{ __('dashboard.search_btn') }}</span>
                    </button>
                </div>
            </div>
        </div>
    </div>

    <!-- Orders Table Container -->
    <div class="card border-0 shadow-sm rounded-4 overflow-hidden mb-4 bg-white">
        <div class="card-header bg-white border-0 py-3.5 px-4 d-flex align-items-center justify-content-between border-bottom border-light">
            <div class="d-flex align-items-center gap-2">
                <i class="fa-solid fa-list-check text-navy fs-5"></i>
                <h5 class="fw-bold mb-0 text-dark fs-6">{{ __('dashboard.orders_list') }}</h5>
            </div>
            <span class="badge bg-light text-dark border px-3 py-1.5 rounded-pill small fw-semibold">
                {{ __('dashboard.total_displayed', ['count' => $orders->count()]) }}
            </span>
        </div>
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover orders-table align-middle mb-0">
                    <thead class="bg-light-subtle text-secondary small text-uppercase fw-bold border-bottom">
                        <tr>
                            <th class="py-3 px-4">{{ __('dashboard.order_number') }}</th>
                            <th class="py-3">{{ __('dashboard.customer') }}</th>
                            <th class="py-3">{{ __('dashboard.phone') }}</th>
                            <th class="py-3">{{ __('dashboard.total') }}</th>
                            <th class="py-3">{{ __('dashboard.order_confirmation') }}</th>
                            <th class="py-3">{{ __('dashboard.order_date') }}</th>
                            <th class="py-3">{{ __('dashboard.shipping_status') }}</th>
                            <th class="py-3 px-4 text-center">{{ __('dashboard.actions') }}</th>
                        </tr>
                    </thead>
                    <tbody>
                        @include('users.suppliers.components.content.orders.partials.orders_table')
                    </tbody>
                </table>
            </div>

            <div class="p-3 text-center bg-light-subtle border-top">
                {!! $orders->links('vendor.pagination.dashboard-pagination') !!}
            </div>
        </div>
    </div>

</div>

<!-- Modals Modernized -->
<!-- View Order Details Modal -->
<div class="modal fade" id="viewOrderModal" aria-labelledby="viewOrderModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content border-0 shadow-lg rounded-4 overflow-hidden">
            <div class="modal-header bg-navy text-white px-4 py-3 border-0">
                <h5 class="modal-title fw-bold fs-6 d-flex align-items-center gap-2">
                    <i class="fa-solid fa-receipt"></i>
                    <span>{{ __('dashboard.order_details') }}</span>
                    <span id="order-number" class="badge bg-white text-navy rounded-pill px-2.5 py-1 ms-1"></span>
                </h5>
                <button type="button" class="btn-close btn-close-white opacity-100" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body p-4">
                <div class="row g-4 mb-3">
                    <div class="col-md-6">
                        <div class="p-3 bg-light rounded-3 h-100 border border-light-subtle">
                            <h6 class="fw-bold text-navy mb-3 border-bottom pb-2">
                                <i class="fa-solid fa-user me-1"></i> {{ __('dashboard.customer_info') }}
                            </h6>
                            <p class="mb-2 text-dark"><strong>{{ __('dashboard.name') }}:</strong> <span id="customer-name" class="text-secondary"></span></p>
                            <p class="mb-2 text-dark"><strong>{{ __('dashboard.phone') }}:</strong> <span id="customer-phone" class="text-secondary"></span></p>
                            <p class="mb-0 text-dark"><strong>{{ __('dashboard.email') }}:</strong> <span id="customer-email" class="text-secondary"></span></p>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="p-3 bg-light rounded-3 h-100 border border-light-subtle">
                            <h6 class="fw-bold text-navy mb-3 border-bottom pb-2">
                                <i class="fa-solid fa-location-dot me-1"></i> {{ __('dashboard.shipping_info') }}
                            </h6>
                            <p class="mb-2 text-dark"><strong>{{ __('dashboard.address') }}:</strong> <span id="shipping-address" class="text-secondary"></span></p>
                            <p class="mb-2 text-dark"><strong>{{ __('dashboard.state') }}:</strong> <span id="shipping-city" class="text-secondary"></span></p>
                            <p class="mb-0 text-dark"><strong>{{ __('dashboard.zipcode') }}:</strong> <span id="shipping-zipcode" class="text-secondary"></span></p>
                        </div>
                    </div>
                    <div class="col-md-12">
                        <div class="p-3 bg-light rounded-3 border border-light-subtle">
                            <h6 class="fw-bold text-navy mb-2">
                                <i class="fa-solid fa-note-sticky me-1"></i> {{ __('dashboard.customer_note') }}
                            </h6>
                            <p class="mb-0 text-secondary" id="customer-note">-</p>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="p-3 bg-light rounded-3 border border-light-subtle h-100">
                            <h6 class="fw-bold text-navy mb-2">
                                <i class="fa-solid fa-credit-card me-1"></i> {{ __('dashboard.payment_status') }}
                            </h6>
                            <div id="payment-status"></div>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="p-3 bg-light rounded-3 border border-light-subtle">
                            <h6 class="fw-bold text-navy mb-2">
                                <i class="fa-solid fa-wallet me-1"></i> {{ __('dashboard.payment_method') }}
                            </h6>
                            <span id="payment-method" class="fw-semibold text-dark"></span>
                            <div id="payment_proof" class="mt-2"></div>
                        </div>
                    </div>
                </div>

                <h6 class="fw-bold text-dark mb-3 mt-4">
                    <i class="fa-solid fa-cart-flatbed me-1 text-navy"></i> {{ __('dashboard.products_list') }}
                </h6>
                <div class="table-responsive rounded-3 border">
                    <table class="table table-bordered align-middle mb-0">
                        <thead class="table-light small">
                            <tr>
                                <th>{{ __('dashboard.product') }}</th>
                                <th>{{ __('dashboard.quantity') }}</th>
                                <th>{{ __('dashboard.price') }}</th>
                                <th>{{ __('dashboard.operations') }}</th>
                                <th>{{ __('dashboard.total') }}</th>
                            </tr>
                        </thead>
                        <tbody id="order-items">
                            <!-- AJAX Filled -->
                        </tbody>
                        <tfoot class="table-light fw-bold">
                            <tr>
                                <td colspan="4" class="text-start">{{ __('dashboard.subtotal') }}</td>
                                <td id="subtotal-price"></td>
                            </tr>
                            <tr>
                                <td colspan="4" class="text-start">{{ __('dashboard.shipping') }}</td>
                                <td id="shipping-cost"></td>
                            </tr>
                            <tr>
                                <td colspan="4" class="text-start">{{ __('dashboard.discount') }}</td>
                                <td id="discount"></td>
                            </tr>
                            <tr>
                                <td colspan="4" class="text-start text-navy">{{ __('dashboard.grand_total') }}</td>
                                <td><strong id="total-price" class="text-navy fs-6"></strong></td>
                            </tr>
                        </tfoot>
                    </table>
                </div>
            </div>
            <div class="modal-footer bg-light px-4 py-3 border-top-0">
                <button type="button" class="btn btn-secondary rounded-3 px-4 fw-semibold" data-bs-dismiss="modal">{{ __('dashboard.close') }}</button>
                <button type="button" class="btn btn-supplier-primary rounded-3 px-4 fw-bold shadow-sm d-flex align-items-center gap-2" onclick="printInvoice()">
                    <i class="fa-solid fa-print"></i>
                    <span>{{ __('dashboard.print_invoice') }}</span>
                </button>
            </div>
        </div>
    </div>
</div>

<!-- Shipping Company Selection Modal -->
<div class="modal fade" id="viewShippingModal" tabindex="-1" aria-labelledby="viewShippingModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow-lg rounded-4 overflow-hidden">
            <div class="modal-header bg-navy text-white px-4 py-3 border-0">
                <h5 class="modal-title fw-bold fs-6" id="viewShippingModalLabel">
                    <i class="fa-solid fa-truck-fast me-2"></i> {{ __('dashboard.push_to_courier') }}
                </h5>
                <button type="button" class="btn-close btn-close-white opacity-100" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body p-4">
                <div class="d-flex flex-column gap-3">
                    @foreach ($companies as $company)
                        <div class="p-3 border rounded-3 bg-light d-flex align-items-center justify-content-between shadow-sm hover-shadow transition-all">
                            <div class="d-flex align-items-center gap-3">
                                <img src="{{ json_decode($company->data)->logo ?? '' }}" class="img-fluid rounded" alt="{{ $company->name }}" style="max-height: 45px; max-width: 90px; object-fit: contain;">
                                <span class="fw-bold text-dark">{{ $company->name }}</span>
                            </div>
                            <button class="btn btn-supplier-primary btn-sm px-3 rounded-2 fw-semibold create_company_parcel"
                                    data-order-id="100" data-company-name="{{ $company->name }}">
                                <i class="fa-solid fa-truck me-1"></i> {{ __('dashboard.push_order') }}
                            </button>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Tracking Modal -->
<div class="modal fade" id="viewTrackingModal" tabindex="-1" aria-labelledby="viewTrackingModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow-lg rounded-4 overflow-hidden">
            <div class="modal-header bg-navy text-white px-4 py-3 border-0">
                <h5 class="modal-title fw-bold fs-6" id="viewTrackingModalLabel">
                    <i class="fa-solid fa-location-dot me-2"></i> {{ __('dashboard.track_courier_shipment') }}
                </h5>
                <button type="button" class="btn-close btn-close-white opacity-100" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body p-4">
                <div class="text-center mb-3">
                    <p class="text-muted small mb-0">{{ __('dashboard.cancel_courier_shipment_desc') }}</p>
                </div>
                <button id="order_id_to_delete_btn"
                        class="btn btn-danger w-100 rounded-3 py-2 fw-bold shadow-sm delete_order_from_shipping_company"
                        data-order-id-to-delete="null">
                    <i class="fa-solid fa-trash me-2"></i> {{ __('dashboard.delete_order_from_courier') }}
                </button>
            </div>
        </div>
    </div>
</div>

<!-- Modern CSS Styles -->
<style>
/* Orders Hero Banner (Certified Ideal Hero Pattern - Supplier) */
.orders-hero-banner {
    background: linear-gradient(135deg, #0f172a 0%, #1e293b 50%, #2563eb 100%);
    border-radius: 1.25rem;
    color: #ffffff;
    position: relative;
    overflow: hidden;
    box-shadow: 0 10px 30px rgba(15, 23, 42, 0.22);
    padding: 2.25rem 2rem;
    margin-bottom: 2rem;
}

.orders-hero-banner::before {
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

.orders-hero-banner::after {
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
    .orders-hero-banner {
        padding: 1.75rem 1.5rem;
    }
}

@media (max-width: 767.98px) {
    .orders-hero-banner {
        padding: 1.35rem 1.15rem;
        border-radius: 1rem;
        margin-bottom: 1.5rem;
    }
}

/* Modern Color Tokens for Supplier Panel */
:root {
    --supplier-navy: #1e293b;
    --supplier-navy-dark: #0f172a;
    --supplier-accent: #2563eb;
}

.bg-navy {
    background-color: var(--supplier-navy) !important;
}

.text-navy {
    color: var(--supplier-navy) !important;
}

.bg-navy-subtle {
    background-color: rgba(30, 41, 59, 0.08) !important;
}

.btn-supplier-primary {
    background: linear-gradient(135deg, var(--supplier-navy) 0%, var(--supplier-navy-dark) 100%);
    color: #ffffff !important;
    border: none;
    transition: all 0.25s ease;
}

.btn-supplier-primary:hover {
    background: linear-gradient(135deg, var(--supplier-navy-dark) 0%, #000000 100%);
    color: #ffffff !important;
    box-shadow: 0 4px 12px rgba(15, 23, 42, 0.25) !important;
}

/* Stat Cards */
.dashboard-stat-card {
    transition: transform 0.25s ease, box-shadow 0.25s ease;
}

.dashboard-stat-card:hover {
    transform: translateY(-4px);
    box-shadow: 0 10px 20px rgba(0, 0, 0, 0.06) !important;
}

.stat-icon-wrapper {
    width: 44px;
    height: 44px;
    border-radius: 12px;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    flex-shrink: 0;
}

/* Color Palette Utility Classes */
.bg-indigo-subtle { background-color: rgba(79, 70, 229, 0.08) !important; }
.text-indigo { color: #4f46e5 !important; }

.bg-emerald-subtle { background-color: rgba(16, 185, 129, 0.08) !important; }
.text-emerald { color: #10b981 !important; }

.bg-amber-subtle { background-color: rgba(245, 158, 11, 0.08) !important; }
.text-amber { color: #f59e0b !important; }

.bg-rose-subtle { background-color: rgba(244, 63, 94, 0.08) !important; }
.text-rose { color: #f43f5e !important; }

/* Filter & Table Enhancements */
.custom-select-styled {
    background-position: left 0.75rem center;
}

.orders-table th {
    font-weight: 700;
    letter-spacing: 0.3px;
    color: #475569;
}

.orders-table tbody tr {
    transition: background-color 0.15s ease;
}

.orders-table tbody tr:hover {
    background-color: rgba(30, 41, 59, 0.02) !important;
}

/* Responsive Table for Mobile */
@media (max-width: 768px) {
    .orders-table thead {
        display: none;
    }

    .orders-table,
    .orders-table tbody,
    .orders-table tr,
    .orders-table td {
        display: block;
        width: 100%;
    }

    .orders-table tr {
        margin-bottom: 16px;
        padding: 14px;
        border: 1px solid #e2e8f0;
        border-radius: 14px;
        background: #ffffff;
        box-shadow: 0 2px 6px rgba(0, 0, 0, 0.03);
    }

    .orders-table td {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 12px;
        padding: 10px 0;
        border: none;
        border-bottom: 1px solid #f1f5f9;
        text-align: right;
    }

    .orders-table td:last-child {
        border-bottom: none;
        flex-wrap: wrap;
        justify-content: flex-start;
        padding-top: 12px;
    }

    .orders-table td::before {
        content: attr(data-label);
        font-weight: 700;
        color: #64748b;
        font-size: 0.85rem;
        flex-shrink: 0;
    }

    .orders-table td:nth-child(1)::before { content: "{{ __('dashboard.order_number') }}"; }
    .orders-table td:nth-child(2)::before { content: "{{ __('dashboard.customer') }}"; }
    .orders-table td:nth-child(3)::before { content: "{{ __('dashboard.phone') }}"; }
    .orders-table td:nth-child(4)::before { content: "{{ __('dashboard.total') }}"; }
    .orders-table td:nth-child(5)::before { content: "{{ __('dashboard.order_confirmation') }}"; }
    .orders-table td:nth-child(6)::before { content: "{{ __('dashboard.order_date') }}"; }
    .orders-table td:nth-child(7)::before { content: "{{ __('dashboard.shipping_status') }}"; }
    .orders-table td:nth-child(8)::before { content: "{{ __('dashboard.actions') }}"; }
}
</style>
