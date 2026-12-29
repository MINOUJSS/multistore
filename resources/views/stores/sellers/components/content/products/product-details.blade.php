<style>
    /* Product Carousel Container */
    #carouselExampleIndicators {
        position: static;
        background: #ffffff;
        padding: 10px;
        border-radius: 16px;
        box-shadow: 0 8px 24px rgba(15, 23, 42, 0.06);
        overflow: hidden;
        transition: box-shadow 0.25s ease;
    }

    /* Carousel controls */
    #carouselExampleIndicators .carousel-control-prev,
    #carouselExampleIndicators .carousel-control-next {
        background-color: rgba(0, 0, 0, 0.25);
        width: 40px;
        height: 40px;
        border-radius: 50%;
        top: 50%;
        transform: translateY(-50%);
    }

    .product-gallery-sticky-col {
        position: static;
        margin-bottom: 20px;
    }

    /* Sticky carousel on Desktop/PC only (>= 992px) */
    @media (min-width: 992px) {
        section.main,
        section.main > .container-fluid,
        section.main > .container-fluid > .row,
        .product-details-sticky-row {
            overflow: visible !important;
        }

        .product-gallery-sticky-col {
            position: -webkit-sticky;
            position: sticky;
            top: 24px;
            align-self: flex-start;
            height: auto;
            z-index: 10;
            margin-bottom: 10px;
        }

        #carouselExampleIndicators {
            max-height: calc(100vh - 48px);
        }
    }

    /* For mobile responsiveness */
    @media (max-width: 767.98px) {
        .bay-now-btn {
            margin-top: 20px;
        }
    }

    /* test  */
    .floating-buy-bar {

        position: fixed;

        bottom: 0;

        right: 0;

        left: 0;

        background: #fff;

        padding: 12px;

        box-shadow: 0 -5px 20px rgba(0, 0, 0, .15);

        display: none;

        z-index: 9999;

    }

    @media(min-width:992px) {

        .floating-buy-bar {

            width: 420px;

            left: auto;

            right: 25px;

            border-radius: 12px;

        }

    }

    /* animate buy btn  */
    /* 1 */
    @keyframes swingButton {
        0% {
            transform: rotate(0deg);
        }

        20% {
            transform: rotate(-3deg);
        }

        40% {
            transform: rotate(3deg);
        }

        60% {
            transform: rotate(-2deg);
        }

        80% {
            transform: rotate(2deg);
        }

        100% {
            transform: rotate(0deg);
        }
    }

    .buy-btn-attention {
        animation: swingButton 8s infinite;
        transform-origin: center;
    }

    /* 3  */
    @keyframes pulse {

        0% {
            transform: scale(1);
        }

        50% {
            transform: scale(1.04);
        }

        100% {
            transform: scale(1);
        }

    }

    .buy-btn {

        animation: pulse 2.5s infinite;

    }

    /* endtest  */

    /* =======================================
       ELEGANT PAYMENT METHOD CARDS
       ======================================= */
    :root {
        --store-primary-color: {{ has_seller_settings(tenant('id')) ? get_store_parimary_color(tenant('id')) : '#a40c72' }};
    }

    .payment-options-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(210px, 1fr));
        gap: 12px;
        width: 100%;
    }

    .payment-option-card {
        position: relative;
        margin: 0;
        cursor: pointer;
        display: block;
        width: 100%;
    }

    .payment-option-card .payment-radio {
        position: absolute;
        opacity: 0;
        width: 0;
        height: 0;
        pointer-events: none;
    }

    .payment-option-card .payment-card-body {
        display: flex;
        align-items: center;
        gap: 12px;
        padding: 13px 15px;
        background: #ffffff;
        border: 2px solid #e2e8f0;
        border-radius: 14px;
        transition: all 0.25s cubic-bezier(0.4, 0, 0.2, 1);
        user-select: none;
        height: 100%;
        position: relative;
    }

    .payment-option-card:hover .payment-card-body {
        border-color: #cbd5e1;
        background: #f8fafc;
        transform: translateY(-2px);
        box-shadow: 0 6px 16px rgba(0, 0, 0, 0.05);
    }

    .payment-option-card .payment-radio:checked+.payment-card-body {
        border-color: var(--store-primary-color, #a40c72) !important;
        background: rgba(164, 12, 114, 0.04);
        box-shadow: 0 6px 18px rgba(164, 12, 114, 0.12);
    }

    .payment-icon-wrapper {
        width: 44px;
        height: 44px;
        border-radius: 12px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 1.25rem;
        flex-shrink: 0;
        transition: all 0.25s ease;
    }

    .payment-icon-cod {
        background: #ecfdf5;
        color: #059669;
    }

    .payment-icon-chargily {
        background: #eff6ff;
        color: #2563eb;
    }

    .payment-icon-bank {
        background: #fffbeb;
        color: #d97706;
    }

    .payment-radio-indicator {
        width: 20px;
        height: 20px;
        border-radius: 50%;
        border: 2px solid #cbd5e1;
        margin-inline-start: auto;
        display: flex;
        align-items: center;
        justify-content: center;
        flex-shrink: 0;
        transition: all 0.2s ease;
    }

    .payment-radio-indicator::after {
        content: '';
        width: 10px;
        height: 10px;
        border-radius: 50%;
        background: var(--store-primary-color, #a40c72);
        transform: scale(0);
        transition: transform 0.2s ease;
    }

    .payment-option-card .payment-radio:checked+.payment-card-body .payment-radio-indicator {
        border-color: var(--store-primary-color, #a40c72);
    }

    .payment-option-card .payment-radio:checked+.payment-card-body .payment-radio-indicator::after {
        transform: scale(1);
    }

    /* =======================================
       ELEGANT PRODUCT OPTIONS (COLORS & ATTRS)
       ======================================= */
    .color-swatches-wrapper {
        display: flex;
        flex-wrap: wrap;
        gap: 12px;
        align-items: center;
    }

    .color-swatch-item {
        position: relative;
        cursor: pointer;
        display: inline-flex;
        margin: 0;
    }

    .color-swatch-radio {
        position: absolute;
        opacity: 0;
        width: 0;
        height: 0;
        pointer-events: none;
    }

    .color-swatch-circle {
        width: 36px;
        height: 36px;
        border-radius: 50%;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        border: 2px solid #ffffff;
        box-shadow: 0 0 0 1px #cbd5e1, 0 2px 5px rgba(0, 0, 0, 0.12);
        transition: all 0.22s cubic-bezier(0.4, 0, 0.2, 1);
        position: relative;
    }

    .color-swatch-item:hover .color-swatch-circle {
        transform: scale(1.14);
        box-shadow: 0 0 0 1px #94a3b8, 0 4px 10px rgba(0, 0, 0, 0.18);
    }

    .color-swatch-radio:checked+.color-swatch-circle {
        transform: scale(1.1);
        box-shadow: 0 0 0 2px #ffffff, 0 0 0 4px var(--store-primary-color, #a40c72), 0 4px 10px rgba(0, 0, 0, 0.2);
    }

    .color-check-icon {
        color: #ffffff;
        font-size: 0.85rem;
        opacity: 0;
        transform: scale(0.5);
        transition: all 0.2s cubic-bezier(0.4, 0, 0.2, 1);
        filter: drop-shadow(0 1px 2px rgba(0, 0, 0, 0.7));
    }

    .color-swatch-radio:checked+.color-swatch-circle .color-check-icon {
        opacity: 1;
        transform: scale(1);
    }

    .attribute-pills-wrapper {
        display: flex;
        flex-wrap: wrap;
        gap: 10px;
        align-items: center;
    }

    .attribute-pill-item {
        position: relative;
        cursor: pointer;
        display: inline-flex;
        margin: 0;
    }

    .attribute-pill-radio {
        position: absolute;
        opacity: 0;
        width: 0;
        height: 0;
        pointer-events: none;
    }

    .attribute-pill-btn {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 6px;
        padding: 8px 16px;
        background: #ffffff;
        border: 2px solid #e2e8f0;
        border-radius: 10px;
        color: #334155;
        font-size: 0.92rem;
        font-weight: 500;
        transition: all 0.22s cubic-bezier(0.4, 0, 0.2, 1);
        user-select: none;
        min-width: 48px;
    }

    .attribute-pill-item:hover .attribute-pill-btn {
        border-color: #cbd5e1;
        background: #f8fafc;
        transform: translateY(-1px);
        box-shadow: 0 3px 8px rgba(0, 0, 0, 0.04);
    }

    .attribute-pill-radio:checked+.attribute-pill-btn {
        border-color: var(--store-primary-color, #a40c72) !important;
        background: rgba(164, 12, 114, 0.05);
        color: var(--store-primary-color, #a40c72);
        font-weight: 700;
        box-shadow: 0 3px 10px rgba(164, 12, 114, 0.12);
    }

    .attribute-price-badge {
        font-size: 0.75rem;
        padding: 2px 7px;
        border-radius: 6px;
        background: #f1f5f9;
        color: #64748b;
        font-weight: 600;
        transition: all 0.2s ease;
    }

    .attribute-pill-radio:checked+.attribute-pill-btn .attribute-price-badge {
        background: var(--store-primary-color, #a40c72);
        color: #ffffff;
    }
</style>
<div class="container">
    <div class="row mt-5 mb-5 product-details-sticky-row">
        <div class="col-md-6 product-gallery-sticky-col">
            <div id="carouselExampleIndicators" class="carousel slide border rounded" data-bs-ride="carousel">
                <div class="carousel-indicators">
                    <button type="button" data-bs-target="#carouselExampleIndicators" data-bs-slide-to="0" class="active"
                        aria-current="true" aria-label="Slide 1"></button>
                    @if (count($product_images) > 0)
                        @foreach ($product_images as $index => $product_image)
                            <button type="button" data-bs-target="#carouselExampleIndicators"
                                data-bs-slide-to="{{ $index + 1 }}" aria-label="Slide {{ $index + 1 + 1 }}"></button>
                        @endforeach
                    @endif
                    {{-- <button type="button" data-bs-target="#carouselExampleIndicators" data-bs-slide-to="1" aria-label="Slide 2"></button>
                  <button type="button" data-bs-target="#carouselExampleIndicators" data-bs-slide-to="2" aria-label="Slide 3"></button> --}}
                </div>
                <div class="carousel-inner">
                    <div class="carousel-item carousel-image-wrapper active">
                        <img src="{{ $product->image }}" class="d-block w-100 product-carousel-img" alt="...">
                    </div>
                    @if (count($product_images) > 0)
                        @foreach ($product_images as $product_image)
                            <div class="carousel-item carousel-image-wrapper">
                                <img src="{{ $product_image->image_path }}" class="d-block w-100 product-carousel-img"
                                    alt="...">
                            </div>
                        @endforeach
                    @endif
                    {{-- <div class="carousel-item">
                    <img src="..." class="d-block w-100" alt="...">
                  </div>
                  <div class="carousel-item">
                    <img src="..." class="d-block w-100" alt="...">
                  </div> --}}
                </div>
                @if (count($product_images) > 0)
                    <button class="carousel-control-prev" type="button" data-bs-target="#carouselExampleIndicators"
                        data-bs-slide="prev">
                        <span class="carousel-control-prev-icon" aria-hidden="true"></span>
                        <span class="visually-hidden">Previous</span>
                    </button>
                    <button class="carousel-control-next" type="button" data-bs-target="#carouselExampleIndicators"
                        data-bs-slide="next">
                        <span class="carousel-control-next-icon" aria-hidden="true"></span>
                        <span class="visually-hidden">Next</span>
                    </button>
                @endif
            </div>
        </div>
        <div class="col-md-6">
            <h2 class="product-name">{{ $product->name }}</h2>
            <div class="mb-2">
                @php
                    $total_stars = 0;
                    $reviews = $product->reviews;
                    foreach ($reviews as $review) {
                        $total_stars += $review->rating;
                    }
                    if ($reviews->count() > 0) {
                        $stars = $total_stars / $reviews->count();
                    } else {
                        $stars = 0;
                    }
                    $rest = 5 - round($stars);
                @endphp
                @for ($i = 0; $i < round($stars); $i++)
                    <i class="fas fa-star text-warning"></i>
                @endfor
                @for ($i = 0; $i < round($rest); $i++)
                    <i class="far fa-star text-warning"></i>
                @endfor
                {{-- <i class="fas fa-star text-warning"></i>
                <i class="fas fa-star text-warning"></i>
                <i class="fas fa-star text-warning"></i>
                <i class="fas fa-star text-warning"></i>
                <i class="far fa-star text-warning"></i> --}}
                <span class="ms-1">{{ '(' . number_format(round($stars), 1) . ')' }}</span>
            </div>
            <h3>
                @if (seller_product_has_discount($product->id))
                    <span id="product_price">{{ $product->activeDiscount->discount_amount }}</span>
                    <sup>{{ __('store.currency') }}</sup> <span
                        class="text-decoration-line-through text-danger">{{ $product->price }}<sup>{{ __('store.currency') }}</sup></span><sup><span
                            class="text-success"> (-{{ $product->activeDiscount->discount_percentage }}%)</span></sup>
                @else
                    <span id="product_price">{{ $product->price }}</span> <sup>{{ __('store.currency') }}</sup>
                @endif
            </h3>
            @include('stores.sellers.components.content.products.partials.discount-countdown')
            <p class="">{{ $product->short_description }}</p>
            @php
                $pmSetting =
                    (is_array($store_settings) ? collect($store_settings) : $store_settings)->firstWhere(
                        'key',
                        'store_payment_methods',
                    ) ??
                    ($store_settings[17] ?? null);
                $pmVal = is_array($pmSetting) ? $pmSetting['value'] ?? null : $pmSetting?->value ?? null;
                $pmObj = $pmVal ? json_decode($pmVal) : null;
                $cash_status = $pmObj?->Cash?->status ?? 'inactive';
                $chargily_status = $pmObj?->Chargily_Pay?->status ?? 'inactive';
                $slick_pay_status = $pmObj?->Slick_Pay?->status ?? 'inactive';
                $ccp_status = $pmObj?->Ccp?->status ?? 'inactive';
                $baridimob_status = $pmObj?->BaridiMob?->status ?? 'inactive';
                $is_digital_file_available = is_digital_product_file_available($product);

                $is_chargily_ready =
                    is_seller_aproved(tenant('id')) &&
                    is_chargily_settings_exists(tenant('id')) &&
                    $chargily_status == 'active' &&
                    is_seller_chargily_authorized(tenant('id'));
                $is_slick_pay_ready =
                    is_seller_aproved(tenant('id')) &&
                    is_slick_pay_settings_exists(tenant('id')) &&
                    $slick_pay_status == 'active' &&
                    is_seller_slick_pay_authorized(tenant('id'));
                $is_bank_transfer_ready =
                    is_seller_aproved(tenant('id')) &&
                    is_seller_bank_account_exists(tenant('id')) &&
                    ($ccp_status == 'active' || $baridimob_status == 'active') &&
                    is_seller_bank_transfer_authorized(tenant('id'));
                $has_digital_payment_methods = $is_chargily_ready || $is_slick_pay_ready || $is_bank_transfer_ready;

                $is_cod_ready = $cash_status == 'active';
                $has_physical_payment_methods =
                    $is_cod_ready || $is_chargily_ready || $is_slick_pay_ready || $is_bank_transfer_ready;

                $is_order_possible =
                    $product->product_type === 'digital'
                        ? $is_digital_file_available && $has_digital_payment_methods
                        : $has_physical_payment_methods;
            @endphp
            {{-- order form  --}}
            @if ($product->product_type === 'digital')
                <form id="orderForm" action="/order" class="row g-3 border p-3 rounded mt-3 mb-3 order-form"
                    method="POST">
                    @csrf
                    <input type="hidden" name="device_fingerprint" id="device_fingerprint">
                    <div class="col-12 text-center">
                        <p>{{ $order_form->form_title }}</p>
                    </div>
                    <input type="hidden" name="product_id" value="{{ $product->id }}" />
                    <div class="col-md-6">
                        <label for="name" class="form-label">{{ $order_form->lable_customer_name }} <sup
                                class="text-danger">
                                @if ($order_form->customer_name_required === 'true')
                                    *
                                @endif
                            </sup></label>
                        <input type="name" name="name" class="form-control @error('name') is-invalid @enderror"
                            id="name" value="{{ old('name') }}"
                            placeholder="{{ $order_form->input_placeholder_customer_name }}"
                            @if ($order_form->customer_name_required === 'true') required @endif>
                        @error('name')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    <div class="col-md-6">
                        <label for="phone" class="form-label">{{ $order_form->lable_customer_phone }} <sup
                                class="text-danger">
                                @if ($order_form->customer_phone_required === 'true')
                                    *
                                @endif
                            </sup></label>
                        <input type="phone" name="phone" class="form-control @error('phone') is-invalid @enderror"
                            id="phone" value="{{ old('phone') }}" onchange="create_abandoned_order();"
                            placeholder="{{ $order_form->input_placeholder_customer_phone }}" required>
                        @error('phone')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    <div class="col-md-6">
                        <label for="email" class="form-label">{{ $order_form->lable_customer_email }} <sup
                                class="text-danger">
                                @if ($order_form->customer_email_required === 'true')
                                    *
                                @endif
                            </sup></label>
                        <input type="email" name="email" class="form-control @error('email') is-invalid @enderror"
                            id="email" value="{{ old('email') }}"
                            placeholder="{{ $order_form->input_placeholder_customer_email }}" required>
                        @error('email')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    <div class="row mb-4 mt-4">
                        <div class="col-md-12">
                            <h5 class="mb-3 fw-bold text-dark sub-title">{{ __('store.payment_method') }}</h5>
                            @if (!$is_digital_file_available)
                                <div
                                    class="alert alert-warning border border-warning-subtle shadow-sm rounded-3 p-3 text-center mb-0">
                                    <div class="d-flex align-items-center justify-content-center gap-2 mb-2">
                                        <i class="fas fa-exclamation-triangle text-warning fs-5"></i>
                                        <strong
                                            class="text-dark">{{ __('store.digital_product_not_available') }}</strong>
                                    </div>
                                    <p class="small text-muted mb-0">
                                        {{ __('store.digital_file_preparing') }}
                                    </p>
                                </div>
                            @elseif (!$has_digital_payment_methods)
                                <div
                                    class="alert alert-warning border border-warning-subtle shadow-sm rounded-3 p-3 text-center mb-0">
                                    <div class="d-flex align-items-center justify-content-center gap-2 mb-2">
                                        <i class="fas fa-credit-card text-warning fs-4"></i>
                                        <h6 class="fw-bold text-dark mb-0">
                                            {{ __('store.payment_methods_not_available') }}</h6>
                                    </div>
                                    <p class="small text-muted mb-0" style="line-height: 1.6;">
                                        {{ __('store.payment_methods_not_available_desc') }}
                                    </p>
                                </div>
                            @else
                                <div class="payment-options-grid">

                                    @if ($is_chargily_ready)
                                        <!-- Chargily Pay -->
                                        <div class="payment-option">
                                            <label for="chargily" class="payment-option-card w-100">
                                                <input type="radio" name="payment_method" id="chargily"
                                                    value="chargily" class="payment-radio" checked>
                                                <div class="payment-card-body">
                                                    <div class="payment-icon-wrapper payment-icon-chargily">
                                                        <i class="fas fa-credit-card"></i>
                                                    </div>
                                                    <div class="payment-info text-start">
                                                        <div class="fw-bold text-dark fs-6">Chargily Pay</div>
                                                        <small class="text-muted d-block" style="font-size: 0.78rem;">
                                                            {{ __('store.chargily_pay') }}
                                                        </small>
                                                    </div>
                                                    <div class="payment-radio-indicator"></div>
                                                </div>
                                            </label>
                                        </div>
                                    @endif

                                    @if ($is_slick_pay_ready)
                                        <!-- Slick Pay -->
                                        <div class="payment-option">
                                            <label for="slick_pay" class="payment-option-card w-100">
                                                <input type="radio" name="payment_method" id="slick_pay"
                                                    value="slick_pay" class="payment-radio"
                                                    {{ !$is_chargily_ready ? 'checked' : '' }}>
                                                <div class="payment-card-body">
                                                    <div class="payment-icon-wrapper payment-icon-chargily">
                                                        <i class="fas fa-bolt"></i>
                                                    </div>
                                                    <div class="payment-info text-start">
                                                        <div class="fw-bold text-dark fs-6">Slick Pay</div>
                                                        <small class="text-muted d-block" style="font-size: 0.78rem;">
                                                            {{ __('store.slick_pay') }}
                                                        </small>
                                                    </div>
                                                    <div class="payment-radio-indicator"></div>
                                                </div>
                                            </label>
                                        </div>
                                    @endif

                                    @if ($is_bank_transfer_ready)
                                        <!-- التحويل البنكي -->
                                        <div class="payment-option">
                                            <label for="bank_transfer" class="payment-option-card w-100">
                                                <input type="radio" name="payment_method" id="bank_transfer"
                                                    value="verments" class="payment-radio"
                                                    {{ !$is_chargily_ready && !$is_slick_pay_ready ? 'checked' : '' }}>
                                                <div class="payment-card-body">
                                                    <div class="payment-icon-wrapper payment-icon-bank">
                                                        <i class="fas fa-university"></i>
                                                    </div>
                                                    <div class="payment-info text-start">
                                                        <div class="fw-bold text-dark fs-6">
                                                            {{ __('store.bank_transfer') }}</div>
                                                        <small class="text-muted d-block" style="font-size: 0.78rem;">
                                                            CCP / BaridiMob
                                                        </small>
                                                    </div>
                                                    <div class="payment-radio-indicator"></div>
                                                </div>
                                            </label>
                                        </div>
                                    @endif

                                </div>
                            @endif
                        </div>
                    </div>
                    <div class="col-12 text-center">
                        @if ($is_order_possible)
                            <button id="buyNowButton" type="submit"
                                class="form-control btn btn-primary bay-now-btn buy-btn-attention buy-btn"><i
                                    class="fas fa-shopping-cart"></i>{{ $order_form->form_submit_button }}</button>
                        @else
                            <button id="buyNowButton" type="button" disabled
                                class="form-control btn btn-secondary bay-now-btn opacity-50"
                                style="cursor: not-allowed;">
                                <i class="fas fa-lock me-1"></i> {{ __('store.purchase_not_available') }}
                            </button>
                        @endif
                    </div>
                </form>
            @else
                <form id="orderForm" action="/order" class="row g-3 border p-3 rounded mt-3 mb-3 order-form"
                    method="POST">
                    @csrf
                    <input type="hidden" name="device_fingerprint" id="device_fingerprint">
                    <div class="col-12 text-center">
                        <p>{{ $order_form->form_title }}</p>
                    </div>
                    <div class="col-md-6">
                        <label for="name" class="form-label">{{ $order_form->lable_customer_name }} <sup
                                class="text-danger">
                                @if ($order_form->customer_name_required === 'true')
                                    *
                                @endif
                            </sup></label>
                        <input type="name" name="name" class="form-control @error('name') is-invalid @enderror"
                            id="name" value="{{ old('name') }}"
                            placeholder="{{ $order_form->input_placeholder_customer_name }}"
                            @if ($order_form->customer_name_required === 'true') required @endif>
                        @error('name')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    <div class="col-md-6">
                        <label for="phone" class="form-label">{{ $order_form->lable_customer_phone }} <sup
                                class="text-danger">
                                @if ($order_form->customer_phone_required === 'true')
                                    *
                                @endif
                            </sup></label>
                        <input type="phone" name="phone"
                            class="form-control @error('phone') is-invalid @enderror" id="phone"
                            value="{{ old('phone') }}" onchange="create_abandoned_order();"
                            placeholder="{{ $order_form->input_placeholder_customer_phone }}" required>
                        @error('phone')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    <div class="col-12" style="display: @if ($order_form->customer_address_visible === 'true') block @else none @endif">
                        <label for="address" class="form-label">{{ $order_form->lable_customer_address }} <sup
                                class="text-danger">
                                @if ($order_form->customer_address_required === 'true')
                                    *
                                @endif
                            </sup></label>
                        <input type="text" name="address"
                            class="form-control @error('address') is-invalid @enderror" id="address"
                            value="{{ old('address') }}"
                            placeholder="{{ $order_form->input_placeholder_customer_address }}"
                            @if ($order_form->customer_address_required === 'true' && $order_form->customer_address_visible === 'true') required @endif>
                        @error('address')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    <div class="col-12" style="display: @if ($order_form->customer_notes_visible === 'true') block @else none @endif">
                        <label for="note" class="form-label">{{ $order_form->lable_customer_notes }} <sup
                                class="text-danger">
                                @if ($order_form->customer_notes_required === 'true')
                                    *
                                @endif
                            </sup></label>
                        <textarea name="note" class="form-control @error('note') is-invalid @enderror" id="note" rows="3"
                            placeholder="{{ $order_form->input_placeholder_customer_notes }}"
                            @if ($order_form->customer_notes_required === 'true' && $order_form->customer_notes_visible === 'true') required @endif></textarea>
                        @error('note')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    <div class="col-md-4">
                        <label for="inputWilaya" class="form-label">{{ __('store.wilaya') }}</label>
                        <select id="inputWilaya" name="wilaya"
                            class="form-select @error('wilaya') is-invalid @enderror"
                            onchange="show_shipping_prices(this.value);">
                            <option value="0" selected>{{ __('store.select_wilaya') }}</option>
                            @foreach ($wilayas as $wilaya)
                                <option value="{{ $wilaya->wilaya_id }}"
                                    {{ old('wilaya') == $wilaya->wilaya_id ? 'selected' : '' }}>
                                    {{ get_wilaya_data($wilaya->wilaya_id)->ar_name }}
                                </option>
                            @endforeach
                        </select>

                        @error('wilaya')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    <div class="col-md-4">
                        <label for="inputDayra" class="form-label">{{ __('store.dayra') }}</label>
                        <select id="inputDayra" name="dayra"
                            class="form-select @error('dayrea') is-invalid @enderror">
                            <option value="0" selected>{{ __('store.select_dayra') }}</option>
                            <option value="0">...</option>
                        </select>
                        @error('dayrea')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    <div class="col-md-4">
                        <label for="inputBaladia" class="form-label">{{ __('store.baladia') }}</label>
                        <select id="inputBaladia" name="baladia"
                            class="form-select @error('baladia') is-invalid @enderror">
                            <option value="0" selected>{{ __('store.select_baladia') }}</option>
                            <option value="0">...</option>
                        </select>
                        @error('baladia')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    <div class="row mt-3 mb-3">
                        <div class="col-md-12">
                            <div class="d-flex justify-content-between align-items-center mb-4">
                                <h5>
                                    <i class="fas fa-truck"></i>
                                    {{ __('store.shipping_type') }}
                                </h5>
                                @if ($product->free_shipping === 'yes')
                                    <p id="show_shipping_price">{{ __('store.free_shipping') }}</p>
                                @else
                                    <p id="show_shipping_price">{{ __('store.select_wilaya') }}</p>
                                @endif
                            </div>
                            <div id="shipping_method" class="row d-flex justify-content-between align-items-center"
                                style="display: none !important;">

                                <div class="col-md-6">
                                    <div class="card p-3 text-center border option-card" id="card_home"
                                        onclick="selectOption('home');show_to_home_price();countTotalPrice();">
                                        <input class="form-check-input d-none" type="radio" id="to_home"
                                            name="shipping_and_point" value="home"
                                            {{ old('shipping_and_point', 'home') == 'home' ? 'checked' : '' }}>
                                        <label class="form-check-label fw-bold"
                                            for="to_home">{{ __('store.home_delivery') }}</label>
                                        <p id="to_home_price">00</p><sup> {{ __('store.currency') }}</sup>
                                    </div>
                                </div>

                                <div class="col-md-6">
                                    <div class="card p-3 text-center border option-card" id="card_descktop"
                                        onclick="selectOption('descktop');show_to_desck_price();countTotalPrice();">
                                        <input class="form-check-input d-none" type="radio" id="to_descktop"
                                            name="shipping_and_point" value="descktop"
                                            {{ old('shipping_and_point') == 'descktop' ? 'checked' : '' }}>
                                        <label class="form-check-label fw-bold"
                                            for="to_descktop">{{ __('store.desk_pickup') }}</label>
                                        <p id="to_desck_price">00</p><sup> {{ __('store.currency') }}</sup>
                                    </div>
                                </div>

                            </div>

                            @error('shipping_and_point')
                                <div class="text-danger">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                    <!--product options-->
                    @if (seller_product_has_variations($product->id))
                        <div class="row mt-3 mb-3">
                            <div class="col-md-12">
                                <h5 class="fw-bold text-dark sub-title mb-2.5 d-flex align-items-center gap-2">
                                    <i class="fas fa-palette opacity-75"></i> {{ __('store.select_color') }}
                                </h5>
                                <div class="color-swatches-wrapper pt-1 pb-1">
                                    @foreach ($product_variations as $product_variation)
                                        <label class="color-swatch-item" for="variation_{{ $product_variation->id }}"
                                            title="{{ $product_variation->color }}">
                                            <input class="form-check-input color-swatch-radio" type="radio"
                                                name="product_varition" id="variation_{{ $product_variation->id }}"
                                                value="{{ $product_variation->id }}"
                                                onchange="get_varition_id(this);">
                                            <span class="color-swatch-circle"
                                                style="background-color: {{ $product_variation->color }};">
                                                <i class="fas fa-check color-check-icon"></i>
                                            </span>
                                        </label>
                                    @endforeach
                                </div>
                            </div>
                        </div>
                    @endif
                    @if (seller_product_has_attributes($product->id))
                        <div class="row mt-3 mb-3">
                            <div class="col-md-12">
                                @foreach ($product_attributes as $index => $product_attribute)
                                    @if ($index == 0)
                                        <h5 class="fw-bold text-dark sub-title mb-2.5 d-flex align-items-center gap-2">
                                            <i class="fas fa-sliders-h opacity-75"></i> {{ __('store.select') }}
                                            {{ get_seller_attribute_name($product_attribute->attribute->id) }}
                                        </h5>
                                    @endif
                                @endforeach
                                <div class="attribute-pills-wrapper pt-1 pb-1">
                                    @foreach ($product_attributes as $product_attribute)
                                        <label class="attribute-pill-item" for="attr_{{ $product_attribute->id }}">
                                            <input class="form-check-input attribute-pill-radio" type="radio"
                                                name="product_attribute" id="attr_{{ $product_attribute->id }}"
                                                data-unit-price="{{ $product->price }}"
                                                data-aditional-price="{{ $product_attribute->additional_price }}"
                                                value="{{ $product_attribute->id }}"
                                                onchange="get_attribute_id(this);add_additional_price_to_product_price(this);">
                                            <span class="attribute-pill-btn">
                                                <span>{{ $product_attribute->value }}</span>
                                                @if ($product_attribute->additional_price > 0)
                                                    <span class="attribute-price-badge">
                                                        +{{ number_format($product_attribute->additional_price, 0) }}
                                                        {{ __('store.currency') }}
                                                    </span>
                                                @endif
                                            </span>
                                        </label>
                                    @endforeach
                                </div>
                            </div>
                        </div>
                    @endif
                    <!--/product options-->
                    <!--payment method-->
                    <div class="row mb-4 mt-4">
                        <div class="col-md-12">
                            <h5 class="mb-3 fw-bold text-dark sub-title">
                                <i class="fas fa-wallet me-2 opacity-75"></i>{{ __('store.payment_method') }}
                            </h5>
                            @if ($has_physical_payment_methods)
                                <div class="payment-options-grid">
                                    @if ($is_cod_ready)
                                        <!-- الدفع عند الاستلام -->
                                        <div class="payment-option">
                                            <label for="cod" class="payment-option-card w-100">
                                                <input type="radio" name="payment_method" id="cod"
                                                    value="cod" class="payment-radio" checked>
                                                <div class="payment-card-body">
                                                    <div class="payment-icon-wrapper payment-icon-cod">
                                                        <i class="fas fa-money-bill-wave"></i>
                                                    </div>
                                                    <div class="payment-info text-start">
                                                        <div class="fw-bold text-dark fs-6">
                                                            {{ __('store.cash_on_delivery') }}</div>
                                                        <small class="text-muted d-block" style="font-size: 0.78rem;">
                                                            {{ __('store.cash_on_delivery_desc') }}
                                                        </small>
                                                    </div>
                                                    <div class="payment-radio-indicator"></div>
                                                </div>
                                            </label>
                                        </div>
                                    @endif

                                    @if ($is_chargily_ready)
                                        <!-- Chargily Pay -->
                                        <div class="payment-option">
                                            <label for="chargily" class="payment-option-card w-100">
                                                <input type="radio" name="payment_method" id="chargily"
                                                    value="chargily" class="payment-radio"
                                                    {{ !$is_cod_ready ? 'checked' : '' }}>
                                                <div class="payment-card-body">
                                                    <div class="payment-icon-wrapper payment-icon-chargily">
                                                        <i class="fas fa-credit-card"></i>
                                                    </div>
                                                    <div class="payment-info text-start">
                                                        <div class="fw-bold text-dark fs-6">Chargily Pay</div>
                                                        <small class="text-muted d-block" style="font-size: 0.78rem;">
                                                            {{ __('store.chargily_pay') }}
                                                        </small>
                                                    </div>
                                                    <div class="payment-radio-indicator"></div>
                                                </div>
                                            </label>
                                        </div>
                                    @endif

                                    @if ($is_slick_pay_ready)
                                        <!-- Slick Pay -->
                                        <div class="payment-option">
                                            <label for="slick_pay_physical" class="payment-option-card w-100">
                                                <input type="radio" name="payment_method" id="slick_pay_physical"
                                                    value="slick_pay" class="payment-radio"
                                                    {{ !$is_cod_ready && !$is_chargily_ready ? 'checked' : '' }}>
                                                <div class="payment-card-body">
                                                    <div class="payment-icon-wrapper payment-icon-chargily">
                                                        <i class="fas fa-bolt"></i>
                                                    </div>
                                                    <div class="payment-info text-start">
                                                        <div class="fw-bold text-dark fs-6">Slick Pay</div>
                                                        <small class="text-muted d-block" style="font-size: 0.78rem;">
                                                            {{ __('store.slick_pay') }}
                                                        </small>
                                                    </div>
                                                    <div class="payment-radio-indicator"></div>
                                                </div>
                                            </label>
                                        </div>
                                    @endif

                                    @if ($is_bank_transfer_ready)
                                        <!-- التحويل البنكي -->
                                        <div class="payment-option">
                                            <label for="bank_transfer" class="payment-option-card w-100">
                                                <input type="radio" name="payment_method" id="bank_transfer"
                                                    value="verments" class="payment-radio"
                                                    {{ !$is_cod_ready && !$is_chargily_ready && !$is_slick_pay_ready ? 'checked' : '' }}>
                                                <div class="payment-card-body">
                                                    <div class="payment-icon-wrapper payment-icon-bank">
                                                        <i class="fas fa-university"></i>
                                                    </div>
                                                    <div class="payment-info text-start">
                                                        <div class="fw-bold text-dark fs-6">
                                                            {{ __('store.bank_transfer') }}</div>
                                                        <small class="text-muted d-block" style="font-size: 0.78rem;">
                                                            CCP / BaridiMob
                                                        </small>
                                                    </div>
                                                    <div class="payment-radio-indicator"></div>
                                                </div>
                                            </label>
                                        </div>
                                    @endif

                                </div>
                            @else
                                <div
                                    class="alert alert-warning border border-warning-subtle shadow-sm rounded-4 p-3.5 text-center mb-0">
                                    <div class="d-flex align-items-center justify-content-center gap-2 mb-2">
                                        <i class="fas fa-wallet text-warning fs-4"></i>
                                        <h6 class="fw-bold text-dark mb-0">
                                            {{ __('store.payment_methods_not_available') }}</h6>
                                    </div>
                                    <p class="small text-muted mb-0" style="line-height: 1.6;">
                                        {{ __('store.payment_methods_not_available_desc') }}
                                    </p>
                                </div>
                            @endif
                        </div>
                    </div>
                    @if (is_product_has_coupon($product->id))
                        <!---->
                        <div class="col-md-12 mb-4">
                            <label for="coupon"
                                class="form-label">{{ $order_form->lable_product_coupon_code }}</label>
                            <input type="text" name="coupon"
                                class="form-control @error('coupon') is-invalid @enderror" id="coupon"
                                value="{{ old('coupon') }}" data-product-id="{{ $product->id }}"
                                placeholder="{{ __('store.coupon_placeholder') }}">
                            @error('coupon')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <!---->
                    @endif

                    <!--/payment method-->

                    @if (isset($quantityOffers) && $quantityOffers->isNotEmpty())
                        <div class="col-12 mt-3 mb-2" id="product_quantity_offers_box">
                            <h5 class="fw-bold text-dark sub-title mb-2 d-flex align-items-center gap-2">
                                <i class="fas fa-gift opacity-75 text-primary"></i> {{ __('store.available_quantity_offers') }}
                            </h5>
                            <div class="d-flex flex-column gap-2">
                                <div class="card p-2.5 border border-2 border-primary shadow-sm product-offer-card active-offer"
                                    style="cursor: pointer; border-radius: 12px;"
                                    data-offer-id=""
                                    data-offer-type=""
                                    data-buy-qty="{{ $product->minimum_order_qty }}"
                                    data-free-qty="0"
                                    data-delivered-qty="{{ $product->minimum_order_qty }}"
                                    data-bundle-price=""
                                    data-discount-value="0"
                                    data-free-shipping="{{ $product->free_shipping === 'yes' ? 1 : 0 }}"
                                    data-offer-title=""
                                    data-gift-name=""
                                    onclick="selectProductOffer(this)">
                                    <div class="d-flex justify-content-between align-items-center">
                                        <div class="d-flex align-items-center gap-2">
                                            <i class="fas fa-check-circle text-primary offer-check-icon"></i>
                                            <span class="fw-bold text-dark">{{ __('store.regular_quantity_option') }}</span>
                                        </div>
                                        <span class="fw-bold text-primary offer-card-total-label">
                                            {{ number_format((seller_product_has_discount($product->id) ? $product->activeDiscount->discount_amount : $product->price) * $product->minimum_order_qty, 2) }}
                                            {{ __('store.currency') }}
                                        </span>
                                    </div>
                                </div>

                                @foreach ($quantityOffers as $qOffer)
                                    @php
                                        $op = $qOffer->computed_pricing;
                                        $canPickOffer = (bool) ($qOffer->is_stock_available ?? true);
                                    @endphp
                                    <div class="card p-3 border border-2 product-offer-card {{ !$canPickOffer ? 'opacity-50 bg-light' : '' }}"
                                        style="cursor: {{ $canPickOffer ? 'pointer' : 'not-allowed' }}; border-radius: 12px;"
                                        data-offer-id="{{ $qOffer->id }}"
                                        data-offer-type="{{ $qOffer->offer_type }}"
                                        data-buy-qty="{{ $qOffer->buy_qty }}"
                                        data-free-qty="{{ $op['free_qty'] }}"
                                        data-delivered-qty="{{ $op['delivered_qty'] }}"
                                        data-bundle-price="{{ $qOffer->bundle_price ?? '' }}"
                                        data-discount-value="{{ $qOffer->discount_value ?? 0 }}"
                                        data-free-shipping="{{ $op['free_shipping'] ? 1 : 0 }}"
                                        data-offer-title="{{ $qOffer->title }}"
                                        data-gift-name="{{ $op['gift_name'] ?? '' }}"
                                        @if ($canPickOffer) onclick="selectProductOffer(this)" @endif>
                                        <div class="d-flex justify-content-between align-items-start gap-2 flex-wrap">
                                            <div>
                                                <div class="d-flex align-items-center gap-2 flex-wrap">
                                                    <i class="far fa-circle text-muted offer-check-icon"></i>
                                                    <span class="fw-bold text-dark">{{ $qOffer->title }}</span>
                                                    @if (!empty($qOffer->badge))
                                                        <span class="badge bg-warning text-dark rounded-pill">{{ $qOffer->badge }}</span>
                                                    @endif
                                                </div>
                                                <div class="d-flex flex-wrap gap-1 mt-1.5 small">
                                                    <span class="badge bg-light text-dark border">
                                                        {{ __('store.total_pieces') }}: {{ $op['delivered_qty'] }}
                                                    </span>
                                                    @if ($op['free_qty'] > 0)
                                                        <span class="badge bg-success-subtle text-success border border-success-subtle">
                                                            +{{ $op['free_qty'] }} {{ __('store.free_piece_badge') }}
                                                        </span>
                                                    @endif
                                                    @if (!empty($op['gift_name']))
                                                        <span class="badge bg-info-subtle text-info border border-info-subtle">
                                                            <i class="fas fa-gift me-1"></i>{{ __('store.gift_included') }}: {{ $op['gift_name'] }}
                                                        </span>
                                                    @endif
                                                    @if ($op['free_shipping'])
                                                        <span class="badge bg-primary-subtle text-primary border border-primary-subtle">
                                                            <i class="fas fa-truck me-1"></i>{{ __('store.free_shipping') }}
                                                        </span>
                                                    @endif
                                                    @if (!$canPickOffer)
                                                        <span class="badge bg-danger-subtle text-danger">
                                                            {{ __('store.out_of_stock') }}
                                                        </span>
                                                    @endif
                                                </div>
                                            </div>
                                            <div class="text-end">
                                                <span class="fw-bold fs-6 text-primary d-block offer-card-total-label">
                                                    {{ number_format($op['subtotal'], 2) }} {{ __('store.currency') }}
                                                </span>
                                                @if ($op['offer_savings'] > 0)
                                                    <small class="text-success fw-semibold">
                                                        {{ __('store.you_saved') }} {{ number_format($op['offer_savings'], 2) }} {{ __('store.currency') }}
                                                    </small>
                                                @endif
                                            </div>
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    @endif

                    <div class="row mb-3 mt-3">
                        <div class="col-md-4">
                            {{-- @livewire('seller-item-qty-controller') --}}
                            <div class="d-flex justify-content-center">
                                <a class="btn border rounded"
                                    onclick="increment_qty({{ $product->qty }});countTotalPrice()"><i
                                        class="fas fa-plus"></i></a>
                                <span id="livewier_qty"
                                    class="fw-bold w-100 text-center">{{ $product->minimum_order_qty }}</span>
                                <input id="hidden_qty" type="hidden" name="qty"
                                    value="{{ $product->minimum_order_qty }}">
                                @error('qty')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                                <a class="btn border rounded"
                                    onclick="decrement_qty({{ $product->minimum_order_qty }});countTotalPrice()"><i
                                        class="fas fa-minus"></i></a>
                            </div>
                        </div>
                        <div class="col-md-8">
                            {{-- <input type="hidden" name="seller_id" value="{{$product->seller_id}}" /> --}}
                            {{-- <input type="hidden" name="user_id" value="{{(auth()->user())? auth()->user()->id : 'null' }}"/> --}}
                            <input type="hidden" name="product_id" value="{{ $product->id }}" />
                            <input type="hidden" name="offer_id" id="selected_offer_id" value="" />
                            {{-- <input type="hidden" name="product_name" value="{{$product->name}}"/>
                  @if (seller_product_has_discount($product->id))
                  <input type="hidden" name="price" value="{{$product->activeDiscount->discount_amount}}" />
                  @else
                  <input type="hidden" name="price" value="{{$product->price}}" />
                  @endif
                  <input type="hidden" name="shipping_cost" value="0"/>
                  @if (seller_product_has_discount($product->id))
                  <input type="hidden" name="form_total_amount" id="form_total_amount" value="{{($product->minimum_order_qty * $product->activeDiscount->discount_amount)+300}}" />
                  @else
                  <input type="hidden" name="form_total_amount" id="form_total_amount" value="{{($product->minimum_order_qty * $product->price)+300}}" />
                  @endif --}}
                            @if ($is_order_possible)
                                <button id="buyNowButton" type="submit"
                                    class="form-control btn btn-primary bay-now-btn buy-btn-attention buy-btn"><i
                                        class="fas fa-shopping-cart"></i>{{ $order_form->form_submit_button }}</button>
                            @else
                                <button id="buyNowButton" type="button" disabled
                                    class="form-control btn btn-secondary bay-now-btn opacity-50"
                                    style="cursor: not-allowed;">
                                    <i class="fas fa-lock me-1"></i> {{ __('store.purchase_not_available') }}
                                </button>
                            @endif
                        </div>
                    </div>
                    <div class="col-12">
                        <div class="accordion accordion-flush" id="accordionFlushExample">
                            <div class="accordion-item">
                                <h2 class="accordion-header" id="flush-headingOne">
                                    <button class="accordion-button collapsed" type="button"
                                        data-bs-toggle="collapse" data-bs-target="#flush-collapseOne"
                                        aria-expanded="false" aria-controls="flush-collapseOne">
                                        <i class="fas fa-shopping-cart"></i> {{ __('store.order_summary') }}
                                    </button>
                                </h2>
                                <div id="flush-collapseOne" class="accordion-collapse collapse"
                                    aria-labelledby="flush-headingOne" data-bs-parent="#accordionFlushExample">
                                    <div class="accordion-body">
                                        <div class="row">
                                            <div class="sm-product-img" style="width: 20%;">
                                                <img src="{{ asset($product->image) }}" height="50px"
                                                    width="50px" alt="">
                                            </div>
                                            <div class="sm-product-name w-60" style="width: 50%;">
                                                <h3 class="">{{ $product->name }}</h3>
                                            </div>
                                            <div class="qty" style="width: 10%;">
                                                X<span id="qty">{{ $product->minimum_order_qty }}</span>
                                            </div>
                                            <div class="sm-product-price" style="width: 20%;">
                                                @if (seller_product_has_discount($product->id))
                                                    <span id="unit_price"
                                                        class="price">{{ $product->activeDiscount->discount_amount }}
                                                    </span><sup>{{ __('store.currency') }}</sup>
                                                @else
                                                    <span id="unit_price" class="price">{{ $product->price }}
                                                    </span><sup>{{ __('store.currency') }}</sup>
                                                @endif
                                            </div>
                                        </div>
                                        <hr>
                                        <div class="row">
                                            <div class="shipping" style="width: 80%;">
                                                <i class="fas fa-calculator"></i> {{ __('store.subtotal') }}
                                            </div>
                                            <div class="shipping-price" style="width: 20%;">
                                                @if (seller_product_has_discount($product->id))
                                                    <span id="sub_total"
                                                        class="price">{{ $product->activeDiscount->discount_amount }}
                                                    </span><sup>{{ __('store.currency') }}</sup>
                                                @else
                                                    <span id="sub_total" class="price">{{ $product->price }}
                                                    </span><sup>{{ __('store.currency') }}</sup>
                                                @endif
                                            </div>
                                        </div>
                                        <hr>
                                        <div class="row">
                                            <div class="shipping" style="width: 80%;">
                                                <i class="fas fa-truck"></i> {{ __('store.shipping_cost') }}
                                            </div>
                                            <div class="shipping-price" style="width: 20%;">
                                                <span id="shipping_price"
                                                    class="price">{{ number_format(00, 2) }}</span><sup>
                                                    {{ __('store.currency') }}</sup>
                                            </div>
                                        </div>
                                        <hr>
                                        <div class="row">
                                            <div class="discount" style="width: 80%;">
                                                <i class="fas fa-percentage"></i> {{ __('store.discount') }}
                                            </div>
                                            <div class="shipping-price" style="width: 20%;">
                                                <span id="discount"
                                                    class="price">{{ number_format(00, 2) }}</span><sup>
                                                    {{ __('store.currency') }}</sup>
                                            </div>
                                        </div>
                                        <hr>
                                        <div class="row d-none text-success" id="offer_summary_row">
                                            <div class="col-8" id="offer_summary_title_wrap">
                                                <i class="fas fa-gift"></i> <span id="offer_summary_title"></span>
                                                <small class="d-block text-info fw-semibold d-none" id="offer_summary_gift"></small>
                                            </div>
                                            <div class="col-4 text-end">
                                                <span id="offer_summary_savings" class="fw-bold">0.00</span><sup> {{ __('store.currency') }}</sup>
                                            </div>
                                        </div>
                                        <hr id="offer_summary_hr" class="d-none">
                                        <div class="row">
                                            <div class="sum-text" style="width: 80%;">
                                                <b><i class="fa fa-calculator"></i> {{ __('store.total') }} </b>
                                            </div>
                                            <div class="sum-value" style="width: 20%;">
                                                <b>
                                                    {{-- @if (seller_product_has_discount($product->id))
                                                    <span
                                                        id="total_price">{{ number_format($product->minimum_order_qty * $product->activeDiscount->discount_amount, 2) }}</span>
                                                    <sup>{{ __("store.currency") }}</sup>
                                                @else
                                                    <span
                                                        id="total_price">{{ number_format($product->minimum_order_qty * $product->price, 2) }}</span>
                                                    <sup>{{ __("store.currency") }}</sup>
                                                @endif --}}
                                                    <span id="total_price"
                                                        data-totalprice="@if (seller_product_has_discount($product->id)) {{ number_format($product->minimum_order_qty * $product->activeDiscount->discount_amount, 2) }}@else{{ number_format($product->minimum_order_qty * $product->price, 2) }} @endif">
                                                        @if (seller_product_has_discount($product->id))
                                                            {{ number_format($product->minimum_order_qty * $product->activeDiscount->discount_amount, 2) }}@else{{ number_format($product->minimum_order_qty * $product->price, 2) }}
                                                        @endif
                                                        <sup>{{ __('store.currency') }}</sup>
                                                    </span>
                                                </b>
                                            </div>
                                        </div>

                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </form>
            @endif
            {{-- start test  --}}
            <div id="floatingBuyBar" class="floating-buy-bar">

                <button id="floatingBuyButton" class="btn btn-primary w-100 buy-btn-attention buy-btn"
                    @if (!$is_order_possible) disabled style="opacity: 0.5; cursor: not-allowed;" @endif>

                    <i class="fas fa-shopping-cart"></i>

                    @if (!$is_order_possible)
                        {{ __('store.purchase_not_available') }}
                    @else
                        {{ $order_form->form_submit_button }}
                    @endif

                </button>

            </div>
            {{-- end test  --}}
            {{-- end form  --}}
            {{-- start add to cart btn --}}
            <div class="row">

                <form method="post" action="{{ route('tenant.add-to-cart') }}" class="d-inline-block">
                    @csrf
                    <input type="hidden" name="product_id" value="{{ $product->id }}">
                    <input type="hidden" name="offer_id" id="cart_offer_id" value="">
                    <input id="cart_qty" type="hidden" name="quantity"
                        value="{{ $product->minimum_order_qty }}">
                    {{-- <input id="variation_id" type="hidden" name="variation_id"
                        value="@if (isset($product->variations[0]->id)) {{ $product->variations[0]->id }} @endif" />
                         --}}
                    <input id="variation_id" type="hidden" name="variation_id" value="0" />
                    {{-- <input id="attribute_id" type="hidden" name="attribute_id"
                        value="@if (isset($product->attributes[0]->id)) {{ $product->attributes[0]->id }} @endif" /> --}}
                    <input id="attribute_id" type="hidden" name="attribute_id" value="0" />
                    @if ($product->qty > 0 && !is_cart_has_this_product($product->id) && $product->product_type == 'physical')
                        <button type="submit" class="btn btn-primary btn-sm add-to-cart-btn form-control p-2">
                            <i class="fas fa-cart-plus"></i> {{ __('store.add_to_cart') }}
                        </button>
                    @endif
                </form>

            </div>
            {{-- end add to cart btn  --}}
            {{-- product description section  --}}
            <div class="row mt-4">
                <div class="col-md-12">
                    {!! $product->description !!}
                </div>
            </div>
            {{-- end product description section  --}}
            @if (count($product->videos) > 0)
                {{-- product videos section  --}}
                <div class="row mt-4">
                    <div class="col-md-12">
                        <div class="card">
                            <div class="card-header">
                                <i class="fas fa-video"></i> {{ __('store.product_videos') }}
                            </div>
                            @foreach ($product->videos as $video)
                                @if ($video->type == 'youtube')
                                    <div class="card mb-3">
                                        <div class="card-body">
                                            <div class="ratio ratio-16x9">
                                                <iframe src="https://www.youtube.com/embed/{{ $video->youtube_id }}"
                                                    title="YouTube video player" allowfullscreen>
                                                </iframe>
                                            </div>
                                        </div>
                                    </div>
                                @elseif($video->type == 'vimeo')
                                    <div class="card-body">
                                        <div class="row">
                                            <div class="col-md-12">
                                                <div class="ratio ratio-16x9">
                                                    <iframe
                                                        src="https://player.vimeo.com/video/{{ $video->youtube_id }}"
                                                        title="Vimeo video player" allowfullscreen>
                                                    </iframe>
                                                </div>

                                            </div>
                                        </div>
                                    </div>
                                @else
                                    <div class="card-body">
                                        <div class="row">
                                            <div class="col-md-12">
                                                <div class="ratio ratio-16x9">
                                                    <video controls>
                                                        <source class="embed-responsive-item"
                                                            src="{{ $video->file_path }}" type="video/mp4"
                                                            whidth="100%" height="auto">
                                                    </video>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                @endif
                            @endforeach
                        </div>
                    </div>
                </div>
            @endif
            {{-- end product videos section  --}}

        </div>
    </div>
    {{-- end main product row so sticky carousel releases naturally --}}

    {{-- start products for you  --}}
    @if (count($products_for_you) != 0)
        <div class="row mt-5">
            <div class="col-12 mt-3">
                <h2 class="text-center mb-5 fade-in title">{{ __('store.other_products') }}</h2>
                <div class="row g-4 justify-content-center">
                    <!-- Product Card Template -->
                    @foreach ($products_for_you as $key => $product)
                        <div class="col-12 col-sm-6 col-lg-3">
                            <div class="card h-100 shadow-sm border-0 product-card position-relative overflow-hidden">

                                <!-- شارة نفاد الكمية -->
                                @if ($product->qty == 0 && $product->product_type == 'physical')
                                    <span
                                        class="badge bg-danger position-absolute top-0 start-0 m-2 z-2">{{ __('store.out_of_stock') }}</span>
                                @endif

                                <!-- صورة المنتج -->
                                <div class="position-relative zoom-hover">
                                    <img src="{{ asset($product->image) }}" class="card-img-top rounded-top"
                                        alt="{{ $product->name }}">
                                    <button
                                        class="quick-view-btn btn btn-light btn-sm position-absolute top-0 end-0 m-2"
                                        data-product-id="{{ $key }}">
                                        <i class="fas fa-eye"></i>
                                    </button>
                                </div>

                                <!-- معلومات المنتج -->
                                <div class="card-body d-flex flex-column justify-content-between">
                                    <div>
                                        <h5 class="card-title fw-bold">{{ $product->name }}</h5>
                                        <div class="mb-2 small text-warning">
                                            @php
                                                $total_stars = 0;
                                                $reviews = $product->reviews;
                                                foreach ($reviews as $review) {
                                                    $total_stars += $review->rating;
                                                }
                                                if ($reviews->count() > 0) {
                                                    $stars = $total_stars / $reviews->count();
                                                } else {
                                                    $stars = 0;
                                                }

                                                $rest = 5 - round($stars);
                                            @endphp
                                            @for ($i = 0; $i < round($stars); $i++)
                                                <i class="fas fa-star text-warning"></i>
                                            @endfor
                                            @for ($i = 0; $i < round($rest); $i++)
                                                <i class="far fa-star text-warning"></i>
                                            @endfor
                                            <span
                                                class="ms-1 text-muted">{{ '(' . number_format(round($stars), 1) . ')' }}</span>
                                        </div>

                                        @if (seller_product_has_discount($product->id))
                                            <p class="price fw-bold text-primary mb-3">
                                                {{ $product->activeDiscount->discount_amount }}
                                                <sup>{{ __('store.currency') }}</sup> <span
                                                    class="text-decoration-line-through text-danger">
                                                    {{ $product->price }}<sup>{{ __('store.currency') }}</sup></span><sup><span
                                                        class="text-success">
                                                        (-{{ $product->activeDiscount->discount_percentage }}%)
                                                    </span></sup>
                                            </p>
                                        @else
                                            <p class="price fw-bold text-primary mb-3">
                                                {{ $product->price }} <sup>{{ __('store.currency') }}</sup>
                                            </p>
                                        @endif
                                    </div>

                                    <!-- أزرار الإجراءات -->
                                    <div class="d-flex justify-content-between align-items-center gap-2">
                                        <a href="/product/{{ $product->id }}"
                                            class="btn btn-outline-primary btn-sm w-100">{{ __('store.view_details') }}</a>

                                        @if ($product->qty > 0 && $product->product_type == 'physical')
                                            <form method="post" action="{{ route('tenant.add-to-cart') }}"
                                                class="d-inline-block">
                                                @csrf
                                                <input type="hidden" name="product_id"
                                                    value="{{ $product->id }}">
                                                <input type="hidden" name="quantity" value="1">
                                                <button type="submit" class="btn btn-primary btn-sm add-to-cart-btn"
                                                    onclick="addToCartAnimation(this)">
                                                    <input id="variation_id" type="hidden" name="variation_id"
                                                        value="0" />

                                                    <input id="attribute_id" type="hidden" name="attribute_id"
                                                        value="0" />
                                                    <i class="fas fa-cart-plus"></i>
                                                </button>
                                            </form>
                                            {{-- <button class="btn btn-primary btn-sm add-to-cart-btn" onclick="addToCartAnimation(this)">
                <i class="fas fa-cart-plus"></i>
              </button> --}}
                                        @else
                                            <button class="btn btn-secondary btn-sm" disabled>
                                                <i class="fas fa-ban"></i>
                                            </button>
                                        @endif

                                    </div>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
    @endif
    @if (count($products_for_you) == 0 && count($other_products) != 0)
        <div class="row mt-5">
            <div class="col-12 mt-3">
                <h2 class="text-center mb-5 fade-in title">{{ __('store.products_for_you') }}</h2>
                <div class="row g-4 justify-content-center">
                    <!-- Product Card Template -->
                    @foreach ($other_products as $key => $product)
                        <div class="col-12 col-sm-6 col-lg-3">
                            <div class="card h-100 shadow-sm border-0 product-card position-relative overflow-hidden">

                                <!-- شارة نفاد الكمية -->
                                @if ($product->qty == 0 && $product->product_type == 'physical')
                                    <span
                                        class="badge bg-danger position-absolute top-0 start-0 m-2 z-2">{{ __('store.out_of_stock') }}</span>
                                @endif

                                <!-- صورة المنتج -->
                                <div class="position-relative zoom-hover">
                                    <img src="{{ asset($product->image) }}" class="card-img-top rounded-top"
                                        alt="{{ $product->name }}">
                                    <button
                                        class="quick-view-btn btn btn-light btn-sm position-absolute top-0 end-0 m-2"
                                        data-product-id="{{ $key }}">
                                        <i class="fas fa-eye"></i>
                                    </button>
                                </div>

                                <!-- معلومات المنتج -->
                                <div class="card-body d-flex flex-column justify-content-between">
                                    <div>
                                        <h5 class="card-title fw-bold">{{ $product->name }}</h5>
                                        <div class="mb-2 small text-warning">
                                            @php
                                                $total_stars = 0;
                                                $reviews = $product->reviews;
                                                foreach ($reviews as $review) {
                                                    $total_stars += $review->rating;
                                                }
                                                if ($reviews->count() > 0) {
                                                    $stars = $total_stars / $reviews->count();
                                                } else {
                                                    $stars = 0;
                                                }

                                                $rest = 5 - round($stars);
                                            @endphp
                                            @for ($i = 0; $i < round($stars); $i++)
                                                <i class="fas fa-star text-warning"></i>
                                            @endfor
                                            @for ($i = 0; $i < round($rest); $i++)
                                                <i class="far fa-star text-warning"></i>
                                            @endfor
                                            <span
                                                class="ms-1 text-muted">{{ '(' . number_format(round($stars), 1) . ')' }}</span>
                                        </div>

                                        @if (seller_product_has_discount($product->id))
                                            <p class="price fw-bold text-primary mb-3">
                                                {{ $product->activeDiscount->discount_amount }}
                                                <sup>{{ __('store.currency') }}</sup> <span
                                                    class="text-decoration-line-through text-danger">
                                                    {{ $product->price }}<sup>{{ __('store.currency') }}</sup></span><sup><span
                                                        class="text-success">
                                                        (-{{ $product->activeDiscount->discount_percentage }}%)
                                                    </span></sup>
                                            </p>
                                        @else
                                            <p class="price fw-bold text-primary mb-3">
                                                {{ $product->price }} <sup>{{ __('store.currency') }}</sup>
                                            </p>
                                        @endif
                                    </div>

                                    <!-- أزرار الإجراءات -->
                                    <div class="d-flex justify-content-between align-items-center gap-2">
                                        <a href="/product/{{ $product->id }}"
                                            class="btn btn-outline-primary btn-sm w-100">{{ __('store.view_details') }}</a>

                                        @if ($product->qty > 0 && $product->product_type == 'physical')
                                            <form method="post" action="{{ route('tenant.add-to-cart') }}"
                                                class="d-inline-block">
                                                @csrf
                                                <input type="hidden" name="product_id"
                                                    value="{{ $product->id }}">
                                                <input type="hidden" name="quantity" value="1">
                                                <button type="submit" class="btn btn-primary btn-sm add-to-cart-btn"
                                                    onclick="addToCartAnimation(this)">
                                                    <input id="variation_id" type="hidden" name="variation_id"
                                                        value="0" />

                                                    <input id="attribute_id" type="hidden" name="attribute_id"
                                                        value="0" />
                                                    <i class="fas fa-cart-plus"></i>
                                                </button>
                                            </form>
                                            {{-- <button class="btn btn-primary btn-sm add-to-cart-btn" onclick="addToCartAnimation(this)">
                <i class="fas fa-cart-plus"></i>
              </button> --}}
                                        @else
                                            <button class="btn btn-secondary btn-sm" disabled>
                                                <i class="fas fa-ban"></i>
                                            </button>
                                        @endif

                                    </div>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
    @endif
    {{-- end products for you  --}}
</div>


{{-- sweet alert --}}
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
@if (session('success'))
    <script>
        Swal.fire({
            title: "{{ __('store.success') }}",
            text: "{{ session('success') }}",
            icon: 'success',
            confirmButtonText: "{{ __('store.ok') }}"
        });
    </script>
@endif
