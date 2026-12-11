<div class="container-fluid py-3 px-3 px-md-4">
    <!-- Hero Welcome Banner (Hidden when printing) -->
    <div class="billing-show-hero-banner d-print-none">
        <div class="row align-items-center position-relative" style="z-index: 2;">
            <div class="col-lg-7 mb-3 mb-lg-0">
                <div class="d-inline-flex flex-wrap align-items-center gap-2 px-3 py-1 rounded-pill bg-white text-dark small fw-semibold mb-3 shadow-sm">
                    <i class="fa-solid fa-file-invoice-dollar text-navy"></i>
                    <span>{{ __('dashboard.invoice_document_details_wholesale') }}</span>
                    <span class="opacity-50">|</span>
                    <span class="text-muted fw-normal font-monospace">#{{ $invoice->invoice_number }}</span>
                </div>
                <h1 class="fw-bold mb-2 text-white text-start fs-3 fs-md-2">
                    {{ __('dashboard.invoice_show_title_wholesale') }}
                </h1>
                <p class="text-white-50 mb-0 fs-6" style="max-width: 580px; line-height: 1.6;">
                    {{ __('dashboard.invoice_show_desc_wholesale') }}
                </p>
            </div>
            <div class="col-lg-5 text-lg-end">
                <div class="d-flex flex-wrap gap-2 justify-content-lg-end">
                    <button onclick="window.print()"
                        class="btn btn-warning text-dark fw-bold px-4 py-2 rounded-pill border-0 shadow-sm d-inline-flex align-items-center justify-content-center gap-2 flex-fill flex-lg-grow-0">
                        <i class="fa-solid fa-print"></i>
                        <span>{{ __('dashboard.print_invoice') }}</span>
                    </button>
                    <a href="javascript:history.back()"
                        class="btn btn-light text-dark fw-bold px-4 py-2 rounded-pill border-0 shadow-sm d-inline-flex align-items-center justify-content-center gap-2 flex-fill flex-lg-grow-0">
                        <i class="fas fa-arrow-right text-navy"></i>
                        <span>{{ __('dashboard.back') }}</span>
                    </a>
                </div>
            </div>
        </div>
    </div>

    <!-- Printable Invoice Card Container -->
    <div class="row justify-content-center">
        <div class="col-12 col-lg-10 col-xl-9">
            <div class="card border-0 shadow-sm rounded-4 overflow-hidden bg-white p-4 p-md-5 mb-4 invoice-card-print">
                <!-- Header Info Section -->
                <div class="d-flex flex-wrap justify-content-between align-items-start gap-3 border-bottom pb-4 mb-4">
                    <div>
                        <div class="d-flex align-items-center gap-2 mb-2">
                            <span class="avatar avatar-md rounded-3 bg-navy-subtle text-navy fw-bold me-1"
                                style="width: 40px; height: 40px; display: inline-flex; align-items: center; justify-content: center;">
                                <i class="fa-solid fa-receipt fs-5"></i>
                            </span>
                            <h3 class="fw-bold mb-0 text-dark">{{ __('dashboard.official_invoice_wholesale') }}</h3>
                        </div>
                        <div class="text-secondary small mb-1">
                            <span class="fw-semibold">{{ __('dashboard.invoice_number_colon') }}</span>
                            <span class="fw-bold text-dark font-monospace">#{{ $invoice->invoice_number }}</span>
                        </div>
                        <div class="text-secondary small">
                            <span class="fw-semibold">{{ __('dashboard.issue_date_colon') }}</span>
                            <span class="fw-bold text-dark">{{ $invoice->invoice_date }}</span>
                        </div>
                    </div>

                    <div class="text-lg-end bg-light-subtle rounded-3 p-3 border">
                        <div class="mb-2">
                            <span class="text-muted small me-2">{{ __('dashboard.invoice_status_colon') }}</span>
                            @if($invoice->status == 'paid')
                                <span class="badge bg-success-subtle text-success border border-success rounded-pill px-3 py-1.5 fw-bold">
                                    <i class="fa-solid fa-circle-check me-1"></i> {{ __('dashboard.paid') }}
                                </span>
                            @else
                                <span class="badge bg-warning-subtle text-warning-emphasis border border-warning rounded-pill px-3 py-1.5 fw-bold">
                                    <i class="fa-solid fa-clock me-1"></i> {{ __('dashboard.pending') }}
                                </span>
                            @endif
                        </div>
                        <div class="text-secondary small">
                            <span class="fw-semibold">{{ __('dashboard.payment_method_colon') }}</span>
                            <span class="fw-bold text-navy">{{ $invoice->payment_method }}</span>
                        </div>
                    </div>
                </div>

                <!-- Table Breakdown Section -->
                <div class="table-responsive mb-4">
                    <table class="table table-hover align-middle mb-0 text-center border">
                        <thead class="bg-light text-dark fw-bold border-bottom">
                            <tr>
                                <th class="text-start ps-4 py-3">{{ __('dashboard.description') }}</th>
                                <th width="100" class="py-3">{{ __('dashboard.quantity') }}</th>
                                <th width="140" class="py-3">{{ __('dashboard.unit_price') }}</th>
                                <th width="150" class="pe-4 py-3">{{ __('dashboard.total') }}</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($invoice->details as $item)
                                <tr>
                                    <td data-label="{{ __('dashboard.description') }}" class="text-start ps-4 fw-semibold text-dark">
                                        {{ $item['item_name'] }}
                                    </td>
                                    <td data-label="{{ __('dashboard.quantity') }}" class="fw-bold text-secondary">
                                        {{ $item['quantity'] }}
                                    </td>
                                    <td data-label="{{ __('dashboard.unit_price') }}" class="fw-semibold text-dark">
                                        {{ number_format($item['unit_price'], 2) }} {{ __('dashboard.currency_dzd') }}
                                    </td>
                                    <td data-label="{{ __('dashboard.total') }}" class="pe-4 fw-bold text-success">
                                        {{ number_format($item['quantity'] * $item['unit_price'], 2) }} {{ __('dashboard.currency_dzd') }}
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                <!-- Total Amount Summary Box -->
                <div class="row justify-content-end">
                    <div class="col-12 col-md-6 col-lg-5">
                        <div class="p-3.5 rounded-4 bg-navy-subtle border border-navy-subtle text-center">
                            <span class="text-muted d-block small mb-1 fw-bold">{{ __('dashboard.final_total_amount') }}</span>
                            <h3 class="fw-bold text-navy mb-0">
                                {{ number_format($invoice->amount, 2) }} <span class="fs-5">{{ __('dashboard.currency_dzd') }}</span>
                            </h3>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
    .billing-show-hero-banner {
        background: linear-gradient(135deg, #0f172a 0%, #1e293b 50%, #2563eb 100%);
        border-radius: 1.25rem;
        color: #ffffff;
        position: relative;
        overflow: hidden;
        box-shadow: 0 10px 30px rgba(15, 23, 42, 0.22);
        padding: 2.25rem 2rem;
        margin-bottom: 1.75rem;
    }

    .billing-show-hero-banner::before {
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

    .billing-show-hero-banner::after {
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
        .billing-show-hero-banner {
            padding: 1.75rem 1.5rem;
        }
    }

    @media (max-width: 767.98px) {
        .billing-show-hero-banner {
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

    .btn-supplier-primary {
        background: linear-gradient(135deg, #0f172a 0%, #1e293b 100%) !important;
        color: #ffffff !important;
        border: none !important;
    }

    .btn-supplier-primary:hover {
        background: linear-gradient(135deg, #1e293b 0%, #334155 100%) !important;
        color: #ffffff !important;
    }

    /* Print Styles Protocol */
    @media print {
        body {
            background: #ffffff !important;
        }

        .d-print-none {
            display: none !important;
        }

        .invoice-card-print {
            box-shadow: none !important;
            border: none !important;
            padding: 0 !important;
        }
    }
</style>