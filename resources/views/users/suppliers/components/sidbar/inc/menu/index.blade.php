<div class="menu">
    <div class="text-center px-3 mb-3">
        <a class="btn store-visit-btn w-100 py-2.5 px-3 d-flex align-items-center justify-content-center gap-2" href="{{url(request()->server('REQUEST_SCHEME').'://'.get_tenant_data(Auth::user()->tenant_id)->domains[0]->domain)}}" target="_blank">
            <i class="fa-solid fa-store fs-6"></i>
            <span>{{ __("dashboard.visit_store") }}</span>
            <i class="fa-solid fa-arrow-up-right-from-square small opacity-75 ms-auto"></i>
        </a>
    </div>

    <div class="item {{ request()->routeIs('supplier.dashboard') ? 'active' : '' }}">
        <a href="{{route('supplier.dashboard')}}"><i class="fa-solid fa-gauge"></i> <span>{{ __("dashboard.dashboard") }}</span></a>
    </div>

    <div class="item {{ request()->routeIs('supplier.orders*') ? 'active' : '' }}">
        <a class="sub-btn" href="#"><i class="fa-solid fa-cart-shopping"></i> <span>{{ __("dashboard.orders") }}</span> <i class="fa-solid fa-angle-left dropdown ms-auto"></i></a>
        <div class="sub-menu">
            <a class="sub-item {{ request()->routeIs('supplier.orders') ? 'fw-bold text-white' : '' }}" href="{{route('supplier.orders')}}"><i class="fa-solid fa-cart-plus me-1"></i> {{ __("dashboard.orders") }}</a>
            <a class="sub-item {{ request()->routeIs('supplier.orders-abandoned') ? 'fw-bold text-white' : '' }}" href="{{route('supplier.orders-abandoned')}}"><i class="fa-solid fa-cart-arrow-down me-1"></i> {{ __("dashboard.abandoned_orders") }}</a>
        </div>
    </div>

    <div class="item {{ request()->routeIs('supplier.products') ? 'active' : '' }}">
        <a href="{{route('supplier.products')}}"><i class="fa-solid fa-box-open"></i> <span>{{ __("dashboard.products") }}</span></a>
    </div>

    <div class="item {{ request()->routeIs('supplier.*coupons*') ? 'active' : '' }}">
        <a class="sub-btn" href="#"><i class="fa-solid fa-receipt"></i> <span>{{ __("dashboard.coupons") }}</span> <i class="fa-solid fa-angle-left dropdown ms-auto"></i></a>
        <div class="sub-menu">
            <a class="sub-item {{ request()->routeIs('supplier.coupons') ? 'fw-bold text-white' : '' }}" href="{{route('supplier.coupons')}}"><i class="fa-solid fa-ticket me-1"></i> {{ __("dashboard.coupons") }}</a>
            <a class="sub-item {{ request()->routeIs('supplier.products-coupons') ? 'fw-bold text-white' : '' }}" href="{{route('supplier.products-coupons')}}"><i class="fa-solid fa-diagram-project me-1"></i> {{ __("dashboard.link_coupons_products") }}</a>
            <a class="sub-item {{ request()->routeIs('supplier.categories-coupons') ? 'fw-bold text-white' : '' }}" href="{{route('supplier.categories-coupons')}}"><i class="fa-solid fa-diagram-project me-1"></i> {{ __("dashboard.link_coupons_categories") }}</a>
        </div>
    </div>

    <div class="item {{ request()->routeIs('supplier.shipping') ? 'active' : '' }}">
        <a href="{{route('supplier.shipping')}}"><i class="fa-solid fa-truck-fast"></i> <span>{{ __("dashboard.shipping") }}</span></a>
    </div>

    <div class="item {{ request()->routeIs('supplier.apps') ? 'active' : '' }}">
        <a href="{{route('supplier.apps')}}"><i class="fa-brands fa-sketch"></i> <span>{{ __("dashboard.apps") }}</span></a>
    </div>

    <div class="item">
        <a class="sub-btn" href="#"><i class="fa-solid fa-shop"></i> <span>{{ __("dashboard.marketplace") }}</span> <i class="fa-solid fa-angle-left dropdown ms-auto"></i></a>
        <div class="sub-menu">
            <a class="sub-item" href="{{ route('site.marketplace.sellers') }}" target="_blank"><i class="fa-solid fa-store me-1"></i> {{ __("dashboard.stores_marketplace") }}</a>
            <a class="sub-item" href="{{ route('site.marketplace.suppliers') }}" target="_blank"><i class="fa-solid fa-boxes-stacked me-1"></i> {{ __("dashboard.wholesale_marketplace") }}</a>
        </div>
    </div>

    <div class="item {{ request()->routeIs('supplier.subscription') ? 'active' : '' }}">
        <a href="{{route('supplier.subscription')}}"><i class="fa-regular fa-address-card"></i> <span>{{ __("dashboard.subscription") }}</span></a>
    </div>

    <div class="item {{ request()->routeIs('supplier.billing') ? 'active' : '' }}">
        <a href="{{route('supplier.billing')}}"><i class="fas fa-file-invoice"></i> <span>{{ __("dashboard.invoices") }}</span></a>
    </div>

    <div class="item {{ request()->routeIs('supplier.wallet') ? 'active' : '' }}">
        <a href="{{route('supplier.wallet')}}"><i class="fas fa-wallet"></i> <span>{{ __("dashboard.wallet") }}</span></a>
    </div>

    @if(get_supplier_data(Auth::user()->tenant_id)->plan_subscription->plan_id == 3 && get_supplier_data(Auth::user()->tenant_id)->approval_status=='approved' && Auth::user()->bank_settings!=null)
    <div class="item {{ request()->routeIs('supplier.payments_proofs_refuseds') ? 'active' : '' }}">
        <a href="{{route('supplier.payments_proofs_refuseds')}}"><i class="fa-solid fa-file-invoice-dollar"></i> <span>{{ __("dashboard.refused_payment_proofs") }}</span></a>
    </div>
    @endif

    <div class="item {{ request()->routeIs('supplier.support_tickets*') ? 'active' : '' }}">
        <a href="{{route('supplier.support_tickets.index')}}"><i class="fa-solid fa-headset"></i> <span>{{ __("dashboard.support_tickets") }}</span></a>
    </div>

    <div class="item {{ request()->routeIs('supplier.payment_methods*') ? 'active' : '' }}">
        <a href="{{ route('supplier.payment_methods') }}"><i class="fa-solid fa-credit-card"></i> <span>{{ __("dashboard.payment_methods") }}</span></a>
    </div>

    <div class="item">
        <a class="sub-btn" href="#">
            <i class="fa-solid fa-globe"></i> 
            <span>{{ __("dashboard.language") }}</span>
            <span class="badge bg-white bg-opacity-25 text-white ms-1 px-2 py-0.5 rounded-pill font-monospace" style="font-size: 0.7rem;">
                {{ strtoupper(app()->getLocale()) }}
            </span>
            <i class="fa-solid fa-angle-left dropdown ms-auto"></i>
        </a>
        <div class="sub-menu">
            <a class="sub-item d-flex align-items-center gap-2 {{ app()->getLocale() == 'ar' ? 'fw-bold text-white active' : '' }}" href="{{ url('setlang/ar') }}">
                <span>🇩🇿</span> <span>العربية</span>
                @if(app()->getLocale() == 'ar') <i class="fa-solid fa-check ms-auto small text-success"></i> @endif
            </a>
            <a class="sub-item d-flex align-items-center gap-2 {{ app()->getLocale() == 'fr' ? 'fw-bold text-white active' : '' }}" href="{{ url('setlang/fr') }}">
                <span>🇫🇷</span> <span>Français</span>
                @if(app()->getLocale() == 'fr') <i class="fa-solid fa-check ms-auto small text-success"></i> @endif
            </a>
            <a class="sub-item d-flex align-items-center gap-2 {{ app()->getLocale() == 'en' ? 'fw-bold text-white active' : '' }}" href="{{ url('setlang/en') }}">
                <span>🇬🇧</span> <span>English</span>
                @if(app()->getLocale() == 'en') <i class="fa-solid fa-check ms-auto small text-success"></i> @endif
            </a>
        </div>
    </div>

    <div class="item {{ request()->routeIs('supplier.settings') ? 'active' : '' }}">
        <a href="{{route('supplier.settings')}}"><i class="fa-solid fa-gear"></i> <span>{{ __("dashboard.settings") }}</span></a>
    </div>
</div>
