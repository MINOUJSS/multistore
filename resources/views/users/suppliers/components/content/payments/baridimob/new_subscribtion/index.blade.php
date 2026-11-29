<div class="container-fluid py-3 px-3 px-md-4">
    <!-- Hero Welcome Banner -->
    <div class="orders-hero p-4 p-md-5 mb-4 shadow-sm text-white position-relative overflow-hidden"
        style="background: linear-gradient(135deg, #0f172a 0%, #1e293b 50%, #2563eb 100%); border-radius: 1.25rem;">
        <div class="row align-items-center position-relative z-1">
            <div class="col-lg-8 mb-3 mb-lg-0">
                <div
                    class="d-inline-flex align-items-center gap-2 px-3 py-1 bg-white bg-opacity-10 rounded-pill text-white small mb-3 border border-white border-opacity-15 backdrop-blur">
                    <i class="fa-solid fa-mobile-screen-button text-warning"></i>
                    <span class="fw-semibold">{{ __('dashboard.pay_via_baridimob_new_sub_heading') }}</span>
                    <span class="opacity-50">|</span>
                    <span class="opacity-90">{{ now()->locale(app()->getLocale())->translatedFormat('l, j F Y') }}</span>
                </div>
                <h1 class="display-6 fw-bold mb-2 text-white text-start">
                    {{ __('dashboard.pay_via_baridimob_new_sub_heading') }}
                </h1>
                <p class="text-white-50 mb-0 leading-relaxed fs-6">
                    {{ __('dashboard.transfer_amount_via_baridimob_hint') }}
                </p>
            </div>
            <div class="col-lg-4 text-lg-end">
                <a href="{{ route('supplier.subscription') }}"
                    class="btn btn-light text-dark fw-bold px-3.5 py-2.5 rounded-3 border-0 shadow-sm d-inline-flex align-items-center gap-2">
                    <i class="fas fa-arrow-right"></i>
                    <span>{{ __('dashboard.back_to_plans') }}</span>
                </a>
            </div>
        </div>
        <!-- Decorative Glow Background Effects -->
        <div class="position-absolute rounded-circle bg-white opacity-10"
            style="width: 250px; height: 250px; top: -60px; left: -60px; pointer-events: none; filter: blur(40px);">
        </div>
        <div class="position-absolute rounded-circle bg-primary opacity-10"
            style="width: 180px; height: 180px; bottom: -40px; right: 10%; pointer-events: none; filter: blur(30px);">
        </div>
    </div>

    <!-- Main Payment Container Grid -->
    <div class="row justify-content-center">
        <div class="col-12 col-lg-8 col-xl-7">
            <div class="card border-0 shadow-sm rounded-4 overflow-hidden bg-white text-center p-4 p-md-5 mb-4">
                <div class="p-3 bg-light rounded-4 mb-4 d-inline-block">
                    <img src="{{ asset('asset/v1/users/dashboard/img/payments/baridimaobe.png') }}" alt="{{ __('dashboard.baridi_mob') }}"
                        class="img-fluid" style="max-height: 100px; object-fit: contain;">
                </div>
                <h4 class="fw-bold text-dark mb-2">{{ __('dashboard.pay_via_baridimob_title') }} BaridiMob</h4>
                <p class="text-muted small mb-4">
                    {{ __('dashboard.transfer_will_be_processed_hint') }}
                </p>

                <!-- {{ __('dashboard.subscription_info') }} -->
                <div class="text-start bg-light-subtle rounded-4 p-4 border mb-4">
                    <h6 class="fw-bold text-navy mb-3 border-bottom pb-2">
                        <i class="fa-solid fa-receipt me-1"></i> {{ __('dashboard.wholesale_new_plan_info') }}:
                    </h6>
                    <div class="d-flex justify-content-between align-items-center mb-2.5 pb-2 border-bottom">
                        <span class="text-muted small">{{ __('dashboard.plan_name') }}:</span>
                        <span class="fw-bold text-dark fs-6">{{ $plan->name }}</span>
                    </div>
                    <div class="d-flex justify-content-between align-items-center mb-2.5 pb-2 border-bottom">
                        <span class="text-muted small">{{ __('dashboard.subscription_duration') }}:</span>
                        <span class="fw-bold text-dark">{{ $duration }} {{ __('dashboard.days') }}</span>
                    </div>
                    <div class="d-flex justify-content-between align-items-center mb-3 pb-2 border-bottom">
                        <span class="text-muted small">{{ __('dashboard.amount_due_colon') }}</span>
                        <span class="fw-bold text-success fs-5">{{ number_format($price, 2) }} {{ __('dashboard.currency_dzd') }}</span>
                    </div>

                    <div class="mt-3">
                        <span class="fw-bold text-dark d-block mb-2.5 small">{{ __('dashboard.plan_features_permissions') }}</span>
                        <ul class="list-group list-group-flush border-0 p-0" style="list-style: none;">
                            @foreach($plan->authorizations as $auth)
                                <li class="py-1.5 border-0 d-flex align-items-center gap-2 small">
                                    @if($auth->is_enabled !== 0)
                                        <i class="fas fa-check-circle text-success fs-6"></i>
                                        <span class="text-dark fw-semibold">{{ $auth->description }}</span>
                                    @else
                                        <i class="fas fa-times-circle text-danger fs-6"></i>
                                        <span class="text-muted text-decoration-line-through">{{ $auth->description }}</span>
                                    @endif
                                </li>
                            @endforeach
                        </ul>
                    </div>
                </div>

                <!-- {{ __('dashboard.official_account_card') }} -->
                @include('users.suppliers.components.content.payments.inc.admin_account_card', ['type' => 'baridimob'])

                <!-- {{ __('dashboard.payment_form_and_proof') }} -->
                <form action="{{ route('supplier.new.subscription.payment.baridimob') }}" method="POST" enctype="multipart/form-data" class="text-start">
                    @csrf
                    <input type="hidden" name="plan_id" value="{{ $plan->id }}">
                    <input type="hidden" name="sub_plan_id" value="{{ $sub_plan_id }}">
                    <input type="hidden" name="payment_method" value="baridimob">

                    <div class="mb-4">
                        <label for="payment_proof" class="form-label fw-bold text-dark small">
                            <i class="fa-solid fa-cloud-arrow-up text-navy me-1"></i> {{ __('dashboard.upload_payment_receipt') }} <span class="text-danger">*</span>
                        </label>
                        <input type="file" name="payment_proof" id="payment_proof"
                            class="form-control rounded-3 p-2.5 shadow-none" accept="application/pdf, image/jpeg, image/png" required>
                        <small class="text-muted d-block mt-2 fs-7">
                            {{ __('dashboard.allowed_proof_formats_detailed') }}
                        </small>
                    </div>

                    <button type="submit"
                        class="btn btn-supplier-primary w-100 rounded-3 py-3 fw-bold shadow-sm d-inline-flex align-items-center justify-content-center gap-2 fs-6">
                        <i class="fa-solid fa-paper-plane"></i>
                        <span>{{ __('dashboard.confirm_and_submit_baridimob') }}</span>
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>

<!-- {{ __('dashboard.success_alert') }} -->
@if(session()->has('success'))
<script>
    Swal.fire({
        icon: 'success',
        title: '{{ __('dashboard.recharge_request_submitted_success') }}',
        text: '{{ session('success') }}',
        confirmButtonText: '{{ __('dashboard.ok') }}',
        timer: 3000
    });
</script>
@endif

<style>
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
</style>
