@forelse($orders as $order)
    <tr>
        <td data-label="{{ __('dashboard.order_number') }}">#{{ $order->order_number }}</td>
        <td data-label="{{ __('dashboard.customer') }}">{{ $order->customer_name }}</td>
        <td data-label="{{ __('dashboard.phone') }}">{!! supplier_order_abandoned_display_phone($order->id) !!}</td>
        <td data-label="{{ __('dashboard.products') }}">{{ __('dashboard.items_count', ['count' => $order->items_count]) }}</td>
        <td data-label="{{ __('dashboard.total') }}">{{ number_format($order->total_price, 2) }} {{ __('dashboard.currency') }}</td>
        <td data-label="{{ __('dashboard.order_date') }}">{{ $order->created_at->format('Y-m-d') }}</td>
        <td data-label="{{ __('dashboard.status') }}">
            <select class="form-select form-select-sm order-status" data-order-id="{{ $order->id }}">
                <option value="pending" {{ $order->status == 'pending' ? 'selected' : '' }}>{{ __('dashboard.status_pending') }}</option>
                <option value="processing" {{ $order->status == 'processing' ? 'selected' : '' }}>{{ __('dashboard.status_processing') }}</option>
                <option value="shipped" {{ $order->status == 'shipped' ? 'selected' : '' }}>{{ __('dashboard.status_shipped') }}</option>
                <option value="delivered" {{ $order->status == 'delivered' ? 'selected' : '' }}>{{ __('dashboard.status_delivered') }}</option>
                <option value="canceled" {{ $order->status == 'canceled' ? 'selected' : '' }}>{{ __('dashboard.status_cancelled') }}</option>
            </select>
        </td>
        <td data-label="{{ __('dashboard.actions') }}">
            <button class="btn btn-sm btn-info view-order" data-order-id="{{ $order->id }}">
                <i class="fas fa-eye"></i>
            </button>
            <button class="btn btn-sm btn-danger delete-order" data-order-id="{{ $order->id }}" onclick="delete_supplier_order({{ $order->id }});">
                <i class="fas fa-trash"></i>
            </button>
            <button class="btn btn-sm btn-success move_to_order" data-order-id="{{ $order->id }}">
                <i class="fa-solid fa-cart-arrow-down"></i>
            </button>
        </td>
    </tr>
@empty
    <tr>
        <td colspan="8" class="text-center">{{ __('dashboard.no_orders_available') }}</td>
    </tr>
@endforelse