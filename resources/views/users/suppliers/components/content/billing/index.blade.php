<div class="container-fluid py-3 px-3 px-md-4">
    <!-- Hero Welcome Banner -->
    <div class="billing-hero-banner">
        <div class="row align-items-center position-relative" style="z-index: 2;">
            <div class="col-lg-8 mb-3 mb-lg-0">
                <div class="d-inline-flex flex-wrap align-items-center gap-2 px-3 py-1 rounded-pill bg-white text-dark small fw-semibold mb-3 shadow-sm">
                    <i class="fa-solid fa-file-invoice text-navy"></i>
                    <span>{{ __('dashboard.manage_invoices_wholesale') }}</span>
                    <span class="opacity-50">|</span>
                    <span class="text-muted fw-normal">{{ now()->locale(app()->getLocale())->translatedFormat('l, j F Y') }}</span>
                </div>
                <h1 class="fw-bold mb-2 text-white text-start fs-3 fs-md-2">
                    {{ __('dashboard.wholesale_invoices_header') }}
                </h1>
                <p class="text-white-50 mb-0 fs-6" style="max-width: 580px; line-height: 1.6;">
                    {{ __('dashboard.wholesale_invoices_desc') }}
                </p>
            </div>
            <div class="col-lg-4 text-lg-end">
                <div class="d-flex flex-wrap gap-2 justify-content-lg-end">
                    <a href="{{ route('supplier.billing.invoice.create') }}"
                        class="btn btn-warning text-dark fw-bold px-4 py-2 rounded-pill border-0 shadow-sm d-inline-flex align-items-center justify-content-center gap-2 w-100 w-lg-auto">
                        <i class="fa-solid fa-plus-circle"></i>
                        <span>{{ __('dashboard.create_new_invoice') }}</span>
                    </a>
                </div>
            </div>
        </div>
    </div>

    <!-- Statistical Indicator Cards Grid -->
    <div class="row g-3 mb-4">
        <!-- 1. Total Invoices Count -->
        <div class="col-12 col-md-4">
            <div class="card border-0 shadow-sm rounded-4 h-100 bg-white hover-lift transition-all">
                <div class="card-body p-4">
                    <div class="d-flex align-items-center justify-content-between mb-3">
                        <span class="avatar avatar-md rounded-3 bg-navy-subtle text-navy fw-bold">
                            <i class="fa-solid fa-receipt fs-5"></i>
                        </span>
                        <span class="badge bg-navy-subtle text-navy rounded-pill px-3 py-1 fw-bold">{{ __('dashboard.total_invoices') }}</span>
                    </div>
                    <h2 class="fw-bold mb-1 text-dark">{{ $invoices->count() }} <span class="fs-6 text-muted">{{ __('dashboard.invoice_unit') }}</span></h2>
                    <p class="text-muted small mb-0 fw-semibold">{{ __('dashboard.total_invoices_issued_wholesale') }}</p>
                </div>
            </div>
        </div>

        <!-- 2. Paid Invoices Count -->
        <div class="col-12 col-md-4">
            <div class="card border-0 shadow-sm rounded-4 h-100 bg-white hover-lift transition-all">
                <div class="card-body p-4">
                    <div class="d-flex align-items-center justify-content-between mb-3">
                        <span class="avatar avatar-md rounded-3 bg-success-subtle text-success fw-bold">
                            <i class="fa-solid fa-circle-check fs-5"></i>
                        </span>
                        <span class="badge bg-success-subtle text-success rounded-pill px-3 py-1 fw-bold">{{ __('dashboard.paid') }}</span>
                    </div>
                    <h2 class="fw-bold mb-1 text-dark">{{ $invoices->where('status', 'paid')->count() }} <span class="fs-6 text-muted">{{ __('dashboard.invoice_unit') }}</span></h2>
                    <p class="text-muted small mb-0 fw-semibold">{{ __('dashboard.invoices_paid_successfully') }}</p>
                </div>
            </div>
        </div>

        <!-- 3. Pending Invoices Count -->
        <div class="col-12 col-md-4">
            <div class="card border-0 shadow-sm rounded-4 h-100 bg-white hover-lift transition-all">
                <div class="card-body p-4">
                    <div class="d-flex align-items-center justify-content-between mb-3">
                        <span class="avatar avatar-md rounded-3 bg-warning-subtle text-warning-emphasis fw-bold">
                            <i class="fa-solid fa-clock fs-5"></i>
                        </span>
                        <span class="badge bg-warning-subtle text-warning-emphasis rounded-pill px-3 py-1 fw-bold">{{ __('dashboard.pending') }}</span>
                    </div>
                    <h2 class="fw-bold mb-1 text-dark">{{ $invoices->where('status', '!=', 'paid')->count() }} <span class="fs-6 text-muted">{{ __('dashboard.invoice_unit') }}</span></h2>
                    <p class="text-muted small mb-0 fw-semibold">{{ __('dashboard.invoices_awaiting_payment') }}</p>
                </div>
            </div>
        </div>
    </div>

    <!-- Invoices Table Card -->
    <div class="card border-0 shadow-sm rounded-4 overflow-hidden mb-4 bg-white">
        <div class="card-header bg-white border-0 py-3.5 px-3 px-md-4 d-flex flex-wrap align-items-center justify-content-between gap-2 border-bottom border-light">
            <div class="d-flex flex-wrap align-items-center gap-2">
                <span class="avatar avatar-md rounded-3 bg-navy-subtle text-navy fw-bold me-1"
                    style="width: 38px; height: 38px; display: inline-flex; align-items: center; justify-content: center;">
                    <i class="fa-solid fa-list-ul fs-6"></i>
                </span>
                <h5 class="fw-bold mb-0 text-dark fs-6">{{ __('dashboard.wholesale_issued_invoices_log') }}</h5>
            </div>
            <a href="{{ route('supplier.billing.invoice.create') }}"
                class="btn btn-supplier-primary rounded-3 px-3.5 py-2 fs-6 fw-bold shadow-sm d-inline-flex align-items-center gap-2">
                <i class="fa-solid fa-plus-circle"></i>
                <span>{{ __('dashboard.create_new_invoice') }}</span>
            </a>
        </div>
        <div class="card-body p-0 p-md-3">
            <div class="table-responsive invoice-table-responsive custom-table-scroll">
                <table class="table table-hover align-middle mb-0 invoice-table">
                    <thead class="bg-light-subtle text-secondary small text-uppercase fw-bold border-bottom">
                        <tr>
                            <th width="60" class="ps-4 text-nowrap">#</th>
                            <th class="text-nowrap">{{ __('dashboard.invoice_number') }}</th>
                            <th width="120" class="text-nowrap">{{ __('dashboard.date') }}</th>
                            <th class="text-nowrap">{{ __('dashboard.total_amount') }}</th>
                            <th class="text-nowrap">{{ __('dashboard.payment_method') }}</th>
                            <th width="120" class="text-center text-nowrap">{{ __('dashboard.status') }}</th>
                            <th width="200" class="text-center pe-4 text-nowrap">{{ __('dashboard.action') }}</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($invoices as $index => $invoice)
                            <tr>
                                <td scope="row" data-label="#" class="ps-md-4 fw-bold text-secondary">
                                    {{ $index + 1 }}
                                </td>
                                <td data-label="{{ __('dashboard.invoice_number') }}" class="text-nowrap">
                                    <span class="fw-bold text-dark font-monospace fs-6">{{ $invoice->invoice_number }}</span>
                                </td>
                                <td data-label="{{ __('dashboard.date') }}" class="text-nowrap">
                                    <span class="fw-semibold text-dark small">{{ $invoice->created_at->format('Y-m-d') }}</span>
                                </td>
                                <td data-label="{{ __('dashboard.total_amount') }}">
                                    <span class="fw-bold text-success fs-6">
                                        {{ number_format($invoice->amount, 2, ',', '.') }} {{ __('dashboard.currency_dzd') }}
                                    </span>
                                </td>
                                <td data-label="{{ __('dashboard.payment_method') }}">
                                    <span class="badge bg-light text-dark border px-2.5 py-1.5 fw-semibold">
                                        <i class="fa-solid fa-credit-card me-1 text-navy"></i> {{ $invoice->payment_method }}
                                    </span>
                                </td>
                                <td data-label="{{ __('dashboard.status') }}" class="text-center">
                                    @if($invoice->status == 'paid')
                                        <span class="badge bg-success-subtle text-success border border-success rounded-pill px-3 py-1.5 fw-semibold">
                                            <i class="fa-solid fa-circle-check me-1"></i> {{ __('dashboard.paid') }}
                                        </span>
                                    @else
                                        <span class="badge bg-warning-subtle text-warning-emphasis border border-warning rounded-pill px-3 py-1.5 fw-semibold">
                                            <i class="fa-solid fa-clock me-1"></i> {{ __('dashboard.unpaid') }}
                                        </span>
                                    @endif
                                </td>
                                <td data-label="{{ __('dashboard.action') }}" class="text-center pe-md-4">
                                    <div class="d-inline-flex flex-wrap align-items-center justify-content-center gap-1.5">
                                        <button class="btn btn-light btn-sm text-dark rounded-3 px-3 py-1.5 border d-inline-flex align-items-center gap-1"
                                            data-bs-toggle="modal"
                                            data-bs-target="#invoiceDetailsModal"
                                            onclick="loadInvoiceDetails({{ $invoice->id }})">
                                            <i class="fa-solid fa-eye text-navy"></i>
                                            <span>{{ __('dashboard.details') }}</span>
                                        </button>

                                        @if($invoice->payment_proof && $invoice->status != 'paid')
                                            <form action="{{ route('supplier.billing.invoice.deleteProof', $invoice->id) }}" method="POST"
                                                class="d-inline" onsubmit="return confirm('{{ __('dashboard.confirm_delete_payment_proof') }}');">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-outline-danger btn-sm rounded-3 px-2.5 py-1.5 d-inline-flex align-items-center gap-1">
                                                    <i class="fa-solid fa-trash-can"></i>
                                                    <span>{{ __('dashboard.delete_proof') }}</span>
                                                </button>
                                            </form>
                                        @endif
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<!-- مودال تفاصيل الفاتورة -->
<div class="modal fade" id="invoiceDetailsModal" tabindex="-1" aria-labelledby="invoiceDetailsModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content border-0 shadow-lg rounded-4 overflow-hidden">
            <div class="modal-header text-white py-3.5 px-4"
                style="background: linear-gradient(135deg, #0f172a 0%, #1e293b 100%);">
                <div class="d-flex align-items-center gap-2">
                    <span class="avatar avatar-sm rounded-3 bg-white bg-opacity-20 text-white"
                        style="width: 32px; height: 32px; display: inline-flex; align-items: center; justify-content: center;">
                        <i class="fa-solid fa-file-invoice"></i>
                    </span>
                    <h5 class="modal-title fw-bold mb-0 fs-6 text-white" id="invoiceDetailsModalLabel">{{ __('dashboard.invoice_details') }}</h5>
                </div>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="{{ __('dashboard.close') }}"></button>
            </div>
            <div class="modal-body p-4 bg-white">
                <div id="invoice-details-content">
                    <div class="text-center py-4 text-muted">
                        <div class="spinner-border spinner-border-sm text-navy me-2" role="status"></div>
                        <span>{{ __('dashboard.loading_invoice_details') }}</span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Modal: اختيار طريقة الدفع -->
