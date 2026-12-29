<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}" dir="{{ app()->getLocale() == 'ar' ? 'rtl' : 'ltr' }}">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $landingPage->title ?? $product->name }} | {{ tenant('id') }}</title>
    <meta name="description" content="{{ $landingPage->hero_subheadline ?? $product->short_description }}">
    @if (app()->getLocale() == 'ar')
        <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.rtl.min.css">
        <link href="https://fonts.googleapis.com/css2?family=Cairo:wght@400;600;700;800;900&display=swap" rel="stylesheet">
    @else
        <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
        <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    @endif
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <style>
        :root {
            --primary-color: {{ $landingPage->theme_settings['primary_color'] ?? '#B03882' }};
            --primary-hover: #8f2868;
            --primary-light: rgba(176, 56, 130, 0.08);
            --dark-color: #1a1a2e;
            --accent-gold: #f59e0b;
        }

        body {
            font-family: {!! app()->getLocale() == 'ar' ? "'Cairo', sans-serif" : "'Plus Jakarta Sans', sans-serif" !!};
            background-color: #fbfbfd;
            color: #2d3748;
            overflow-x: hidden;
        }

        .announcement-bar {
            background: linear-gradient(135deg, #1f0717 0%, var(--primary-color) 100%);
            color: #fff;
            font-weight: 700;
            font-size: 0.92rem;
            padding: 9px 0;
            text-align: center;
        }

        .hero-section {
            background: radial-gradient(circle at 10% 20%, rgba(176, 56, 130, 0.04) 0%, rgba(255, 255, 255, 0) 90%);
            padding: 40px 0 60px 0;
        }

        .badge-offer {
            background: var(--primary-light);
            color: var(--primary-color);
            border: 1px solid rgba(176, 56, 130, 0.25);
            font-weight: 800;
            padding: 6px 14px;
            border-radius: 50px;
            display: inline-block;
        }

        .hero-title {
            font-size: 2.3rem;
            font-weight: 900;
            line-height: 1.35;
            color: var(--dark-color);
            margin-top: 15px;
        }

        .hero-subtitle {
            font-size: 1.15rem;
            line-height: 1.8;
            color: #4b5563;
            margin-top: 15px;
        }

        .price-tag {
            background: #fff;
            border: 2px dashed var(--primary-color);
            border-radius: 16px;
            padding: 14px 20px;
            display: inline-flex;
            align-items: center;
            gap: 15px;
        }

        .current-price {
            font-size: 2.1rem;
            font-weight: 900;
            color: var(--primary-color);
        }

        .old-price {
            text-decoration: line-through;
            color: #9ca3af;
            font-size: 1.2rem;
            font-weight: 600;
        }

        .btn-order-now {
            background: linear-gradient(135deg, var(--primary-color) 0%, #d6479f 100%);
            color: #fff !important;
            font-size: 1.25rem;
            font-weight: 800;
            padding: 16px 36px;
            border-radius: 14px;
            box-shadow: 0 10px 25px rgba(176, 56, 130, 0.35);
            transition: all 0.3s ease;
            border: none;
            display: inline-flex;
            align-items: center;
            gap: 10px;
            text-decoration: none;
        }

        .btn-order-now:hover {
            transform: translateY(-3px);
            box-shadow: 0 15px 30px rgba(176, 56, 130, 0.45);
        }

        .pulse-animation {
            animation: pulse-glow 2s infinite;
        }

        @keyframes pulse-glow {
            0% {
                box-shadow: 0 0 0 0 rgba(176, 56, 130, 0.6);
            }

            70% {
                box-shadow: 0 0 0 16px rgba(176, 56, 130, 0);
            }

            100% {
                box-shadow: 0 0 0 0 rgba(176, 56, 130, 0);
            }
        }

        .product-img-box {
            background: #fff;
            border-radius: 24px;
            padding: 20px;
            box-shadow: 0 20px 40px rgba(0, 0, 0, 0.06);
            border: 1px solid rgba(0, 0, 0, 0.04);
            position: relative;
        }

        .product-main-img {
            width: 100%;
            height: auto;
            max-height: 480px;
            object-fit: cover;
            border-radius: 18px;
            transition: opacity 0.3s ease;
        }

        /* 3D Realistic Hardcover Book Showcase for Digital Products */
        .digital-book-showcase {
            perspective: 1200px;
            display: flex;
            justify-content: center;
            align-items: center;
            padding: 24px 15px 35px;
        }

        .book-3d-wrapper {
            position: relative;
            transform-style: preserve-3d;
            transform: rotateY(-22deg) rotateX(6deg);
            transition: transform 0.5s cubic-bezier(0.2, 0.8, 0.2, 1);
            cursor: pointer;
            display: inline-block;
        }

        .book-3d-wrapper:hover {
            transform: rotateY(-8deg) rotateX(2deg) scale(1.03);
        }

        .book-cover {
            position: relative;
            border-radius: 4px 12px 12px 4px;
            overflow: hidden;
            box-shadow: -15px 22px 35px rgba(0, 0, 0, 0.25), -2px 6px 12px rgba(0, 0, 0, 0.12);
            background: #ffffff;
            display: inline-block;
        }

        .book-cover img {
            display: block;
            max-height: 420px;
            width: auto;
            max-width: 100%;
            object-fit: cover;
            border-radius: 4px 12px 12px 4px;
            transition: opacity 0.3s ease;
        }

        .book-cover::after {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            bottom: 0;
            width: 32px;
            background: linear-gradient(90deg, rgba(255, 255, 255, 0.35) 0%, rgba(255, 255, 255, 0.06) 60%, rgba(0, 0, 0, 0.12) 100%);
            box-shadow: inset 1px 0 2px rgba(0, 0, 0, 0.2);
            pointer-events: none;
        }

        .book-spine-side {
            position: absolute;
            top: 0;
            bottom: 0;
            right: 100%;
            width: 26px;
            background: linear-gradient(90deg, rgba(0, 0, 0, 0.35) 0%, rgba(255, 255, 255, 0.2) 50%, rgba(0, 0, 0, 0.4) 100%), var(--primary-color);
            transform-origin: right;
            transform: rotateY(-90deg);
            border-radius: 4px 0 0 4px;
        }

        .book-pages-side {
            position: absolute;
            top: 3px;
            bottom: 3px;
            left: 100%;
            width: 26px;
            background: repeating-linear-gradient(to right, #faf8f5, #faf8f5 2px, #e7e2d4 3px, #e7e2d4 4px);
            transform-origin: left;
            transform: rotateY(90deg);
            box-shadow: inset 0 0 6px rgba(0, 0, 0, 0.18);
            border-radius: 0 3px 3px 0;
        }

        .gallery-thumb {
            width: 62px;
            height: 62px;
            object-fit: cover;
            border-radius: 12px;
            border: 2px solid transparent;
            cursor: pointer;
            transition: all 0.2s;
        }

        .gallery-thumb:hover,
        .gallery-thumb.active-thumb {
            border-color: var(--primary-color) !important;
            transform: scale(1.08);
            box-shadow: 0 4px 12px rgba(176, 56, 130, 0.3);
        }

        .feature-card {
            background: #fff;
            border-radius: 18px;
            padding: 24px;
            height: 100%;
            border: 1px solid #f0f0f5;
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.02);
            transition: all 0.3s;
        }

        .feature-card:hover {
            transform: translateY(-4px);
            box-shadow: 0 15px 30px rgba(176, 56, 130, 0.08);
            border-color: rgba(176, 56, 130, 0.2);
        }

        .feature-icon {
            width: 52px;
            height: 52px;
            border-radius: 14px;
            background: var(--primary-light);
            color: var(--primary-color);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.5rem;
            margin-bottom: 16px;
        }

        .pain-box {
            background: #fff5f5;
            border-right: 4px solid #ef4444;
            border-radius: 12px;
            padding: 14px 18px;
            margin-bottom: 12px;
            font-weight: 600;
            color: #991b1b;
        }

        .guarantee-badge {
            background: #fff;
            border-radius: 16px;
            padding: 18px;
            text-align: center;
            box-shadow: 0 6px 16px rgba(0, 0, 0, 0.04);
            border: 1px solid #eef2f6;
        }

        .order-container {
            background: #fff;
            border-radius: 28px;
            padding: 40px;
            box-shadow: 0 25px 60px rgba(176, 56, 130, 0.12);
            border: 2px solid rgba(176, 56, 130, 0.18);
        }

        .sticky-mobile-cta {
            position: fixed;
            bottom: 0;
            left: 0;
            right: 0;
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(10px);
            padding: 12px 16px;
            box-shadow: 0 -8px 25px rgba(0, 0, 0, 0.1);
            z-index: 999;
            display: none;
        }

        /* ================================
           PRICING BUNDLES & OFFERS
           ================================ */
        .bundle-card {
            background: #ffffff;
            border: 2px solid #e2e8f0;
            border-radius: 18px;
            padding: 16px 18px;
            cursor: pointer;
            transition: all 0.25s ease;
            position: relative;
            margin-bottom: 12px;
        }
        .bundle-card:hover {
            border-color: rgba(176, 56, 130, 0.45);
            transform: translateY(-2px);
            box-shadow: 0 8px 20px rgba(0,0,0,0.04);
        }
        .bundle-card.active-bundle {
            border-color: var(--primary-color) !important;
            background: linear-gradient(180deg, #ffffff 0%, rgba(176, 56, 130, 0.04) 100%);
            box-shadow: 0 10px 25px rgba(176, 56, 130, 0.12);
        }
        .bundle-badge {
            position: absolute;
            top: -12px;
            left: 18px;
            background: linear-gradient(135deg, #f59e0b 0%, #ef4444 100%);
            color: #ffffff;
            font-size: 0.75rem;
            font-weight: 700;
            padding: 4px 12px;
            border-radius: 50px;
            box-shadow: 0 4px 10px rgba(239, 68, 68, 0.3);
        }
        .bundle-radio-check {
            width: 24px;
            height: 24px;
            border-radius: 50%;
            border: 2px solid #cbd5e1;
            display: flex;
            align-items: center;
            justify-content: center;
            color: #ffffff;
            font-size: 0.75rem;
            transition: all 0.2s ease;
        }
        .bundle-card.active-bundle .bundle-radio-check {
            background: var(--primary-color);
            border-color: var(--primary-color);
        }

        /* ================================
           DIGITAL PAYMENT OPTIONS CARDS
           ================================ */
        .digital-payment-card {
            border: 2px solid #e2e8f0;
            border-radius: 16px;
            padding: 16px;
            cursor: pointer;
            transition: all 0.25s ease;
            background: #ffffff;
            position: relative;
        }
        .digital-payment-card:hover {
            border-color: rgba(176, 56, 130, 0.4);
            background: #faf7fa;
        }
        .digital-payment-card.selected {
            border-color: var(--primary-color) !important;
            background: rgba(176, 56, 130, 0.03);
            box-shadow: 0 8px 20px rgba(176, 56, 130, 0.12);
        }

        /* ================================
           URGENCY COUNTDOWN & STOCK PROGRESS
           ================================ */
        .urgency-banner {
            background: linear-gradient(135deg, #fff1f2 0%, #ffe4e6 100%);
            border: 1px solid #fecdd3;
            border-radius: 16px;
            padding: 14px 18px;
            margin-bottom: 20px;
        }
        .countdown-digits {
            font-family: monospace;
            font-size: 1.15rem;
            font-weight: 800;
            color: #e11d48;
            background: #ffffff;
            padding: 3px 8px;
            border-radius: 8px;
            border: 1px solid #fecdd3;
            display: inline-block;
        }
        .stock-progress-bar {
            height: 9px;
            border-radius: 10px;
            background: #e2e8f0;
            overflow: hidden;
            position: relative;
            margin-top: 6px;
        }
        .stock-progress-fill {
            height: 100%;
            width: 86%;
            background: linear-gradient(90deg, #f59e0b 0%, #ef4444 100%);
            border-radius: 10px;
            animation: pulseGlow 2s infinite ease-in-out;
        }
        @keyframes pulseGlow {
            0%, 100% { opacity: 0.9; }
            50% { opacity: 1; }
        }

        /* ================================
           LIVE SOCIAL PROOF TOAST
           ================================ */
        .social-proof-toast {
            position: fixed;
            bottom: 25px;
            right: 25px;
            max-width: 340px;
            background: rgba(255, 255, 255, 0.97);
            backdrop-filter: blur(12px);
            border: 1px solid rgba(176, 56, 130, 0.2);
            border-radius: 18px;
            padding: 12px 14px;
            box-shadow: 0 15px 35px rgba(0, 0, 0, 0.12);
            z-index: 1040;
            display: flex;
            align-items: center;
            gap: 12px;
            transform: translateY(140px);
            opacity: 0;
            pointer-events: none;
            transition: all 0.5s cubic-bezier(0.16, 1, 0.3, 1);
        }
        .social-proof-toast.show-toast {
            transform: translateY(0);
            opacity: 1;
            pointer-events: auto;
        }
        @media (max-width: 768px) {
            .social-proof-toast {
                bottom: 82px;
                right: 12px;
                left: 12px;
                max-width: calc(100% - 24px);
            }
        }

        @media (max-width: 768px) {
            .hero-title {
                font-size: 1.7rem;
            }

            .order-container {
                padding: 24px 18px;
            }

            .sticky-mobile-cta {
                display: block;
            }

            body {
                padding-bottom: 75px;
            }
        }

        /* Dynamic Templates Styling */
        body.template-form-first-cod .hero-section {
            padding: 24px 0 32px;
        }

        body.template-luxury-dark {
            background-color: #0b1120;
            color: #e2e8f0;
        }

        body.template-luxury-dark .announcement-bar {
            background: linear-gradient(135deg, #090d16 0%, var(--primary-color) 100%);
        }

        body.template-luxury-dark .hero-section {
            background: radial-gradient(circle at 15% 20%, rgba(245, 158, 11, 0.12) 0%, rgba(11, 17, 32, 0) 65%);
        }

        body.template-luxury-dark .hero-title,
        body.template-luxury-dark h2,
        body.template-luxury-dark h4,
        body.template-luxury-dark h5,
        body.template-luxury-dark h6,
        body.template-luxury-dark .text-dark {
            color: #f8fafc !important;
        }

        body.template-luxury-dark .hero-subtitle,
        body.template-luxury-dark .text-muted {
            color: #94a3b8 !important;
        }

        body.template-luxury-dark .bg-white {
            background-color: #0f172a !important;
        }

        body.template-luxury-dark .bg-light,
        body.template-luxury-dark .spec-item-box {
            background-color: #1e293b !important;
            border-color: #334155 !important;
        }

        body.template-luxury-dark .product-img-box,
        body.template-luxury-dark .price-tag,
        body.template-luxury-dark .feature-card,
        body.template-luxury-dark .order-container,
        body.template-luxury-dark .card,
        body.template-luxury-dark .bundle-card,
        body.template-luxury-dark .digital-payment-card,
        body.template-luxury-dark .accordion-item,
        body.template-luxury-dark .accordion-button,
        body.template-luxury-dark .accordion-body,
        body.template-luxury-dark .sticky-mobile-cta,
        body.template-luxury-dark .guarantee-badge,
        body.template-luxury-dark .social-proof-toast {
            background-color: #111827 !important;
            border-color: #334155 !important;
            color: #e2e8f0 !important;
        }

        body.template-luxury-dark .form-control,
        body.template-luxury-dark .form-select,
        body.template-luxury-dark .input-group-text {
            background-color: #1e293b !important;
            border-color: #334155 !important;
            color: #f8fafc !important;
        }

        body.template-luxury-dark footer {
            background-color: #090d16 !important;
            border-color: #1e293b !important;
        }
    </style>
</head>

@php
    $activeTemplate = $template ?? ($landingPage->template ?? 'classic');
@endphp
<body class="template-{{ str_replace('_', '-', $activeTemplate) }}">

    @php
        $is_digital = ($product->product_type === 'digital');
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

        $is_chargily_ready = is_seller_aproved(tenant('id')) && is_chargily_settings_exists(tenant('id')) && $chargily_status == 'active' && is_seller_chargily_authorized(tenant('id'));
        $is_slick_pay_ready = is_seller_aproved(tenant('id')) && is_slick_pay_settings_exists(tenant('id')) && $slick_pay_status == 'active' && is_seller_slick_pay_authorized(tenant('id'));
        $is_bank_transfer_ready = is_seller_aproved(tenant('id')) && is_seller_bank_account_exists(tenant('id')) && ($ccp_status == 'active' || $baridimob_status == 'active') && is_seller_bank_transfer_authorized(tenant('id'));
        $has_digital_payment_methods = $is_chargily_ready || $is_slick_pay_ready || $is_bank_transfer_ready;

        $is_cod_ready = ($cash_status == 'active');
        $has_physical_payment_methods = $is_cod_ready || $is_chargily_ready || $is_slick_pay_ready || $is_bank_transfer_ready;

        $is_order_possible = $is_digital
            ? ($is_digital_file_available && $has_digital_payment_methods)
            : $has_physical_payment_methods;

        $hasActiveDiscount = !empty($activeDiscount) && !empty($discountEndsAtMs);
        $effectiveUnitPrice = $hasActiveDiscount ? (float) $activeDiscount->discount_amount : (float) $product->price;
        $originalDisplayPrice = $hasActiveDiscount ? (float) $product->price : (float) ($product->price * 1.35);

        $bundles = $content['bundles'] ?? (new \App\Services\AI\GeminiLandingPageService())->getDefaultBundles($product);
        $faqsList = !empty($content['faqs']) ? $content['faqs'] : (new \App\Services\AI\GeminiLandingPageService())->getDefaultFaqs($product);

        $gallery = $content['gallery_images'] ?? [];
        if (empty($gallery) && $product->image) {
            $gallery = [asset($product->image)];
        }
        $mainImg = !empty($gallery) ? $gallery[0] : ($product->image ? asset($product->image) : null);

        $defaultBlocksOrder = (new \App\Services\AI\GeminiLandingPageService())->getDefaultBlocksOrder($activeTemplate);
        $blocksOrder = !empty($blocksOrder) && is_array($blocksOrder) ? $blocksOrder : $defaultBlocksOrder;
        $visibleSections = !empty($visibleSections) && is_array($visibleSections) ? $visibleSections : (new \App\Services\AI\GeminiLandingPageService())->getDefaultVisibility();
        $allowedPartials = ['hero', 'pain_points', 'benefits', 'guarantees', 'testimonials', 'order_form', 'faqs'];
    @endphp

    {{-- Top Announcement Bar --}}
    <div class="announcement-bar">
        @if ($is_digital)
            <i class="fa-solid fa-bolt me-1"></i> {{ __('store.instant_digital_download') }}
        @else
            <i class="fa-solid fa-truck-fast me-1"></i> {{ __('store.limited_time_discount_cod') }}
        @endif
    </div>

    {{-- Dynamic Modular Landing Page Sections --}}
    @foreach ($blocksOrder as $blockKey)
        @if (in_array($blockKey, $allowedPartials, true) && ($blockKey === 'hero' || ($visibleSections[$blockKey] ?? true)))
            @include('stores.sellers.landing.partials.' . $blockKey)
        @endif
    @endforeach

    {{-- Footer --}}
    <footer class="py-4 text-center bg-white border-top text-muted small">
        <p class="mb-0">{{ __('store.all_rights_reserved') }} &copy; {{ date('Y') }} - {{ tenant('id') }}</p>
    </footer>

    {{-- Sticky Mobile CTA Bar --}}
    <div class="sticky-mobile-cta">
        <div class="d-flex align-items-center justify-content-between gap-3">
            <div>
                <span class="d-block small text-muted">{{ __('store.price_label') }}</span>
                <span class="fw-bold text-plum fs-5" id="stickyMobilePrice">{{ number_format($is_digital ? $effectiveUnitPrice : ($bundles[1]['total_price'] ?? $effectiveUnitPrice), 0) }} {{ __('store.currency') }}</span>
            </div>
            <a href="#order-section" class="btn text-white fw-bold px-4 py-2.5 rounded-pill shadow-sm"
                style="background: var(--primary-color);">
                @if ($is_digital)
                    {{ __('store.download_now_btn') }} <i class="fa-solid fa-bolt me-1"></i>
                @else
                    {{ __('store.order_now_btn') }} <i class="fa-solid fa-arrow-{{ app()->getLocale() == 'ar' ? 'left' : 'right' }} me-1"></i>
                @endif
            </a>
        </div>
    </div>

    {{-- Live Social Proof Toast Notification (Algerian Buyers) --}}
    <div class="social-proof-toast" id="socialProofToast">
        <div class="position-relative">
            <img src="{{ $mainImg ?? asset('asset/v1/users/store/img/logo/store.png') }}" 
                 alt="{{ $product->name }}" 
                 class="rounded-3 object-fit-cover shadow-sm" 
                 style="width: 48px; height: 48px; border: 1px solid #f1e4ef;">
            <span class="position-absolute top-0 start-100 translate-middle p-1 bg-success border border-light rounded-circle"></span>
        </div>
        <div class="flex-grow-1 overflow-hidden" style="line-height: 1.25;">
            <div class="d-flex align-items-center justify-content-between gap-1 mb-1">
                <strong class="text-dark small text-truncate" id="spCustomerName">{{ app()->getLocale() == 'ar' ? "أمين .ب" : "Amine B." }} ({{ __('store.algiers') }})</strong>
                <span class="badge bg-success-subtle text-success p-1 px-1.5 rounded-pill" style="font-size: 0.65rem;">
                    <i class="fa-solid fa-check-double"></i> {{ __('store.confirmed_order_badge') }}
                </span>
            </div>
            <p class="mb-0 text-muted" style="font-size: 0.76rem;" id="spMessage">
                {{ $is_digital ? __('store.purchased_and_downloaded_toast') : __('store.ordered_this_product_toast') }}
            </p>
            <span class="text-secondary" style="font-size: 0.68rem;" id="spTime"><i class="fa-regular fa-clock me-1"></i> {{ __('store.two_minutes_ago') }}</span>
        </div>
        <button type="button" class="btn-close ms-1 align-self-start" style="font-size: 0.6rem;" onclick="closeSocialProof()" aria-label="Close"></button>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        const isDigital = {{ $is_digital ? 'true' : 'false' }};
        const unitPrice = {{ (float) $effectiveUnitPrice }};
        const bundleList = @json($bundles);

        // Digital Payment Option Selector
        function togglePaymentSelection(method) {
            const chargilyCard = document.getElementById('chargilyLabel');
            const slickPayCard = document.getElementById('slickPayLabel');
            const vermentsCard = document.getElementById('vermentsLabel');
            if (chargilyCard) chargilyCard.classList.toggle('selected', method === 'chargily');
            if (slickPayCard) slickPayCard.classList.toggle('selected', method === 'slick_pay');
            if (vermentsCard) vermentsCard.classList.toggle('selected', method === 'verments');
        }

        // Bundle Card Selection (for Physical Products)
        function selectBundle(index, qty, totalPrice, saveAmount) {
            document.querySelectorAll('.bundle-card').forEach((card, idx) => {
                card.classList.toggle('active-bundle', idx === index);
            });
            document.querySelectorAll('.bundle-radio-check').forEach((radio, idx) => {
                const icon = radio.querySelector('i');
                if (icon) {
                    if (idx === index) {
                        icon.classList.remove('d-none');
                    } else {
                        icon.classList.add('d-none');
                    }
                }
            });

            const qtyInput = document.getElementById('orderQty');
            if (qtyInput) qtyInput.value = qty;

            const formattedPrice = Number(totalPrice).toLocaleString() + ' ' + @json(__('store.currency'));
            const totalDisplay = document.getElementById('totalPriceDisplay');
            if (totalDisplay) totalDisplay.innerText = formattedPrice;

            const stickyPrice = document.getElementById('stickyMobilePrice');
            if (stickyPrice) stickyPrice.innerText = formattedPrice;
        }

        // Manual Quantity Buttons (+ / -)
        function changeQty(diff) {
            const input = document.getElementById('orderQty');
            if (!input) return;
            let val = parseInt(input.value) + diff;
            if (val < 1) val = 1;
            input.value = val;

            let matchedBundle = null;
            let matchedIndex = -1;
            bundleList.forEach((b, idx) => {
                if (parseInt(b.qty) === val) {
                    matchedBundle = b;
                    matchedIndex = idx;
                }
            });

            if (matchedBundle) {
                selectBundle(matchedIndex, matchedBundle.qty, matchedBundle.total_price, matchedBundle.save_amount || 0);
            } else {
                document.querySelectorAll('.bundle-card').forEach(card => card.classList.remove('active-bundle'));
                document.querySelectorAll('.bundle-radio-check i').forEach(icon => icon.classList.add('d-none'));

                const total = val * unitPrice;
                const formattedPrice = total.toLocaleString() + ' ' + @json(__('store.currency'));
                document.getElementById('totalPriceDisplay').innerText = formattedPrice;
                const stickyPrice = document.getElementById('stickyMobilePrice');
                if (stickyPrice) stickyPrice.innerText = formattedPrice;
            }
        }

        // Image Gallery Thumbnails
        function setMainImg(src, el) {
            const mainImg = document.getElementById('mainProductImg');
            if (mainImg) {
                mainImg.style.opacity = '0.3';
                setTimeout(() => {
                    mainImg.src = src;
                    mainImg.style.opacity = '1';
                }, 150);
            }
            document.querySelectorAll('.gallery-thumb').forEach(thumb => {
                thumb.classList.remove('active-thumb');
            });
            if (el) {
                el.classList.add('active-thumb');
            }
        }

        // Dynamic Countdown Timer (driven by seller_product_discounts active end_date when present)
    </script>
    @include('stores.sellers.components.content.products.js.discount-countdown-js')
    <script>

        // Algerian Real Social Proof Popups Rotation
        const algerianBuyers = [
            { name: @json(app()->getLocale() == 'ar' ? 'أمين .ب' : 'Amine B.'), city: @json(__('store.algiers')), text: isDigital ? @json(__('store.purchased_and_downloaded_toast')) : @json(__('store.ordered_this_product_toast')), time: @json(__('store.two_minutes_ago')) },
            { name: @json(app()->getLocale() == 'ar' ? 'سفيان .م' : 'Sofiane M.'), city: @json(__('store.oran')), text: isDigital ? @json(__('store.purchased_and_downloaded_toast')) : @json(__('store.ordered_this_product_toast')), time: @json(__('store.minutes_ago', ['count' => 4])) },
            { name: @json(app()->getLocale() == 'ar' ? 'فاطمة الزهراء .ق' : 'Fatma Zohra K.'), city: @json(__('store.setif')), text: isDigital ? @json(__('store.purchased_and_downloaded_toast')) : @json(__('store.ordered_this_product_toast')), time: @json(__('store.now')) },
            { name: @json(app()->getLocale() == 'ar' ? 'كريم .ح' : 'Karim H.'), city: @json(__('store.constantine')), text: isDigital ? @json(__('store.purchased_and_downloaded_toast')) : @json(__('store.ordered_this_product_toast')), time: @json(__('store.minutes_ago', ['count' => 7])) },
            { name: @json(app()->getLocale() == 'ar' ? 'ياسمين .د' : 'Yasmine D.'), city: @json(__('store.blida')), text: isDigital ? @json(__('store.purchased_and_downloaded_toast')) : @json(__('store.ordered_this_product_toast')), time: @json(__('store.minutes_ago', ['count' => 9])) },
            { name: @json(app()->getLocale() == 'ar' ? 'عبد الرزاق .ع' : 'Abderrazak A.'), city: @json(__('store.annaba')), text: isDigital ? @json(__('store.purchased_and_downloaded_toast')) : @json(__('store.ordered_this_product_toast')), time: @json(__('store.minutes_ago', ['count' => 3])) }
        ];

        let spIndex = 0;
        let spDismissed = false;

        function showNextSocialProof() {
            if (spDismissed) return;
            const toast = document.getElementById('socialProofToast');
            if (!toast) return;

            const buyer = algerianBuyers[spIndex];
            document.getElementById('spCustomerName').innerText = `${buyer.name} (${buyer.city})`;
            document.getElementById('spMessage').innerText = buyer.text;
            document.getElementById('spTime').innerHTML = `<i class="fa-regular fa-clock me-1"></i> ${buyer.time}`;

            toast.classList.add('show-toast');

            setTimeout(() => {
                toast.classList.remove('show-toast');
            }, 6000);

            spIndex = (spIndex + 1) % algerianBuyers.length;
        }

        function closeSocialProof() {
            spDismissed = true;
            const toast = document.getElementById('socialProofToast');
            if (toast) toast.classList.remove('show-toast');
        }

        setTimeout(() => {
            showNextSocialProof();
            setInterval(showNextSocialProof, 14000);
        }, 3500);
    </script>
</body>

</html>
