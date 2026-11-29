<div class="container mt-4">
    <h2 class="text-center mb-4">{{ __('dashboard.payment_data_title') }}</h2>

    <div class="card mb-4 shadow-sm border-0">
        <div class="card-body">
            <h3 class="text-primary mb-4">
                <i class="bi bi-wallet2"></i> {{ __('dashboard.wallet_badge') }}
            </h3>
            <div class="row">
                <div class="col-md-6 mb-3">
                    <div class="wallet-box bg-light p-4 rounded text-center">
                        <h5 class="text-muted">{{ __('dashboard.wallet_amount_label') }}</h5>
                        <div class="amount text-success fw-bold display-6">
                            {{ number_format(auth()->user()->balance->balance, 2) }} <small class="fs-5">{{ __('dashboard.currency_dzd') }}</small>
                        </div>
                    </div>
                </div>
    
                <div class="col-md-6 mb-3">
                    <div class="wallet-box bg-light p-4 rounded text-center">
                        <h5 class="text-muted">{{ __('dashboard.outstanding_amount_label') }}</h5>
                        <div class="amount text-danger fw-bold display-6">
                            {{ number_format(auth()->user()->balance->outstanding_amount, 2) }} <small class="fs-5">{{ __('dashboard.currency_dzd') }}</small>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    

    <!-- {{ __('dashboard.invoice_info') }} -->
    <div class="card mb-4">
        <div class="card-header bg-light">
            <strong>{{ __('dashboard.invoice_info_badge') }}</strong>
        </div>
        <div class="card-body">
            <p><strong>{{ __('dashboard.invoice_number_colon') }}</strong> {{ $invoice->invoice_number ?? __('dashboard.not_available') }}</p>
            <p><strong>{{ __('dashboard.issue_date_colon') }}</strong> {{ $invoice->created_at }}</p>
            <p><strong>{{ __('dashboard.price_colon') }}</strong> {{ number_format($invoice->amount, 2) }} {{ __('dashboard.currency_dzd') }}</p>
            <p><strong>{{ __('dashboard.status') }}:</strong> 
                @if($invoice->status === 'paid')
                    <span class="badge bg-success">{{ __('dashboard.paid') }}</span>
                @else
                    <span class="badge bg-warning">{{ __('dashboard.unpaid') }}</span>
                @endif
            </p>
        </div>
    </div>

    <!-- {{ __('dashboard.payment_form_and_proof') }} -->
    <div class="card">
        <div class="card-body">
            <form action="{{ route('supplier.billing.invoice.pay') }}" method="POST">
                @csrf
                <input type="hidden" name="payment_method" value="wallet">
                <input type="hidden" name="invoice_id" value="{{ $invoice->id }}">
                <input type="hidden" name="amount" value="{{ $invoice->amount }}">
                <button type="submit" class="btn btn-primary w-100">{{ __('dashboard.pay_invoice_btn') }}</button>
            </form>
        </div>
    </div>
</div>


@if(session()->has('success'))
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