<div class="container-fluid py-3 px-3 px-md-4">
    <!-- Hero Welcome Banner (Hidden when printing) -->
    <div class="orders-hero p-4 p-md-5 mb-4 shadow-sm text-white position-relative overflow-hidden d-print-none"
        style="background: linear-gradient(135deg, #0f172a 0%, #1e293b 50%, #2563eb 100%); border-radius: 1.25rem;">
        <div class="row align-items-center position-relative z-1">
            <div class="col-lg-7 mb-3 mb-lg-0">
                <div
                    class="d-inline-flex align-items-center gap-2 px-3 py-1 bg-white bg-opacity-10 rounded-pill text-white small mb-3 border border-white border-opacity-15 backdrop-blur">
                    <i class="fa-solid fa-file-invoice-dollar text-warning"></i>
                    <span class="fw-semibold">{{ __('dashboard.invoice_document_details_wholesale') }}</span>
                    <span class="opacity-50">|</span>
                    <span class="opacity-90 font-monospace">#{{ $invoice->invoice_number }}</span>
                </div>
                <h1 class="display-6 fw-bold mb-2 text-white text-start">
                    {{ __('dashboard.invoice_show_title_wholesale') }}
                </h1>
                <p class="text-white-50 mb-0 leading-relaxed fs-6">
                    {{ __('dashboard.invoice_show_desc_wholesale') }}
                </p>
            </div>
            <div class="col-lg-5 text-lg-end d-flex flex-wrap align-items-center justify-content-lg-end gap-2">
                <button onclick="window.print()"
                    class="btn btn-warning text-dark fw-bold px-3.5 py-2.5 rounded-3 border-0 shadow-sm d-inline-flex align-items-center gap-2">
                    <i class="fa-solid fa-print"></i>
                    <span>{{ __('dashboard.print_invoice') }}</span>
                </button>
                <a href="javascript:history.back()"
                    class="btn btn-light text-dark fw-bold px-3.5 py-2.5 rounded-3 border-0 shadow-sm d-inline-flex align-items-center gap-2">
                    <i class="fas fa-arrow-right"></i>
                    <span>{{ __('dashboard.back') }}</span>
                </a>
            </div>
        </div>
        <!-- Decorative Glow Background Effects -->
        <div class="position-absolute rounded-circle bg-white opacity-10"
            style="width: 250px; height: 250px; top: -60px; left: -60px; pointer-events: none; filter: blur(40px);">
        </div>
        <div class="position-absolute rounded-circle bg-primary opacity-10"
            style="width: 180px; height: 180px; bottom: -40px; right: 10%; pointer-events: none; filter: blur(30px);">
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