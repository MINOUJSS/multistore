<div class="container-fluid py-3 px-3 px-md-4">
    <!-- Hero Welcome Banner -->
    <div class="products-coupons-hero-banner">
        <div class="row align-items-center position-relative" style="z-index: 2;">
            <div class="col-lg-8 mb-3 mb-lg-0">
                <div class="d-inline-flex flex-wrap align-items-center gap-2 px-3 py-1 rounded-pill bg-white text-dark small fw-semibold mb-3 shadow-sm">
                    <i class="fa-solid fa-link text-navy"></i>
                    <span>{{ __('dashboard.wholesale_offers_and_discounts_badge') }}</span>
                    <span class="opacity-50">|</span>
                    <span class="text-muted fw-normal">{{ now()->locale(app()->getLocale())->translatedFormat('l, j F Y') }}</span>
                </div>
                <h1 class="fw-bold mb-2 text-white text-start fs-3 fs-md-2">
                    {{ __('dashboard.link_wholesale_coupons_products_title') }} 🔗
                </h1>
                <p class="text-white-50 mb-0 fs-6" style="max-width: 580px; line-height: 1.6;">
                    {{ __('dashboard.manage_wholesale_coupons_desc') }}
                </p>
            </div>
            <div class="col-lg-4 text-lg-end">
                <div class="d-flex flex-wrap gap-2 justify-content-lg-end">
                    <a href="#linkFormSection" class="btn btn-light text-dark fw-bold px-4 py-2 rounded-pill border-0 shadow-sm d-inline-flex align-items-center justify-content-center gap-2 w-100 w-lg-auto">
                        <i class="fas fa-plus text-navy"></i>
                        <span>{{ __('dashboard.new_link_badge') }}</span>
                    </a>
                </div>
            </div>
        </div>
    </div>

    <!-- Statistical Indicator Cards Grid -->
    <div class="row g-3 mb-4">
        <!-- 1. Total Links -->
        <div class="col-6 col-md-4">
            <div class="card border-0 shadow-sm rounded-4 h-100 bg-white hover-lift transition-all">
                <div class="card-body p-3.5">
                    <div class="d-flex align-items-center justify-content-between mb-3">
                        <span class="avatar avatar-md rounded-3 bg-navy-subtle text-navy fw-bold">
                            <i class="fa-solid fa-link fs-5"></i>
                        </span>
                        <span class="badge bg-light text-secondary rounded-pill small">{{ __('dashboard.links_badge') }}</span>
                    </div>
                    <h3 class="fw-bold mb-1 text-dark fs-4">{{ $relations->count() }}</h3>
                    <p class="text-muted small mb-0 fw-semibold">{{ __('dashboard.total_linked_coupons') }}</p>
                </div>
            </div>
        </div>

        <!-- 2. Available Coupons -->
        <div class="col-6 col-md-4">
            <div class="card border-0 shadow-sm rounded-4 h-100 bg-white hover-lift transition-all">
                <div class="card-body p-3.5">
                    <div class="d-flex align-items-center justify-content-between mb-3">
                        <span class="avatar avatar-md rounded-3 bg-info-subtle text-info fw-bold">
                            <i class="fa-solid fa-ticket fs-5"></i>
                        </span>
                        <span class="badge bg-info-subtle text-info rounded-pill small">{{ __('dashboard.available_badge') }}</span>
                    </div>
                    <h3 class="fw-bold mb-1 text-dark fs-4">{{ count($coupons) }}</h3>
                    <p class="text-muted small mb-0 fw-semibold">{{ __('dashboard.available_wholesale_coupons') }}</p>
                </div>
            </div>
        </div>

        <!-- 3. Available Products -->
        <div class="col-12 col-md-4">
            <div class="card border-0 shadow-sm rounded-4 h-100 bg-white hover-lift transition-all">
                <div class="card-body p-3.5">
                    <div class="d-flex align-items-center justify-content-between mb-3">
                        <span class="avatar avatar-md rounded-3 bg-success-subtle text-success fw-bold">
                            <i class="fa-solid fa-boxes-packing fs-5"></i>
                        </span>
                        <span class="badge bg-success-subtle text-success rounded-pill small">{{ __('dashboard.products_badge') }}</span>
                    </div>
                    <h3 class="fw-bold mb-1 text-dark fs-4">{{ count($products) }}</h3>
                    <p class="text-muted small mb-0 fw-semibold">{{ __('dashboard.available_wholesale_products') }}</p>
                </div>
            </div>
        </div>
    </div>

    <!-- 🔹 اختيار الكوبون والمنتجات Form Section -->
    <div class="card border-0 shadow-sm rounded-4 mb-4 bg-white" id="linkFormSection">
        <div class="card-header bg-white border-0 py-3.5 px-3 px-md-4 d-flex align-items-center gap-2 border-bottom border-light">
            <span class="avatar avatar-md rounded-3 bg-navy-subtle text-navy fw-bold me-1" style="width: 38px; height: 38px; display: inline-flex; align-items: center; justify-content: center;">
                <i class="fa-solid fa-plus-minus fs-6"></i>
            </span>
            <h5 class="fw-bold mb-0 text-dark fs-6">{{ __('dashboard.assign_wholesale_coupons_products_title') }}</h5>
        </div>
        <div class="card-body p-3.5 p-md-4">
            <form id="couponProductForm" action="{{ route('supplier.products-coupons.store') }}" method="POST">
                @csrf
                <div class="row g-3">
                    <div class="col-md-6">
                        <label class="form-label fw-semibold text-secondary small">
                            <i class="fa-solid fa-ticket me-1 text-navy"></i> {{ __('dashboard.select_coupon') }}
                        </label>
                        <select name="coupon_id" id="coupon_id" class="form-select rounded-3 border-light-subtle shadow-none" required>
                            <option value="">{{ __('dashboard.select_coupon_option') }}</option>
                            @foreach($coupons as $coupon)
                                <option value="{{ $coupon->id }}">{{ $coupon->code }} - {{ $coupon->description }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div class="col-md-6">
                        <label class="form-label fw-semibold text-secondary small">
                            <i class="fa-solid fa-boxes-packing me-1 text-navy"></i> {{ __('dashboard.select_products') }}
                        </label>
                        <select name="product_ids[]" id="product_ids" class="form-select select2 rounded-3 border-light-subtle shadow-none" multiple required>
                            @foreach($products as $product)
                                <option value="{{ $product->id }}">{{ $product->name }}</option>
                            @endforeach
                        </select>
                        <small class="text-muted d-block mt-1"><i class="fa-solid fa-circle-info me-1"></i>{{ __('dashboard.select_products_multiple_hint') }}</small>
                    </div>

                    <div class="col-12 mt-4 text-end">
                        <button type="submit" class="btn btn-supplier-primary rounded-3 px-4 py-2.5 fw-bold shadow-sm d-inline-flex align-items-center gap-2">
                            <i class="fa fa-link"></i>
                            <span>{{ __('dashboard.link_coupon_to_products_btn') }}</span>
                        </button>
                    </div>
                </div>
            </form>
        </div>
    </div>

    <!-- 🔹 جدول العلاقات الحالية Table Container -->
    <div class="card border-0 shadow-sm rounded-4 overflow-hidden mb-4 bg-white">
        <div class="card-header bg-white border-0 py-3.5 px-3 px-md-4 d-flex flex-wrap align-items-center justify-content-between gap-2 border-bottom border-light">
            <div class="d-flex flex-wrap align-items-center gap-2">
                <span class="avatar avatar-md rounded-3 bg-navy-subtle text-navy fw-bold me-1" style="width: 38px; height: 38px; display: inline-flex; align-items: center; justify-content: center;">
                    <i class="fa-solid fa-table-list fs-6"></i>
                </span>
                <h5 class="fw-bold mb-0 text-dark fs-6">{{ __('dashboard.current_wholesale_relations_table') }}</h5>
            </div>
            <span class="badge bg-light text-dark border px-3 py-1.5 rounded-pill small fw-semibold">
                <i class="fa-solid fa-layer-group me-1 text-navy"></i> {{ __('dashboard.total_links') }}: {{ $relations->count() }}
            </span>
        </div>
        <div class="card-body p-0 p-md-3">
            <div class="table-responsive relations-table-responsive custom-table-scroll">
                <table class="table table-hover align-middle mb-0 relations-table">
                    <thead class="bg-light-subtle text-secondary small text-uppercase fw-bold border-bottom">
                        <tr>
                            <th class="ps-4 text-nowrap">{{ __('dashboard.coupon') }}</th>
                            <th class="text-nowrap">{{ __('dashboard.product') }}</th>
                            <th class="text-nowrap">{{ __('dashboard.discount') }}</th>
                            <th class="text-nowrap">{{ __('dashboard.created_at') }}</th>
                            <th class="pe-4 text-end text-nowrap">{{ __('dashboard.action') }}</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($relations as $relation)
                            <tr>
                                <td data-label="{{ __('dashboard.coupon') }}" class="ps-md-4">
                                    <span class="badge bg-navy-subtle text-navy fw-bold font-monospace px-3 py-1.5 fs-6 rounded-3 border border-navy-subtle">
                                        <i class="fa-solid fa-ticket me-1"></i>{{ $relation->coupon->code }}
                                    </span>
                                </td>
                                <td data-label="{{ __('dashboard.product') }}">
                                    <span class="fw-bold text-dark fs-6">{{ $relation->product->name }}</span>
                                </td>
                                <td data-label="{{ __('dashboard.discount') }}">
                                    @if($relation->coupon->type == 'fixed')
                                        <span class="badge bg-primary-subtle text-primary border border-primary px-2.5 py-1.5 rounded-3 fw-semibold"><i class="fa-solid fa-money-bill me-1"></i>{{ number_format($relation->coupon->value, 2) }} {{ __('dashboard.dzd_currency') }}</span>
                                    @else
                                        <span class="badge bg-info-subtle text-info border border-info px-2.5 py-1.5 rounded-3 fw-semibold"><i class="fa-solid fa-percent me-1"></i>{{ $relation->coupon->value }}%</span>
                                    @endif
                                </td>
                                <td data-label="{{ __('dashboard.created_at') }}">
                                    <span class="text-secondary small fw-medium"><i class="fa-regular fa-clock me-1 text-muted"></i>{{ $relation->created_at->format('Y-m-d H:i') }}</span>
                                </td>
                                <td data-label="{{ __('dashboard.action') }}" class="pe-md-4 text-end">
                                    <form action="{{ route('supplier.products-coupons.destroy', $relation->id) }}" method="POST" class="d-inline delete-form">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-outline-danger rounded-3 px-3 py-1 shadow-2xs fw-semibold">
                                            <i class="fa fa-trash me-1"></i> {{ __('dashboard.delete') }}
                                        </button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="text-center text-muted py-5 fw-semibold">
                                    <i class="fa-solid fa-circle-exclamation text-secondary fs-4 d-block mb-2"></i>
                                    {{ __('dashboard.no_relations_yet') }}
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<style>
    /* Products-Coupons Hero Banner (Certified Ideal Hero Pattern - Supplier) */
    .products-coupons-hero-banner {
        background: linear-gradient(135deg, #0f172a 0%, #1e293b 50%, #2563eb 100%);
        border-radius: 1.25rem;
        color: #ffffff;
        position: relative;
        overflow: hidden;
        box-shadow: 0 10px 30px rgba(15, 23, 42, 0.22);
        padding: 2.25rem 2rem;
        margin-bottom: 2rem;
    }

    .products-coupons-hero-banner::before {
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

    .products-coupons-hero-banner::after {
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
        .products-coupons-hero-banner {
            padding: 1.75rem 1.5rem;
        }
    }

    @media (max-width: 767.98px) {
        .products-coupons-hero-banner {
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
        .relations-table-responsive table.relations-table,
        .relations-table-responsive table.relations-table tbody,
        .relations-table-responsive table.relations-table tr,
        .relations-table-responsive table.relations-table td {
            display: block !important;
            width: 100% !important;
            box-sizing: border-box !important;
        }

        .relations-table-responsive table.relations-table thead {
            display: none !important;
        }

        .relations-table-responsive table.relations-table tbody tr {
            background: #ffffff !important;
            border: 1px solid #e2e8f0 !important;
            border-radius: 16px !important;
            margin-bottom: 1.25rem !important;
            padding: 0.85rem 1.15rem !important;
            box-shadow: 0 4px 14px rgba(0, 0, 0, 0.04) !important;
            transition: transform 0.2s ease, box-shadow 0.2s ease;
        }

        .relations-table-responsive table.relations-table tbody tr:hover {
            box-shadow: 0 8px 20px rgba(0, 0, 0, 0.08) !important;
        }

        .relations-table-responsive table.relations-table tbody td {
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

        .relations-table-responsive table.relations-table tbody td:last-child {
            border-bottom: none !important;
            justify-content: flex-end !important;
            gap: 0.5rem;
            padding-top: 1rem !important;
        }

        .relations-table-responsive table.relations-table tbody td::before {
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
        .relations-table-responsive table.relations-table tbody tr {
            display: grid !important;
            grid-template-columns: repeat(2, 1fr) !important;
            gap: 0.5rem 1.5rem !important;
            padding: 1.25rem !important;
        }

        .relations-table-responsive table.relations-table tbody td {
            border-bottom: 1px dashed #f1f5f9 !important;
        }

        .relations-table-responsive table.relations-table tbody td[data-label="الكوبون"], .relations-table-responsive table.relations-table tbody td[data-label="{{ __('dashboard.coupon') }}"] {
            grid-column: 1 / -1;
            border-bottom: 1px solid #e2e8f0 !important;
            padding-bottom: 0.5rem !important;
        }

        .relations-table-responsive table.relations-table tbody td[data-label="إجراء"], .relations-table-responsive table.relations-table tbody td[data-label="{{ __('dashboard.action') }}"] {
            grid-column: 1 / -1;
            border-bottom: none !important;
            justify-content: flex-end !important;
        }
    }

    /* Optimization for Desktop Screens > 1024px */
    @media (min-width: 1025px) {
        .relations-table th {
            font-size: 0.82rem;
            letter-spacing: 0.3px;
            padding: 0.9rem 0.75rem;
        }

        .relations-table td {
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

@push('scripts')
<script>
$(document).ready(function () {
    // تفعيل select2
    if ($.fn.select2) {
        $('.select2').select2({ dir: "rtl", width: '100%' });
    }

    // SweetAlert للحذف
    $('.delete-form').on('submit', function (e) {
        e.preventDefault();
        let form = this;
        if (typeof Swal !== 'undefined') {
            Swal.fire({
                title: "{{ __('dashboard.are_you_sure') }}",
                text: "{{ __('dashboard.relation_will_be_deleted') }}",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonText: "{{ __('dashboard.yes_delete_link') }}",
                cancelButtonText: "{{ __('dashboard.cancel') }}",
                confirmButtonColor: '#dc3545',
                cancelButtonColor: '#6c757d'
            }).then((result) => {
                if (result.isConfirmed) {
                    form.submit();
                }
            });
        } else {
            if (confirm('{{ __('dashboard.confirm_delete_relation') }}')) {
                form.submit();
            }
        }
    });
});
</script>
@endpush
