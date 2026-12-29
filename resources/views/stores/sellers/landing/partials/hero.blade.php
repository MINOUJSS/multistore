{{-- Hero Section --}}
<section class="hero-section">
    <div class="container">
        <div class="row align-items-center g-5">
            <div class="col-lg-6">
                <span class="badge-offer">
                    @if ($is_digital)
                        <i class="fa-solid fa-file-arrow-down me-1"></i> {{ __('store.certified_digital_product') }}
                    @else
                        <i class="fa-solid fa-fire me-1"></i> {{ $landingPage->marketing_angle_name }}
                    @endif
                </span>
                <h1 class="hero-title">
                    {{ $landingPage->hero_headline ?? $product->name }}
                </h1>
                <p class="hero-subtitle">
                    {{ $landingPage->hero_subheadline ?? $product->short_description }}
                </p>

                <div class="d-flex align-items-center gap-2 mb-4">
                    <div class="text-warning fs-5">
                        <i class="fa-solid fa-star"></i>
                        <i class="fa-solid fa-star"></i>
                        <i class="fa-solid fa-star"></i>
                        <i class="fa-solid fa-star"></i>
                        <i class="fa-solid fa-star"></i>
                    </div>
                    <span class="fw-bold text-dark fs-6">(4.9/5) {{ __('store.rating_from_buyers') }}</span>
                </div>

                <div class="mb-4">
                    <div class="price-tag flex-wrap">
                        <div>
                            <span class="d-block small text-muted fw-bold">{{ __('store.special_promo_price') }}:</span>
                            <span class="current-price">{{ number_format($effectiveUnitPrice, 0) }} {{ __('store.currency') }}</span>
                        </div>
                        <div>
                            <span class="d-block small text-muted fw-bold">{{ __('store.original_price') }}:</span>
                            <span class="old-price">{{ number_format($originalDisplayPrice, 0) }} {{ __('store.currency') }}</span>
                        </div>
                        @if ($hasActiveDiscount && (float) ($activeDiscount->discount_percentage ?? 0) > 0)
                            <span class="badge bg-danger text-white rounded-pill px-2.5 py-1.5 fw-bold fs-6">
                                -{{ rtrim(rtrim(number_format((float) $activeDiscount->discount_percentage, 2), '0'), '.') }}%
                            </span>
                        @endif
                    </div>
                </div>

                {{-- Urgency & Stock Counter Banner in Hero (shown only when an active discount exists) --}}
                @if ($hasActiveDiscount)
                    <div class="urgency-banner mb-4" data-discount-countdown="{{ $discountEndsAtMs }}">
                        <div class="d-flex align-items-center justify-content-between mb-1.5 flex-wrap gap-2">
                            <span class="small fw-bold text-danger">
                                <i class="fa-solid fa-stopwatch me-1"></i> {{ __('store.promo_ends_in') }}:
                            </span>
                            <span class="countdown-digits cd-compact" id="heroCountdown" dir="ltr">00:00:00</span>
                        </div>
                        <div class="d-flex align-items-center justify-content-between small text-muted mt-2">
                            <span><i class="fa-solid fa-fire text-danger me-1"></i>
                                @if ($is_digital)
                                    {!! __('store.only_x_licenses_left', ['count' => '<strong>6</strong>']) !!}
                                @else
                                    {!! __('store.only_x_pieces_left', ['count' => '<strong>6</strong>']) !!}
                                @endif
                            </span>
                            <span class="fw-bold text-dark">{{ __('store.percent_booked_today', ['percent' => 86]) }}</span>
                        </div>
                        <div class="stock-progress-bar">
                            <div class="stock-progress-fill"></div>
                        </div>
                    </div>
                @endif

                <div class="d-flex flex-wrap gap-3">
                    <a href="#order-section" class="btn-order-now pulse-animation">
                        @if ($is_digital)
                            <i class="fa-solid fa-bolt me-1"></i> {{ !empty($content['cta_button_text']) ? $content['cta_button_text'] : __('store.get_instant_copy_now') . ' ⚡' }}
                        @else
                            <i class="fa-solid fa-cart-shopping me-1"></i> {{ !empty($content['cta_button_text']) ? $content['cta_button_text'] : __('store.order_now_cod') . ' 🚚' }}
                        @endif
                    </a>
                </div>
            </div>

            <div class="col-lg-6 text-center">
                <div class="product-img-box">
                    @if ($mainImg)
                        @if ($is_digital)
                            <div class="digital-book-showcase">
                                <div class="book-3d-wrapper" id="book3dWrapper">
                                    <div class="book-spine-side"></div>
                                    <div class="book-cover">
                                        <img src="{{ $mainImg }}" alt="{{ $product->name }}" id="mainProductImg"
                                            class="img-fluid">
                                    </div>
                                    <div class="book-pages-side"></div>
                                </div>
                            </div>
                            <div class="digital-badge-row mt-2">
                                <span class="badge bg-success-subtle text-success border border-success-subtle px-3 py-2 rounded-pill fw-bold">
                                    <i class="fa-solid fa-file-pdf text-danger me-1"></i> {{ __('store.high_quality_digital_copy') }}
                                </span>
                            </div>
                            <div class="text-muted small mt-2">
                                <i class="fa-solid fa-mobile-screen me-1"></i> {{ __('store.comfortable_reading') }} {{ __('store.smartphones') }} • <i class="fa-solid fa-tablet-screen-button me-1"></i> {{ __('store.tablets') }} • <i class="fa-solid fa-laptop me-1"></i> {{ __('store.computers') }}
                            </div>
                        @else
                            <img src="{{ $mainImg }}" alt="{{ $product->name }}" id="mainProductImg"
                                class="product-main-img">
                        @endif

                        {{-- Interactive Image Gallery Thumbnails --}}
                        @if (count($gallery) > 1)
                            <div
                                class="d-flex align-items-center justify-content-center gap-2 mt-3 overflow-auto py-1">
                                @foreach ($gallery as $gIndex => $gImg)
                                    <img src="{{ $gImg }}" alt="Product Thumb"
                                        class="gallery-thumb {{ $gIndex === 0 ? 'active-thumb' : '' }}"
                                        onclick="setMainImg('{{ $gImg }}', this)">
                                @endforeach
                            </div>
                        @endif
                    @else
                        <div class="p-5 bg-light rounded-4 text-muted">
                            <i class="fa-solid fa-box-open fa-4x mb-3 text-secondary"></i>
                            <h5>{{ $product->name }}</h5>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</section>
