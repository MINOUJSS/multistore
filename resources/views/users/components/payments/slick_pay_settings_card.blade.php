@php
    $isSupplierRole = ($role ?? 'seller') === 'supplier';
    $updateRoute = $isSupplierRole
        ? route('supplier.payment_methods.slick_pay.update')
        : route('seller.payment_methods.slick_pay.update');
    $upgradeRoute = $isSupplierRole ? route('supplier.subscription') : route('seller.subscription');
    $currentMode = $slickPaySettings?->mode ?? 'sandbox';
    $centralWebhook = rtrim((string) config('app.url'), '/') . '/slickpay/webhook';
@endphp

<div class="col-12 col-xl-6">
    <div class="card border-0 shadow-sm rounded-4 h-100 bg-white overflow-hidden payment-card">
        <div class="card-header bg-white border-bottom border-light p-3 p-md-4 d-flex flex-column flex-sm-row align-items-start align-items-sm-center justify-content-between gap-2.5">
            <div class="d-flex align-items-center gap-3">
                <div class="stat-icon-wrapper rounded-3 text-white shadow-sm" style="background: linear-gradient(135deg, #2563eb 0%, #1d4ed8 100%);">
                    <i class="fa-solid fa-bolt-lightning fs-5"></i>
                </div>
                <div>
                    <div class="d-flex align-items-center gap-2 mb-1 flex-wrap">
                        <h5 class="fw-bold text-dark mb-0">{{ __('dashboard.slick_pay_title') }}</h5>
                        @if ($isSlickPayActive)
                            <span class="badge bg-success-subtle text-success rounded-pill px-2.5 py-1 small fw-bold">
                                <i class="fa-solid fa-circle-check me-1"></i> {{ __('dashboard.enabled') }}
                            </span>
                        @else
                            <span class="badge bg-secondary-subtle text-secondary rounded-pill px-2.5 py-1 small fw-bold">
                                <i class="fa-solid fa-circle-pause me-1"></i> {{ __('dashboard.disabled') }}
                            </span>
                        @endif
                    </div>
                    <p class="text-muted small mb-0">{{ __('dashboard.slick_pay_desc') }}</p>
                </div>
            </div>
            <div class="align-self-start align-self-sm-center">
                @if ($slickPayAuthorized)
                    <span class="badge bg-primary-subtle text-primary rounded-pill px-2.5 py-1 small fw-semibold">
                        <i class="fa-solid fa-award me-1"></i> {{ __('dashboard.available_in_plan') }}
                    </span>
                @else
                    <a href="{{ $upgradeRoute }}" class="badge bg-warning-subtle text-warning border border-warning-subtle rounded-pill px-2.5 py-1 text-decoration-none small fw-semibold">
                        <i class="fa-solid fa-crown me-1"></i> {{ __('dashboard.requires_plan_upgrade') }}
                    </a>
                @endif
            </div>
        </div>

        <div class="card-body p-3 p-md-4">
            <div class="alert alert-light border shadow-2xs rounded-3 p-3 mb-4 bg-light">
                <div class="d-flex align-items-start gap-2.5">
                    <i class="fa-solid fa-circle-info text-primary mt-1 fs-5"></i>
                    <div class="flex-grow-1">
                        <div class="fw-bold text-dark small mb-1">{{ __('dashboard.slick_pay_webhook_url_label') }}</div>
                        <p class="text-muted small mb-2" style="font-size: 0.8rem;">
                            {{ __('dashboard.slick_pay_webhook_hint') }}
                        </p>
                        <input type="text" class="form-control form-control-sm font-monospace bg-white text-dark small text-start border" value="{{ $centralWebhook }}" readonly>
                    </div>
                </div>
            </div>

            <form action="{{ $updateRoute }}" method="POST">
                @csrf

                <div class="d-flex align-items-center justify-content-between p-3 rounded-3 border bg-light mb-4 gap-2">
                    <div>
                        <label class="fw-bold text-dark mb-0 cursor-pointer" for="slick_pay_status_toggle">
                            {{ __('dashboard.enable_slick_pay_in_store') }}
                        </label>
                        <div class="text-muted small" style="font-size: 0.8rem;">{{ __('dashboard.enable_slick_pay_in_store_desc') }}</div>
                    </div>
                    <div class="form-check form-switch fs-5 m-0 p-0 d-flex align-items-center flex-shrink-0">
                        <input class="form-check-input ms-0 me-2" type="checkbox" role="switch" id="slick_pay_status_toggle" name="slick_pay_status" value="active" {{ $isSlickPayActive ? 'checked' : '' }}>
                    </div>
                </div>

                <div class="mb-3">
                    <label class="form-label fw-bold text-dark small">{{ __('dashboard.mode_environment') }}</label>
                    <div class="row g-2">
                        <div class="col-6">
                            <div class="form-check card-radio p-3 border rounded-3 h-100 {{ $currentMode === 'sandbox' ? 'border-primary bg-primary-subtle' : 'bg-light' }}">
                                <input class="form-check-input" type="radio" name="mode" id="slick_mode_sandbox" value="sandbox" {{ $currentMode === 'sandbox' ? 'checked' : '' }}>
                                <label class="form-check-label fw-semibold text-dark small cursor-pointer" for="slick_mode_sandbox">
                                    <i class="fa-solid fa-flask text-secondary me-1"></i> {{ __('dashboard.sandbox_mode') }}
                                </label>
                            </div>
                        </div>
                        <div class="col-6">
                            <div class="form-check card-radio p-3 border rounded-3 h-100 {{ $currentMode === 'live' ? 'border-success bg-success-subtle' : 'bg-light' }}">
                                <input class="form-check-input" type="radio" name="mode" id="slick_mode_live" value="live" {{ $currentMode === 'live' ? 'checked' : '' }}>
                                <label class="form-check-label fw-semibold text-dark small cursor-pointer" for="slick_mode_live">
                                    <i class="fa-solid fa-bolt text-warning me-1"></i> {{ __('dashboard.live_mode') }}
                                </label>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="mb-4">
                    <label for="slick_pay_public_key" class="form-label fw-bold text-dark small">
                        {{ __('dashboard.public_key') }} <span class="text-danger">*</span>
                    </label>
                    <div class="input-group">
                        <input type="password" class="form-control rounded-start-3 font-monospace small" id="slick_pay_public_key" name="public_key" value="{{ old('public_key', $slickPaySettings?->public_key) }}" placeholder="54|..." required>
                        <button class="btn btn-outline-secondary rounded-end-3" type="button" onclick="toggleSecretVisibility('slick_pay_public_key', this)">
                            <i class="fa-solid fa-eye"></i>
                        </button>
                    </div>
                </div>

                <div class="d-flex justify-content-stretch justify-content-sm-end">
                    <button type="submit" class="btn btn-primary fw-bold px-4 py-2.5 rounded-3 d-inline-flex align-items-center justify-content-center gap-2 shadow-sm w-100 w-sm-auto">
                        <i class="fa-solid fa-floppy-disk"></i>
                        <span>{{ __('dashboard.save_slick_pay_settings') }}</span>
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
