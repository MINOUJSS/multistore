<div class="container-fluid py-3 px-3 px-md-4 domain-management-container">
    <!-- Dynamic Hero Welcome Banner -->
    <div class="domain-hero-banner">
        <div class="row align-items-center position-relative" style="z-index: 2;">
            <div class="col-lg-7 mb-3 mb-lg-0">
                <div class="d-inline-flex flex-wrap align-items-center gap-2 px-3 py-1 rounded-pill bg-white text-dark small fw-semibold mb-3 shadow-sm">
                    <i class="fa-solid fa-globe text-plum"></i>
                    <span>{{ __('dashboard.domain_settings_badge') }}</span>
                    <span class="opacity-50">|</span>
                    <span class="text-muted fw-normal">{{ now()->locale(app()->getLocale())->translatedFormat('l, j F Y') }}</span>
                </div>
                <h1 class="fw-bold mb-2 text-white text-start fs-3 fs-md-2">
                    {{ __('dashboard.manage_domain_title') }}
                </h1>
                <p class="text-white-50 mb-0 fs-6" style="max-width: 580px; line-height: 1.6;">
                    {!! __('dashboard.manage_domain_desc') !!}
                </p>
            </div>
            <div class="col-lg-5 text-lg-end">
                <div class="d-flex flex-wrap gap-2 justify-content-lg-end">
                    <span class="stat-pill text-white fw-semibold">
                        <i class="fa-solid fa-shield-halved text-success"></i>
                        <span>{{ __('dashboard.free_ssl_protection') }}</span>
                    </span>
                    <span class="stat-pill text-white fw-semibold">
                        <i class="fa-solid fa-server text-warning"></i>
                        <span>{{ __('dashboard.added_domains_count', ['count' => $customDomains->count()]) }}</span>
                    </span>
                </div>
            </div>
        </div>
    </div>

    <!-- Feedback Alerts -->
    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show border-0 shadow-sm rounded-4 mb-4 d-flex align-items-center gap-3 p-3.5" role="alert">
            <span class="avatar avatar-sm rounded-circle bg-success text-white d-inline-flex align-items-center justify-content-center flex-shrink-0" style="width: 38px; height: 38px;">
                <i class="fa-solid fa-circle-check fs-5"></i>
            </span>
            <div class="flex-grow-1">
                <h6 class="mb-0 fw-bold">{{ session('success') }}</h6>
            </div>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    @if(session('error'))
        <div class="alert alert-danger alert-dismissible fade show border-0 shadow-sm rounded-4 mb-4 d-flex align-items-center gap-3 p-3.5" role="alert">
            <span class="avatar avatar-sm rounded-circle bg-danger text-white d-inline-flex align-items-center justify-content-center flex-shrink-0" style="width: 38px; height: 38px;">
                <i class="fa-solid fa-triangle-exclamation fs-5"></i>
            </span>
            <div class="flex-grow-1">
                <h6 class="mb-0 fw-bold">{{ session('error') }}</h6>
            </div>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    @if($errors->any())
        <div class="alert alert-danger alert-dismissible fade show border-0 shadow-sm rounded-4 mb-4 p-3.5" role="alert">
            <div class="d-flex align-items-center gap-2 mb-2">
                <i class="fa-solid fa-circle-exclamation text-danger fs-5"></i>
                <h6 class="mb-0 fw-bold">{{ __('dashboard.please_correct_errors') }}</h6>
            </div>
            <ul class="mb-0 ps-3">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    <!-- Quick Indicator Stat Cards -->
    <div class="row g-3 mb-4">
        <!-- 1. Primary Default Domain Card -->
        <div class="col-12 col-md-4">
            <div class="card border-0 shadow-sm rounded-4 h-100 bg-white domain-stat-card hover-lift">
                <div class="card-body p-3.5">
                    <div class="d-flex align-items-center justify-content-between mb-3">
                        <span class="avatar avatar-md rounded-3 bg-plum-subtle text-plum fw-bold">
                            <i class="fa-solid fa-store fs-5"></i>
                        </span>
                        <span class="badge bg-success-subtle text-success border border-success border-opacity-25 rounded-pill small">{{ __('dashboard.primary_badge') }}</span>
                    </div>
                    <h6 class="text-muted fw-semibold small mb-1">{{ __('dashboard.default_platform_domain') }}</h6>
                    <div class="d-flex align-items-center justify-content-between">
                        <span class="fw-bold text-dark font-monospace text-truncate fs-6" dir="ltr" style="max-width: 180px;" title="{{ $primaryDomain->domain ?? '-' }}">
                            {{ $primaryDomain->domain ?? __('dashboard.unspecified') }}
                        </span>
                        @if($primaryDomain)
                            <a href="https://{{ $primaryDomain->domain }}" target="_blank" class="btn btn-sm btn-outline-secondary rounded-pill px-2.5 py-1" title="{{ __('dashboard.visit_store') }}">
                                <i class="fa-solid fa-arrow-up-right-from-square small"></i>
                            </a>
                        @endif
                    </div>
                </div>
            </div>
        </div>

        <!-- 2. Custom Domains Count Card -->
        <div class="col-12 col-md-4">
            <div class="card border-0 shadow-sm rounded-4 h-100 bg-white domain-stat-card hover-lift">
                <div class="card-body p-3.5">
                    <div class="d-flex align-items-center justify-content-between mb-3">
                        <span class="avatar avatar-md rounded-3 bg-primary-subtle text-primary fw-bold">
                            <i class="fa-solid fa-globe fs-5"></i>
                        </span>
                        <span class="badge bg-primary-subtle text-primary border border-primary border-opacity-25 rounded-pill small">
                            {{ $customDomains->where('status', 'active')->count() }} {{ __('dashboard.active') }}
                        </span>
                    </div>
                    <h6 class="text-muted fw-semibold small mb-1">{{ __('dashboard.custom_domains') }}</h6>
                    <h3 class="fw-bold mb-0 text-dark">{{ $customDomains->count() }}</h3>
                </div>
            </div>
        </div>

        <!-- 3. SSL Security Status Card -->
        <div class="col-12 col-md-4">
            <div class="card border-0 shadow-sm rounded-4 h-100 bg-white domain-stat-card hover-lift">
                <div class="card-body p-3.5">
                    <div class="d-flex align-items-center justify-content-between mb-3">
                        <span class="avatar avatar-md rounded-3 bg-success-subtle text-success fw-bold">
                            <i class="fa-solid fa-shield-halved fs-5"></i>
                        </span>
                        <span class="badge bg-success-subtle text-success border border-success border-opacity-25 rounded-pill small">{{ __('dashboard.automatic') }}</span>
                    </div>
                    <h6 class="text-muted fw-semibold small mb-1">{{ __('dashboard.cloud_security_certificate') }}</h6>
                    <div class="d-flex align-items-center gap-1.5 text-success fw-bold fs-6">
                        <i class="fa-solid fa-lock"></i>
                        <span>{{ __('dashboard.cloudflare_ssl_active') }}</span>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Main Domain Setup Card (Designed Like Okwin + Multi-Store Polish) -->
    <div class="card border-0 shadow-sm rounded-4 bg-white mb-4 overflow-hidden">
        <div class="card-header bg-transparent border-0 pt-4 px-3 px-md-4 pb-0">
            <div class="d-flex flex-wrap align-items-center justify-content-between gap-3">
                <div class="d-flex align-items-center gap-2">
                    <span class="avatar avatar-sm rounded-3 bg-plum-subtle text-plum d-inline-flex align-items-center justify-content-center">
                        <i class="fa-solid fa-link fs-6"></i>
                    </span>
                    <div>
                        <h5 class="fw-bold mb-0 text-dark">{{ __('dashboard.connect_domain_heading') }}</h5>
                        <small class="text-muted">{{ __('dashboard.connect_domain_subheading') }}</small>
                    </div>
                </div>

                <!-- Connection Method Switcher (Nameservers vs CNAME) -->
                <ul class="nav nav-pills bg-light p-1 rounded-3 small flex-wrap" id="domainMethodTabs" role="tablist">
                    <li class="nav-item" role="presentation">
                        <button class="nav-link active rounded-2 fw-semibold px-3 py-1.5"
                                id="method-ns-tab"
                                data-bs-toggle="pill"
                                data-bs-target="#method-ns"
                                type="button"
                                role="tab"
                                aria-selected="true">
                            <i class="fa-solid fa-server me-1"></i> {{ __('dashboard.nameservers_method') }}
                        </button>
                    </li>
                    <li class="nav-item" role="presentation">
                        <button class="nav-link rounded-2 fw-semibold px-3 py-1.5"
                                id="method-cname-tab"
                                data-bs-toggle="pill"
                                data-bs-target="#method-cname"
                                type="button"
                                role="tab"
                                aria-selected="false">
                            <i class="fa-solid fa-code-compare me-1"></i> {{ __('dashboard.cname_method') }}
                        </button>
                    </li>
                </ul>
            </div>
        </div>

        <div class="card-body px-3 px-md-4 py-4">
            <form action="{{ route('seller.domain.store') }}" method="POST" id="domainConnectForm">
                @csrf

                <!-- Form Fields Row: Domain Name + Store (Same layout as Okwin) -->
                <div class="row g-3 mb-4">
                    <div class="col-12 col-md-7 col-lg-8">
                        <label for="domain_input" class="form-label fw-bold small text-secondary">
                            {{ __('dashboard.domain_name') }} <span class="text-danger">*</span>
                        </label>
                        <div class="input-group input-group-lg border rounded-3 overflow-hidden domain-input-group">
                            <span class="input-group-text bg-white border-0 text-muted px-3">
                                <i class="fa-solid fa-globe"></i>
                            </span>
                            <input type="text"
                                   name="domain"
                                   id="domain_input"
                                   value="{{ old('domain') }}"
                                   class="form-control border-0 text-start font-monospace @error('domain') is-invalid @enderror"
                                   placeholder="example.com"
                                   dir="ltr"
                                   required>
                        </div>
                        <small class="form-text text-muted mt-1.5 d-block">
                            <i class="fa-solid fa-circle-info text-primary me-1"></i>
                            {!! __('dashboard.domain_input_hint') !!}
                        </small>
                    </div>

                    <div class="col-12 col-md-5 col-lg-4">
                        <label class="form-label fw-bold small text-secondary">
                            {{ __('dashboard.store_label') }}
                        </label>
                        <div class="input-group input-group-lg border rounded-3 bg-light overflow-hidden">
                            <span class="input-group-text bg-light border-0 text-muted px-3">
                                <i class="fa-solid fa-store"></i>
                            </span>
                            <input type="text"
                                   class="form-control bg-light border-0 text-start fw-bold text-dark font-monospace"
                                   value="{{ $tenant->id ?? (Auth::user()->tenant_id ?? 'store') }}"
                                   dir="ltr"
                                   readonly>
                        </div>
                    </div>
                </div>

                <!-- Tab Content: Instructions Box -->
                <div class="tab-content mb-4" id="domainMethodTabsContent">
                    <!-- Method 1: Nameservers (Okwin Style) -->
                    <div class="tab-pane fade show active" id="method-ns" role="tabpanel" aria-labelledby="method-ns-tab">
                        <div class="border rounded-4 p-3.5 p-md-4 bg-light-subtle">
                            <div class="d-flex flex-wrap align-items-center justify-content-between gap-2 mb-3">
                                <h6 class="fw-bold mb-0 text-dark">
                                    {{ __('dashboard.add_ns_records_hint') }}
                                </h6>
                                <button type="button"
                                        class="btn btn-sm btn-outline-primary rounded-3 px-3 py-1.5 fw-semibold"
                                        onclick="copyAllNameservers()">
                                    <i class="fa-regular fa-copy me-1" id="copy_all_icon"></i>
                                    <span>{{ __('dashboard.copy_all_servers') }}</span>
                                </button>
                            </div>

                            <!-- Nameservers Box (Exact Okwin Look with Modern Polish) -->
                            <div class="bg-white border rounded-3 p-3 shadow-2xs font-monospace text-start" dir="ltr">
                                <div class="d-flex align-items-center justify-content-between py-2 border-bottom flex-wrap gap-2">
                                    <div class="d-flex align-items-center gap-2">
                                        <span class="badge bg-primary-subtle text-primary border border-primary border-opacity-25 px-2 py-1 small">NS 1</span>
                                        <span class="fs-6 fw-bold text-dark text-break" id="ns1_text">{{ $ns1 ?? 'ns1.dzora.net' }}</span>
                                    </div>
                                    <button type="button"
                                            class="btn btn-sm btn-link text-decoration-none text-muted p-1 hover-primary"
                                            onclick="copyText('{{ $ns1 ?? 'ns1.dzora.net' }}', this)"
                                            title="{{ __('dashboard.copy_ns_1') }}">
                                        <i class="fa-regular fa-copy"></i>
                                    </button>
                                </div>

                                <div class="d-flex align-items-center justify-content-between py-2 pt-3 flex-wrap gap-2">
                                    <div class="d-flex align-items-center gap-2">
                                        <span class="badge bg-primary-subtle text-primary border border-primary border-opacity-25 px-2 py-1 small">NS 2</span>
                                        <span class="fs-6 fw-bold text-dark text-break" id="ns2_text">{{ $ns2 ?? 'ns2.dzora.net' }}</span>
                                    </div>
                                    <button type="button"
                                            class="btn btn-sm btn-link text-decoration-none text-muted p-1 hover-primary"
                                            onclick="copyText('{{ $ns2 ?? 'ns2.dzora.net' }}', this)"
                                            title="{{ __('dashboard.copy_ns_2') }}">
                                        <i class="fa-regular fa-copy"></i>
                                    </button>
                                </div>
                            </div>

                            <div class="mt-3 text-muted small">
                                <i class="fa-solid fa-circle-info text-primary me-1"></i>
                                {!! __('dashboard.ns_instruction') !!}
                            </div>
                        </div>
                    </div>

                    <!-- Method 2: CNAME Record (Alternative) -->
                    <div class="tab-pane fade" id="method-cname" role="tabpanel" aria-labelledby="method-cname-tab">
                        <div class="border rounded-4 p-3.5 p-md-4 bg-light-subtle">
                            <h6 class="fw-bold mb-3 text-dark">
                                {{ __('dashboard.add_cname_hint') }}
                            </h6>

                            <div class="table-responsive">
                                <table class="table table-bordered align-middle text-center bg-white mb-2" id="cnameTable">
                                    <thead class="table-light">
                                        <tr>
                                            <th>{{ __('dashboard.type_header') }}</th>
                                            <th>{{ __('dashboard.name_host_header') }}</th>
                                            <th>{{ __('dashboard.target_value_header') }}</th>
                                            <th>{{ __('dashboard.proxy_status_header') }}</th>
                                            <th>TTL</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <tr>
                                            <td data-label="{{ __('dashboard.type') }}"><span class="badge bg-primary px-3 py-1.5 font-monospace">CNAME</span></td>
                                            <td data-label="{{ __('dashboard.host_label') }}"><code class="fw-bold fs-6">@</code> <span class="text-muted small">{!! __('dashboard.or_www') !!}</span></td>
                                            <td data-label="{{ __('dashboard.target_label') }}">
                                                <div class="d-inline-flex align-items-center gap-2 bg-light px-3 py-1.5 rounded-3 border">
                                                    <code id="cname_target" class="fw-bold text-dark font-monospace text-break" dir="ltr">{{ $fallbackOrigin }}</code>
                                                    <button type="button" class="btn btn-sm btn-link text-primary p-0" onclick="copyText('{{ $fallbackOrigin }}', this)" title="{{ __('dashboard.copy') }}">
                                                        <i class="fa-regular fa-copy"></i>
                                                    </button>
                                                </div>
                                            </td>
                                            <td data-label="{{ __('dashboard.proxy_label') }}"><span class="badge bg-secondary px-2 py-1 small">{{ __('dashboard.dns_only_gray') }}</span></td>
                                            <td data-label="TTL"><span class="text-muted font-monospace">Auto</span></td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>

                            <div class="mt-2 text-muted small">
                                <i class="fa-solid fa-lightbulb text-warning me-1"></i>
                                {{ __('dashboard.cname_mx_info') }}
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Action Button (Okwin Blue Button Style with Responsive Touch) -->
                <div class="d-grid">
                    <button type="submit" class="btn btn-primary btn-lg rounded-3 fw-bold py-3 shadow-sm d-flex align-items-center justify-content-center gap-2 hover-lift" style="background-color: #0d6efd; border-color: #0d6efd;">
                        <i class="fa-solid fa-circle-plus"></i>
                        <span>{{ __('dashboard.confirm_and_add_domain') }}</span>
                    </button>
                </div>
            </form>
        </div>
    </div>

    <!-- Secondary Info Cards Row -->
    <div class="row g-4 mb-4">
        <!-- Default Store Domain Card -->
        <div class="col-12 col-lg-6">
            <div class="card border-0 shadow-sm rounded-4 bg-white h-100">
                <div class="card-header bg-transparent border-0 pt-4 px-4 pb-2">
                    <div class="d-flex align-items-center gap-2">
                        <span class="avatar avatar-sm rounded-3 bg-light text-primary d-inline-flex align-items-center justify-content-center">
                            <i class="fa-solid fa-store fs-6"></i>
                        </span>
                        <div>
                            <h5 class="fw-bold mb-0 text-dark">{{ __('dashboard.default_domain_card_title') }}</h5>
                            <small class="text-muted">{{ __('dashboard.default_domain_card_desc') }}</small>
                        </div>
                    </div>
                </div>
                <div class="card-body px-4 pb-4">
                    @if($primaryDomain)
                        <div class="p-3 rounded-3 bg-light border border-dashed d-flex align-items-center justify-content-between flex-wrap gap-2">
                            <div class="d-flex align-items-center gap-2">
                                <i class="fa-solid fa-circle-check text-success fs-5"></i>
                                <div>
                                    <div class="fw-bold font-monospace text-dark text-break" dir="ltr">{{ $primaryDomain->domain }}</div>
                                    <span class="badge bg-success-subtle text-success border border-success border-opacity-25 rounded-pill small mt-1">
                                        {{ __('dashboard.active_and_always_working') }}
                                    </span>
                                </div>
                            </div>
                            <a href="https://{{ $primaryDomain->domain }}" target="_blank" class="btn btn-outline-secondary btn-sm rounded-3 px-3 py-1.5">
                                <i class="fa-solid fa-arrow-up-right-from-square me-1"></i> {{ __('dashboard.visit_store') }}
                            </a>
                        </div>
                    @endif
                </div>
            </div>
        </div>

        <!-- Help & Verification Info Card -->
        <div class="col-12 col-lg-6">
            <div class="card border-0 shadow-sm rounded-4 bg-white h-100">
                <div class="card-header bg-transparent border-0 pt-4 px-4 pb-2">
                    <div class="d-flex align-items-center gap-2">
                        <span class="avatar avatar-sm rounded-3 bg-warning-subtle text-warning d-inline-flex align-items-center justify-content-center">
                            <i class="fa-solid fa-clock-rotate-left fs-6"></i>
                        </span>
                        <div>
                            <h5 class="fw-bold mb-0 text-dark">{{ __('dashboard.dns_propagation_title') }}</h5>
                            <small class="text-muted">{{ __('dashboard.dns_propagation_desc') }}</small>
                        </div>
                    </div>
                </div>
                <div class="card-body px-4 pb-4">
                    <p class="text-muted small mb-2 lh-base">
                        {!! __('dashboard.dns_propagation_info') !!}
                    </p>
                    <div class="d-flex align-items-center gap-2 text-success small fw-semibold">
                        <i class="fa-solid fa-shield-check fs-6"></i>
                        <span>{{ __('dashboard.ssl_auto_issued_info') }}</span>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Connected Custom Domains List Card -->
    <div class="card border-0 shadow-sm rounded-4 bg-white mb-4 overflow-hidden">
        <div class="card-header bg-transparent border-0 pt-4 px-3 px-md-4 pb-2">
            <div class="d-flex flex-wrap align-items-center justify-content-between gap-2">
                <div class="d-flex align-items-center gap-2">
                    <span class="avatar avatar-sm rounded-3 bg-success-subtle text-success d-inline-flex align-items-center justify-content-center">
                        <i class="fa-solid fa-list-check fs-6"></i>
                    </span>
                    <div>
                        <h5 class="fw-bold mb-0 text-dark">{{ __('dashboard.linked_domains_card_title') }}</h5>
                        <small class="text-muted">{{ __('dashboard.linked_domains_card_desc') }}</small>
                    </div>
                </div>
                <span class="badge bg-light text-dark border px-3 py-2 rounded-pill font-monospace">
                    {{ $customDomains->count() }} {{ __('dashboard.custom_domain_unit') }}
                </span>
            </div>
        </div>
        <div class="card-body px-3 px-md-4 pb-4">
            @if($customDomains->count() > 0)
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0" id="connectedDomainsTable">
                        <thead class="table-light">
                            <tr>
                                <th>{{ __('dashboard.domain_col') }}</th>
                                <th class="text-center">{{ __('dashboard.domain_status_col') }}</th>
                                <th class="text-center">{{ __('dashboard.ssl_cert_col') }}</th>
                                <th class="text-center">{{ __('dashboard.added_date_col') }}</th>
                                <th class="text-end">{{ __('dashboard.actions') }}</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($customDomains as $customDomain)
                                <tr>
                                    <td data-label="{{ __('dashboard.domain_name') }}">
                                        <div class="d-flex align-items-center gap-2">
                                            <i class="fa-solid fa-globe text-primary"></i>
                                            <span class="fw-bold font-monospace fs-6 text-break" dir="ltr">{{ $customDomain->domain }}</span>
                                            @if($customDomain->status === 'active')
                                                <a href="https://{{ $customDomain->domain }}" target="_blank" class="text-muted small ms-1" title="{{ __('dashboard.open_store') }}">
                                                    <i class="fa-solid fa-arrow-up-right-from-square"></i>
                                                </a>
                                            @endif
                                        </div>
                                    </td>
                                    <td data-label="{{ __('dashboard.domain_status_col') }}" class="text-center">
                                        @if($customDomain->status === 'active')
                                            <span class="badge bg-success-subtle text-success border border-success border-opacity-25 px-3 py-1.5 rounded-pill">
                                                <i class="fa-solid fa-circle-check me-1"></i> {{ __('dashboard.active_and_running') }}
                                            </span>
                                        @elseif($customDomain->status === 'pending')
                                            <span class="badge bg-warning-subtle text-warning border border-warning border-opacity-25 px-3 py-1.5 rounded-pill">
                                                <i class="fa-solid fa-clock-rotate-left me-1"></i> {{ __('dashboard.pending_verification') }}
                                            </span>
                                        @else
                                            <span class="badge bg-danger-subtle text-danger border border-danger border-opacity-25 px-3 py-1.5 rounded-pill">
                                                <i class="fa-solid fa-circle-xmark me-1"></i> {{ $customDomain->status }}
                                            </span>
                                        @endif
                                    </td>
                                    <td data-label="{{ __('dashboard.ssl_cert_col') }}" class="text-center">
                                        @if($customDomain->ssl_status === 'active')
                                            <span class="badge bg-success text-white px-2.5 py-1 rounded-pill">
                                                <i class="fa-solid fa-lock me-1"></i> {{ __('dashboard.active_and_secure') }}
                                            </span>
                                        @elseif($customDomain->ssl_status === 'pending_validation')
                                            <span class="badge bg-warning text-dark px-2.5 py-1 rounded-pill">
                                                <i class="fa-solid fa-lock-open me-1"></i> {{ __('dashboard.verifying') }}
                                            </span>
                                        @else
                                            <span class="badge bg-secondary text-white px-2.5 py-1 rounded-pill">
                                                <i class="fa-solid fa-lock-open me-1"></i> {{ $customDomain->ssl_status ?? __('dashboard.pending_processing') }}
                                            </span>
                                        @endif
                                    </td>
                                    <td data-label="{{ __('dashboard.added_date_col') }}" class="text-center text-muted small">
                                        {{ $customDomain->created_at ? $customDomain->created_at->format('Y-m-d H:i') : '-' }}
                                    </td>
                                    <td data-label="{{ __('dashboard.actions') }}" class="text-end">
                                        <div class="d-inline-flex gap-2">
                                            <!-- Check Status Button -->
                                            <a href="{{ route('seller.domain.check', $customDomain->id) }}"
                                               class="btn btn-sm btn-outline-primary rounded-3 px-2.5 py-1"
                                               title="{{ __('dashboard.check_domain_status_tooltip') }}">
                                                <i class="fa-solid fa-arrows-rotate me-1"></i> {{ __('dashboard.check_status') }}
                                            </a>

                                            <!-- Delete Button -->
                                            <form action="{{ route('seller.domain.destroy', $customDomain->id) }}"
                                                  method="POST"
                                                  onsubmit="return confirm('{{ __('dashboard.confirm_delete_custom_domain') }}');"
                                                  class="d-inline">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-sm btn-outline-danger rounded-3 px-2.5 py-1" title="{{ __('dashboard.delete_domain_tooltip') }}">
                                                    <i class="fa-regular fa-trash-can"></i>
                                                </button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @else
                <div class="text-center py-5">
                    <div class="avatar avatar-xl rounded-circle bg-light text-muted mx-auto mb-3 d-inline-flex align-items-center justify-content-center" style="width: 70px; height: 70px;">
                        <i class="fa-solid fa-globe fs-2 text-secondary opacity-50"></i>
                    </div>
                    <h6 class="fw-bold text-dark mb-1">{{ __('dashboard.no_custom_domains_yet') }}</h6>
                    <p class="text-muted small mb-0">{{ __('dashboard.add_domain_in_form_hint') }}</p>
                </div>
            @endif
        </div>
    </div>
