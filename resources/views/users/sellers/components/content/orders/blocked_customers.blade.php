<div class="container-fluid py-3 px-3 px-md-4">
    <!-- Hero Welcome Banner (Certified Ideal Hero Pattern - Seller) -->
    <div class="blocked-customers-hero-banner">
        <div class="row align-items-center position-relative" style="z-index: 2;">
            <div class="col-lg-8 mb-3 mb-lg-0">
                <div
                    class="d-inline-flex flex-wrap align-items-center gap-2 px-3 py-1 rounded-pill bg-white text-dark small fw-semibold mb-3 shadow-sm">
                    <i class="fa-solid fa-user-shield text-plum"></i>
                    <span>{{ __('dashboard.blocked_customers_badge') }}</span>
                    <span class="opacity-50">|</span>
                    <span
                        class="text-muted fw-normal">{{ now()->locale(app()->getLocale())->translatedFormat('l, j F Y') }}</span>
                </div>
                <h1 class="fw-bold mb-2 text-white text-start fs-3 fs-md-2">
                    {{ __('dashboard.blocked_customers_title') }}
                </h1>
                <p class="text-white-50 mb-0 fs-6" style="max-width: 600px; line-height: 1.6;">
                    {{ __('dashboard.blocked_customers_desc') }}
                </p>
            </div>
            <div class="col-lg-4 text-lg-end">
                <div class="d-flex flex-wrap gap-2 justify-content-lg-end">
                    <button type="button"
                        class="btn btn-light text-dark fw-bold px-3.5 py-2 rounded-pill border-0 shadow-sm d-inline-flex align-items-center justify-content-center gap-2"
                        data-bs-toggle="modal" data-bs-target="#addBlockedCustomerModal">
                        <i class="fa-solid fa-plus text-plum"></i>
                        <span>{{ __('dashboard.add_blocked_customer') }}</span>
                    </button>
                    <a href="{{ route('seller.orders') }}"
                        class="btn btn-outline-light text-white fw-bold px-3.5 py-2 rounded-pill border-2 d-inline-flex align-items-center justify-content-center gap-2">
                        <i class="fa-solid fa-boxes-stacked"></i>
                        <span>{{ __('dashboard.back_to_orders') }}</span>
                    </a>
                </div>
            </div>
        </div>
    </div>

    <!-- Validation Errors Alert -->
    @if ($errors->any())
        <div class="alert alert-danger border-0 shadow-sm rounded-4 mb-4 d-flex align-items-start gap-3">
            <i class="fa-solid fa-circle-exclamation fs-5 mt-1"></i>
            <div class="flex-grow-1">
                <ul class="mb-0 ps-3 small fw-semibold">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
            <button type="button" class="btn-close shadow-none" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    <!-- Statistical Indicator Cards Grid -->
    <div class="row g-3 mb-4">
        <div class="col-12 col-sm-4">
            <div class="card border-0 shadow-sm rounded-4 h-100 bg-white dashboard-stat-card">
                <div class="card-body p-3.5">
                    <div class="d-flex align-items-center justify-content-between mb-2">
                        <span class="stat-icon-wrapper bg-plum-subtle text-plum">
                            <i class="fa-solid fa-users-slash fa-lg"></i>
                        </span>
                        <span
                            class="badge bg-plum-subtle text-plum px-2.5 py-1 rounded-pill fw-semibold small">{{ __('dashboard.all') }}</span>
                    </div>
                    <h6 class="text-muted fw-semibold small mb-1">{{ __('dashboard.total_blocked_customers') }}</h6>
                    <h3 class="fw-bold mb-0 text-dark">{{ number_format($stats['total'] ?? 0) }}</h3>
                </div>
            </div>
        </div>

        <div class="col-6 col-sm-4">
            <div class="card border-0 shadow-sm rounded-4 h-100 bg-white dashboard-stat-card">
                <div class="card-body p-3.5">
                    <div class="d-flex align-items-center justify-content-between mb-2">
                        <span class="stat-icon-wrapper bg-rose-subtle text-rose">
                            <i class="fa-solid fa-ban fa-lg"></i>
                        </span>
                        <span
                            class="badge bg-rose-subtle text-rose px-2.5 py-1 rounded-pill fw-semibold small">{{ __('dashboard.status_active') }}</span>
                    </div>
                    <h6 class="text-muted fw-semibold small mb-1">{{ __('dashboard.active_blocks') }}</h6>
                    <h3 class="fw-bold mb-0 text-dark">{{ number_format($stats['active'] ?? 0) }}</h3>
                </div>
            </div>
        </div>

        <div class="col-6 col-sm-4">
            <div class="card border-0 shadow-sm rounded-4 h-100 bg-white dashboard-stat-card">
                <div class="card-body p-3.5">
                    <div class="d-flex align-items-center justify-content-between mb-2">
                        <span class="stat-icon-wrapper bg-emerald-subtle text-emerald">
                            <i class="fa-solid fa-user-check fa-lg"></i>
                        </span>
                        <span
                            class="badge bg-emerald-subtle text-emerald px-2.5 py-1 rounded-pill fw-semibold small">{{ __('dashboard.status_inactive') }}</span>
                    </div>
                    <h6 class="text-muted fw-semibold small mb-1">{{ __('dashboard.inactive_blocks') }}</h6>
                    <h3 class="fw-bold mb-0 text-dark">{{ number_format($stats['inactive'] ?? 0) }}</h3>
                </div>
            </div>
        </div>
    </div>

    <!-- Search & Filter Card -->
    <div class="card border-0 shadow-sm rounded-4 mb-4 bg-white">
        <div class="card-body p-3 p-md-4">
            <form method="GET" action="{{ route('seller.customer-block-list') }}" class="row g-3 align-items-end">
                <div class="col-12 col-md-6 col-lg-7">
                    <label for="blockedSearch"
                        class="form-label small fw-bold text-secondary">{{ __('dashboard.search') }}</label>
                    <div class="input-group">
                        <span class="input-group-text bg-light border-light-subtle text-muted">
                            <i class="fa-solid fa-magnifying-glass"></i>
                        </span>
                        <input type="text" id="blockedSearch" name="search" value="{{ $filters['search'] ?? '' }}"
                            class="form-control border-light-subtle bg-light shadow-none"
                            placeholder="{{ __('dashboard.search_blocked_placeholder') }}">
                    </div>
                </div>

                <div class="col-12 col-md-3 col-lg-3">
                    <label for="blockedStatusFilter"
                        class="form-label small fw-bold text-secondary">{{ __('dashboard.block_status') }}</label>
                    <select id="blockedStatusFilter" name="status"
                        class="form-select border-light-subtle bg-light shadow-none">
                        <option value="all" {{ ($filters['status'] ?? 'all') === 'all' ? 'selected' : '' }}>
                            {{ __('dashboard.all') }}</option>
                        <option value="active" {{ ($filters['status'] ?? '') === 'active' ? 'selected' : '' }}>
                            {{ __('dashboard.status_active') }}</option>
                        <option value="inactive" {{ ($filters['status'] ?? '') === 'inactive' ? 'selected' : '' }}>
                            {{ __('dashboard.status_inactive') }}</option>
                    </select>
                </div>

                <div class="col-12 col-md-3 col-lg-2 d-flex gap-2">
                    <button type="submit" class="btn btn-seller-primary fw-bold rounded-3 w-100 py-2 shadow-sm">
                        <i class="fa-solid fa-filter me-1"></i> {{ __('dashboard.search_btn') }}
                    </button>
                    @if (!empty($filters['search']) || ($filters['status'] ?? 'all') !== 'all')
                        <a href="{{ route('seller.customer-block-list') }}"
                            class="btn btn-outline-secondary rounded-3 py-2 px-3"
                            title="{{ __('dashboard.reset_filters') }}">
                            <i class="fa-solid fa-rotate-left"></i>
                        </a>
                    @endif
                </div>
            </form>
        </div>
    </div>

    <!-- Blocked Customers Table Card -->
    <div class="card border-0 shadow-sm rounded-4 overflow-hidden bg-white">
        <div
            class="card-header bg-white border-0 py-3.5 px-3 px-md-4 d-flex flex-wrap align-items-center justify-content-between gap-2 border-bottom border-light">
            <div class="d-flex align-items-center gap-2">
                <span class="stat-icon-wrapper bg-plum-subtle text-plum" style="width: 38px; height: 38px;">
                    <i class="fa-solid fa-table-list"></i>
                </span>
                <h5 class="fw-bold mb-0 text-dark fs-6">{{ __('dashboard.blocked_customers') }}</h5>
            </div>
            <span class="badge bg-light text-dark border px-3 py-1.5 rounded-pill small fw-semibold">
                <i class="fa-solid fa-shield-halved me-1 text-plum"></i>
                {{ $blockedCustomers->total() }}
            </span>
        </div>

        <div class="card-body p-2 p-md-3">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0 blocked-customers-table" id="blockedCustomersTable">
                    <thead class="bg-light-subtle text-secondary small text-uppercase fw-bold border-bottom">
                        <tr>
                            <th class="ps-4 text-nowrap" style="width: 65px;">#</th>
                            <th class="text-nowrap">{{ __('dashboard.phone') }}</th>
                            <th class="text-nowrap">{{ __('dashboard.ip_address') }}</th>
                            <th class="text-nowrap">{{ __('dashboard.device_fingerprint') }}</th>
                            <th class="text-nowrap">{{ __('dashboard.block_reason') }}</th>
                            <th class="text-nowrap">{{ __('dashboard.block_status') }}</th>
                            <th class="text-nowrap">{{ __('dashboard.created_at') }}</th>
                            <th class="pe-4 text-end text-nowrap">{{ __('dashboard.actions') }}</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($blockedCustomers as $customer)
                            <tr>
                                <td data-label="#" class="ps-md-4 fw-bold text-secondary">
                                    #{{ $customer->id }}
                                </td>

                                <td data-label="{{ __('dashboard.phone') }}">
                                    @if ($customer->phone)
                                        <span class="fw-semibold text-dark font-monospace" dir="ltr">
                                            <i
                                                class="fa-solid fa-phone text-plum me-1 small"></i>{{ $customer->phone }}
                                        </span>
                                    @else
                                        <span class="text-muted">—</span>
                                    @endif
                                </td>

                                <td data-label="{{ __('dashboard.ip_address') }}">
                                    @if ($customer->ip_address)
                                        <span
                                            class="badge bg-light text-dark border font-monospace px-2.5 py-1 rounded-2"
                                            dir="ltr">
                                            {{ $customer->ip_address }}
                                        </span>
                                    @else
                                        <span class="text-muted">—</span>
                                    @endif
                                </td>

                                <td data-label="{{ __('dashboard.device_fingerprint') }}">
                                    @if ($customer->device_fingerprint)
                                        <span class="font-monospace small text-secondary d-inline-block text-truncate"
                                            style="max-width: 170px;" title="{{ $customer->device_fingerprint }}">
                                            {{ $customer->device_fingerprint }}
                                        </span>
                                    @else
                                        <span class="text-muted">—</span>
                                    @endif
                                </td>

                                <td data-label="{{ __('dashboard.block_reason') }}">
                                    <span class="small text-dark d-inline-block text-wrap" style="max-width: 240px;">
                                        {{ $customer->reason ?: '—' }}
                                    </span>
                                </td>

                                <td data-label="{{ __('dashboard.block_status') }}">
                                    @if ($customer->status === 'active')
                                        <span
                                            class="badge bg-danger-subtle text-danger border border-danger-subtle px-2.5 py-1 rounded-pill fw-semibold">
                                            <i class="fa-solid fa-ban me-1"></i> {{ __('dashboard.status_active') }}
                                        </span>
                                    @else
                                        <span
                                            class="badge bg-success-subtle text-success border border-success-subtle px-2.5 py-1 rounded-pill fw-semibold">
                                            <i class="fa-solid fa-circle-check me-1"></i>
                                            {{ __('dashboard.status_inactive') }}
                                        </span>
                                    @endif
                                </td>

                                <td data-label="{{ __('dashboard.created_at') }}">
                                    <span class="small text-secondary fw-medium d-block">
                                        {{ $customer->created_at ? $customer->created_at->format('Y-m-d H:i') : '—' }}
                                    </span>
                                </td>

                                <td data-label="{{ __('dashboard.actions') }}" class="pe-md-4 text-end">
                                    <div class="d-inline-flex flex-wrap justify-content-end align-items-center gap-2">
                                        <button type="button"
                                            class="btn btn-sm btn-outline-primary rounded-3 px-2.5 py-1 fw-semibold edit-blocked-customer-btn"
                                            data-id="{{ $customer->id }}"
                                            data-action="{{ route('seller.customer-block-list.update', $customer->id) }}"
                                            data-phone="{{ $customer->phone }}"
                                            data-ip="{{ $customer->ip_address }}"
                                            data-fingerprint="{{ $customer->device_fingerprint }}"
                                            data-reason="{{ $customer->reason }}"
                                            data-status="{{ $customer->status }}"
                                            title="{{ __('dashboard.edit') }}">
                                            <i class="fa-solid fa-pen-to-square me-1"></i> {{ __('dashboard.edit') }}
                                        </button>

                                        <form
                                            action="{{ route('seller.customer-block-list.destroy', $customer->id) }}"
                                            method="POST" class="d-inline delete-blocked-customer-form">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit"
                                                class="btn btn-sm btn-outline-danger rounded-3 px-2.5 py-1 fw-semibold"
                                                title="{{ __('dashboard.delete') }}">
                                                <i class="fa-solid fa-trash me-1"></i> {{ __('dashboard.delete') }}
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="8" class="text-center py-5 empty-cell">
                                    <div class="d-flex flex-column align-items-center justify-content-center">
                                        <div class="rounded-circle bg-light d-flex align-items-center justify-content-center mb-3"
                                            style="width: 70px; height: 70px;">
                                            <i class="fa-solid fa-user-shield text-muted fs-2"></i>
                                        </div>
                                        <h6 class="fw-bold text-dark mb-1">{{ __('dashboard.no_blocked_customers') }}
                                        </h6>
                                        <p class="text-muted small mb-0">
                                            {{ __('dashboard.no_blocked_customers_desc') }}</p>
                                    </div>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        @if ($blockedCustomers->hasPages())
            <div class="card-footer bg-white py-3 px-4 border-top border-light-subtle d-flex justify-content-center">
                {{ $blockedCustomers->links() }}
            </div>
        @endif
    </div>
