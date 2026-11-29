@foreach ($coupons as $coupon)
    <tr>
        <td>{{ $coupon->code }}</td>
        <td>{{ $coupon->description }}</td>
        <td>
            @if ($coupon->type == 'percent')
                <span class="badge bg-info">{{ __('dashboard.percentage') }}</span>
            @else
                <span class="badge bg-primary">{{ __('dashboard.fixed_amount') }}</span>
            @endif
        </td>
        <td>
            @if ($coupon->type == 'percent')
                {{ $coupon->value }}%
            @else
                {{ number_format($coupon->value, 2) }} {{ __('dashboard.dzd_currency') }}
            @endif
        </td>
        <td>{{ \Carbon\Carbon::parse($coupon->start_date)->format('Y-m-d') }}</td>
        <td>{{ \Carbon\Carbon::parse($coupon->end_date)->format('Y-m-d') }}</td>
        <td>{{ number_format($coupon->min_order_amount, 2) }} {{ __('dashboard.dzd_currency') }}</td>
        <td>{{ $coupon->usage_per_user }} / {{ $coupon->usage_limit ?? '∞' }}</td>
        <td>
            @if ($coupon->isExpired())
                <span class="badge bg-danger">{{ __('dashboard.expired') }}</span>
            @elseif($coupon->isScheduled())
                <span class="badge bg-warning text-dark">{{ __('dashboard.scheduled') }}</span>
            @else
                <span class="badge bg-success">{{ __('dashboard.active') }}</span>
            @endif
        </td>
        <td>
            @if ($coupon->isActive())
                <span class="badge bg-success">{{ __('dashboard.enabled') }}</span>
            @else
                <span class="badge bg-danger">{{ __('dashboard.inactive') }}</span>
            @endif
        </td>
        <td>
            <button value="{{ $coupon->id }}" class="btn btn-sm btn-info edit-coupon" data-bs-toggle="modal"
                data-bs-target="#editCouponModal">
                <i class="fas fa-edit"></i>
            </button>
            <button class="btn btn-sm btn-danger delete-coupon" value="{{ $coupon->id }}">
                <i class="fas fa-trash"></i>
            </button>
        </td>
    </tr>
@endforeach