<div class="modal fade" id="selectPaymentMethodModal" tabindex="-1" aria-labelledby="selectPaymentMethodModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow-lg rounded-4 overflow-hidden">
            <div class="modal-header text-white py-3.5 px-4"
                style="background: linear-gradient(135deg, #0f172a 0%, #1e293b 100%);">
                <div class="d-flex align-items-center gap-2">
                    <span class="avatar avatar-sm rounded-3 bg-white bg-opacity-20 text-white"
                        style="width: 32px; height: 32px; display: inline-flex; align-items: center; justify-content: center;">
                        <i class="fa-solid fa-wallet"></i>
                    </span>
                    <h5 class="modal-title fw-bold mb-0 fs-6 text-white" id="selectPaymentMethodModalLabel">{{ __('dashboard.select_recharge_method') }}</h5>
                </div>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="{{ __('dashboard.close') }}"></button>
            </div>
            <div class="modal-body p-4 bg-white text-center">
                <p class="mb-4 text-muted small">{{ __('dashboard.select_payment_method_desc') }}</p>

                <!-- طريقة 1: Chargily -->
                <button class="btn btn-outline-navy w-100 py-3 mb-3 rounded-3 fw-bold d-flex align-items-center justify-content-between px-3"
                    data-bs-dismiss="modal" data-bs-toggle="modal" data-bs-target="#chargeBalanceModal">
                    <div class="d-flex align-items-center gap-2">
                        <i class="fa-solid fa-mobile-screen-button fs-5 text-navy"></i>
                        <span>{{ __('dashboard.pay_via_chargily_app') }}</span>
                    </div>
                    <i class="fa-solid fa-chevron-left text-muted"></i>
                </button>

                <!-- طريقة 2: CIB -->
                <button class="btn btn-outline-secondary w-100 py-3 mb-3 rounded-3 fw-bold d-flex align-items-center justify-content-between px-3 opacity-50 cursor-not-allowed" disabled>
                    <div class="d-flex align-items-center gap-2">
                        <i class="fa-solid fa-credit-card fs-5"></i>
                        <span>{{ __('dashboard.pay_via_cib_soon') }}</span>
                    </div>
                    <span class="badge bg-secondary">{{ __('dashboard.soon') }}</span>
                </button>

                <!-- طريقة 3: CCP -->
                <button class="btn btn-outline-secondary w-100 py-3 mb-3 rounded-3 fw-bold d-flex align-items-center justify-content-between px-3 opacity-50 cursor-not-allowed" disabled>
                    <div class="d-flex align-items-center gap-2">
                        <i class="fa-solid fa-building-columns fs-5"></i>
                        <span>{{ __('dashboard.pay_via_ccp_soon') }}</span>
                    </div>
                    <span class="badge bg-secondary">{{ __('dashboard.soon') }}</span>
                </button>

                <!-- طريقة 4: PayPal -->
                <button class="btn btn-outline-secondary w-100 py-3 mb-0 rounded-3 fw-bold d-flex align-items-center justify-content-between px-3 opacity-50 cursor-not-allowed" disabled>
                    <div class="d-flex align-items-center gap-2">
                        <i class="fab fa-paypal fs-5"></i>
                        <span>{{ __('dashboard.pay_via_paypal_soon') }}</span>
                    </div>
                    <span class="badge bg-secondary">{{ __('dashboard.soon') }}</span>
                </button>
            </div>
        </div>
    </div>