</div>

<!-- Add Blocked Customer Modal -->
<div class="modal fade" id="addBlockedCustomerModal" tabindex="-1" aria-labelledby="addBlockedCustomerModalLabel"
    aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow-lg rounded-4 overflow-hidden">
            <div class="modal-header border-0 text-white py-3 px-4"
                style="background: linear-gradient(135deg, #42042d 0%, #8e0b62 100%);">
                <h5 class="modal-title fw-bold" id="addBlockedCustomerModalLabel">
                    <i class="fa-solid fa-user-slash me-2"></i>{{ __('dashboard.add_blocked_customer') }}
                </h5>
                <button type="button" class="btn-close btn-close-white shadow-none" data-bs-dismiss="modal"
                    aria-label="Close"></button>
            </div>
            <form action="{{ route('seller.customer-block-list.store') }}" method="POST">
                @csrf
                <div class="modal-body p-4">
                    <p class="small text-muted bg-light rounded-3 p-2.5 mb-3 border">
                        <i class="fa-solid fa-circle-info text-plum me-1"></i>
                        {{ __('dashboard.at_least_one_identifier_note') }}
                    </p>

                    <div class="mb-3">
                        <label for="add_phone"
                            class="form-label fw-semibold small">{{ __('dashboard.phone') }}</label>
                        <input type="text" class="form-control rounded-3" id="add_phone" name="phone"
                            value="{{ old('phone') }}" placeholder="0555123456" dir="ltr">
                    </div>

                    <div class="mb-3">
                        <label for="add_ip_address"
                            class="form-label fw-semibold small">{{ __('dashboard.ip_address') }}</label>
                        <input type="text" class="form-control rounded-3 font-monospace" id="add_ip_address"
                            name="ip_address" value="{{ old('ip_address') }}" placeholder="192.168.1.1"
                            dir="ltr">
                    </div>

                    <div class="mb-3">
                        <label for="add_device_fingerprint"
                            class="form-label fw-semibold small">{{ __('dashboard.device_fingerprint') }}</label>
                        <input type="text" class="form-control rounded-3 font-monospace"
                            id="add_device_fingerprint" name="device_fingerprint"
                            value="{{ old('device_fingerprint') }}" dir="ltr">
                    </div>

                    <div class="mb-3">
                        <label for="add_reason"
                            class="form-label fw-semibold small">{{ __('dashboard.block_reason') }}</label>
                        <textarea class="form-control rounded-3" id="add_reason" name="reason" rows="2"
                            placeholder="{{ __('dashboard.block_reason_placeholder') }}">{{ old('reason') }}</textarea>
                    </div>

                    <div class="mb-0">
                        <label for="add_status"
                            class="form-label fw-semibold small">{{ __('dashboard.block_status') }}</label>
                        <select class="form-select rounded-3" id="add_status" name="status" required>
                            <option value="active" selected>{{ __('dashboard.status_active') }}</option>
                            <option value="inactive">{{ __('dashboard.status_inactive') }}</option>
                        </select>
                    </div>
                </div>
                <div class="modal-footer border-0 bg-light px-4 py-3">
                    <button type="button" class="btn btn-outline-secondary rounded-3 px-4" data-bs-dismiss="modal">
                        {{ __('dashboard.cancel') }}
                    </button>
                    <button type="submit" class="btn btn-seller-primary rounded-3 px-4 fw-bold">
                        <i class="fa-solid fa-save me-1"></i> {{ __('dashboard.save') }}
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Edit Blocked Customer Modal -->
<div class="modal fade" id="editBlockedCustomerModal" tabindex="-1" aria-labelledby="editBlockedCustomerModalLabel"
    aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow-lg rounded-4 overflow-hidden">
            <div class="modal-header border-0 text-white py-3 px-4"
                style="background: linear-gradient(135deg, #42042d 0%, #8e0b62 100%);">
                <h5 class="modal-title fw-bold" id="editBlockedCustomerModalLabel">
                    <i class="fa-solid fa-pen-to-square me-2"></i>{{ __('dashboard.edit_blocked_customer') }}
                </h5>
                <button type="button" class="btn-close btn-close-white shadow-none" data-bs-dismiss="modal"
                    aria-label="Close"></button>
            </div>
            <form id="editBlockedCustomerForm" method="POST" action="">
                @csrf
                @method('PUT')
                <div class="modal-body p-4">
                    <p class="small text-muted bg-light rounded-3 p-2.5 mb-3 border">
                        <i class="fa-solid fa-circle-info text-plum me-1"></i>
                        {{ __('dashboard.at_least_one_identifier_note') }}
                    </p>

                    <div class="mb-3">
                        <label for="edit_phone"
                            class="form-label fw-semibold small">{{ __('dashboard.phone') }}</label>
                        <input type="text" class="form-control rounded-3" id="edit_phone" name="phone"
                            dir="ltr">
                    </div>

                    <div class="mb-3">
                        <label for="edit_ip_address"
                            class="form-label fw-semibold small">{{ __('dashboard.ip_address') }}</label>
                        <input type="text" class="form-control rounded-3 font-monospace" id="edit_ip_address"
                            name="ip_address" dir="ltr">
                    </div>

                    <div class="mb-3">
                        <label for="edit_device_fingerprint"
                            class="form-label fw-semibold small">{{ __('dashboard.device_fingerprint') }}</label>
                        <input type="text" class="form-control rounded-3 font-monospace"
                            id="edit_device_fingerprint" name="device_fingerprint" dir="ltr">
                    </div>

                    <div class="mb-3">
                        <label for="edit_reason"
                            class="form-label fw-semibold small">{{ __('dashboard.block_reason') }}</label>
                        <textarea class="form-control rounded-3" id="edit_reason" name="reason" rows="2"
                            placeholder="{{ __('dashboard.block_reason_placeholder') }}"></textarea>
                    </div>

                    <div class="mb-0">
                        <label for="edit_status"
                            class="form-label fw-semibold small">{{ __('dashboard.block_status') }}</label>
                        <select class="form-select rounded-3" id="edit_status" name="status" required>
                            <option value="active">{{ __('dashboard.status_active') }}</option>
                            <option value="inactive">{{ __('dashboard.status_inactive') }}</option>
                        </select>
                    </div>
                </div>
                <div class="modal-footer border-0 bg-light px-4 py-3">
                    <button type="button" class="btn btn-outline-secondary rounded-3 px-4" data-bs-dismiss="modal">
                        {{ __('dashboard.cancel') }}
                    </button>
                    <button type="submit" class="btn btn-seller-primary rounded-3 px-4 fw-bold">
                        <i class="fa-solid fa-check me-1"></i> {{ __('dashboard.save_changes') }}
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<style>
    /* Blocked Customers Hero Banner (Certified Ideal Hero Pattern - Seller) */
    .blocked-customers-hero-banner {
        background: linear-gradient(135deg, #42042d 0%, #680847 48%, #8e0b62 100%);
        border-radius: 1.25rem;
        color: #ffffff;
        position: relative;
        overflow: hidden;
        box-shadow: 0 10px 30px rgba(91, 7, 62, 0.22);
        padding: 2.25rem 2rem;
        margin-bottom: 2rem;
    }

    .blocked-customers-hero-banner::before {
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

    .blocked-customers-hero-banner::after {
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
        .blocked-customers-hero-banner {
            padding: 1.75rem 1.5rem;
        }
    }

    @media (max-width: 767.98px) {
        .blocked-customers-hero-banner {
            padding: 1.35rem 1.15rem;
            border-radius: 1rem;
            margin-bottom: 1.5rem;
        }
    }

    :root {
        --seller-plum: #a40c72;
        --seller-plum-hover: #be0681;
        --seller-plum-dark: #70064e;
    }

    .text-plum {
        color: var(--seller-plum) !important;
    }

    .bg-plum-subtle {
        background-color: rgba(164, 12, 114, 0.08) !important;
    }

    .bg-rose-subtle {
        background-color: rgba(244, 63, 94, 0.08) !important;
    }

    .text-rose {
        color: #f43f5e !important;
    }

    .bg-emerald-subtle {
        background-color: rgba(16, 185, 129, 0.08) !important;
    }

    .text-emerald {
        color: #10b981 !important;
    }

    .btn-seller-primary {
        background: linear-gradient(135deg, var(--seller-plum) 0%, var(--seller-plum-hover) 100%);
        color: #ffffff !important;
        border: none;
        transition: all 0.25s ease;
    }

    .btn-seller-primary:hover {
        background: linear-gradient(135deg, var(--seller-plum-dark) 0%, var(--seller-plum) 100%);
        color: #ffffff !important;
        box-shadow: 0 4px 12px rgba(164, 12, 114, 0.25) !important;
    }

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

    /* Responsive Table & Pagination Containment */
    .card-body .table-responsive {
        width: 100% !important;
        max-width: 100% !important;
        overflow-x: auto !important;
        -webkit-overflow-scrolling: touch;
    }

    .pagination {
        flex-wrap: wrap !important;
        justify-content: center !important;
        margin-bottom: 0 !important;
        gap: 4px;
    }

    .pagination .page-item .page-link {
        font-size: 0.85rem;
        padding: 0.35rem 0.65rem;
        border-radius: 6px !important;
    }

    /* Pure CSS Responsive Table (< 992px) */
    @media (max-width: 991.98px) {
        .card-body .table-responsive {
            overflow-x: visible !important;
        }

        #blockedCustomersTable,
        #blockedCustomersTable tbody,
        #blockedCustomersTable tr,
        #blockedCustomersTable td {
            display: block;
            width: 100% !important;
            box-sizing: border-box;
        }

        #blockedCustomersTable thead {
            display: none !important;
        }

        #blockedCustomersTable tbody tr {
            background: #ffffff;
            border: 1px solid #e9ecef !important;
            border-radius: 14px;
            margin-bottom: 1.25rem;
            padding: 0.5rem 0.75rem;
            box-shadow: 0 4px 14px rgba(0, 0, 0, 0.03);
        }

        #blockedCustomersTable tbody td {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 0.75rem;
            padding: 0.65rem 0.75rem;
            border: none !important;
            border-bottom: 1px dashed #e9ecef !important;
            white-space: normal !important;
            word-break: break-word;
            text-align: end;
        }

        #blockedCustomersTable tbody td > * {
            min-width: 0;
            max-width: 100% !important;
            overflow-wrap: anywhere;
        }

        #blockedCustomersTable tbody td:last-child {
            border-bottom: none !important;
            justify-content: flex-end;
            padding-top: 0.85rem;
        }

        #blockedCustomersTable tbody td::before {
            content: attr(data-label);
            font-weight: 700;
            color: #495057;
            font-size: 0.85rem;
            flex-shrink: 0;
            text-align: start;
        }

        /* Empty state row on mobile */
        #blockedCustomersTable tbody td.empty-cell,
        #blockedCustomersTable tbody td[colspan] {
            display: block !important;
            text-align: center !important;
            border: none !important;
            padding: 2.5rem 1rem !important;
        }

        #blockedCustomersTable tbody td.empty-cell::before,
        #blockedCustomersTable tbody td[colspan]::before {
            display: none !important;
        }
    }
