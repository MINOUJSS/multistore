@php
    $isSupplierStore = ($storeType ?? 'seller') === 'supplier';
    $paymentType = $isSupplierStore ? 'supplier_order' : 'seller_order';
@endphp

<div class="container py-4">
    <div class="row justify-content-center">
        <div class="col-12 col-lg-8">
            <div class="card border-0 shadow-sm rounded-4 overflow-hidden bg-white">
                <div class="card-header bg-primary text-white py-3 px-4 d-flex align-items-center justify-content-between">
                    <div class="d-flex align-items-center gap-2">
                        <i class="fas fa-bolt fs-5"></i>
                        <h5 class="mb-0 fw-bold">{{ __('store.slick_pay') }}</h5>
                    </div>
                    <span class="badge bg-white text-primary fw-bold px-3 py-1 rounded-pill">
                        #{{ $order->order_number ?? $order->id }}
                    </span>
                </div>

                <div class="card-body p-4">
                    <h6 class="fw-bold text-dark mb-3 border-bottom pb-2">
                        <i class="fas fa-receipt me-1 text-primary"></i> {{ __('store.order_summary') }}
                    </h6>

                    <div class="mb-3">
                        @foreach ($order->items as $item)
                            <div class="d-flex align-items-center justify-content-between py-2 border-bottom">
                                <div>
                                    <span class="fw-semibold text-dark d-block">{{ $item->product->name ?? __('store.product') }}</span>
                                    <small class="text-muted">{{ __('store.quantity') }}: {{ $item->quantity }}</small>
                                </div>
                                <span class="fw-bold text-dark">
                                    {{ number_format((float) $item->total_price ?: ((float) $item->unit_price * $item->quantity), 2) }} {{ __('store.currency') }}
                                </span>
                            </div>
                        @endforeach
                    </div>

                    <div class="d-flex justify-content-between mb-2">
                        <span class="text-muted">{{ __('store.shipping_cost') }}</span>
                        <span class="fw-semibold">{{ number_format((float) $order->shipping_cost, 2) }} {{ __('store.currency') }}</span>
                    </div>

                    @if ((float) $order->discount > 0)
                        <div class="d-flex justify-content-between mb-2">
                            <span class="text-muted">{{ __('store.discount') }}</span>
                            <span class="text-danger fw-semibold">-{{ number_format((float) $order->discount, 2) }} {{ __('store.currency') }}</span>
                        </div>
                    @endif

                    <div class="d-flex justify-content-between align-items-center py-3 border-top border-bottom my-3">
                        <span class="fw-bold fs-5 text-dark">{{ __('store.total') }}</span>
                        <span class="fw-bold fs-4 text-primary">{{ number_format((float) $order->total_price, 2) }} {{ __('store.currency') }}</span>
                    </div>

                    @if ($order->payment_status === 'paid')
                        <div class="alert alert-success rounded-3 text-center mb-0">
                            <i class="fas fa-check-circle me-1"></i> {{ __('store.success') }}
                        </div>
                    @else
                        <form action="{{ route('tenant.slickpay.redirect') }}" method="POST">
                            @csrf
                            <input type="hidden" name="reference_id" value="{{ $order->id }}">
                            <input type="hidden" name="tenant_id" value="{{ tenant('id') }}">
                            <input type="hidden" name="payment_type" value="{{ $paymentType }}">

                            <div class="d-grid">
                                <button type="submit" class="btn btn-primary btn-lg rounded-3 fw-bold">
                                    <i class="fas fa-lock me-2"></i>{{ __('store.confirm_order') }}
                                </button>
                            </div>
                        </form>
                    @endif

                    <div class="text-center mt-3">
                        <small class="text-muted">
                            <i class="fas fa-lock me-1"></i>{{ __('store.encrypted_payment_info') }}
                        </small>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
