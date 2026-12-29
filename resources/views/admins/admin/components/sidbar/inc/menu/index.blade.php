    @php
        use App\Models\Dispute;
        use App\Models\ContactMessage;
        use App\Models\SupportTicket;
        $newPaymentProofDisputesCount = Dispute::where('status', 'open')->count();
        $unread_message_count=Contactmessage::where('is_read',0)->count();
        $openSupportTicketsCount = SupportTicket::where('status', 'open')->count();
        $activeBlockedCustomersCount = \App\Models\UserBlockedCustomers::where('status', 'active')->count();
        $DisputesCount = $newPaymentProofDisputesCount;
    @endphp
    <div class="menu">
        <div class="item"><a href="{{ route('admin.dashboard') }}"><i class="fa-solid fa-gauge"></i> الرئيسية</a></div>
        <div class="item">
            <a href="{{ route('admin.support_tickets.index') }}"><i class="fa-solid fa-headset"></i> تذاكر الدعم الفني
                @if ($openSupportTicketsCount > 0)
                    <span class="badge bg-primary ms-2">{{ $openSupportTicketsCount }}</span>
                @endif
            </a>
        </div>
        @if (auth()->guard('admin')->check() && auth()->guard('admin')->user()->type == 'admin')
        <div class="item"><a href="{{ route('admin.financial.dashboard') }}"><i class="fa-solid fa-money-bill"></i> المالية</a></div>
        <div class="item">
            <a class="sub-btn" href="#"><i class="fa-solid fa-users-gear"></i>إدارة الموظفين
                <i class="fa-solid fa-angle-left dropdown"></i>
            </a>
            <div class="sub-menu">
                <a class="sub-item d-flex" href="{{ route('admin.employees') }}"><i class="fa-solid fa-users"></i>
                    الموظفين
                </a>
                <a class="sub-item d-flex" href="{{ route('admin.employees.create') }}"><i class="fa-solid fa-user-plus"></i>
                    إضافة موظف
                </a>
            </div>
        </div>
        <div class="item"><a href="{{ route('admin.backup.index') }}"><i class="fa-solid fa-box-archive"></i> النسخ الإحتياطية</a></div>
        <div class="item"><a href="{{ route('admin.ai_marketing.index') }}"><i class="fa-solid fa-robot text-warning"></i> وكيل التسويق الذكي</a></div>
        @endif
        <!--start messages and chat-->
        <div class="item">
            <a class="sub-btn" href="#"><i class="fa-solid fa-envelope"></i>إدارة الرسائل 
                @if ($unread_message_count > 0)
                    <span class="badge bg-danger ms-2">{{ $unread_message_count }}</span>
                @endif
                <i class="fa-solid fa-angle-left dropdown"></i>
            </a>
            <div class="sub-menu">
                <a class="sub-item d-flex" href="{{ route('admin.contact.messages') }}"><i class="fa-solid fa-envelope"></i>
                    رسائل صفحة الهبوط
                </a>
                <a class="sub-item d-flex" href="{{ route('admin.email_campaigns.index') }}"><i class="fa-solid fa-paper-plane"></i>
                    حملات البريد الإلكتروني
                </a>
                {{-- <a class="sub-item d-flex" href="{{ route('admin.general.chat') }}"><i class="fa-solid fa-user-plus"></i>
                   غرفة الدردشة العامة
                </a> --}}
                 
            </div>
        </div>
        <!--end messages and chat-->
        <div class="item">
            <a class="sub-btn" href="#"><i class="fa-solid fa-scale-balanced"></i>الشكاوى والنزاعات
                @if ($DisputesCount > 0)
                    <span class="badge bg-danger ms-2">{{ $DisputesCount }}</span>
                @endif
                <i class="fa-solid fa-angle-left dropdown"></i>
            </a>
            <div class="sub-menu">
                <a class="sub-item d-flex" href="{{ route('admin.payment_proof.disputes.refused') }}"><i
                        class="fa-solid fa-file-invoice-dollar"></i>
                    إثباتات الدفع المرفوضة من طرف البائعين
                    @if ($newPaymentProofDisputesCount > 0)
                        <span class="badge bg-danger ms-2">{{ $newPaymentProofDisputesCount }}</span>
                    @endif
                </a>
                <a class="sub-item d-flex" href="{{ route('admin.payment_proof.disputes') }}"><i
                        class="fa-solid fa-file-invoice-dollar"></i>
                    شكاوي الزبائن البائعين
                    @if ($newPaymentProofDisputesCount > 0)
                        <span class="badge bg-danger ms-2">{{ $newPaymentProofDisputesCount }}</span>
                    @endif
                </a>

                <a class="sub-item d-flex" href="{{ route('admin.payment_proof.disputes.archives') }}"><i
                        class="fa-solid fa-file-invoice-dollar"></i>
                    أرشيف ملفات النزاعات
                </a>

            </div>
        </div>
        <div class="item {{ request()->routeIs('admin.bank_accounts.*') ? 'active' : '' }}">
            <a href="{{ route('admin.bank_accounts.index') }}">
                <i class="fa-solid fa-building-columns"></i> الحسابات البنكية
            </a>
        </div>
        <div class="item {{ request()->routeIs('admin.payments.*') || request()->routeIs('admin.bank_accounts.*') ? 'active' : '' }}">
            <a class="sub-btn {{ request()->routeIs('admin.payments.*') || request()->routeIs('admin.bank_accounts.*') ? 'active' : '' }}" href="#"><i class="fa-solid fa-money-bill-wave"></i> المدفوعات <i
                    class="fa-solid fa-angle-left dropdown {{ request()->routeIs('admin.bank_accounts.*') ? 'rotate' : '' }}"></i></a>
            <div class="sub-menu" style="{{ request()->routeIs('admin.bank_accounts.*') ? 'display: block;' : '' }}">
                <a class="sub-item" href="{{ route('admin.payments.recharge_requests') }}"><i
                        class="fa-solid fa-wallet"></i> طلبات شحن الرصيد</a>
                <a class="sub-item" href="{{ route('admin.payments.invoices_payments') }}"><i
                        class="fa-solid fa-file-invoice-dollar"></i>تسديد الفواتير</a>
                <a class="sub-item" href="{{ route('admin.payments.subscribes_payments') }}"><i
                        class="fa-solid fa-calendar-check"></i> تسديد الإشتراكات</a>
                <a class="sub-item {{ request()->routeIs('admin.bank_accounts.*') ? 'text-white fw-bold bg-white bg-opacity-25' : '' }}" href="{{ route('admin.bank_accounts.index') }}"><i
                        class="fa-solid fa-building-columns"></i> الحسابات البنكية للمنصة</a>
            </div>
        </div>
        <div class="item">
            <a class="sub-btn" href="#"><i class="fa-solid fa-users"></i> المشتركين <i
                    class="fa-solid fa-angle-left dropdown"></i></a>
            <div class="sub-menu">
                <a class="sub-item" href="{{ route('admin.suppliers') }}"><i class="fa-solid fa-user"></i> الموردين</a>
                <a class="sub-item" href="{{ route('admin.supplier_plans.index') }}"><i class="fa-solid fa-layer-group"></i> خطط الموردين</a>
                <a class="sub-item" href="{{ route('admin.sellers') }}"><i class="fa-solid fa-user"></i> تجار التجزئة</a>
                <a class="sub-item" href="{{ route('admin.seller_plans.index') }}"><i class="fa-solid fa-layer-group"></i> خطط تجار التجزئة</a>
                <a class="sub-item" href="#"><i class="fa-solid fa-user"></i> شركات التوصيل</a>
                <a class="sub-item" href="#"><i class="fa-solid fa-user"></i> المسوقين</a>
            </div>
        </div>
        <div class="item {{ request()->routeIs('admin.products.*') ? 'active' : '' }}"><a href="{{ route('admin.products.index') }}"><i class="fa-solid fa-box-open"></i> المنتجات</a></div>
        <div class="item {{ request()->routeIs('admin.apps.*') ? 'active' : '' }}"><a href="{{ route('admin.apps.index') }}"><i class="fa-solid fa-shapes"></i> التطبيقات</a></div>
        <div class="item {{ request()->routeIs('admin.blocked_customers.*') ? 'active' : '' }}"><a href="{{ route('admin.blocked_customers.index') }}"><i class="fa-solid fa-user-shield"></i> الزبائن المحظورين @if ($activeBlockedCustomersCount > 0)<span class="badge bg-danger ms-2">{{ $activeBlockedCustomersCount }}</span>@endif</a></div>
        <div class="item"><a href="{{ route('admin.settings') }}"><i class="fa-solid fa-gear"></i> الإعدادت</a></div>
    </div>
