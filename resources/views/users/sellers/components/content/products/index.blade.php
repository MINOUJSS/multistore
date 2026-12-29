<style>
    #add_digital_dropzone {
        margin-top: 10px;
        height: 100px;
        width: 100px;
        cursor: pointer;
        border: 2px dashed #706c6cfd;
        border-radius: 5px;
        align-content: center;
        text-align: center;
        padding: 30px;
        transition: 0.3s;
    }

    #edit_digital_dropzone {
        margin-top: 10px;
        height: 100px;
        width: 100px;
        cursor: pointer;
        border: 2px dashed #706c6cfd;
        border-radius: 5px;
        align-content: center;
        text-align: center;
        padding: 30px;
        transition: 0.3s;
    }

    #add_digital_dropzone:hover {
        background: #f8f9fa;
    }

    #edit_digital_dropzone:hover {
        background: #f8f9fa;
    }

    #add_digitalPreview {
        margin-top: 10px;
        height: 100px !important;
        width: 100% !important;
    }

    #edit_digitalPreview {
        margin-top: 10px;
        height: 100px !important;
        width: 100% !important;
    }

    /* Table Containment: Prevent Table From Stretching Card or Breaking Page Layout */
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
    /* Products Hero Banner (Certified Ideal Hero Pattern - Seller) */
    .products-hero-banner {
        background: linear-gradient(135deg, #42042d 0%, #680847 48%, #8e0b62 100%);
        border-radius: 1.25rem;
        color: #ffffff;
        position: relative;
        overflow: hidden;
        box-shadow: 0 10px 30px rgba(91, 7, 62, 0.22);
        padding: 2.25rem 2rem;
        margin-bottom: 2rem;
    }

    .products-hero-banner::before {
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

    .products-hero-banner::after {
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
        .products-hero-banner {
            padding: 1.75rem 1.5rem;
        }
    }

    @media (max-width: 767.98px) {
        .products-hero-banner {
            padding: 1.35rem 1.15rem;
            border-radius: 1rem;
            margin-bottom: 1.5rem;
        }
    }
</style>
<div class="container-fluid py-3 px-3 px-md-4">
    <!-- Hero Welcome Banner -->
    <div class="products-hero-banner">
        <div class="row align-items-center position-relative" style="z-index: 2;">
            <div class="col-lg-8 mb-3 mb-lg-0">
                <div class="d-inline-flex flex-wrap align-items-center gap-2 px-3 py-1 rounded-pill bg-white text-dark small fw-semibold mb-3 shadow-sm">
                    <i class="fa-solid fa-boxes-stacked text-plum"></i>
                    <span>{{ __('dashboard.products_page_title') }}</span>
                    <span class="opacity-50">|</span>
                    <span class="text-muted fw-normal">{{ now()->locale(app()->getLocale())->translatedFormat('l, j F Y') }}</span>
                </div>
                <h1 class="fw-bold mb-2 text-white text-start fs-3 fs-md-2">
                    {{ __('dashboard.manage_products_store_title') }}
                </h1>
                <p class="text-white-50 mb-0 fs-6" style="max-width: 580px; line-height: 1.6;">
                    {{ __('dashboard.manage_products_store_desc') }}
                </p>
            </div>
            <div class="col-lg-4 text-lg-end">
                <div class="d-flex flex-wrap gap-2 justify-content-lg-end">
                    <button type="button"
                        class="btn btn-light text-dark fw-bold px-4 py-2 rounded-pill border-0 shadow-sm d-inline-flex align-items-center justify-content-center gap-2 w-100 w-lg-auto"
                        data-bs-toggle="modal" data-bs-target="#addModal" onclick="ClearValidationErrors();">
                        <i class="fas fa-plus text-plum"></i>
                        <span>{{ __('dashboard.add_new_product') }}</span>
                    </button>
                </div>
            </div>
        </div>
    </div>

    <!-- Digital Payment Methods Alert for Sellers -->
    @include('users.sellers.components.content.common.digital-payment-alert')

    <!-- Statistical Indicator Cards Grid -->
    <div class="row g-3 mb-4">
        <!-- 1. Total Products -->
        <div class="col-6 col-md-4 col-xl-2">
            <div class="card border-0 shadow-sm rounded-4 h-100 bg-white hover-lift transition-all">
                <div class="card-body p-3.5">
                    <div class="d-flex align-items-center justify-content-between mb-3">
                        <span class="avatar avatar-md rounded-3 bg-plum-subtle text-plum fw-bold">
                            <i class="fa-solid fa-boxes-stacked fs-5"></i>
                        </span>
                        <span class="badge bg-light text-secondary rounded-pill small">{{ __('dashboard.all') }}</span>
                    </div>
                    <h3 class="fw-bold mb-1 text-dark fs-4">{{ $productStats['total'] ?? $products->total() }}</h3>
                    <p class="text-muted small mb-0 fw-semibold">{{ __('dashboard.total_products') }}</p>
                </div>
            </div>
        </div>

        <!-- 2. Active Products -->
        <div class="col-6 col-md-4 col-xl-2">
            <div class="card border-0 shadow-sm rounded-4 h-100 bg-white hover-lift transition-all">
                <div class="card-body p-3.5">
                    <div class="d-flex align-items-center justify-content-between mb-3">
                        <span class="avatar avatar-md rounded-3 bg-success-subtle text-success fw-bold">
                            <i class="fa-solid fa-circle-check fs-5"></i>
                        </span>
                        <span class="badge bg-success-subtle text-success rounded-pill small">{{ __('dashboard.status_active') }}</span>
                    </div>
                    <h3 class="fw-bold mb-1 text-dark fs-4">{{ $productStats['active'] ?? 0 }}</h3>
                    <p class="text-muted small mb-0 fw-semibold">{{ __('dashboard.active_products') }}</p>
                </div>
            </div>
        </div>

        <!-- 3. Categories -->
        <div class="col-6 col-md-4 col-xl-2">
            <div class="card border-0 shadow-sm rounded-4 h-100 bg-white hover-lift transition-all">
                <div class="card-body p-3.5">
                    <div class="d-flex align-items-center justify-content-between mb-3">
                        <span class="avatar avatar-md rounded-3 bg-primary-subtle text-primary fw-bold">
                            <i class="fa-solid fa-tags fs-5"></i>
                        </span>
                        <span class="badge bg-primary-subtle text-primary rounded-pill small">{{ __('dashboard.categories_badge') }}</span>
                    </div>
                    <h3 class="fw-bold mb-1 text-dark fs-4">{{ $productStats['categories'] ?? count($categories) }}</h3>
                    <p class="text-muted small mb-0 fw-semibold">{{ __('dashboard.available_categories') }}</p>
                </div>
            </div>
        </div>

        <!-- 4. Physical Products -->
        <div class="col-6 col-md-4 col-xl-2">
            <div class="card border-0 shadow-sm rounded-4 h-100 bg-white hover-lift transition-all">
                <div class="card-body p-3.5">
                    <div class="d-flex align-items-center justify-content-between mb-3">
                        <span class="avatar avatar-md rounded-3 bg-info-subtle text-info fw-bold">
                            <i class="fa-solid fa-box-open fs-5"></i>
                        </span>
                        <span class="badge bg-info-subtle text-info rounded-pill small">{{ __('dashboard.physical_badge') }}</span>
                    </div>
                    <h3 class="fw-bold mb-1 text-dark fs-4">{{ $productStats['physical'] ?? 0 }}</h3>
                    <p class="text-muted small mb-0 fw-semibold">{{ __('dashboard.physical_products') }}</p>
                </div>
            </div>
        </div>

        <!-- 5. Digital Products -->
        <div class="col-6 col-md-4 col-xl-2">
            <div class="card border-0 shadow-sm rounded-4 h-100 bg-white hover-lift transition-all">
                <div class="card-body p-3.5">
                    <div class="d-flex align-items-center justify-content-between mb-3">
                        <span class="avatar avatar-md rounded-3 bg-secondary-subtle text-secondary fw-bold">
                            <i class="fa-solid fa-file-arrow-down fs-5"></i>
                        </span>
                        <span class="badge bg-secondary-subtle text-secondary rounded-pill small">{{ __('dashboard.digital_badge') }}</span>
                    </div>
                    <h3 class="fw-bold mb-1 text-dark fs-4">{{ $productStats['digital'] ?? 0 }}</h3>
                    <p class="text-muted small mb-0 fw-semibold">{{ __('dashboard.digital_products') }}</p>
                </div>
            </div>
        </div>

        <!-- 6. Out of stock -->
        <div class="col-6 col-md-4 col-xl-2">
            <div class="card border-0 shadow-sm rounded-4 h-100 bg-white hover-lift transition-all">
                <div class="card-body p-3.5">
                    <div class="d-flex align-items-center justify-content-between mb-3">
                        <span class="avatar avatar-md rounded-3 bg-warning-subtle text-warning fw-bold">
                            <i class="fa-solid fa-triangle-exclamation fs-5"></i>
                        </span>
                        <span class="badge bg-warning-subtle text-warning rounded-pill small">{{ __('dashboard.stock_badge') }}</span>
                    </div>
                    <h3 class="fw-bold mb-1 text-dark fs-4">{{ $productStats['out_of_stock'] ?? 0 }}</h3>
                    <p class="text-muted small mb-0 fw-semibold">{{ __('dashboard.low_or_out_of_stock') }}</p>
                </div>
            </div>
        </div>
    </div>

    <!-- Filter Control Panel -->
    <div class="card border-0 shadow-sm rounded-4 mb-4 bg-white">
        <div class="card-body p-3.5 p-md-4">
            <div class="row g-2 g-md-3">
                <div class="col-12 col-sm-6 col-md-3">
                    <label class="form-label fw-semibold text-secondary small">
                        <i class="fa-solid fa-tags me-1 text-plum"></i> {{ __('dashboard.category_filter') }}
                    </label>
                    <select id="categoryFilter" class="form-select rounded-3 border-light-subtle shadow-none">
                        <option value="">{{ __('dashboard.all_categories') }}</option>
                        @foreach ($categories as $category)
                            @if ($category)
                                <option value="{{ $category->id }}">{{ $category->name }}</option>
                            @endif
                        @endforeach
                    </select>
                </div>
                <div class="col-12 col-sm-6 col-md-3">
                    <label class="form-label fw-semibold text-secondary small">
                        <i class="fa-solid fa-filter me-1 text-plum"></i> {{ __('dashboard.status') }}
                    </label>
                    <select id="statusFilter" class="form-select rounded-3 border-light-subtle shadow-none">
                        <option value="all">{{ __('dashboard.all_statuses') }}</option>
                        <option value="active">{{ __('dashboard.status_active') }}</option>
                        <option value="inactive">{{ __('dashboard.status_inactive') }}</option>
                    </select>
                </div>
                <div class="col-12 col-md-4">
                    <label class="form-label fw-semibold text-secondary small">
                        <i class="fa-solid fa-magnifying-glass me-1 text-plum"></i> {{ __('dashboard.direct_search') }}
                    </label>
                    <input id="searchFilter" type="text"
                        class="form-control rounded-3 border-light-subtle shadow-none"
                        placeholder="{{ __('dashboard.search_products_placeholder') }}">
                </div>
                <div class="col-12 col-md-2 d-flex align-items-end mt-2 mt-md-0">
                    <button id="searchBtn"
                        class="btn btn-seller-primary w-100 rounded-3 fw-bold shadow-sm d-flex align-items-center justify-content-center gap-2 py-2">
                        <i class="fa-solid fa-magnifying-glass"></i>
                        <span>{{ __('dashboard.search_btn') }}</span>
                    </button>
                </div>
            </div>
        </div>
    </div>

    <!-- Products Table Container -->
    <div class="card border-0 shadow-sm rounded-4 overflow-hidden mb-4 bg-white">
        <div
            class="card-header bg-white border-0 py-3.5 px-3 px-md-4 d-flex flex-wrap align-items-center justify-content-between gap-2 border-bottom border-light">
            <div class="d-flex flex-wrap align-items-center gap-2">
                <span class="avatar avatar-md rounded-3 bg-plum-subtle text-plum fw-bold me-1"
                    style="width: 38px; height: 38px; display: inline-flex; align-items: center; justify-content: center;">
                    <i class="fa-solid fa-boxes-stacked fs-6"></i>
                </span>
                <h5 class="fw-bold mb-0 text-dark fs-6">{{ __('dashboard.store_products_list') }}</h5>
                <button id="bulkDeleteBtn"
                    class="btn btn-danger btn-sm d-none shadow-sm fw-semibold ms-2 rounded-pill px-3 py-1">
                    <i class="fas fa-trash me-1"></i> {{ __('dashboard.delete_selected') }} (<span id="selectedCount">0</span>)
                </button>
            </div>
            <span class="badge bg-light text-dark border px-3 py-1.5 rounded-pill small fw-semibold">
                <i class="fa-solid fa-layer-group me-1 text-plum"></i> {{ __('dashboard.total_displayed_products', ['count' => $products->count()]) }}
            </span>
        </div>
        <div class="card-body p-0 p-md-3">
            <div class="table-responsive products-table-responsive custom-table-scroll">
                <table class="table table-hover align-middle mb-0 products-table">
                    <thead class="bg-light-subtle text-secondary small text-uppercase fw-bold border-bottom">
                        <tr>
                            <th width="40" class="ps-4"><input type="checkbox" id="selectAllProducts"
                                    class="form-check-input"></th>
                            <th class="text-nowrap">{{ __('dashboard.image') }}</th>
                            <th class="text-nowrap">{{ __('dashboard.product_name') }}</th>
                            <th class="text-nowrap">{{ __('dashboard.category_filter') }}</th>
                            <th class="text-nowrap">{{ __('dashboard.price') }}</th>
                            <th class="text-nowrap">{{ __('dashboard.cost') }}</th>
                            <th class="text-nowrap">{{ __('dashboard.stock') }}</th>
                            <th class="text-nowrap">{{ __('dashboard.product_type') }}</th>
                            <th class="text-nowrap">{{ __('dashboard.free_shipping') }}</th>
                            <th class="text-nowrap">{{ __('dashboard.status') }}</th>
                            <th class="pe-4 text-end text-nowrap">{{ __('dashboard.actions') }}</th>
                        </tr>
                    </thead>
                    <tbody id="productList">
                        @foreach ($products as $product)
                            <tr>
                                <td data-label="{{ __('dashboard.select_label') }}" class="ps-md-4"><input type="checkbox"
                                        class="form-check-input product-checkbox" value="{{ $product->id }}"></td>
                                <td data-label="{{ __('dashboard.image') }}">
                                    @if ($product->image)
                                        <img src="{{ asset($product->image) }}" alt="Product"
                                            class="rounded-3 border shadow-2xs product-thumb-img" width="48"
                                            height="48" style="object-fit: cover;">
                                    @else
                                        <div class="avatar avatar-md rounded-3 bg-light text-secondary fw-bold">
                                            <i class="fa-solid fa-box"></i>
                                        </div>
                                    @endif
                                </td>
                                <td data-label="{{ __('dashboard.product_name') }}" style="max-width: 220px;">
                                    <span class="fw-bold text-dark d-inline-block text-truncate align-middle fs-6"
                                        style="max-width: 200px;" title="{{ $product->name }}">
                                        {{ \Illuminate\Support\Str::limit($product->name, 35, '...') }}
                                    </span>
                                </td>
                                <td data-label="{{ __('dashboard.category_filter') }}"><span
                                        class="badge bg-light text-dark border fw-semibold px-2.5 py-1.5 rounded-3"><i
                                            class="fa-solid fa-tag me-1 text-plum"></i>{{ get_seller_product_category($product->id) }}</span>
                                </td>
                                <td data-label="{{ __('dashboard.price') }}"><span
                                        class="fw-bold text-plum fs-6">{{ get_seller_product_price($product->id) }}</span>
                                </td>
                                @if ($product->product_type == 'physical')
                                    <td data-label="{{ __('dashboard.cost') }}"><span
                                            class="text-secondary fw-semibold">{{ $product->cost }}</span></td>
                                    <td data-label="{{ __('dashboard.stock') }}"><span
                                            class="badge {{ $product->qty > 0 ? 'bg-info-subtle text-info border border-info' : 'bg-warning-subtle text-warning border border-warning' }} rounded-pill px-2.5 py-1 fw-bold"><i
                                                class="fa-solid fa-cubes me-1"></i>{{ $product->qty }}</span>
                                    </td>
                                @else
                                    <td data-label="{{ __('dashboard.cost') }}"><span class="text-muted small">{{ __('dashboard.no_cost') }}</span></td>
                                    <td data-label="{{ __('dashboard.stock') }}"><span
                                            class="badge bg-secondary-subtle text-secondary rounded-pill px-2.5 py-1 fw-bold">{{ __('dashboard.unlimited') }}</span></td>
                                @endif
                                <td data-label="{{ __('dashboard.product_type') }}"><span
                                        class="badge bg-light text-secondary border px-2.5 py-1 rounded-3 fw-semibold">{{ $product->product_type == 'physical' ? 'مادي' : 'رقمي' }}</span>
                                </td>
                                <td data-label="{{ __('dashboard.free_shipping') }}">{!! seller_p_has_free_shipping($product->id) == 'نعم'
                                    ? '<span class="badge bg-success-subtle text-success border border-success px-2.5 py-1 rounded-pill fw-bold"><i class="fa-solid fa-truck-fast me-1"></i>نعم</span>'
                                    : '<span class="badge bg-light text-muted border px-2.5 py-1 rounded-pill fw-medium">' . __('dashboard.no') . '</span>' !!}</td>
                                <td data-label="{{ __('dashboard.status') }}"><span
                                        class="badge {{ $product->status == 'active' ? 'bg-success-subtle text-success border border-success' : 'bg-danger-subtle text-danger border border-danger' }} px-3 py-1.5 rounded-pill fw-bold"><i
                                            class="fa-solid {{ $product->status == 'active' ? 'fa-circle-check' : 'fa-circle-xmark' }} me-1"></i>{{ $product->status == 'active' ? __('dashboard.status_active') : __('dashboard.status_inactive') }}</span>
                                </td>
                                <td data-label="{{ __('dashboard.actions') }}" class="pe-md-4 text-end">
                                    <button type="button"
                                        class="btn btn-sm btn-outline-purple rounded-3 manage-landing-pages px-2.5 py-1 me-1 shadow-2xs fw-semibold"
                                        data-product-id="{{ $product->id }}"
                                        data-product-name="{{ $product->name }}"
                                        title="{{ __('dashboard.landing_pages_tooltip') }}">

                                        <i class="fa-solid fa-wand-magic-sparkles me-1 text-purple"></i> {{ __('dashboard.landing_pages') }}
                                    </button>
                                    <button value="{{ $product->id }}"
                                        class="btn btn-sm btn-outline-plum rounded-3 editproduct px-2.5 py-1 me-1 shadow-2xs fw-semibold"
                                        data-bs-toggle="modal" data-bs-target="#editModal">
                                        <i class="fas fa-edit me-1"></i> {{ __('dashboard.edit') }}
                                    </button>
                                    <button
                                        class="btn btn-sm btn-outline-danger rounded-3 delete-product px-2.5 py-1 shadow-2xs fw-semibold"
                                        value="{{ $product->id }}" data-id="{{ $product->id }}">
                                        <i class="fas fa-trash me-1"></i> {{ __('dashboard.delete') }}
                                    </button>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            @if ($products->hasPages())
                <div class="p-4 border-top border-light d-flex justify-content-center">
                    {{ $products->links('vendor.pagination.dashboard-pagination') }}
                </div>
            @endif
        </div>
    </div>

    <style>
        /* ================================
           PURE CSS RESPONSIVE TABLE PROTOCOL (SAFE-UI-STYLING SKILL)
           Targeting screens up to 1024.98px (Tablets / iPad / 1024px displays)
           ================================ */
        @media (max-width: 1024.98px) {

            .products-table-responsive table.products-table,
            .products-table-responsive table.products-table tbody,
            .products-table-responsive table.products-table tr,
            .products-table-responsive table.products-table td {
                display: block !important;
                width: 100% !important;
                box-sizing: border-box !important;
            }

            .products-table-responsive table.products-table thead {
                display: none !important;
            }

            .products-table-responsive table.products-table tbody tr {
                background: #ffffff !important;
                border: 1px solid #e2e8f0 !important;
                border-radius: 16px !important;
                margin-bottom: 1.25rem !important;
                padding: 0.85rem 1.15rem !important;
                box-shadow: 0 4px 14px rgba(0, 0, 0, 0.04) !important;
                transition: transform 0.2s ease, box-shadow 0.2s ease;
            }

            .products-table-responsive table.products-table tbody tr:hover {
                box-shadow: 0 8px 20px rgba(0, 0, 0, 0.08) !important;
            }

            .products-table-responsive table.products-table tbody td {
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

            .products-table-responsive table.products-table tbody td:last-child {
                border-bottom: none !important;
                justify-content: flex-end !important;
                gap: 0.5rem;
                padding-top: 1rem !important;
            }

            .products-table-responsive table.products-table tbody td::before {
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
            .products-table-responsive table.products-table tbody tr {
                display: grid !important;
                grid-template-columns: repeat(2, 1fr) !important;
                gap: 0.5rem 1.5rem !important;
                padding: 1.25rem !important;
            }

            .products-table-responsive table.products-table tbody td {
                border-bottom: 1px dashed #f1f5f9 !important;
            }

            .products-table-responsive table.products-table tbody td[data-label="{{ __('dashboard.select_label') }}"] {
                grid-column: 1 / -1;
                border-bottom: 1px solid #e2e8f0 !important;
                padding-bottom: 0.5rem !important;
            }

            .products-table-responsive table.products-table tbody td[data-label="{{ __('dashboard.actions') }}"] {
                grid-column: 1 / -1;
                border-bottom: none !important;
                justify-content: flex-end !important;
            }
        }

        /* Optimization for Desktop Screens > 1024px */
        @media (min-width: 1025px) {
            .products-table th {
                font-size: 0.82rem;
                letter-spacing: 0.3px;
                padding: 0.9rem 0.75rem;
            }

            .products-table td {
                /* padding: 0.85rem 0.75rem; */
                font-size: 0.875rem;
            }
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

        .bg-plum-subtle {
            background-color: rgba(164, 12, 114, 0.1);
        }

        .text-plum {
            color: #a40c72 !important;
        }

        .btn-seller-primary {
            background: linear-gradient(135deg, #a40c72 0%, #85095c 100%);
            color: #ffffff;
            border: none;
        }

        .btn-seller-primary:hover {
            background: linear-gradient(135deg, #85095c 0%, #660646 100%);
            color: #ffffff;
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

        .bg-seller-header {
            background: linear-gradient(135deg, #a40c72 0%, #790b54 100%) !important;
            color: #ffffff !important;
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

        .btn-outline-plum {
            color: #a40c72 !important;
            border-color: #a40c72 !important;
        }

        .btn-outline-plum:hover {
            background-color: #a40c72 !important;
            color: #ffffff !important;
        }
    </style>

    {{-- add product modela  --}}


    <!-- add product attribut Modal -->
    <div class="modal fade" id="addProductAttributModal" tabindex="-1" aria-labelledby="addAtrributModalLabel"
        aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="exampleModalLabel">{{ __('dashboard.add_attribute_title') }}</h5>
                    <div id="modalButtonContainer" style="position: absolute;left:0;margin-left:15px;"></div>
                </div>
                <div class="modal-body">
                    <form id="attributeForm" method="post">
                        @csrf
                        <div class="col-md-12">
                            <label for="attribute_name" class="form-label">{{ __('dashboard.attribute_name') }}</label>
                            <input type="text" class="form-control" id="attribute_name" name="attribute_name"
                                placeholder="{{ __('dashboard.attribute_name_placeholder') }}">
                            <span class="text-danger error-atrribute_name"></span>
                        </div>
                    </form>
                </div>
                <div class="modal-footer">
                    {{-- <button type="button" class="btn btn-secondary" data-bs-dismiss="modal" id="cancel_atrribute">إلغاء</button> --}}
                    <button type="button" class="btn btn-secondary" data-bs-toggle="modal"
                        data-bs-target="#editModal">{{ __('dashboard.cancel') }}</button>
                    <button type="button" class="btn btn-seller-primary" id="save_atrribute" data-bs-toggle="modal"
                        data-bs-target="#editModal">{{ __('dashboard.save') }}</button>
                </div>
            </div>
        </div>
    </div>

    <!-- add product Modal -->
    <div class="modal fade" id="addModal" tabindex="-1" aria-labelledby="addModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="addModalLabel">{{ __('dashboard.add_product_title') }}</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <!--start-->
                    <div id="addFormErrors"></div>
                    <form id="addForm" method="POST" enctype="application/x-www-form-urlencoded" class="row g-3">
                        @csrf
                        <div class="col-12 bg-seller-header rounded p-2 text-center">{{ __('dashboard.product_info_section') }}</div>
                        <input type="hidden" name="add_product_id" id="add_product_id">
                        <div class="col-md-6">
                            <label for="add_inputProductType" class="form-label">{{ __('dashboard.product_type') }}</label>
                            <select id="add_inputProductType" class="form-select" name="add_product_type">
                                <option value="physical" id="add_product_type_physical">{{ __('dashboard.physical_badge') }}</option>
                                <option value="digital" id="add_product_type_digital">{{ __('dashboard.digital_badge') }}</option>
                            </select>
                            <span class="text-danger error-product_type"></span>
                        </div>
                        <div class="col-md-6">
                            <label for="add_product_name" class="form-label">{{ __('dashboard.product_name') }}</label>
                            <input type="text" class="form-control" id="add_product_name"
                                name="add_product_name">
                            <span class="text-danger error-add_product_name error-validation"></span>
                        </div>
                        <div class="col-md-6">
                            <label for="inputCategory" class="form-label">{{ __('dashboard.categories_badge') }}</label>
                            <select id="add_inputCategory" class="form-select" name="add_product_category">
                                <option value="null"selected>{{ __('dashboard.select_category') }}</option>
                                @foreach ($categories as $category)
                                    <option value="{{ $category->id }}" id="add_p_cat_{{ $category->id }}">
                                        {{ $category->name }}</option>
                                @endforeach
                            </select>
                            <span class="text-danger error-add_product_category error-validation"></span>
                        </div>
                        <div class="col-md-6">
                            <label for="inputCost" class="form-label">{{ __('dashboard.cost') }}</label>
                            <input type="text" class="form-control" id="add_inputCost" name="add_product_cost"
                                required>
                            <span class="text-danger error-add_product_cost error-validation"></span>
                        </div>
                        <div class="col-md-6">
                            <label for="inputPrice" class="form-label">{{ __('dashboard.price') }}</label>
                            <input type="text" class="form-control" id="add_inputPrice" name="add_product_price"
                                required>
                            <span class="text-danger error-add_product_price error-validation"></span>
                        </div>
                        <div class="col-md-6">
                            <label for="inputQty" class="form-label">{{ __('dashboard.available_quantity') }}</label>
                            <input type="text" class="form-control" id="add_inputQty" name="add_product_qty"
                                required>
                            <span class="text-danger error-add_product_qty error-validation"></span>
                        </div>
                        {{-- <div class="col-md-6">
                            <label for="inputMiniQty" class="form-label">{{ __('dashboard.min_order_qty') }}</label> --}}
                        <input type="hidden" class="form-control" id="add_inputMinQty" name="add_product_min_qty"
                            required value="1">
                        {{-- <span class="text-danger error-add_product_min_qty error-validation"></span>
                        </div> --}}
                        <div class="col-md-6">
                            <label for="inputMiniQty" class="form-label">{{ __('dashboard.product_rating') }}</label>
                            <input type="number" class="form-control" id="add_inputReview"
                                name="add_product_review" value="5" min="1" max="5">
                            <span class="text-danger error-add_product_review error-validation"></span>
                        </div>
                        <div class="col-md-6">
                            <label for="inputCondition" class="form-label">{{ __('dashboard.product_condition') }}</label>
                            <select id="add_inputCondition" class="form-select" name="add_product_condition">
                                <option value="new" id="add_product_status_new">{{ __('dashboard.condition_new') }}</option>
                                <option value="used" id="add_product_status_used">{{ __('dashboard.condition_used') }}</option>
                                <option value="refurbished" id="add_product_status_refurbished">{{ __('dashboard.condition_refurbished') }}</option>
                                <option value="old" id="add_product_status_old">{{ __('dashboard.condition_old') }}</option>
                            </select>
                            <span class="text-danger error-add_product_condition error-validation"></span>
                        </div>

                        <div class="col-md-3">
                            <div class="form-check form-switch">
                                <input class="form-check-input" name="add_free_shipping" id="add_free_shipping"
                                    type="checkbox" checked>
                                <label class="form-check-label" for="add_free_shipping">{{ __('dashboard.free_shipping') }}</label>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="form-check form-switch">
                                <input class="form-check-input" name="add_status" id="add_product_status"
                                    type="checkbox" checked>
                                <label class="form-check-label" for="add_product_status">{{ __('dashboard.show_product_toggle') }}</label>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="form-check form-switch">
                                <input class="form-check-input" name="add_show_in_marketplace" id="add_show_in_marketplace"
                                    type="checkbox" checked>
                                <label class="form-check-label" for="add_show_in_marketplace">{{ __('dashboard.show_in_marketplace') }}</label>
                            </div>
                        </div>
                        <div class="col-12 bg-seller-header rounded p-2 text-center">{{ __('dashboard.image_and_gallery') }}</div>
                        <div class="col-md-6">
                            <ul class="p-3" style="float:right;">
                                <li>
                                    {{ __('dashboard.main_image') }}
                                </li>
                                <li>{{ __('dashboard.image_dimension_hint') }}</li>
                                <li>{{ __('dashboard.image_size_hint') }}</li>

                            </ul>
                            <div id="add_dropzone" onclick="add_browsdialog()" onchange="add_previewLogo(event)">
                                <i class="fa fa-cloud-upload"></i>
                                <input type="file" name="add_image"class="form-control" id="add_product_image"
                                    accept="image/*" style="display: none;">
                            </div>
                        </div>
                        {{-- <div class="col-12"> --}}
                        {{-- <span class="text-danger error-add_image error-validation"></span> --}}
                        {{-- </div>              --}}
                        <div class=" col-md-6">
                            <div id="add_logoPreview" class="preview"
                                style="background-size: contain; background-repeat: no-repeat;">
                            </div>
                            <span class="text-danger error-add_image error-validation"></span>
                        </div>
                        <hr>
                        <h5 class="mb-3 text-center">{{ __('dashboard.additional_images') }}</h5>
                        <div class="col-md-12">
                            <div id="add_multi_image" class="dropzone dragover" onclick="add_browsdialogmultifile()">
                                <i class="fa fa-cloud-upload"></i>
                                <input type="file" name="add_images[]"class="form-control" id="add_product_images"
                                    accept="image/*" multiple style="display: none;">
                            </div>
                            <span class="text-danger error-add_product_images error-validation"></span>
                            <div class=" col-md-12">
                                <div class="add_images_container" id="add_images_container">

                                </div>
                            </div>
                        </div>
                        <section id="digital_file_section" style="display: none;">
                            <div class="col-12 bg-seller-header rounded p-2 text-center">{{ __('dashboard.digital_file_section') }}</div>
                            <div class="row">
                                <div class="col-md-12">
                                    <ul class="p-3" style="float:right;">
                                        <li>{{ __('dashboard.main_digital_file') }}</li>
                                        <li>{{ __('dashboard.allowed_formats') }}</li>
                                        <li>{{ __('dashboard.max_file_size') }}</li>
                                    </ul>

                                    <div id="add_digital_dropzone1" onclick="add_browsDigitalFile()"
                                        onchange="add_previewDigitalFile(event)">
                                        {{-- <i class="fa fa-cloud-upload"></i> --}}
                                        <input type="file" name="add_digital_file" class="form-control"
                                            id="addDigitalFile" accept=".zip,.pdf,.mp4" style="display: none;">
                                        <input type="hidden" name="digital_temp_id" id="add_digital_temp_id">
                                    </div>
                                </div>

                                {{-- <div class="col-md-6">
                            <div id="add_digitalPreview" class="preview"
                                style="display:flex; align-items:center; justify-content:center; height:150px; border:1px dashed #ccc;">
                                <span>{{ __('dashboard.no_file_chosen') }}</span>
                            </div>
                            <span class="text-danger error-add_digital_file error-validation"></span>
                        </div>
                        </div> --}}
                        </section>

                        <div class="col-12 bg-seller-header rounded p-2 text-center">{{ __('dashboard.product_videos') }}</div>
                        <div class="container mb-5">
                            <div class="d-flex justify-content-center m-3"><a class="btn btn-seller-primary"
                                    id="add_add_video"><i class="fa fa-add"></i></a></div>
                            <div class="container" id="add_product_video">
                                <!---->

                                <!---->
                            </div>
                        </div>
                        <section id="add_attribute_color_section">

                            <div class="col-12 bg-seller-header rounded p-2 text-center">{{ __('dashboard.product_attributes') }}</div>
                            <div class="container mb-5">
                                <div class="d-flex justify-content-center m-3"><a class="btn btn-seller-primary"
                                        data-bs-toggle="modal" data-bs-target="#addProductAttributModal"
                                        onclick="returnToForm('addForm')"><i class="fa fa-add"></i>{{ __('dashboard.add_new_attribute') }}</a>
                                </div>
                                <div class="d-flex justify-content-center m-3"><a class="btn btn-seller-primary"
                                        id="add_add_attribute"><i class="fa fa-add"></i></a></div>
                                <div class="container" id="add_product_attribute">
                                    <!---->

                                    <!---->
                                </div>
                            </div>

                            <div class="col-12 bg-seller-header rounded p-2 text-center">{{ __('dashboard.product_colors') }}</div>
                            <div class="container mb-5">
                                <div class="d-flex justify-content-center m-3"><a class="btn btn-seller-primary"
                                        id="add_add_variation"><i class="fa fa-add"></i></a></div>
                                <div class="container" id="add_product_variation">
                                </div>
                            </div>

                        </section>

                        <div class="col-12 bg-seller-header rounded p-2 text-center">{{ __('dashboard.product_discounts') }}</div>
                        <div class="container mb-5">
                            <div class="d-flex justify-content-center m-3"><a class="btn btn-seller-primary"
                                    id="add_add_discount" onclick="add_add_discount();"><i
                                        class="fa fa-add"></i></a>
                            </div>
                            <div class="container" id="add_product_discount">
                            </div>
                        </div>

                        <section id="add_offers_section">
                            <div class="col-12 bg-seller-header rounded p-2 text-center">{{ __('dashboard.product_quantity_offers') }}</div>
                            <div class="container mb-5">
                                <div class="d-flex justify-content-center m-3">
                                    <button type="button" class="btn btn-seller-primary" id="btn_add_product_offer" onclick="addProductOfferRow('add')">
                                        <i class="fa fa-add me-1"></i> {{ __('dashboard.add_quantity_offer') }}
                                    </button>
                                </div>
                                <div class="container" id="add_product_offers_container"></div>
                            </div>
                        </section>

                        <div class="col-12 bg-seller-header rounded p-2 text-center">{{ __('dashboard.product_description_section') }}</div>
                        <div class="col-12">
                            <label for="add_inputShortDescription" class="form-label">{{ __('dashboard.short_description') }}</label>
                            <textarea class="form-control" name="add_product_short_description" rows="5" id="add_inputShortDescription"></textarea>
                            <span class="text-danger error-add_product_short_description error-validation"></span>
                        </div>
                        <!--    -->
                        <div class="col-12 mb-5 pb-5">
                            <label for="add_inputDescription" class="form-label">{{ __('dashboard.full_description') }}</label>
                            <input type="hidden" name="add_product_description" id="add_product_description">
                            <!-- Create the editor container -->
                            <div class="" id="add_editor">
                            </div>
                            <span class="text-danger error-add_product_description error-validation"></span>
                        </div>
                    </form>
                    <!--end-->
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">{{ __('dashboard.cancel') }}</button>
                    <button type="button" class="btn btn-seller-primary" id="save_product">{{ __('dashboard.save') }}</button>
                </div>
            </div>
        </div>
    </div>

    <!-- edit product Modal -->
    <div class="modal fade" id="editModal" tabindex="-1" aria-labelledby="editModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="exampleModalLabel">{{ __('dashboard.edit_product_title') }}</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <div id="editModalLoader" class="d-none text-center py-5">
                        <div class="spinner-border mb-3" role="status" style="width: 2.75rem; height: 2.75rem; color: #a40c72;">
                            <span class="visually-hidden">{{ __('dashboard.loading_data') }}</span>
                        </div>
                        <p class="text-muted fw-semibold mb-0">{{ __('dashboard.loading_data') }}</p>
                    </div>
                    <div id="editFormErrors"></div>
                    <form id="editForm" method="POST" enctype="application/x-www-form-urlencoded" class="row g-3">
                        @csrf
                        <div class="col-12 bg-seller-header rounded p-2 text-center">{{ __('dashboard.product_info_section') }}</div>
                        <input type="hidden" name="product_id" id="product_id">
                        <div class="col-md-6">
                            <label for="edit_inputProductType" class="form-label">{{ __('dashboard.product_type') }}</label>
                            <select id="edit_inputProductType" class="form-select" name="product_type">
                                <option value="physical" id="edit_product_type_physical">{{ __('dashboard.physical_badge') }}</option>
                                <option value="digital" id="edit_product_type_digital">{{ __('dashboard.digital_badge') }}</option>
                            </select>
                            <span class="text-danger error-product_type"></span>
                        </div>
                        <div class="col-md-6">
                            <label for="product_name" class="form-label">{{ __('dashboard.product_name') }}</label>
                            <input type="text" class="form-control" id="product_name" name="product_name">
                            <span class="text-danger error-product_name"></span>
                        </div>
                        <div class="col-md-6">
                            <label for="inputCategory" class="form-label">{{ __('dashboard.categories_badge') }}</label>
                            <select id="inputCategory" class="form-select" name="product_category">
                                {{-- <option value="null"selected>{{ __('dashboard.select_category') }}</option> --}}
                                @foreach ($categories as $category)
                                    <option value="{{ $category->id }}" id="p_cat_{{ $category->id }}">
                                        {{ $category->name }}</option>
                                @endforeach
                            </select>
                            <span class="text-danger error-product_category"></span>
                        </div>
                        <div class="col-md-6">
                            <label for="inputCost" class="form-label">{{ __('dashboard.cost') }}</label>
                            <input type="text" class="form-control" id="edit_inputCost" name="product_cost"
                                required>
                            <span class="text-danger error-product_cost"></span>
                        </div>
                        <div class="col-md-6">
                            <label for="inputPrice" class="form-label">{{ __('dashboard.price') }}</label>
                            <input type="text" class="form-control" id="inputPrice" name="product_price"
                                required>
                            <span class="text-danger error-product_price"></span>
                        </div>
                        <div class="col-md-6">
                            <label for="inputQty" class="form-label">{{ __('dashboard.available_quantity') }}</label>
                            <input type="text" class="form-control" id="edit_inputQty" name="product_qty"
                                required>
                            <span class="text-danger error-product_qty"></span>
                        </div>
                        <div class="col-md-6" style="display: none;">
                            <label for="inputMiniQty" class="form-label">{{ __('dashboard.min_order_qty') }}</label>
                            <input type="text" class="form-control" id="edit_inputMinQty" name="product_min_qty"
                                required>
                            <span class="text-danger error-product_min_qty"></span>
                        </div>
                        <div class="col-md-6">
                            <label for="inputMiniQty" class="form-label">{{ __('dashboard.product_rating') }}</label>
                            <input type="number" class="form-control" id="inputReview" name="product_review"
                                min="1" max="5">
                            <span class="text-danger error-product_review error-validation"></span>
                        </div>
                        <div class="col-md-6">
                            <label for="edit_inputCondition" class="form-label">{{ __('dashboard.product_condition') }}</label>
                            <select id="edit_inputCondition" class="form-select" name="product_condition">
                                <option value="new" id="edit_product_status_new">{{ __('dashboard.condition_new') }}</option>
                                <option value="used" id="edit_product_status_used">{{ __('dashboard.condition_used') }}</option>
                                <option value="refurbished" id="edit_product_status_refurbished">{{ __('dashboard.condition_refurbished') }}</option>
                                <option value="old" id="edit_product_status_old">{{ __('dashboard.condition_old') }}</option>
                            </select>
                            <span class="text-danger error-product_category"></span>
                        </div>

                        <div class="col-md-3">
                            <div class="form-check form-switch">
                                <input class="form-check-input" name="free_shipping" id="edit_free_shipping"
                                    type="checkbox" checked>
                                <label class="form-check-label" for="edit_free_shipping">{{ __('dashboard.free_shipping') }}</label>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="form-check form-switch">
                                <input class="form-check-input" name="status" id="product_status" type="checkbox"
                                    checked>
                                <label class="form-check-label" for="product_status">{{ __('dashboard.show_product_toggle') }}</label>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="form-check form-switch">
                                <input class="form-check-input" name="show_in_marketplace" id="edit_show_in_marketplace" type="checkbox"
                                    checked>
                                <label class="form-check-label" for="edit_show_in_marketplace">{{ __('dashboard.show_in_marketplace') }}</label>
                            </div>
                        </div>
                        <div class="col-12 bg-seller-header rounded p-2 text-center">{{ __('dashboard.image_and_gallery') }}</div>
                        <div class="col-md-6">
                            <ul class="p-3" style="float:right;">
                                <li>
                                    {{ __('dashboard.main_image') }}
                                </li>
                                <li>{{ __('dashboard.image_dimension_hint') }}</li>
                                <li>{{ __('dashboard.image_size_hint') }}</li>

                            </ul>
                            <div id="dropzone" onclick="browsdialog()" onchange="previewLogo(event)">
                                <i class="fa fa-cloud-upload"></i>
                                <input type="file" name="image"class="form-control" id="product_image"
                                    accept="image/*" style="display: none;">
                            </div>
                            <span class="text-danger error-product_image"></span>
                        </div>
                        <div class=" col-md-6">
                            <div id="logoPreview" class="preview"
                                style="background-size: contain; background-repeat: no-repeat;">
                            </div>
                        </div>
                        <hr>
                        <h5 class="mb-3 text-center">{{ __('dashboard.additional_images') }}</h5>
                        <div class="col-md-12">
                            <div id="multi_image" class="dropzone dragover" onclick="browsdialogmultifile()">
                                <i class="fa fa-cloud-upload"></i>
                                <input type="file" name="images[]"class="form-control" id="product_images"
                                    accept="image/*" multiple style="display: none;">
                            </div>
                            <span class="text-danger error-product_images"></span>
                            <div class=" col-md-12">
                                <div class="images_container" id="images_container">
                                    {{-- <div class="image">
                      <img src="{{asset('asset/site/defaulte/img/cta-bg.jpg')}}" alt="image">
                        <span>&times</span>
                    </div>
                    <div class="image">
                    <img src="{{asset('asset/site/defaulte/img/cta-bg.jpg')}}" alt="image">
                      <span>&times</span>
                    </div> --}}
                                </div>
                            </div>
                        </div>
                        <section id="edit_digital_file_section" style="display: none;">
                            <div class="col-12 bg-seller-header rounded p-2 text-center mb-3">{{ __('dashboard.digital_file_section') }}</div>
                            <div class="row g-3">
                                <!-- بطاقة معلومات الملف الرقمي الحالي واختبار التحميل -->
                                <div class="col-md-6">
                                    <div class="card h-100 border shadow-sm rounded-3 overflow-hidden bg-white" id="edit_digital_file_card_container">
                                        <div class="card-header bg-light py-2 px-3 d-flex align-items-center justify-content-between border-bottom">
                                            <span class="fw-bold text-dark small d-flex align-items-center gap-2">
                                                <i class="fa-solid fa-file-shield text-primary"></i>
                                                <span>{{ __('dashboard.current_digital_file_info') }}</span>
                                            </span>
                                            <span id="edit_digital_status_badge" class="badge bg-success-subtle text-success border border-success-subtle rounded-pill px-2 py-1 small">
                                                <i class="fa-solid fa-check-circle me-1"></i> {{ __('dashboard.available') }}
                                            </span>
                                        </div>

                                        <div class="card-body p-3 text-start">
                                            <!-- حالة توفر الملف -->
                                            <div id="edit_digital_file_info_box">
                                                <div class="d-flex align-items-center gap-3 p-3 bg-light rounded-3 border mb-3">
                                                    <div id="edit_digital_file_icon_wrapper" class="d-flex align-items-center justify-content-center rounded-3 bg-white shadow-sm p-2 border" style="width: 55px; height: 55px; min-width: 55px;">
                                                        <i id="edit_digital_file_icon" class="fa-solid fa-file-zipper fa-2x text-warning"></i>
                                                    </div>
                                                    <div class="overflow-hidden flex-grow-1">
                                                        <h6 id="edit_digital_file_name" class="fw-bold text-dark mb-1 text-truncate" title="{{ __('dashboard.file_name') }}">

                                                            -
                                                        </h6>
                                                        <div class="d-flex align-items-center gap-2 text-muted small flex-wrap">
                                                            <span id="edit_digital_file_size" class="fw-semibold">-</span>
                                                            <span>•</span>
                                                            <span id="edit_digital_file_type" class="badge bg-secondary-subtle text-secondary px-2 py-0.5 rounded-pill text-uppercase">-</span>
                                                            <span id="edit_digital_file_disk_separator" style="display: none;">•</span>
                                                            <span id="edit_digital_file_disk" class="badge bg-info-subtle text-info border border-info-subtle px-2 py-0.5 rounded-pill" style="display: none;">
                                                                <i id="edit_digital_file_disk_icon" class="fa-solid fa-cloud me-1"></i><span id="edit_digital_file_disk_name">-</span>
                                                            </span>
                                                        </div>
                                                    </div>
                                                </div>

                                                <!-- زر اختبار التحميل -->
                                                <div class="mb-3">
                                                    <a href="#" id="edit_digital_file_download_btn" target="_blank" class="btn btn-outline-success fw-bold w-100 py-2 rounded-3 shadow-sm d-flex align-items-center justify-content-center gap-2">
                                                        <i class="fa-solid fa-cloud-arrow-down fs-5"></i>
                                                        <span>{{ __('dashboard.test_digital_download') }}</span>
                                                    </a>
                                                </div>

                                                <!-- توجيهات مهمة للبائع -->
                                                <div class="alert alert-warning border-0 shadow-none p-2.5 mb-0 rounded-3 d-flex align-items-start gap-2 small">
                                                    <i class="fa-solid fa-triangle-exclamation text-warning fs-6 mt-0.5 flex-shrink-0"></i>
                                                    <div class="text-dark leading-normal" style="font-size: 0.82rem;">
                                                        <strong>{{ __('dashboard.seller_important_notice') }}</strong> {{ __('dashboard.test_download_instruction') }} 
                                                        <span class="text-danger fw-bold d-block mt-1">{{ __('dashboard.seller_download_warning') }}!</span>
                                                    </div>
                                                </div>
                                            </div>

                                            <!-- حالة عدم وجود ملف (حماية) -->
                                            <div id="edit_digital_file_missing_box" style="display: none;">
                                                <div class="alert alert-danger border-0 shadow-sm rounded-3 p-3 mb-0 text-center">
                                                    <div class="mb-2">
                                                        <i class="fa-solid fa-file-circle-xmark fa-3x text-danger"></i>
                                                    </div>
                                                    <h6 class="fw-bold text-danger mb-1">{{ __('dashboard.no_digital_file_attached') }}</h6>
                                                    <p class="small text-muted mb-2">
                                                        {{ __('dashboard.digital_product_no_file_desc') }}
                                                    </p>
                                                    <div class="bg-white p-2 rounded-2 border border-danger-subtle text-danger small fw-semibold">
                                                        <i class="fa-solid fa-circle-exclamation me-1"></i>
                                                        {{ __('dashboard.must_upload_digital_file') }}
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <!-- منطقة رفع أو استبدال الملف الرقمي الجديد -->
                                <div class="col-md-6">
                                    <div class="card h-100 border shadow-sm rounded-3 overflow-hidden bg-white p-3">
                                        <div class="d-flex align-items-center justify-content-between mb-2">
                                            <span class="fw-bold text-dark small d-flex align-items-center gap-2">
                                                <i class="fa-solid fa-cloud-arrow-up text-primary"></i>
                                                <span>{{ __('dashboard.upload_or_replace_digital') }}</span>
                                            </span>
                                            <span class="badge bg-primary-subtle text-primary rounded-pill px-2 py-1 small">{{ __('dashboard.optional_on_edit') }}</span>
                                        </div>

                                        <ul class="p-2 mb-2 bg-light rounded-2 small text-muted list-unstyled" style="font-size: 0.82rem;">
                                            <li class="mb-1"><i class="fa-solid fa-circle-info text-primary me-1"></i> {{ __('dashboard.replace_file_hint') }}</li>
                                            <li class="mb-1"><i class="fa-solid fa-check text-success me-1"></i> {{ __('dashboard.allowed_formats') }}</li>
                                            <li><i class="fa-solid fa-weight-scale text-warning me-1"></i> {{ __('dashboard.max_file_size') }}</li>
                                        </ul>

                                        <div id="edit_digital_dropzone1" onclick="edit_browsDigitalFile()"
                                            onchange="edit_previewDigitalFile(event)" class="mt-auto">
                                            <input type="file" name="digital_file" class="form-control"
                                                id="editDigitalFile" accept=".zip,.pdf,.mp4,.rar" style="display: none;">
                                            <input type="hidden" name="digital_temp_id" id="edit_digital_temp_id">
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </section>
                        <div class="col-12 bg-seller-header rounded p-2 text-center">{{ __('dashboard.product_videos') }}</div>
                        <div class="container mb-5">
                            <div class="d-flex justify-content-center m-3"><a class="btn btn-seller-primary"
                                    id="add_video"><i class="fa fa-add"></i></a></div>
                            <div class="container" id="product_video">
                                <!---->

                                <!---->
                            </div>
                        </div>

                        <section id="edit_attribute_color_section">
                            <div class="col-12 bg-seller-header rounded p-2 text-center">{{ __('dashboard.product_attributes') }}</div>
                            <div class="container mb-5">
                                <div class="d-flex justify-content-center m-3"><a class="btn btn-seller-primary"
                                        data-bs-toggle="modal" data-bs-target="#addProductAttributModal"
                                        onclick="returnToForm('editForm')"><i class="fa fa-add"></i>{{ __('dashboard.add_new_attribute') }}</a>
                                </div>
                                <div class="d-flex justify-content-center m-3"><a class="btn btn-seller-primary"
                                        id="add_attribute"><i class="fa fa-add"></i></a></div>
                                <div class="container" id="product_attribute">
                                    <!---->

                                    <!---->
                                </div>
                            </div>
                            <div class="col-12 bg-seller-header rounded p-2 text-center">{{ __('dashboard.product_colors') }}</div>
                            <div class="container mb-5">
                                <div class="d-flex justify-content-center m-3"><a class="btn btn-seller-primary"
                                        id="add_variation"><i class="fa fa-add"></i></a></div>
                                <div class="container" id="product_variation">
                                    {{--
                                    
                                    --}}
                                </div>
                            </div>
                        </section>

                        <div class="col-12 bg-seller-header rounded p-2 text-center">{{ __('dashboard.product_discounts') }}</div>
                        <div class="container mb-5">
                            <div class="d-flex justify-content-center m-3"><a class="btn btn-seller-primary"
                                    id="add_discount" onclick="add_discount();"><i class="fa fa-add"></i></a></div>
                            <div class="container" id="product_discount">
                                {{--
                                
                                --}}
                            </div>
                        </div>

                        <section id="edit_offers_section">
                            <div class="col-12 bg-seller-header rounded p-2 text-center">{{ __('dashboard.product_quantity_offers') }}</div>
                            <div class="container mb-5">
                                <div class="d-flex justify-content-center m-3">
                                    <button type="button" class="btn btn-seller-primary" id="btn_edit_product_offer" onclick="addProductOfferRow('edit')">
                                        <i class="fa fa-add me-1"></i> {{ __('dashboard.add_quantity_offer') }}
                                    </button>
                                </div>
                                <div class="container" id="edit_product_offers_container"></div>
                            </div>
                        </section>

                        <div class="col-12 bg-seller-header rounded p-2 text-center">{{ __('dashboard.product_description_section') }}</div>
                        <div class="col-12">
                            <label for="inputShortDescription" class="form-label">{{ __('dashboard.short_description') }}</label>
                            <textarea class="form-control" name="product_short_description" rows="5" id="inputShortDescription"></textarea>
                            <span class="text-danger error-product_short_description error-validation"></span>
                        </div>
                        <!--    -->
                        <div class="col-12 mb-5 pb-5">
                            <label for="inputDescription" class="form-label">{{ __('dashboard.full_description') }}</label>
                            <input type="hidden" name="product_description" id="product_description">
                            <!-- Create the editor container -->
                            <div class="" id="editor">
                            </div>
                            <span class="text-danger error-product_description error-validation"></span>
                        </div>
                    </form>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">{{ __('dashboard.cancel') }}</button>
                    <button type="button" class="btn btn-seller-primary" id="save">{{ __('dashboard.save') }}</button>
                </div>
            </div>
        </div>
    </div>

    {{-- AI Landing Pages Management & Edit Modals --}}
    @include('users.sellers.components.content.products.modals.landing_pages_modal')

</div>
