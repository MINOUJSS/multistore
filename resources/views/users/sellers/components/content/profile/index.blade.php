<div class="container-fluid py-3 px-3 px-md-4">
    <!-- Hero Welcome Banner -->
    <div class="profile-hero-banner">
        <div class="row align-items-center position-relative" style="z-index: 2;">
            <div class="col-lg-8 mb-3 mb-lg-0">
                <div class="d-inline-flex flex-wrap align-items-center gap-2 px-3 py-1 rounded-pill bg-white text-dark small fw-semibold mb-3 shadow-sm">
                    <i class="fa-solid fa-user-gear text-plum"></i>
                    <span>{{ __('dashboard.badge_profile_settings') }}</span>
                    <span class="opacity-50">|</span>
                    <span class="text-muted fw-normal">{{ now()->locale('ar')->translatedFormat('l, j F Y') }}</span>
                </div>
                <h1 class="fw-bold mb-2 text-white text-start fs-3 fs-md-2">
                    {{ __('dashboard.profile_settings_title') }}
                </h1>
                <p class="text-white-50 mb-0 fs-6" style="max-width: 580px; line-height: 1.6;">
                    {{ __('dashboard.profile_settings_desc') }}
                </p>
            </div>
            <div class="col-lg-4 text-lg-end">
                <a href="{{ route('seller.dashboard') }}"
                    class="btn btn-light text-dark fw-bold px-4 py-2 rounded-pill border-0 shadow-sm d-inline-flex align-items-center justify-content-center gap-2 w-100 w-lg-auto">
                    <i class="fas fa-arrow-right text-plum"></i>
                    <span>{{ __('dashboard.dashboard') }}</span>
                </a>
            </div>
        </div>
    </div>

    <!-- Alert Notifications -->
    @if ($errors->any())
        <div class="alert alert-danger border-0 shadow-sm rounded-3 p-3 mb-4">
            <ul class="mb-0 ps-3">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif
    @if (session('success'))
        <div class="alert alert-success border-0 shadow-sm rounded-3 p-3 mb-4 d-flex align-items-center justify-content-between">
            <div class="d-flex align-items-center gap-2">
                <i class="fa-solid fa-circle-check fs-5"></i>
                <span class="fw-semibold">{{ session('success') }}</span>
            </div>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif
    @if (session('error'))
        <div class="alert alert-danger border-0 shadow-sm rounded-3 p-3 mb-4 d-flex align-items-center justify-content-between">
            <div class="d-flex align-items-center gap-2">
                <i class="fa-solid fa-triangle-exclamation fs-5"></i>
                <span class="fw-semibold">{{ session('error') }}</span>
            </div>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    <div class="row g-4">
        <!-- Sidebar - الصورة الشخصية ونسبة الاكتمال -->
        <div class="col-12 col-lg-4 col-xl-3">
            <div class="card border-0 shadow-sm rounded-4 bg-white p-4 text-center sticky-top" style="top: 20px;">
                <!-- صورة الملف مع تأثيرات -->
                <div class="avatar-upload mb-3 position-relative mx-auto" style="width: 120px; height: 120px;">
                    <img id="avatarPreview"
                        src="{{ is_seller_has_avatar($seller->tenant_id) ? $seller->avatar : asset('asset/v1/users/dashboard/img/avatars/man.png') }}"
                        class="rounded-circle border border-4 border-white shadow-sm" alt="{{ __('dashboard.profile_image_alt') }}"
                        style="width: 100%; height: 120px; object-fit: cover;">
                    <form enctype="multipart/form-data">
                        <input id="avatarInput" type="file" name="avatar_Image" style="display: none;">
                    </form>
                    <button type="button" id="avataruploadbtn" onclick="document.getElementById('avatarInput')?.click();"
                        class="btn btn-seller-primary position-absolute bottom-0 end-0 rounded-circle p-0 d-flex align-items-center justify-content-center shadow-sm"
                        style="width: 36px; height: 36px;">
                        <i class="fas fa-camera fs-6"></i>
                    </button>
                </div>

                <!-- معلومات المستخدم -->
                <h5 class="fw-bold text-dark mb-1">{{ $seller->full_name }}</h5>
                <p class="text-muted small mb-3">
                    <i class="fas fa-envelope me-1 text-plum"></i> {{ $user->email }}
                </p>

                <!-- مستوى اكتمال الملف (متوافق 100% مع progress_bar_js.blade.php) -->
                <div class="progress-wrapper p-3 bg-light-subtle rounded-4 border mb-3">
                    <div class="d-flex justify-content-between mb-2 small">
                        <span class="fw-bold text-dark">{{ __('dashboard.profile_completion') }}</span>
                        <span class="text-primary fw-bold">75%</span>
                    </div>
                    <div class="progress rounded-pill" style="height: 8px;">
                        <div class="progress-bar bg-primary progress-bar-striped" style="width: 75%"></div>
                    </div>
                </div>

                <!-- Request Validation Action -->
                @if ($seller->approval_status != 'approved')
                    <div class="pt-2">
                        <form id="requestValidationForm" action="{{ route('seller.profile.request.validation') }}" method="POST">
                            @csrf
                        </form>
                        <button id="submit-validation-request" type="submit" class="btn btn-seller-primary w-100 rounded-3 py-2 fw-bold shadow-sm">
                            <i class="fa-solid fa-shield-check me-1"></i> {{ __('dashboard.request_account_verification') }}
                        </button>
                    </div>
                @else
                    <div class="d-inline-flex align-items-center gap-1.5 px-3 py-1.5 bg-success-subtle text-success border border-success border-opacity-25 rounded-pill small fw-bold">
                        <i class="fa-solid fa-circle-check"></i> {{ __('dashboard.account_verified_active') }}
                    </div>
                @endif
            </div>
        </div>

        <!-- Main Content Panel -->
        <div class="col-12 col-lg-8 col-xl-9">
            <div class="card border-0 shadow-sm rounded-4 bg-white overflow-hidden">
                <!-- Navigation Tabs Header -->
                <div class="card-header bg-light-subtle border-bottom p-3">
                    <ul class="nav nav-pills gap-2" id="profile-tab" role="tablist">
                        <li class="nav-item" role="presentation">
                            <button class="nav-link rounded-3 fw-bold px-3.5 py-2.5 active" id="personal-tab" data-bs-toggle="pill"
                                data-bs-target="#personal" type="button">
                                <i class="fas fa-user me-1.5 text-plum"></i> {{ __('dashboard.tab_basic_info') }}
                            </button>
                        </li>
                        <li class="nav-item" role="presentation">
                            <button class="nav-link rounded-3 fw-bold px-3.5 py-2.5" id="security-tab" data-bs-toggle="pill"
                                data-bs-target="#security" type="button">
                                <i class="fas fa-lock me-1.5 text-danger"></i> {{ __('dashboard.tab_security_password') }}
                            </button>
                        </li>
                        <li class="nav-item" role="presentation">
                            <button class="nav-link rounded-3 fw-bold px-3.5 py-2.5" id="chargily-tab" data-bs-toggle="pill"
                                data-bs-target="#chargily" type="button">
                                <i class="fas fa-credit-card me-1.5 text-primary"></i> {{ __('dashboard.tab_chargily_account') }}
                            </button>
                        </li>
                        <li class="nav-item" role="presentation">
                            <button class="nav-link rounded-3 fw-bold px-3.5 py-2.5" id="bank-tab" data-bs-toggle="pill"
                                data-bs-target="#bank" type="button">
                                <i class="fas fa-bank me-1.5 text-success"></i> {{ __('dashboard.tab_bank_account_ccp') }}
                            </button>
                        </li>
                    </ul>
                </div>

                <div class="card-body p-4 p-md-5">
                    <div class="tab-content" id="profile-tabContent">
                        <!-- Personal Info Tab -->
                        <div class="tab-pane fade show active" id="personal" role="tabpanel">
                            <form action="{{ route('seller.profile.update') }}" method="POST" class="row g-4" enctype="multipart/form-data">
                                @csrf
                                <div class="col-12 col-md-6">
                                    <label class="form-label fw-bold text-dark small">{{ __('dashboard.full_name_label') }}</label>
                                    <div class="input-group">
                                        <span class="input-group-text bg-light border-end-0"><i class="fas fa-user text-muted"></i></span>
                                        <input name="full_name" type="text" class="form-control border-start-0" value="{{ $seller->full_name }}">
                                    </div>
                                </div>
                                <div class="col-12 col-md-6">
                                    <label class="form-label fw-bold text-dark small">{{ __('dashboard.last_name_label') }}</label>
                                    <div class="input-group">
                                        <span class="input-group-text bg-light border-end-0"><i class="fas fa-user-tag text-muted"></i></span>
                                        <input name="last_name" type="text" class="form-control border-start-0" value="{{ $seller->last_name }}">
                                    </div>
                                </div>
                                <div class="col-12 col-md-6">
                                    <label class="form-label fw-bold text-dark small">{{ __('dashboard.first_name_label') }}</label>
                                    <div class="input-group">
                                        <span class="input-group-text bg-light border-end-0"><i class="fas fa-user text-muted"></i></span>
                                        <input name="first_name" type="text" class="form-control border-start-0" value="{{ $seller->first_name }}">
                                    </div>
                                </div>
                                <div class="col-12 col-md-6">
                                    <label class="form-label fw-bold text-dark small">{{ __('dashboard.email_address_label') }}</label>
                                    <div class="input-group">
                                        <span class="input-group-text bg-light border-end-0"><i class="fas fa-envelope text-muted"></i></span>
                                        <input type="email" name="email" class="form-control border-start-0" value="{{ $user->email }}">
                                    </div>
                                </div>
                                <div class="col-12 col-md-6">
                                    <label class="form-label fw-bold text-dark small">{{ __('dashboard.phone_number_label') }}</label>
                                    <div class="input-group">
                                        <span class="input-group-text bg-light border-end-0"><i class="fas fa-phone text-muted"></i></span>
                                        <input type="tel" name="phone" class="form-control border-start-0" value="{{ $user->phone }}">
                                    </div>
                                </div>
                                <div class="col-12 col-md-6">
                                    <label class="form-label fw-bold text-dark small">{{ __('dashboard.gender_label') }}</label>
                                    <div class="input-group">
                                        <span class="input-group-text bg-light border-end-0"><i class="fas fa-venus-mars text-muted"></i></span>
                                        <select class="form-select border-start-0" name="sex" id="sex">
                                            <option value="null">{{ __('dashboard.not_specified') }}</option>
                                            <option value="male" {{ $seller->sex == 'male' ? 'selected' : '' }}>{{ __('dashboard.gender_male') }}</option>
                                            <option value="female" {{ $seller->sex == 'female' ? 'selected' : '' }}>{{ __('dashboard.gender_female') }}</option>
                                        </select>
                                    </div>
                                </div>
                                <div class="col-12 col-md-6">
                                    <label class="form-label fw-bold text-dark small">{{ __('dashboard.birth_date_label') }}</label>
                                    <div class="input-group">
                                        <span class="input-group-text bg-light border-end-0"><i class="fas fa-calendar-day text-muted"></i></span>
                                        <input type="date" class="form-control border-start-0" name="birth_date" id="birth_date"
                                            value="{{ $seller->birth_date ?? '' }}" max="{{ now()->format('Y-m-d') }}">
                                    </div>
                                </div>
                                <div class="col-12 col-md-6">
                                    <label class="form-label fw-bold text-dark small">{{ __('dashboard.trusted_merchants_list') }}</label>
                                    <div class="p-2.5 border rounded-3 bg-light-subtle d-flex align-items-center gap-3">
                                        <div class="form-check form-switch mb-0">
                                            <input class="form-check-input cursor-pointer" type="checkbox"
                                                id="approved_list_chekbox" name="part_of_approved_list"
                                                {{ $seller->part_of_approved_list == 'yes' ? 'checked' : '' }}>
                                            <label class="form-check-label fw-bold text-dark small cursor-pointer" for="approved_list_chekbox">{{ __('dashboard.enable_appearance_in_list') }}</label>
                                        </div>
                                    </div>
                                    <small class="text-muted fs-7 mt-1 d-block">{{ __('dashboard.trusted_merchants_desc') }}</small>
                                </div>
                                <div class="col-12 col-md-6">
                                    <label class="form-label fw-bold text-dark small">{{ __('dashboard.store_name_label') }}</label>
                                    <div class="input-group">
                                        <span class="input-group-text bg-light border-end-0"><i class="fas fa-store text-muted"></i></span>
                                        <input type="text" name="store_name" class="form-control border-start-0" value="{{ $seller->store_name }}">
                                    </div>
                                </div>
                                <div class="col-12 col-md-6">
                                    <label class="form-label fw-bold text-dark small">{{ __('dashboard.wilaya') }}</label>
                                    <div class="input-group">
                                        <span class="input-group-text bg-light border-end-0"><i class="fas fa-map-marker-alt text-muted"></i></span>
                                        <select id="inputWilaya" name="wilaya" class="form-select border-start-0 @error('wilaya') is-invalid @enderror">
                                            <option value="null">{{ __('dashboard.select_wilaya_placeholder') }}</option>
                                            @foreach ($wilayas as $wilaya)
                                                <option value="{{ $wilaya->id }}"
                                                    {{ old('wilaya', $seller->wilaya) == $wilaya->id ? 'selected' : '' }}>
                                                    {{ $wilaya->ar_name ?? $wilaya->name }}
                                                </option>
                                            @endforeach
                                        </select>
                                        @error('wilaya')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>
                                <div class="col-12 col-md-6">
                                    <label class="form-label fw-bold text-dark small">{{ __('dashboard.daira') }}</label>
                                    <div class="input-group">
                                        <span class="input-group-text bg-light border-end-0"><i class="fas fa-map-marked-alt text-muted"></i></span>
                                        <select id="inputDayra" name="dayra" class="form-select border-start-0 @error('dayra') is-invalid @enderror">
                                            <option value="null">{{ __('dashboard.select_daira_placeholder') }}</option>
                                            @php
                                                $sellerDayra = (!empty($seller->dayra) && $seller->dayra !== 'null' && is_numeric($seller->dayra))
                                                    ? \App\Models\Dayra::find($seller->dayra)
                                                    : null;
                                            @endphp
                                            @if ($sellerDayra)
                                                <option value="{{ $sellerDayra->id }}" selected>
                                                    {{ $sellerDayra->ar_name }}</option>
                                            @endif
                                        </select>
                                        @error('dayra')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>
                                <div class="col-12 col-md-6">
                                    <label class="form-label fw-bold text-dark small">{{ __('dashboard.commune') }}</label>
                                    <div class="input-group">
                                        <span class="input-group-text bg-light border-end-0"><i class="fas fa-map-pin text-muted"></i></span>
                                        <select id="inputBaladia" class="form-select border-start-0" name="baladia">
                                            <option value="null">{{ __('dashboard.not_specified') }}</option>
                                            @php
                                                $sellerBaladia = (!empty($seller->baladia) && $seller->baladia !== 'null' && is_numeric($seller->baladia))
                                                    ? \App\Models\Baladia::find($seller->baladia)
                                                    : null;
                                            @endphp
                                            @if ($sellerBaladia)
                                                <option value="{{ $sellerBaladia->id }}" selected>
                                                    {{ $sellerBaladia->ar_name }}</option>
                                            @endif
                                        </select>
                                    </div>
                                </div>
                                <div class="col-12">
                                    <label class="form-label fw-bold text-dark small">{{ __('dashboard.full_address_label') }}</label>
                                    <div class="input-group">
                                        <span class="input-group-text bg-light border-end-0"><i class="fas fa-map-marked-alt text-muted"></i></span>
                                        <textarea name="address" class="form-control border-start-0" rows="3" placeholder="{{ __('dashboard.detailed_address_placeholder') }}">{{ $seller->address }}</textarea>
                                    </div>
                                </div>
                                <div class="col-12">
                                    <label class="form-label fw-bold text-dark small">{{ __('dashboard.id_card_label') }}</label>
                                    <div class="input-group mb-1">
                                        <span class="input-group-text bg-light border-end-0"><i class="fas fa-id-card text-muted"></i></span>
                                        <input type="file" class="form-control border-start-0" name="id_card_image" id="id_card_image" accept="image/*">
                                    </div>
                                    <small class="text-muted fs-7">{{ __('dashboard.id_card_req_desc') }}</small>
                                </div>
                                @if ($seller->id_card_image != null)
                                    <div class="col-12 text-center">
                                        <div class="p-2 border rounded-4 bg-light-subtle d-inline-block shadow-sm">
                                            <img src="{{ $seller->id_card_image }}" alt="{{ __('dashboard.id_card_alt') }}" class="img-fluid rounded-3" style="max-height: 200px; object-fit: contain;">
                                        </div>
                                    </div>
                                @endif
                                <div class="col-12 text-end">
                                    <button type="submit" class="btn btn-seller-primary px-5 py-2.5 rounded-3 fw-bold shadow-sm">
                                        <i class="fas fa-save me-1"></i> {{ __('dashboard.save_changes_btn') }}
                                    </button>
                                </div>
                            </form>
                        </div>

                        <!-- Security Tab -->
                        <div class="tab-pane fade" id="security" role="tabpanel">
                            <form action="{{ route('seller.profile.password.update') }}" method="POST" class="row g-4">
                                @csrf
                                <div class="col-12">
                                    <div class="alert alert-info border-0 rounded-3 bg-plum-subtle text-plum p-3">
                                        <i class="fas fa-info-circle me-1"></i> {{ __('dashboard.leave_password_blank_info') }}
                                    </div>
                                </div>

                                <div class="col-12 col-md-6">
                                    <label class="form-label fw-bold text-dark small">{{ __('dashboard.current_password_label') }}</label>
                                    <div class="input-group">
                                        <span class="input-group-text bg-light border-end-0"><i class="fas fa-lock text-muted"></i></span>
                                        <input name="old_password" type="password"
                                            class="form-control border-start-0 border-end-0 @error('old_password') is-invalid @enderror"
                                            value="{{ old('old_password') }}">
                                        <button class="btn btn-outline-secondary toggle-password" type="button">
                                            <i class="fas fa-eye"></i>
                                        </button>
                                    </div>
                                    @error('old_password')
                                        <div class="invalid-feedback d-block">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="col-12 col-md-6">
                                    <label class="form-label fw-bold text-dark small">{{ __('dashboard.new_password_label') }}</label>
                                    <div class="input-group mb-1">
                                        <span class="input-group-text bg-light border-end-0"><i class="fas fa-lock text-muted"></i></span>
                                        <input name="password" type="password"
                                            class="form-control border-start-0 border-end-0 @error('password') is-invalid @enderror"
                                            value="{{ old('password') }}">
                                        <button class="btn btn-outline-secondary toggle-password" type="button">
                                            <i class="fas fa-eye"></i>
                                        </button>
                                    </div>
                                    <small class="text-muted fs-7">{{ __('dashboard.password_min_chars_info') }}</small>
                                    @error('password')
                                        <div class="invalid-feedback d-block">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="col-12 col-md-6">
                                    <label class="form-label fw-bold text-dark small">{{ __('dashboard.confirm_new_password_label') }}</label>
                                    <div class="input-group">
                                        <span class="input-group-text bg-light border-end-0"><i class="fas fa-lock text-muted"></i></span>
                                        <input name="password_confirmation" type="password"
                                            class="form-control border-start-0 border-end-0 @error('password_confirmation') is-invalid @enderror"
                                            value="{{ old('password_confirmation') }}">
                                        <button class="btn btn-outline-secondary toggle-password" type="button">
                                            <i class="fas fa-eye"></i>
                                        </button>
                                    </div>
                                    @error('password_confirmation')
                                        <div class="invalid-feedback d-block">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="col-12 text-end">
                                    <button type="submit" class="btn btn-seller-primary px-5 py-2.5 rounded-3 fw-bold shadow-sm">
                                        <i class="fas fa-lock me-1"></i> {{ __('dashboard.update_password_btn') }}
                                    </button>
                                </div>
                            </form>
                        </div>

                        <!-- Chargily Tab -->
                        <div class="tab-pane fade" id="chargily" role="tabpanel">
                            <!-- Chargily Webhook Info Alert -->
                            <div class="alert alert-warning border-0 shadow-sm rounded-3 p-3 mb-4 position-relative" style="background-color: #fff9eb; border-right: 4px solid #f59e0b !important;">
                                <div class="d-flex align-items-start gap-3">
                                    <div class="rounded-circle d-flex align-items-center justify-content-center flex-shrink-0"
                                         style="width: 40px; height: 40px; background: rgba(245, 158, 11, 0.15); color: #d97706;">
                                        <i class="fas fa-link fs-5"></i>
                                    </div>
                                    <div class="flex-grow-1">
                                        <div class="d-flex align-items-center gap-2 mb-1 flex-wrap">
                                            <h6 class="fw-bold text-dark mb-0">{{ __('dashboard.chargily_webhook_alert_title') }}</h6>
                                            <span class="badge bg-warning text-dark px-2 py-0.5 rounded-pill small fw-bold">{{ __('dashboard.required_badge') }}</span>
                                        </div>
                                        <p class="text-muted small mb-2 lh-base">
                                            {!! __('dashboard.chargily_webhook_full_guide') !!}
                                        </p>
                                        <div class="input-group input-group-sm">
                                            <input type="text" 
                                                   class="form-control font-monospace bg-white border-warning-subtle text-dark small text-start" 
                                                   id="chargilyWebhookInput" 
                                                   value="{{ route('chargilypay.webhook_endpoint') }}" 
                                                   readonly 
                                                   dir="ltr">
                                            <button class="btn btn-warning text-dark fw-bold px-3 d-flex align-items-center gap-1 shadow-none" 
                                                    type="button" 
                                                    onclick="const inp = document.getElementById('chargilyWebhookInput'); if (navigator.clipboard && window.isSecureContext) { navigator.clipboard.writeText(inp.value); } else { inp.select(); document.execCommand('copy'); } const lbl = this.querySelector('.btn-copy-label'); const orig = lbl.innerText; lbl.innerText = '{{ __('dashboard.copied_btn_label') }}'; setTimeout(() => lbl.innerText = orig, 2000);">
                                                <i class="fas fa-copy"></i>
                                                <span class="btn-copy-label">{{ __('dashboard.copy_link_btn') }}</span>
                                            </button>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <form action="{{ route('seller.profile.chargily-settings.update') }}" method="POST" class="row g-4">
                                @csrf
                                <div class="col-12 col-md-6">
                                    <label class="form-label fw-bold text-dark small">{{ __('dashboard.chargily_public_key') }}</label>
                                    <div class="input-group">
                                        <span class="input-group-text bg-light border-end-0"><i class="fas fa-key text-muted"></i></span>
                                        <input type="text" name="public_key" class="form-control border-start-0"
                                            @if ($chargily_settings != null) value="{{ $chargily_settings->public_key }}" @endif>
                                    </div>
                                </div>
                                <div class="col-12 col-md-6">
                                    <label class="form-label fw-bold text-dark small">{{ __('dashboard.chargily_secret_key') }}</label>
                                    <div class="input-group">
                                        <span class="input-group-text bg-light border-end-0"><i class="fas fa-key text-muted"></i></span>
                                        <input type="text" name="secret_key" class="form-control border-start-0"
                                            @if ($chargily_settings != null) value="{{ $chargily_settings->secret_key }}" @endif>
                                    </div>
                                </div>
                                <div class="col-12 col-md-6">
                                    <label class="form-label fw-bold text-dark small">{{ __('dashboard.chargily_mode_label') }}</label>
                                    <div class="p-2.5 border rounded-3 bg-light-subtle d-flex align-items-center gap-3">
                                        <div class="form-check form-switch mb-0">
                                            <input class="form-check-input cursor-pointer" type="checkbox" name="mode"
                                                id="flexSwitchCheckDefault"
                                                @if ($chargily_settings != null && $chargily_settings->mode == 'live') checked @endif>
                                            <label class="form-check-label fw-bold text-dark small cursor-pointer" for="flexSwitchCheckDefault">{{ __('dashboard.live_mode_label') }}</label>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-12">
                                    <button type="submit" class="btn btn-seller-primary w-100 rounded-3 py-2.5 fw-bold shadow-sm">
                                        <i class="fas fa-save me-1"></i> {{ __('dashboard.save_chargily_settings') }}
                                    </button>
                                </div>
                            </form>
                            @if ($chargily_settings != null)
                                <form action="{{ route('seller.profile.chargily-settings.delete') }}" method="POST">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-outline-danger w-100 rounded-3 py-2.5 fw-bold mt-3"
                                        onsubmit="return confirm('{{ __('dashboard.confirm_delete_chargily_account') }}')">
                                        <i class="fas fa-trash me-1"></i> {{ __('dashboard.delete_chargily_account') }}
                                    </button>
                                </form>
                            @endif
                        </div>

                        <!-- Bank Tab -->
                        <div class="tab-pane fade" id="bank" role="tabpanel">
                            <form action="{{ route('seller.profile.bank-settings.update') }}" method="POST" class="row g-4">
                                @csrf
                                <div class="col-12 col-md-6">
                                    <label class="form-label fw-bold text-dark small">{{ __('dashboard.bank_account_holder_name') }}</label>
                                    <div class="input-group">
                                        <span class="input-group-text bg-light border-end-0"><i class="fas fa-user text-muted"></i></span>
                                        <input type="text" name="name" class="form-control border-start-0"
                                            @if ($bank_settings != null) value="{{ $bank_settings->name }}" @endif
                                            placeholder="{{ __('dashboard.bank_name_placeholder') }}">
                                    </div>
                                </div>
                                <div class="col-12 col-md-6">
                                    <label class="form-label fw-bold text-dark small">{{ __('dashboard.bank_institution_name') }}</label>
                                    <div class="input-group">
                                        <span class="input-group-text bg-light border-end-0"><i class="fas fa-bank text-muted"></i></span>
                                        <input type="text" name="bank_name" class="form-control border-start-0"
                                            @if ($bank_settings != null) value="{{ $bank_settings->bank_name }}" @endif
                                            placeholder="{{ __('dashboard.bank_example_placeholder') }}">
                                    </div>
                                </div>
                                <div class="col-12 col-md-6">
                                    <label class="form-label fw-bold text-dark small">{{ __('dashboard.bank_account_number_rip') }}</label>
                                    <div class="input-group">
                                        <span class="input-group-text bg-light border-end-0"><i class="fas fa-key text-muted"></i></span>
                                        <input type="text" name="account_number" class="form-control border-start-0"
                                            @if ($bank_settings != null) value="{{ $bank_settings->account_number }}" @endif
                                            placeholder="Rip: 007779999XXXXXXX">
                                    </div>
                                </div>
                                <div class="col-12">
                                    <button type="submit" class="btn btn-seller-primary w-100 rounded-3 py-2.5 fw-bold shadow-sm">
                                        <i class="fas fa-save me-1"></i> {{ __('dashboard.save_bank_details') }}
                                    </button>
                                </div>
                            </form>

                            @if ($bank_settings != null)
                                <form action="{{ route('seller.profile.bank-settings.delete') }}" method="POST">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-outline-danger w-100 rounded-3 py-2.5 fw-bold mt-3"
                                        onsubmit="return confirm('{{ __('dashboard.confirm_delete_bank_details') }}')">
                                        <i class="fas fa-trash me-1"></i> {{ __('dashboard.delete_bank_details') }}
                                    </button>
                                </form>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
    /* Profile Hero Banner (Certified Ideal Hero Pattern) */
    .profile-hero-banner {
        background: linear-gradient(135deg, #42042d 0%, #680847 48%, #8e0b62 100%);
        border-radius: 1.25rem;
        color: #ffffff;
        position: relative;
        overflow: hidden;
        box-shadow: 0 10px 30px rgba(91, 7, 62, 0.22);
        padding: 2.25rem 2rem;
        margin-bottom: 2rem;
    }

    .profile-hero-banner::before {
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

    .profile-hero-banner::after {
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
        .profile-hero-banner {
            padding: 1.75rem 1.5rem;
        }
    }

    @media (max-width: 767.98px) {
        .profile-hero-banner {
            padding: 1.35rem 1.15rem;
            border-radius: 1rem;
            margin-bottom: 1.5rem;
        }
    }

    .bg-plum-subtle {
        background-color: rgba(164, 12, 114, 0.1);
    }

    .border-plum-subtle {
        border-color: rgba(164, 12, 114, 0.25) !important;
    }

    .text-plum {
        color: #a40c72 !important;
    }

    .bg-plum-gradient {
        background: linear-gradient(135deg, #a40c72 0%, #790b54 100%) !important;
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

    .cursor-pointer {
        cursor: pointer;
    }

    .avatar-upload {
        transition: transform 0.3s ease;
    }

    .avatar-upload:hover {
        transform: scale(1.03);
    }

    /* Style Nav Pills Tabs */
    #profile-tab .nav-link {
        color: #475569;
        background-color: #f8fafc;
        border: 1px solid #e2e8f0;
        transition: all 0.2s ease;
    }

    #profile-tab .nav-link.active {
        color: #ffffff !important;
        background: linear-gradient(135deg, #a40c72 0%, #790b54 100%) !important;
        border-color: transparent !important;
        box-shadow: 0 4px 10px rgba(164, 12, 114, 0.25);
    }

    #profile-tab .nav-link.active i {
        color: #ffffff !important;
    }
</style>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        // Check if we should activate specific tabs
        const shouldActivateSecurityTab = {{ session()->has('activate_security_tab') ? 'true' : 'false' }};
        const shouldActivateChargilyTab = {{ session()->has('activate_chargily_tab') ? 'true' : 'false' }};
        const shouldActivatebankTab = {{ session()->has('activate_bank_tab') ? 'true' : 'false' }};

        if (shouldActivateSecurityTab) {
            const securityTab = document.getElementById('security-tab');
            const securityPane = document.getElementById('security');

            document.querySelectorAll('#profile-tab .nav-link').forEach(tab => tab.classList.remove('active'));
            document.querySelectorAll('.tab-pane').forEach(pane => pane.classList.remove('show', 'active'));

            securityTab.classList.add('active');
            securityPane.classList.add('show', 'active');
            securityTab.scrollIntoView({ behavior: 'smooth', block: 'nearest' });
        } else if (shouldActivateChargilyTab) {
            const chargilyTab = document.getElementById('chargily-tab');
            const chargilyPane = document.getElementById('chargily');

            document.querySelectorAll('#profile-tab .nav-link').forEach(tab => tab.classList.remove('active'));
            document.querySelectorAll('.tab-pane').forEach(pane => pane.classList.remove('show', 'active'));

            chargilyTab.classList.add('active');
            chargilyPane.classList.add('show', 'active');
            chargilyTab.scrollIntoView({ behavior: 'smooth', block: 'nearest' });
        } else if (shouldActivatebankTab) {
            const bankTab = document.getElementById('bank-tab');
            const bankPane = document.getElementById('bank');

            document.querySelectorAll('#profile-tab .nav-link').forEach(tab => tab.classList.remove('active'));
            document.querySelectorAll('.tab-pane').forEach(pane => pane.classList.remove('show', 'active'));

            bankTab.classList.add('active');
            bankPane.classList.add('show', 'active');
            bankTab.scrollIntoView({ behavior: 'smooth', block: 'nearest' });
        }

        // Clear the activation flag from session
        @if (session()->has('activate_security_tab'))
            fetch('{{ route('seller.clear.tab.flag') }}', {
                method: 'GET',
                headers: {
                    'X-CSRF-TOKEN': '{{ csrf_token() }}'
                }
            });
        @endif
    });
</script>