</div>

<style>
    /* Scoped Styles for Domain Management View */
    .domain-management-container {
        min-width: 0 !important;
        max-width: 100% !important;
    }

    .domain-hero-banner {
        background: linear-gradient(135deg, #42042d 0%, #680847 48%, #8e0b62 100%);
        border-radius: 1.25rem;
        color: #ffffff;
        position: relative;
        overflow: hidden;
        box-shadow: 0 10px 30px rgba(91, 7, 62, 0.22);
        padding: 2.25rem 2rem;
        margin-bottom: 1.75rem;
    }

    .domain-hero-banner::before {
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

    .domain-hero-banner::after {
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

    .domain-hero-banner .stat-pill {
        background: rgba(255, 255, 255, 0.12);
        backdrop-filter: blur(6px);
        -webkit-backdrop-filter: blur(6px);
        border: 1px solid rgba(255, 255, 255, 0.22);
        border-radius: 50rem;
        padding: 0.55rem 1.15rem;
        font-size: 0.9rem;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 0.5rem;
    }

    @media (max-width: 991.98px) {
        .domain-hero-banner {
            padding: 1.75rem 1.5rem;
        }
    }

    @media (max-width: 767.98px) {
        .domain-hero-banner {
            padding: 1.35rem 1.15rem;
            border-radius: 1rem;
            margin-bottom: 1.5rem;
        }

        .domain-hero-banner .stat-pill {
            width: 100%;
            font-size: 0.85rem;
            padding: 0.5rem 0.95rem;
            justify-content: flex-start;
        }
    }

    .bg-plum-subtle {
        background-color: rgba(164, 12, 114, 0.1) !important;
    }

    .text-plum {
        color: #a40c72 !important;
    }

    .hover-lift {
        transition: transform 0.2s ease, box-shadow 0.2s ease;
    }

    .hover-lift:hover {
        transform: translateY(-3px);
        box-shadow: 0 10px 20px rgba(0, 0, 0, 0.08) !important;
    }

    .hover-primary:hover {
        color: #0d6efd !important;
    }

    .avatar-md {
        width: 46px;
        height: 46px;
        display: flex;
        align-items: center;
        justify-content: center;
    }

    .avatar-sm {
        width: 36px;
        height: 36px;
    }

    .shadow-2xs {
        box-shadow: 0 1px 3px rgba(0, 0, 0, 0.04);
    }

    .backdrop-blur {
        backdrop-filter: blur(8px);
        -webkit-backdrop-filter: blur(8px);
    }

    /* Prevent table horizontal overflow on parent */
    .table-responsive {
        width: 100% !important;
        max-width: 100% !important;
        overflow-x: auto !important;
        -webkit-overflow-scrolling: touch;
    }

    /* Pure CSS Responsive Table for Mobile (< 992px) */
    @media (max-width: 991.98px) {
        #connectedDomainsTable,
        #connectedDomainsTable tbody,
        #connectedDomainsTable tr,
        #connectedDomainsTable td {
            display: block;
            width: 100% !important;
            box-sizing: border-box;
        }

        #connectedDomainsTable thead {
            display: none !important;
        }

        #connectedDomainsTable tbody tr {
            background: #ffffff;
            border: 1px solid #e9ecef !important;
            border-radius: 14px;
            margin-bottom: 1rem;
            padding: 0.5rem 0.75rem;
            box-shadow: 0 3px 10px rgba(0, 0, 0, 0.03);
        }

        #connectedDomainsTable tbody td {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 0.65rem 0.5rem;
            border: none !important;
            border-bottom: 1px dashed #edf2f7 !important;
            white-space: normal !important;
            text-align: left;
        }

        #connectedDomainsTable tbody td:last-child {
            border-bottom: none !important;
        }

        #connectedDomainsTable tbody td::before {
            content: attr(data-label);
            font-weight: 700;
            color: #495057;
            font-size: 0.85rem;
            margin-left: 1rem;
            flex-shrink: 0;
            text-align: right;
        }

        /* Mobile CNAME Table */
        #cnameTable,
        #cnameTable tbody,
        #cnameTable tr,
        #cnameTable td {
            display: block;
            width: 100% !important;
            box-sizing: border-box;
        }

        #cnameTable thead {
            display: none !important;
        }

        #cnameTable tbody tr {
            display: block;
            border: none;
        }

        #cnameTable tbody td {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 0.6rem 0.5rem;
            border: none !important;
            border-bottom: 1px dashed #edf2f7 !important;
        }

        #cnameTable tbody td:last-child {
            border-bottom: none !important;
        }

        #cnameTable tbody td::before {
            content: attr(data-label);
            font-weight: 700;
            color: #495057;
            font-size: 0.85rem;
            margin-left: 1rem;
            flex-shrink: 0;
            text-align: right;
        }
    }
</style>

<script>
function copyText(text, btnElement) {
    navigator.clipboard.writeText(text).then(function() {
        const icon = btnElement.querySelector('i');
        const originalClass = icon.className;
        icon.className = 'fa-solid fa-check text-success';
        setTimeout(function() {
            icon.className = originalClass;
        }, 1800);
    });
}

function copyAllNameservers() {
    const ns1El = document.getElementById('ns1_text');
    const ns2El = document.getElementById('ns2_text');
    const ns1 = ns1El ? ns1El.innerText.trim() : '';
    const ns2 = ns2El ? ns2El.innerText.trim() : '';
    const text = ns1 + '\n' + ns2;

    navigator.clipboard.writeText(text).then(function() {
        const icon = document.getElementById('copy_all_icon');
        if (icon) {
            icon.className = 'fa-solid fa-check text-success me-1';
            setTimeout(function() {
                icon.className = 'fa-regular fa-copy me-1';
            }, 1800);
        }
    });
}
</script>
