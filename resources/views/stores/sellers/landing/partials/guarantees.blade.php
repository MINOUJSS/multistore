{{-- Guarantees Section --}}
<section class="py-5 bg-white border-top border-bottom">
    <div class="container">
        <div class="row g-4 justify-content-center">
            <div class="col-md-4">
                <div class="guarantee-badge">
                    @if ($is_digital)
                        <i class="fa-solid fa-bolt fa-2x text-warning mb-3"></i>
                        <h6 class="fw-bold">{{ __('store.instant_download_perk') }}</h6>
                        <p class="text-muted small mb-0">{{ __('store.instant_download_perk_desc') }}</p>
                    @else
                        <i class="fa-solid fa-shield-check fa-2x text-success mb-3"></i>
                        <h6 class="fw-bold">{{ __('store.cod_inspection_perk') }}</h6>
                        <p class="text-muted small mb-0">{{ __('store.cod_inspection_perk_desc') }}</p>
                    @endif
                </div>
            </div>
            <div class="col-md-4">
                <div class="guarantee-badge">
                    @if ($is_digital)
                        <i class="fa-solid fa-credit-card fa-2x text-primary mb-3"></i>
                        <h6 class="fw-bold">{{ __('store.safe_direct_edahabia') }}</h6>
                        <p class="text-muted small mb-0">{{ __('store.instant_digital_payment_methods') }}</p>
                    @else
                        <i class="fa-solid fa-truck-fast fa-2x text-primary mb-3"></i>
                        <h6 class="fw-bold">{{ __('store.fast_express_delivery') }}</h6>
                        <p class="text-muted small mb-0">{{ __('store.delivery_58_wilayas') }}</p>
                    @endif
                </div>
            </div>
            <div class="col-md-4">
                <div class="guarantee-badge">
                    <i class="fa-solid fa-medal fa-2x text-warning mb-3"></i>
                    <h6 class="fw-bold">{{ __('store.satisfaction_guarantee_100') }}</h6>
                    <p class="text-muted small mb-0">{{ __('store.satisfaction_guarantee_desc') }}</p>
                </div>
            </div>
        </div>
    </div>
</section>
