@if (!empty($activeDiscount) && !empty($discountEndsAtMs))
    <div class="discount-countdown-card border rounded-3 p-3 my-3 shadow-sm"
         data-discount-countdown="{{ $discountEndsAtMs }}"
         style="background: linear-gradient(135deg, #fff5f5 0%, #ffe4e6 100%); border-color: #fecdd3 !important;">
        <div class="d-flex align-items-center justify-content-between flex-wrap gap-2 mb-2">
            <span class="fw-bold text-danger small d-inline-flex align-items-center gap-1">
                <i class="fa-solid fa-stopwatch"></i>
                <span>{{ __('store.discount_ends_in') }}</span>
            </span>
            @if ((float) ($activeDiscount->discount_percentage ?? 0) > 0)
                <span class="badge bg-danger text-white rounded-pill px-2 py-1" style="font-size: 0.75rem;">
                    -{{ rtrim(rtrim(number_format((float) $activeDiscount->discount_percentage, 2), '0'), '.') }}%
                </span>
            @endif
        </div>

        <div class="d-flex align-items-center justify-content-between gap-2 text-center" dir="ltr">
            <div class="flex-fill bg-white border rounded-2 py-2 px-1" style="border-color: #fecdd3 !important; min-width: 0;">
                <div class="fw-bold text-danger fs-5 lh-1 font-monospace cd-days">00</div>
                <small class="text-muted d-block mt-1" style="font-size: 0.7rem;">{{ __('store.countdown_days') }}</small>
            </div>
            <div class="flex-fill bg-white border rounded-2 py-2 px-1" style="border-color: #fecdd3 !important; min-width: 0;">
                <div class="fw-bold text-danger fs-5 lh-1 font-monospace cd-hours">00</div>
                <small class="text-muted d-block mt-1" style="font-size: 0.7rem;">{{ __('store.countdown_hours') }}</small>
            </div>
            <div class="flex-fill bg-white border rounded-2 py-2 px-1" style="border-color: #fecdd3 !important; min-width: 0;">
                <div class="fw-bold text-danger fs-5 lh-1 font-monospace cd-minutes">00</div>
                <small class="text-muted d-block mt-1" style="font-size: 0.7rem;">{{ __('store.countdown_minutes') }}</small>
            </div>
            <div class="flex-fill bg-white border rounded-2 py-2 px-1" style="border-color: #fecdd3 !important; min-width: 0;">
                <div class="fw-bold text-danger fs-5 lh-1 font-monospace cd-seconds">00</div>
                <small class="text-muted d-block mt-1" style="font-size: 0.7rem;">{{ __('store.countdown_seconds') }}</small>
            </div>
        </div>
    </div>
@endif
