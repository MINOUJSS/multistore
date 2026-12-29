<div class="container-fluid py-3 px-3 px-md-4">
    <!-- Hero Welcome Banner (Certified Ideal Hero Pattern - Admin) -->
    <div class="admin-blocked-hero-banner">
        <div class="row align-items-center position-relative" style="z-index: 2;">
            <div class="col-lg-7 mb-4 mb-lg-0">
                <div class="d-inline-flex flex-wrap align-items-center gap-2 px-3 py-1 rounded-pill bg-white text-dark small fw-semibold mb-3 shadow-sm">
                    <i class="fa-solid fa-user-shield text-indigo"></i>
                    <span>الأمان وحماية المتاجر</span>
                    <span class="opacity-50">|</span>
                    <span class="text-muted fw-normal">{{ now()->locale('ar')->translatedFormat('l، j F Y') }}</span>
                </div>
                <h1 class="fw-bold mb-2 text-white text-start fs-3 fs-md-2">
                    الزبائن المحظورين في المنصة
                </h1>
                <p class="text-white-50 mb-3 fs-6" style="max-width: 580px; line-height: 1.6;">
                    مراقبة وإدارة قيود حظر الزبائن المسجلة على مستوى متاجر البائعين والموردين (رقم الهاتف، عنوان IP، وبصمة الجهاز) للحد من الطلبات الوهمية والمسيئة.
                </p>
                <div class="d-flex flex-wrap gap-2 pt-1">
                    <span class="stat-pill text-white">
                        <i class="fa-solid fa-store text-warning"></i>
                        <span>حظر البائعين: <strong>{{ number_format($stats['seller_blocks'] ?? 0) }}</strong></span>
                    </span>
                    <span class="stat-pill text-white">
                        <i class="fa-solid fa-warehouse text-info"></i>
                        <span>حظر الموردين: <strong>{{ number_format($stats['supplier_blocks'] ?? 0) }}</strong></span>
                    </span>
                </div>
            </div>

            <div class="col-lg-5">
                <div class="hero-highlight-card text-white">
                    <div class="d-flex flex-wrap align-items-center justify-content-between gap-2 mb-2">
                        <span class="text-white-50 small d-flex align-items-center gap-2">
                            <i class="fa-solid fa-shield-halved text-warning fs-6"></i>
                            القيود النشطة حالياً
                        </span>
                        <button type="button"
                            class="btn btn-sm btn-light rounded-pill px-3 py-1 fw-bold text-dark d-flex align-items-center gap-1 shadow-sm"
                            data-bs-toggle="modal" data-bs-target="#addAdminBlockedCustomerModal">
                            <i class="fa-solid fa-plus-circle text-indigo"></i> إضافة حظر جديد
                        </button>
                    </div>
                    <div class="fs-2 fw-bolder mb-1 font-monospace">
                        {{ number_format($stats['active'] ?? 0) }} <span class="fs-6 fw-normal">قيد نشط</span>
                    </div>
                    <p class="small text-white-50 mb-0">
                        <i class="fa-solid fa-circle-check text-success me-1"></i>
                        موزعة على {{ number_format($stats['unique_stores'] ?? 0) }} متجر في المنصة
                    </p>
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

    <!-- Statistical KPI Cards -->
    <div class="row g-3 mb-4">
        <div class="col-6 col-xl-3">
            <div class="card border-0 shadow-sm rounded-4 h-100 bg-white dashboard-stat-card">
                <div class="card-body p-3.5">
                    <div class="d-flex align-items-center justify-content-between mb-2">
                        <span class="stat-icon-wrapper bg-indigo-subtle text-indigo">
                            <i class="fa-solid fa-users-slash fa-lg"></i>
                        </span>
                        <span class="badge bg-indigo-subtle text-indigo px-2.5 py-1 rounded-pill fw-semibold small">الإجمالي</span>
                    </div>
                    <h6 class="text-muted fw-semibold small mb-1">إجمالي السجلات</h6>
                    <h3 class="fw-bold mb-0 text-dark">{{ number_format($stats['total'] ?? 0) }}</h3>
                </div>
            </div>
        </div>

        <div class="col-6 col-xl-3">
            <div class="card border-0 shadow-sm rounded-4 h-100 bg-white dashboard-stat-card">
                <div class="card-body p-3.5">
                    <div class="d-flex align-items-center justify-content-between mb-2">
                        <span class="stat-icon-wrapper bg-rose-subtle text-rose">
                            <i class="fa-solid fa-ban fa-lg"></i>
                        </span>
                        <span class="badge bg-rose-subtle text-rose px-2.5 py-1 rounded-pill fw-semibold small">نشط</span>
                    </div>
                    <h6 class="text-muted fw-semibold small mb-1">حظر مفعّل</h6>
                    <h3 class="fw-bold mb-0 text-dark">{{ number_format($stats['active'] ?? 0) }}</h3>
                </div>
            </div>
        </div>

        <div class="col-6 col-xl-3">
            <div class="card border-0 shadow-sm rounded-4 h-100 bg-white dashboard-stat-card">
                <div class="card-body p-3.5">
                    <div class="d-flex align-items-center justify-content-between mb-2">
                        <span class="stat-icon-wrapper bg-emerald-subtle text-emerald">
                            <i class="fa-solid fa-user-check fa-lg"></i>
                        </span>
                        <span class="badge bg-emerald-subtle text-emerald px-2.5 py-1 rounded-pill fw-semibold small">غير نشط</span>
                    </div>
                    <h6 class="text-muted fw-semibold small mb-1">حظر موقوف</h6>
                    <h3 class="fw-bold mb-0 text-dark">{{ number_format($stats['inactive'] ?? 0) }}</h3>
                </div>
            </div>
        </div>

        <div class="col-6 col-xl-3">
            <div class="card border-0 shadow-sm rounded-4 h-100 bg-white dashboard-stat-card">
                <div class="card-body p-3.5">
                    <div class="d-flex align-items-center justify-content-between mb-2">
                        <span class="stat-icon-wrapper bg-amber-subtle text-amber">
                            <i class="fa-solid fa-shop-lock fa-lg"></i>
                        </span>
                        <span class="badge bg-amber-subtle text-amber px-2.5 py-1 rounded-pill fw-semibold small">المتاجر</span>
                    </div>
                    <h6 class="text-muted fw-semibold small mb-1">المتاجر المفعّلة للحظر</h6>
                    <h3 class="fw-bold mb-0 text-dark">{{ number_format($stats['unique_stores'] ?? 0) }}</h3>
                </div>
            </div>
        </div>
    </div>

    <!-- Search & Filter Card -->
    <div class="card border-0 shadow-sm rounded-4 mb-4 bg-white">
        <div class="card-body p-3 p-md-4">
            <form method="GET" action="{{ route('admin.blocked_customers.index') }}" class="row g-3 align-items-end">
                <div class="col-12 col-md-6 col-lg-4">
                    <label for="adminBlockedSearch" class="form-label small fw-bold text-secondary">بحث عام</label>
                    <div class="input-group">
                        <span class="input-group-text bg-light border-light-subtle text-muted">
                            <i class="fa-solid fa-magnifying-glass"></i>
                        </span>
                        <input type="text" id="adminBlockedSearch" name="search"
                            value="{{ $filters['search'] ?? '' }}"
                            class="form-control border-light-subtle bg-light shadow-none"
                            placeholder="الهاتف، IP، البصمة، السبب، أو اسم المتجر...">
                    </div>
                </div>

                <div class="col-6 col-md-3 col-lg-2">
                    <label for="adminBlockedStatusFilter" class="form-label small fw-bold text-secondary">حالة الحظر</label>
                    <select id="adminBlockedStatusFilter" name="status"
                        class="form-select border-light-subtle bg-light shadow-none">
                        <option value="all" {{ ($filters['status'] ?? 'all') === 'all' ? 'selected' : '' }}>الكل</option>
                        <option value="active" {{ ($filters['status'] ?? '') === 'active' ? 'selected' : '' }}>نشط</option>
                        <option value="inactive" {{ ($filters['status'] ?? '') === 'inactive' ? 'selected' : '' }}>غير نشط</option>
                    </select>
                </div>

                <div class="col-6 col-md-3 col-lg-2">
                    <label for="adminBlockedRoleFilter" class="form-label small fw-bold text-secondary">نوع الحساب</label>
                    <select id="adminBlockedRoleFilter" name="user_type"
                        class="form-select border-light-subtle bg-light shadow-none">
                        <option value="all" {{ ($filters['user_type'] ?? 'all') === 'all' ? 'selected' : '' }}>الكل</option>
                        <option value="seller" {{ ($filters['user_type'] ?? '') === 'seller' ? 'selected' : '' }}>بائع</option>
                        <option value="supplier" {{ ($filters['user_type'] ?? '') === 'supplier' ? 'selected' : '' }}>مورد</option>
                    </select>
                </div>

                <div class="col-12 col-md-6 col-lg-2">
                    <label for="adminBlockedOwnerFilter" class="form-label small fw-bold text-secondary">المتجر</label>
                    <select id="adminBlockedOwnerFilter" name="user_id"
                        class="form-select border-light-subtle bg-light shadow-none">
                        <option value="all">جميع المتاجر</option>
                        @foreach ($storeOwners as $owner)
                            @php
                                $ownerStoreName = $owner->type === 'seller'
                                    ? ($owner->seller->store_name ?? $owner->name)
                                    : ($owner->supplier->store_name ?? $owner->name);
                            @endphp
                            <option value="{{ $owner->id }}"
                                {{ (string) ($filters['user_id'] ?? 'all') === (string) $owner->id ? 'selected' : '' }}>
                                {{ $ownerStoreName }} ({{ $owner->type === 'seller' ? 'بائع' : 'مورد' }})
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="col-12 col-md-6 col-lg-2 d-flex gap-2">
                    <button type="submit" class="btn btn-admin-indigo fw-bold rounded-3 w-100 py-2 shadow-sm">
                        <i class="fa-solid fa-filter me-1"></i> تصفية
                    </button>
                    @if (
                        !empty($filters['search']) ||
                        ($filters['status'] ?? 'all') !== 'all' ||
                        ($filters['user_type'] ?? 'all') !== 'all' ||
                        ($filters['user_id'] ?? 'all') !== 'all'
                    )
                        <a href="{{ route('admin.blocked_customers.index') }}"
                            class="btn btn-outline-secondary rounded-3 py-2 px-3" title="إعادة تعيين الفلاتر">
                            <i class="fa-solid fa-rotate-left"></i>
                        </a>
                    @endif
                </div>
            </form>
        </div>
    </div>

    <!-- Blocked Customers Table Card -->
    <div class="card border-0 shadow-sm rounded-4 overflow-hidden bg-white">
        <div class="card-header bg-white border-0 py-3.5 px-3 px-md-4 d-flex flex-wrap align-items-center justify-content-between gap-2 border-bottom border-light">
            <div class="d-flex align-items-center gap-2">
                <span class="stat-icon-wrapper bg-indigo-subtle text-indigo" style="width: 38px; height: 38px;">
                    <i class="fa-solid fa-table-list"></i>
                </span>
                <h5 class="fw-bold mb-0 text-dark fs-6">قائمة الزبائن المحظورين</h5>
            </div>
            <span class="badge bg-light text-dark border px-3 py-1.5 rounded-pill small fw-semibold">
                <i class="fa-solid fa-shield-halved me-1 text-indigo"></i>
                {{ $blockedCustomers->total() }}
            </span>
        </div>

        <div class="card-body p-2 p-md-3">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0" id="adminBlockedCustomersTable">
                    <thead class="bg-light-subtle text-secondary small text-uppercase fw-bold border-bottom">
                        <tr>
                            <th class="ps-4 text-nowrap" style="width: 65px;">#</th>
                            <th class="text-nowrap">المتجر / المالك</th>
                            <th class="text-nowrap">رقم الهاتف</th>
                            <th class="text-nowrap">عنوان IP</th>
                            <th class="text-nowrap">بصمة الجهاز</th>
                            <th class="text-nowrap">سبب الحظر</th>
                            <th class="text-nowrap">الحالة</th>
                            <th class="text-nowrap">التاريخ</th>
                            <th class="pe-4 text-end text-nowrap">العمليات</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($blockedCustomers as $customer)
                            @php
                                $owner = $customer->user;
                                $isSeller = $owner?->type === 'seller';
                                $isSupplier = $owner?->type === 'supplier';
                                $storeName = $isSeller
                                    ? ($owner->seller->store_name ?? $owner->name)
                                    : ($isSupplier ? ($owner->supplier->store_name ?? $owner->name) : ($owner->name ?? 'مستخدم محذوف'));
                                $ownerShowUrl = null;
                                if ($isSeller && $owner?->seller) {
                                    $ownerShowUrl = route('admin.seller.show', $owner->seller->id);
                                } elseif ($isSupplier && $owner?->supplier) {
                                    $ownerShowUrl = route('admin.supplier.show', $owner->supplier->id);
                                }
                            @endphp
                            <tr>
                                <td data-label="#" class="ps-md-4 fw-bold text-secondary">
                                    #{{ $customer->id }}
                                </td>

                                <td data-label="المتجر / المالك">
                                    <div class="d-flex flex-column align-items-end align-items-lg-start gap-1">
                                        @if ($ownerShowUrl)
                                            <a href="{{ $ownerShowUrl }}"
                                                class="fw-bold text-indigo text-decoration-none d-inline-flex align-items-center gap-1">
                                                <i class="fa-solid fa-store small"></i>
                                                <span>{{ $storeName }}</span>
                                            </a>
                                        @else
                                            <span class="fw-bold text-dark">{{ $storeName }}</span>
                                        @endif
                                        @if ($owner)
                                            <div class="d-flex flex-wrap align-items-center gap-1">
                                                <span class="badge {{ $isSeller ? 'bg-primary-subtle text-primary' : 'bg-info-subtle text-info' }} rounded-pill px-2 py-0.5"
                                                    style="font-size: 0.7rem;">
                                                    {{ $isSeller ? 'بائع' : 'مورد' }}
                                                </span>
                                                <small class="text-muted">{{ $owner->name }}</small>
                                            </div>
                                        @endif
                                    </div>
                                </td>

                                <td data-label="رقم الهاتف">
                                    @if ($customer->phone)
                                        <span class="fw-semibold text-dark font-monospace" dir="ltr">
                                            <i class="fa-solid fa-phone text-indigo me-1 small"></i>{{ $customer->phone }}
                                        </span>
                                    @else
                                        <span class="text-muted">—</span>
                                    @endif
                                </td>

                                <td data-label="عنوان IP">
                                    @if ($customer->ip_address)
                                        <span class="badge bg-light text-dark border font-monospace px-2.5 py-1 rounded-2"
                                            dir="ltr">
                                            {{ $customer->ip_address }}
                                        </span>
                                    @else
                                        <span class="text-muted">—</span>
                                    @endif
                                </td>

                                <td data-label="بصمة الجهاز">
                                    @if ($customer->device_fingerprint)
                                        <span class="font-monospace small text-secondary d-inline-block text-truncate"
                                            style="max-width: 150px;" title="{{ $customer->device_fingerprint }}">
                                            {{ $customer->device_fingerprint }}
                                        </span>
                                    @else
                                        <span class="text-muted">—</span>
                                    @endif
                                </td>

                                <td data-label="سبب الحظر">
                                    <span class="small text-dark d-inline-block text-wrap" style="max-width: 220px;">
                                        {{ $customer->reason ?: '—' }}
                                    </span>
                                </td>

                                <td data-label="الحالة">
                                    <form action="{{ route('admin.blocked_customers.toggle_status', $customer->id) }}"
                                        method="POST" class="d-inline">
                                        @csrf
                                        @method('PATCH')
                                        @if ($customer->status === 'active')
                                            <button type="submit"
                                                class="btn btn-sm bg-danger-subtle text-danger border border-danger-subtle px-2.5 py-1 rounded-pill fw-semibold"
                                                title="انقر لإلغاء التفعيل">
                                                <i class="fa-solid fa-ban me-1"></i> نشط
                                            </button>
                                        @else
                                            <button type="submit"
                                                class="btn btn-sm bg-success-subtle text-success border border-success-subtle px-2.5 py-1 rounded-pill fw-semibold"
                                                title="انقر للتفعيل">
                                                <i class="fa-solid fa-circle-check me-1"></i> غير نشط
                                            </button>
                                        @endif
                                    </form>
                                </td>

                                <td data-label="التاريخ">
                                    <span class="small text-secondary fw-medium d-block">
                                        {{ $customer->created_at ? $customer->created_at->format('Y-m-d H:i') : '—' }}
                                    </span>
                                </td>

                                <td data-label="العمليات" class="pe-md-4 text-end">
                                    <div class="d-inline-flex flex-wrap justify-content-end align-items-center gap-2">
                                        <button type="button"
                                            class="btn btn-sm btn-outline-primary rounded-3 px-2.5 py-1 fw-semibold edit-blocked-customer-btn"
                                            data-action="{{ route('admin.blocked_customers.update', $customer->id) }}"
                                            data-user-id="{{ $customer->user_id }}"
                                            data-phone="{{ $customer->phone }}"
                                            data-ip="{{ $customer->ip_address }}"
                                            data-fingerprint="{{ $customer->device_fingerprint }}"
                                            data-reason="{{ $customer->reason }}"
                                            data-status="{{ $customer->status }}"
                                            title="تعديل">
                                            <i class="fa-solid fa-pen-to-square me-1"></i> تعديل
                                        </button>

                                        <form action="{{ route('admin.blocked_customers.destroy', $customer->id) }}"
                                            method="POST" class="d-inline delete-blocked-customer-form">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit"
                                                class="btn btn-sm btn-outline-danger rounded-3 px-2.5 py-1 fw-semibold"
                                                title="حذف">
                                                <i class="fa-solid fa-trash me-1"></i> حذف
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="9" class="text-center py-5 empty-cell">
                                    <div class="d-flex flex-column align-items-center justify-content-center">
                                        <div class="rounded-circle bg-light d-flex align-items-center justify-content-center mb-3"
                                            style="width: 70px; height: 70px;">
                                            <i class="fa-solid fa-user-shield text-muted fs-2"></i>
                                        </div>
                                        <h6 class="fw-bold text-dark mb-1">لا توجد سجلات لزبائن محظورين</h6>
                                        <p class="text-muted small mb-0">لم يتم تسجيل أي قيود حظر مطابقة لمعايير البحث الحالية.</p>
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
<div class="modal fade" id="addAdminBlockedCustomerModal" tabindex="-1"
    aria-labelledby="addAdminBlockedCustomerModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow-lg rounded-4 overflow-hidden">
            <div class="modal-header border-0 text-white py-3 px-4"
                style="background: linear-gradient(135deg, #1e1b4b 0%, #4338ca 100%);">
                <h5 class="modal-title fw-bold d-flex align-items-center gap-2 fs-6"
                    id="addAdminBlockedCustomerModalLabel">
                    <i class="fa-solid fa-user-lock"></i> إضافة حظر زبون جديد
                </h5>
                <button type="button" class="btn-close btn-close-white shadow-none" data-bs-dismiss="modal"
                    aria-label="Close"></button>
            </div>
            <form action="{{ route('admin.blocked_customers.store') }}" method="POST">
                @csrf
                <div class="modal-body p-4">
                    <div class="mb-3">
                        <label for="addBlockedUserId" class="form-label small fw-bold text-secondary">المتجر المستهدف <span class="text-danger">*</span></label>
                        <select class="form-select bg-light border-light-subtle shadow-none" id="addBlockedUserId"
                            name="user_id" required>
                            <option value="" disabled selected>اختر المتجر (بائع أو مورد)...</option>
                            @foreach ($storeOwners as $owner)
                                @php
                                    $ownerStoreName = $owner->type === 'seller'
                                        ? ($owner->seller->store_name ?? $owner->name)
                                        : ($owner->supplier->store_name ?? $owner->name);
                                @endphp
                                <option value="{{ $owner->id }}">
                                    {{ $ownerStoreName }} — {{ $owner->name }} ({{ $owner->type === 'seller' ? 'بائع' : 'مورد' }})
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="mb-3">
                        <label for="addBlockedPhone" class="form-label small fw-bold text-secondary">رقم الهاتف</label>
                        <input type="text" class="form-control bg-light border-light-subtle shadow-none"
                            id="addBlockedPhone" name="phone" placeholder="0550123456" dir="ltr">
                    </div>

                    <div class="mb-3">
                        <label for="addBlockedIp" class="form-label small fw-bold text-secondary">عنوان IP</label>
                        <input type="text" class="form-control bg-light border-light-subtle shadow-none"
                            id="addBlockedIp" name="ip_address" placeholder="192.168.1.1" dir="ltr">
                    </div>

                    <div class="mb-3">
                        <label for="addBlockedFingerprint" class="form-label small fw-bold text-secondary">بصمة الجهاز</label>
                        <input type="text" class="form-control bg-light border-light-subtle shadow-none"
                            id="addBlockedFingerprint" name="device_fingerprint"
                            placeholder="معرف بصمة المتصفح أو الجهاز..." dir="ltr">
                    </div>

                    <div class="mb-3">
                        <label for="addBlockedReason" class="form-label small fw-bold text-secondary">سبب الحظر</label>
                        <textarea class="form-control bg-light border-light-subtle shadow-none" id="addBlockedReason"
                            name="reason" rows="2" placeholder="مثال: طلبات وهمية متكررة..."></textarea>
                    </div>

                    <div class="mb-2">
                        <label for="addBlockedStatus" class="form-label small fw-bold text-secondary">الحالة</label>
                        <select class="form-select bg-light border-light-subtle shadow-none" id="addBlockedStatus"
                            name="status" required>
                            <option value="active" selected>نشط (محظور)</option>
                            <option value="inactive">غير نشط (موقوف)</option>
                        </select>
                    </div>
                </div>
                <div class="modal-footer border-0 bg-light-subtle px-4 py-3">
                    <button type="button" class="btn btn-outline-secondary rounded-3 fw-semibold"
                        data-bs-dismiss="modal">إلغاء</button>
                    <button type="submit" class="btn btn-admin-indigo rounded-3 fw-bold px-4 shadow-sm">
                        <i class="fa-solid fa-check me-1"></i> حفظ الحظر
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Edit Blocked Customer Modal -->
<div class="modal fade" id="editAdminBlockedCustomerModal" tabindex="-1"
    aria-labelledby="editAdminBlockedCustomerModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow-lg rounded-4 overflow-hidden">
            <div class="modal-header border-0 text-white py-3 px-4"
                style="background: linear-gradient(135deg, #1e1b4b 0%, #4338ca 100%);">
                <h5 class="modal-title fw-bold d-flex align-items-center gap-2 fs-6"
                    id="editAdminBlockedCustomerModalLabel">
                    <i class="fa-solid fa-pen-to-square"></i> تعديل قيد حظر الزبون
                </h5>
                <button type="button" class="btn-close btn-close-white shadow-none" data-bs-dismiss="modal"
                    aria-label="Close"></button>
            </div>
            <form id="editAdminBlockedCustomerForm" method="POST">
                @csrf
                @method('PUT')
                <div class="modal-body p-4">
                    <div class="mb-3">
                        <label for="editBlockedUserId" class="form-label small fw-bold text-secondary">المتجر المستهدف <span class="text-danger">*</span></label>
                        <select class="form-select bg-light border-light-subtle shadow-none" id="editBlockedUserId"
                            name="user_id" required>
                            @foreach ($storeOwners as $owner)
                                @php
                                    $ownerStoreName = $owner->type === 'seller'
                                        ? ($owner->seller->store_name ?? $owner->name)
                                        : ($owner->supplier->store_name ?? $owner->name);
                                @endphp
                                <option value="{{ $owner->id }}">
                                    {{ $ownerStoreName }} — {{ $owner->name }} ({{ $owner->type === 'seller' ? 'بائع' : 'مورد' }})
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="mb-3">
                        <label for="editBlockedPhone" class="form-label small fw-bold text-secondary">رقم الهاتف</label>
                        <input type="text" class="form-control bg-light border-light-subtle shadow-none"
                            id="editBlockedPhone" name="phone" dir="ltr">
                    </div>

                    <div class="mb-3">
                        <label for="editBlockedIp" class="form-label small fw-bold text-secondary">عنوان IP</label>
                        <input type="text" class="form-control bg-light border-light-subtle shadow-none"
                            id="editBlockedIp" name="ip_address" dir="ltr">
                    </div>

                    <div class="mb-3">
                        <label for="editBlockedFingerprint" class="form-label small fw-bold text-secondary">بصمة الجهاز</label>
                        <input type="text" class="form-control bg-light border-light-subtle shadow-none"
                            id="editBlockedFingerprint" name="device_fingerprint" dir="ltr">
                    </div>

                    <div class="mb-3">
                        <label for="editBlockedReason" class="form-label small fw-bold text-secondary">سبب الحظر</label>
                        <textarea class="form-control bg-light border-light-subtle shadow-none" id="editBlockedReason"
                            name="reason" rows="2"></textarea>
                    </div>

                    <div class="mb-2">
                        <label for="editBlockedStatus" class="form-label small fw-bold text-secondary">الحالة</label>
                        <select class="form-select bg-light border-light-subtle shadow-none" id="editBlockedStatus"
                            name="status" required>
                            <option value="active">نشط (محظور)</option>
                            <option value="inactive">غير نشط (موقوف)</option>
                        </select>
                    </div>
                </div>
                <div class="modal-footer border-0 bg-light-subtle px-4 py-3">
                    <button type="button" class="btn btn-outline-secondary rounded-3 fw-semibold"
                        data-bs-dismiss="modal">إلغاء</button>
                    <button type="submit" class="btn btn-admin-indigo rounded-3 fw-bold px-4 shadow-sm">
                        <i class="fa-solid fa-floppy-disk me-1"></i> حفظ التعديلات
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<style>
    .admin-blocked-hero-banner {
        background: linear-gradient(135deg, #1e1b4b 0%, #312e81 48%, #4338ca 100%);
        border-radius: 1.25rem;
        color: #ffffff;
        position: relative;
        overflow: hidden;
        box-shadow: 0 10px 30px rgba(79, 70, 229, 0.22);
        padding: 2.25rem 2rem;
        margin-bottom: 1.75rem;
    }

    .admin-blocked-hero-banner::before {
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

    .admin-blocked-hero-banner::after {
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

    .hero-highlight-card {
        background: rgba(255, 255, 255, 0.1);
        backdrop-filter: blur(12px);
        -webkit-backdrop-filter: blur(12px);
        border: 1px solid rgba(255, 255, 255, 0.18);
        border-radius: 1rem;
        padding: 1.25rem 1.4rem;
    }

    .stat-pill {
        display: inline-flex;
        align-items: center;
        gap: 0.45rem;
        background: rgba(255, 255, 255, 0.14);
        border: 1px solid rgba(255, 255, 255, 0.18);
        border-radius: 999px;
        padding: 0.35rem 0.9rem;
        font-size: 0.85rem;
    }

    .text-indigo { color: #4338ca !important; }
    .bg-indigo-subtle { background-color: rgba(67, 56, 202, 0.1) !important; }
    .bg-rose-subtle { background-color: rgba(225, 29, 72, 0.1) !important; }
    .text-rose { color: #e11d48 !important; }
    .bg-emerald-subtle { background-color: rgba(16, 185, 129, 0.1) !important; }
    .text-emerald { color: #059669 !important; }
    .bg-amber-subtle { background-color: rgba(245, 158, 11, 0.12) !important; }
    .text-amber { color: #d97706 !important; }

    .btn-admin-indigo {
        background: linear-gradient(135deg, #312e81 0%, #4f46e5 100%);
        color: #ffffff;
        border: none;
    }

    .btn-admin-indigo:hover {
        background: linear-gradient(135deg, #1e1b4b 0%, #4338ca 100%);
        color: #ffffff;
    }

    .stat-icon-wrapper {
        width: 44px;
        height: 44px;
        border-radius: 12px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
    }

    .dashboard-stat-card {
        transition: transform 0.2s ease, box-shadow 0.2s ease;
    }

    .dashboard-stat-card:hover {
        transform: translateY(-3px);
        box-shadow: 0 10px 25px rgba(15, 23, 42, 0.08) !important;
    }

    /* Table-responsive containment */
    .card-body .table-responsive {
        width: 100% !important;
        max-width: 100% !important;
        overflow-x: auto !important;
        -webkit-overflow-scrolling: touch;
    }

    /* Pagination wrap for all screen sizes */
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

    @media (max-width: 767.98px) {
        .admin-blocked-hero-banner {
            padding: 1.5rem 1.25rem;
        }
    }

    /* Pure CSS Responsive Table (< 992px) */
    @media (max-width: 991.98px) {
        #adminBlockedCustomersTable,
        #adminBlockedCustomersTable tbody,
        #adminBlockedCustomersTable tr,
        #adminBlockedCustomersTable td {
            display: block;
            width: 100% !important;
            box-sizing: border-box;
        }

        #adminBlockedCustomersTable thead {
            display: none !important;
        }

        #adminBlockedCustomersTable tbody tr {
            background: #ffffff;
            border: 1px solid #e9ecef !important;
            border-radius: 14px;
            margin-bottom: 1.25rem;
            padding: 0.5rem 0.75rem;
            box-shadow: 0 4px 14px rgba(0, 0, 0, 0.03);
        }

        #adminBlockedCustomersTable tbody td {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 0.65rem 0.75rem;
            border: none !important;
            border-bottom: 1px dashed #e9ecef !important;
            white-space: normal !important;
            text-align: left;
        }

        #adminBlockedCustomersTable tbody td:last-child {
            border-bottom: none !important;
        }

        #adminBlockedCustomersTable tbody td::before {
            content: attr(data-label);
            font-weight: 700;
            color: #495057;
            font-size: 0.85rem;
            margin-left: 1rem;
            flex-shrink: 0;
            text-align: right;
        }

        #adminBlockedCustomersTable tbody td.empty-cell,
        #adminBlockedCustomersTable tbody td[colspan] {
            display: block !important;
            text-align: center !important;
            border: none !important;
            padding: 2.5rem 1rem !important;
        }

        #adminBlockedCustomersTable tbody td.empty-cell::before,
        #adminBlockedCustomersTable tbody td[colspan]::before {
            display: none !important;
        }
    }
</style>

<script>
    document.addEventListener('DOMContentLoaded', function () {
        const editModalEl = document.getElementById('editAdminBlockedCustomerModal');
        const editForm = document.getElementById('editAdminBlockedCustomerForm');
        const editUserId = document.getElementById('editBlockedUserId');
        const editPhone = document.getElementById('editBlockedPhone');
        const editIp = document.getElementById('editBlockedIp');
        const editFingerprint = document.getElementById('editBlockedFingerprint');
        const editReason = document.getElementById('editBlockedReason');
        const editStatus = document.getElementById('editBlockedStatus');

        document.querySelectorAll('.edit-blocked-customer-btn').forEach(function (button) {
            button.addEventListener('click', function () {
                editForm.action = this.getAttribute('data-action') || '';
                editUserId.value = this.getAttribute('data-user-id') || '';
                editPhone.value = this.getAttribute('data-phone') || '';
                editIp.value = this.getAttribute('data-ip') || '';
                editFingerprint.value = this.getAttribute('data-fingerprint') || '';
                editReason.value = this.getAttribute('data-reason') || '';
                editStatus.value = this.getAttribute('data-status') || 'active';

                if (window.bootstrap && editModalEl) {
                    bootstrap.Modal.getOrCreateInstance(editModalEl).show();
                }
            });
        });

        document.querySelectorAll('.delete-blocked-customer-form').forEach(function (form) {
            form.addEventListener('submit', function (event) {
                event.preventDefault();
                if (typeof Swal !== 'undefined') {
                    Swal.fire({
                        title: 'هل أنت متأكد؟',
                        text: 'سيتم حذف قيد الحظر نهائياً ولن يمنع هذا الزبون من الشراء بعد الآن.',
                        icon: 'warning',
                        showCancelButton: true,
                        confirmButtonColor: '#e11d48',
                        cancelButtonColor: '#6c757d',
                        confirmButtonText: 'نعم، احذف',
                        cancelButtonText: 'إلغاء'
                    }).then(function (result) {
                        if (result.isConfirmed) {
                            form.submit();
                        }
                    });
                } else {
                    form.submit();
                }
            });
        });
    });
</script>