</div>

<!-- Modal: شحن الرصيد عبر Chargily -->
<div class="modal fade" id="chargeBalanceModal" tabindex="-1" aria-labelledby="chargeBalanceModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow-lg rounded-4 overflow-hidden">
            <div class="modal-header text-white py-3.5 px-4"
                style="background: linear-gradient(135deg, #0f172a 0%, #1e293b 100%);">
                <div class="d-flex align-items-center gap-2">
                    <span class="avatar avatar-sm rounded-3 bg-white bg-opacity-20 text-white"
                        style="width: 32px; height: 32px; display: inline-flex; align-items: center; justify-content: center;">
                        <i class="fa-solid fa-credit-card"></i>
                    </span>
                    <h5 class="modal-title fw-bold mb-0 fs-6 text-white" id="chargeBalanceModalLabel">{{ __('dashboard.recharge_balance_chargily') }}</h5>
                </div>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="{{ __('dashboard.close') }}"></button>
            </div>
            <div class="modal-body p-4 bg-white">
                <form id="chargilyForm" method="POST" action="{{ route('supplier.chargilypay.redirect') }}">
                    @csrf
                    <input type="hidden" name="payment_type" value="wallet_topup">
                    <input type="hidden" name="reference_id" value="{{ auth()->user()->id }}">

                    <div class="mb-3.5 text-start">
                        <label for="amount" class="form-label fw-bold text-dark small">{{ __('dashboard.enter_amount_dzd') }} <span class="text-danger">*</span></label>
                        <div class="input-group">
                            <span class="input-group-text bg-light border-end-0 rounded-start-3 text-muted"><i class="fa-solid fa-coins"></i></span>
                            <input type="number" min="50" step="10" class="form-control rounded-end-3 shadow-none border-start-0 text-center fw-bold fs-5"
                                name="amount" id="amount" placeholder="{{ __('dashboard.amount_example_placeholder') }}" required>
                        </div>
                        <small class="text-muted d-block mt-2 fs-7"><i class="fa-solid fa-circle-info text-navy me-1"></i> {{ __('dashboard.min_recharge_hint') }}</small>
                    </div>

                    <button type="submit"
                        class="btn btn-supplier-primary w-100 rounded-3 py-2.5 fw-bold shadow-sm d-inline-flex align-items-center justify-content-center gap-2">
                        <i class="fa-solid fa-lock"></i>
                        <span>{{ __('dashboard.proceed_payment') }}</span>
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>

