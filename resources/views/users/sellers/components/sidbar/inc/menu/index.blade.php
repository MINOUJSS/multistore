<div class="menu">
    <div class="text-center px-3 mb-3">
        <a class="btn store-visit-btn w-100 py-2.5 px-3 d-flex align-items-center justify-content-center gap-2"
            href="{{ url(request()->server('REQUEST_SCHEME') . '://' . get_tenant_data(Auth::user()->tenant_id)->domains[0]->domain) }}"
            target="_blank">
            <i class="fa-solid fa-store fs-6"></i>
            <span>{{ __('dashboard.visit_store') }}</span>
            <i class="fa-solid fa-arrow-up-right-from-square small opacity-75 ms-auto"></i>
        </a>
    </div>

    <div class="item {{ request()->routeIs('seller.dashboard') ? 'active' : '' }}">
        <a href="{{ route('seller.dashboard') }}"><i class="fa-solid fa-gauge"></i>
            <span>{{ __('dashboard.dashboard') }}</span></a>
    </div>

    <div class="item {{ request()->routeIs('seller.orders*') || request()->routeIs('seller.customer-block-list*') ? 'active' : '' }}">
        <a class="sub-btn" href="#"><i class="fa-solid fa-cart-shopping"></i>
            <span>{{ __('dashboard.orders') }}</span> <i class="fa-solid fa-angle-left dropdown ms-auto"></i></a>
        <div class="sub-menu">
            <a class="sub-item {{ request()->routeIs('seller.orders') ? 'fw-bold text-white' : '' }}"
                href="{{ route('seller.orders') }}"><i class="fa-solid fa-cart-plus me-1"></i>
                {{ __('dashboard.orders') }}</a>
            <a class="sub-item {{ request()->routeIs('seller.orders-abandoned') ? 'fw-bold text-white' : '' }}"
                href="{{ route('seller.orders-abandoned') }}"><i class="fa-solid fa-cart-arrow-down me-1"></i>
                {{ __('dashboard.abandoned_orders') }}</a>
            <a class="sub-item {{ request()->routeIs('seller.customer-block-list*') ? 'fw-bold text-white' : '' }}"
                href="{{ route('seller.customer-block-list') }}"><i class="fa-solid fa-user-slash me-1"></i>
                {{ __('dashboard.blocked_customers') }}</a>
        </div>
    </div>

    <div class="item {{ request()->routeIs('seller.products') ? 'active' : '' }}">
        <a href="{{ route('seller.products') }}"><i class="fa-solid fa-box-open"></i>
            <span>{{ __('dashboard.products') }}</span></a>
    </div>

    <div class="item {{ request()->routeIs('seller.*coupons*') ? 'active' : '' }}">
        <a class="sub-btn" href="#"><i class="fa-solid fa-receipt"></i>
            <span>{{ __('dashboard.coupons') }}</span> <i class="fa-solid fa-angle-left dropdown ms-auto"></i></a>
        <div class="sub-menu">
            <a class="sub-item {{ request()->routeIs('seller.coupons') ? 'fw-bold text-white' : '' }}"
                href="{{ route('seller.coupons') }}"><i class="fa-solid fa-ticket me-1"></i>
                {{ __('dashboard.coupons') }}</a>
            <a class="sub-item {{ request()->routeIs('seller.products-coupons') ? 'fw-bold text-white' : '' }}"
                href="{{ route('seller.products-coupons') }}"><i class="fa-solid fa-diagram-project me-1"></i>
                {{ __('dashboard.link_coupons_products') }}</a>
            <a class="sub-item {{ request()->routeIs('seller.categories-coupons') ? 'fw-bold text-white' : '' }}"
                href="{{ route('seller.categories-coupons') }}"><i class="fa-solid fa-diagram-project me-1"></i>
                {{ __('dashboard.link_coupons_categories') }}</a>
        </div>
    </div>

    <div class="item {{ request()->routeIs('seller.shipping') ? 'active' : '' }}">
        <a href="{{ route('seller.shipping') }}"><i class="fa-solid fa-truck-fast"></i>
            <span>{{ __('dashboard.shipping') }}</span></a>
    </div>

    <div class="item {{ request()->routeIs('seller.apps') ? 'active' : '' }}">
        <a href="{{ route('seller.apps') }}"><i class="fa-brands fa-sketch"></i>
            <span>{{ __('dashboard.apps') }}</span></a>
    </div>

    <div class="item {{ request()->routeIs('seller.services*') ? 'active' : '' }}">
        <a href="{{ route('seller.services.index') }}" class="d-flex align-items-center">
            <i class="fa-solid fa-wand-magic-sparkles text-warning"></i>
            <span>{{ __('dashboard.platform_services') }}</span>
            <span class="badge bg-warning text-dark ms-auto font-monospace"
                style="font-size: 0.65rem; padding: 2px 6px; border-radius: 4px;">{{ __('dashboard.new') }}</span>
        </a>
    </div>

    <div class="item">
        <a class="sub-btn" href="#"><i class="fa-solid fa-shop"></i>
            <span>{{ __('dashboard.marketplace') }}</span> <i class="fa-solid fa-angle-left dropdown ms-auto"></i></a>
        <div class="sub-menu">
            <a class="sub-item" href="{{ route('site.marketplace.sellers') }}" target="_blank"><i
                    class="fa-solid fa-store me-1"></i> {{ __('dashboard.stores_marketplace') }}</a>
            <a class="sub-item" href="{{ route('site.marketplace.suppliers') }}" target="_blank"><i
                    class="fa-solid fa-boxes-stacked me-1"></i> {{ __('dashboard.wholesale_marketplace') }}</a>
        </div>
    </div>

    <div class="item {{ request()->routeIs('seller.subscription') ? 'active' : '' }}">
        <a href="{{ route('seller.subscription') }}"><i class="fa-regular fa-address-card"></i>
            <span>{{ __('dashboard.subscription') }}</span></a>
    </div>

    <div class="item {{ request()->routeIs('seller.billing') ? 'active' : '' }}">
        <a href="{{ route('seller.billing') }}"><i class="fas fa-file-invoice"></i>
            <span>{{ __('dashboard.invoices') }}</span></a>
    </div>

    <div class="item {{ request()->routeIs('seller.wallet') ? 'active' : '' }}">
        <a href="{{ route('seller.wallet') }}"><i class="fas fa-wallet"></i>
            <span>{{ __('dashboard.wallet') }}</span></a>
    </div>

    @if (get_seller_data(Auth::user()->tenant_id)->plan_subscription->plan_id == 3 &&
            get_seller_data(Auth::user()->tenant_id)->approval_status == 'approved' &&
            Auth::user()->bank_settings != null)
        <div class="item {{ request()->routeIs('seller.payments_proofs_refuseds') ? 'active' : '' }}">
            <a href="{{ route('seller.payments_proofs_refuseds') }}"><i class="fa-solid fa-file-invoice-dollar"></i>
                <span>{{ __('dashboard.refused_payment_proofs') }}</span></a>
        </div>
    @endif

    <div class="item {{ request()->routeIs('seller.support_tickets*') ? 'active' : '' }}">
        <a href="{{ route('seller.support_tickets.index') }}"><i class="fa-solid fa-headset"></i>
            <span>{{ __('dashboard.support_tickets') }}</span></a>
    </div>

    @if (is_seller_custom_domain_authorized())
        <div class="item {{ request()->routeIs('seller.domain.*') ? 'active' : '' }}">
            <a href="{{ route('seller.domain.index') }}"><i class="fa-solid fa-globe"></i>
                <span>{{ __('dashboard.custom_domain') }}</span></a>
        </div>
    @endif

    <div class="item {{ request()->routeIs('seller.payment_methods*') ? 'active' : '' }}">
        <a href="{{ route('seller.payment_methods') }}"><i class="fa-solid fa-credit-card"></i>
            <span>{{ __('dashboard.payment_methods') }}</span></a>
    </div>

    <div class="item" id="lang">
        <a class="sub-btn" href="#lang">
            <i class="fa-solid fa-globe"></i>
            <span>{{ __('dashboard.language') }}</span>
            <span class="badge bg-white bg-opacity-25 text-white ms-1 px-2 py-0.5 rounded-pill font-monospace"
                style="font-size: 0.7rem;">
                {{ strtoupper(app()->getLocale()) }}
            </span>
            <i class="fa-solid fa-angle-left dropdown ms-auto"></i>
        </a>
        <div class="sub-menu">
            <a class="sub-item d-flex align-items-center gap-2 {{ app()->getLocale() == 'ar' ? 'fw-bold text-white active' : '' }}"
                href="{{ url('setlang/ar') }}">
                <span>🇩🇿</span> <span>العربية</span>
                @if (app()->getLocale() == 'ar')
                    <i class="fa-solid fa-check ms-auto small text-success"></i>
                @endif
            </a>
            <a class="sub-item d-flex align-items-center gap-2 {{ app()->getLocale() == 'fr' ? 'fw-bold text-white active' : '' }}"
                href="{{ url('setlang/fr') }}">
                <span>🇫🇷</span> <span>Français</span>
                @if (app()->getLocale() == 'fr')
                    <i class="fa-solid fa-check ms-auto small text-success"></i>
                @endif
            </a>
            <a class="sub-item d-flex align-items-center gap-2 {{ app()->getLocale() == 'en' ? 'fw-bold text-white active' : '' }}"
                href="{{ url('setlang/en') }}">
                <span>🇬🇧</span> <span>English</span>
                @if (app()->getLocale() == 'en')
                    <i class="fa-solid fa-check ms-auto small text-success"></i>
                @endif
            </a>
        </div>
    </div>

    <div class="item {{ request()->routeIs('seller.settings') ? 'active' : '' }}">
        <a href="{{ route('seller.settings') }}"><i class="fa-solid fa-gear"></i>
            <span>{{ __('dashboard.settings') }}</span></a>
    </div>
</div>
