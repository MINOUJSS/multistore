<div class="container d-flex justify-content-center align-items-center">
    <div class="card mt-4 mb-4 col-md-6 thank-you-card">
        <div class="card-header">{{ __('store.payment_failed') }}</div>
        <div class="card-body">{{ __('store.please_try_again') }}</div>
        <a class="btn btn-primary m-5" href="{{ route('tenant.payments.show_chargily_pay', session()->get('order_id')) }}">
            {{ __('store.retry_payment') }}
        </a>
    </div>
</div>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
@if(session('payment_error'))
<script>
    Swal.fire({
        title: "{{ __('store.payment_failed') }}!",
        text: "{{ session('success') }}",
        icon: "error",
        confirmButtonText: "{{ __('store.ok') }}"
    });
</script>
@endif