<!-- SweetAlert notifications -->
@if(session()->has('success'))
<script>
    Swal.fire({
        icon: 'success',
        title: '{{ __('dashboard.invoice_issued_successfully') }}',
        text: '{{ session('success') }}',
        confirmButtonText: '{{ __('dashboard.ok_btn') }}',
        timer: 3000
    });
</script>
@endif

@if(session()->has('error'))
<script>
    Swal.fire({
        icon: 'error',
        title: '{{ __('dashboard.error_exclamation') }}',
        text: '{{ session('error') }}',
        confirmButtonText: '{{ __('dashboard.ok_btn') }}',
        timer: 3000
    });
</script>
@endif

@if(session()->has('paid'))
<script>
    Swal.fire({
        icon: 'success',
        title: '{{ __('dashboard.payment_completed_successfully') }}',
        text: '{{ session('success') }}',
        confirmButtonText: '{{ __('dashboard.ok_btn') }}',
        timer: 3000
    });
</script>
@endif

<style>
    /* ================================
       PURE CSS RESPONSIVE TABLE PROTOCOL (SAFE-UI-STYLING SKILL)
       Targeting screens up to 1024.98px (Tablets / iPad / 1024px displays)
       ================================ */
    @media (max-width: 1024.98px) {

        .invoice-table-responsive table.invoice-table,
        .invoice-table-responsive table.invoice-table tbody,
        .invoice-table-responsive table.invoice-table tr,
        .invoice-table-responsive table.invoice-table td,
        .invoice-table-responsive table.invoice-table th {
            display: block !important;
            width: 100% !important;
            box-sizing: border-box !important;
        }

        .invoice-table-responsive table.invoice-table thead {
            display: none !important;
        }

        .invoice-table-responsive table.invoice-table tbody tr {
            background: #ffffff !important;
            border: 1px solid #e2e8f0 !important;
            border-radius: 16px !important;
            margin-bottom: 1.25rem !important;
            padding: 0.85rem 1.15rem !important;
            box-shadow: 0 4px 14px rgba(0, 0, 0, 0.04) !important;
            transition: transform 0.2s ease, box-shadow 0.2s ease;
        }

        .invoice-table-responsive table.invoice-table tbody tr:hover {
            box-shadow: 0 8px 20px rgba(0, 0, 0, 0.08) !important;
        }

        .invoice-table-responsive table.invoice-table tbody td,
        .invoice-table-responsive table.invoice-table tbody th {
            display: flex !important;
            justify-content: space-between !important;
            align-items: center !important;
            padding: 0.75rem 0.5rem !important;
            border: none !important;
            border-bottom: 1px dashed #e2e8f0 !important;
            white-space: normal !important;
            text-align: right !important;
            font-size: 0.9rem;
        }

        .invoice-table-responsive table.invoice-table tbody td:last-child {
            border-bottom: none !important;
        }

        .invoice-table-responsive table.invoice-table tbody td::before,
        .invoice-table-responsive table.invoice-table tbody th::before {
            content: attr(data-label);
            font-weight: 700;
            color: #64748b;
            font-size: 0.85rem;
            margin-left: 1rem;
            flex-shrink: 0;
        }
    }

    /* Responsive adjustments specifically for 768px - 1024px tablet landscape screens */
    @media (min-width: 768px) and (max-width: 1024.98px) {
        .invoice-table-responsive table.invoice-table tbody tr {
            display: grid !important;
            grid-template-columns: repeat(2, 1fr) !important;
            gap: 0.5rem 1.5rem !important;
            padding: 1.25rem !important;
        }

        .invoice-table-responsive table.invoice-table tbody td,
        .invoice-table-responsive table.invoice-table tbody th {
            border-bottom: 1px dashed #f1f5f9 !important;
        }

        .invoice-table-responsive table.invoice-table tbody th[data-label="#"] {
            grid-column: 1 / -1;
            border-bottom: 1px solid #e2e8f0 !important;
            padding-bottom: 0.5rem !important;
        }

        .invoice-table-responsive table.invoice-table tbody td[data-label="الإجراء"], .invoice-table-responsive table.invoice-table tbody td[data-label="{{ __('dashboard.action') }}"] {
            grid-column: 1 / -1;
            border-bottom: none !important;
            padding-top: 0.5rem !important;
        }
    }

    /* Optimization for Desktop Screens > 1024px */
    @media (min-width: 1025px) {
        .invoice-table th {
            font-size: 0.82rem;
            letter-spacing: 0.3px;
            padding: 0.9rem 0.75rem;
        }

        .invoice-table td,
        .invoice-table th {
            padding: 0.85rem 0.75rem;
            font-size: 0.875rem;
        }
    }

    .billing-hero-banner {
        background: linear-gradient(135deg, #0f172a 0%, #1e293b 50%, #2563eb 100%);
        border-radius: 1.25rem;
        color: #ffffff;
        position: relative;
        overflow: hidden;
        box-shadow: 0 10px 30px rgba(15, 23, 42, 0.22);
        padding: 2.25rem 2rem;
        margin-bottom: 1.75rem;
    }

    .billing-hero-banner::before {
        content: '';
        position: absolute;
        width: 380px;
        height: 380px;
        background: radial-gradient(circle, rgba(255, 255, 255, 0.12) 0%, rgba(255, 255, 255, 0) 70%);
        top: -120px;
        left: -80px;
        border-radius: 50%;
        pointer-events: none;
    }

    .billing-hero-banner::after {
        content: '';
        position: absolute;
        width: 280px;
        height: 280px;
        background: radial-gradient(circle, rgba(37, 99, 235, 0.22) 0%, rgba(255, 255, 255, 0) 70%);
        bottom: -90px;
        right: -60px;
        border-radius: 50%;
        pointer-events: none;
    }

    @media (max-width: 991.98px) {
        .billing-hero-banner {
            padding: 1.75rem 1.5rem;
        }
    }

    @media (max-width: 767.98px) {
        .billing-hero-banner {
            padding: 1.35rem 1.15rem;
            border-radius: 1rem;
            margin-bottom: 1.5rem;
        }
    }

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

    .btn-outline-navy {
        border-color: #0f172a !important;
        color: #0f172a !important;
    }

    .btn-outline-navy:hover {
        background-color: #0f172a !important;
        color: #ffffff !important;
    }

    .hover-lift {
        transition: transform 0.2s ease, box-shadow 0.2s ease;
    }

    .hover-lift:hover {
        transform: translateY(-4px);
        box-shadow: 0 10px 20px rgba(0, 0, 0, 0.08) !important;
    }

    .avatar-md {
        width: 48px;
        height: 48px;
        display: flex;
        align-items: center;
        justify-content: center;
    }

    .custom-table-scroll {
        -webkit-overflow-scrolling: touch;
        overflow-x: auto !important;
        scrollbar-width: thin;
        scrollbar-color: #cbd5e1 #f8fafc;
    }

    .custom-table-scroll::-webkit-scrollbar {
        height: 6px;
    }

    .custom-table-scroll::-webkit-scrollbar-track {
        background: #f8fafc;
        border-radius: 4px;
    }

    .custom-table-scroll::-webkit-scrollbar-thumb {
        background: #cbd5e1;
        border-radius: 4px;
    }

    .custom-table-scroll::-webkit-scrollbar-thumb:hover {
        background: #94a3b8;
    }
</style>