</style>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        const editModalEl = document.getElementById('editBlockedCustomerModal');
        const editForm = document.getElementById('editBlockedCustomerForm');
        const editModal = editModalEl && window.bootstrap ? new bootstrap.Modal(editModalEl) : null;

        document.querySelectorAll('.edit-blocked-customer-btn').forEach(function(btn) {
            btn.addEventListener('click', function() {
                if (!editForm) return;
                editForm.setAttribute('action', btn.getAttribute('data-action') || '');
                document.getElementById('edit_phone').value = btn.getAttribute('data-phone') ||
                    '';
                document.getElementById('edit_ip_address').value = btn.getAttribute(
                    'data-ip') || '';
                document.getElementById('edit_device_fingerprint').value = btn.getAttribute(
                    'data-fingerprint') || '';
                document.getElementById('edit_reason').value = btn.getAttribute(
                    'data-reason') || '';
                document.getElementById('edit_status').value = btn.getAttribute(
                    'data-status') || 'active';

                if (editModal) {
                    editModal.show();
                }
            });
        });

        document.querySelectorAll('.delete-blocked-customer-form').forEach(function(form) {
            form.addEventListener('submit', function(e) {
                e.preventDefault();
                Swal.fire({
                    title: @json(__('dashboard.confirm_delete_blocked_customer')),
                    text: @json(__('dashboard.confirm_delete_blocked_customer_desc')),
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonColor: '#d33',
                    cancelButtonColor: '#6c757d',
                    confirmButtonText: @json(__('dashboard.yes_delete')),
                    cancelButtonText: @json(__('dashboard.cancel'))
                }).then(function(result) {
                    if (result.isConfirmed) {
                        form.submit();
                    }
                });
            });
        });
    });
</script>
