<div class="container-fluid py-3 px-3 px-md-4 edit-order-container">
    <!-- Hero Welcome Banner -->
    <div class="edit-order-hero-banner">
        <div class="row align-items-center position-relative" style="z-index: 2;">
            <div class="col-lg-7 mb-3 mb-lg-0">
                <div class="d-inline-flex flex-wrap align-items-center gap-2 px-3 py-1 rounded-pill bg-white text-dark small fw-semibold mb-3 shadow-sm">
                    <i class="fa-solid fa-pen-to-square text-navy"></i>
                    <span>{{ __('dashboard.badge_supplier_orders_management') }}</span>
                    <span class="opacity-50">|</span>
                    <span class="text-muted fw-normal">{{ ($order->created_at ?? now())->locale(app()->getLocale())->translatedFormat('l, j F Y') }}</span>
                </div>
                <h1 class="fw-bold mb-2 text-white text-start fs-3 fs-md-2 d-flex flex-wrap align-items-center gap-2">
                    <span>{{ __('dashboard.edit_order') }}</span>
                    <span class="text-warning dir-ltr font-monospace">#{{ $order->order_number }}</span>
                </h1>
                <p class="text-white-50 mb-0 fs-6" style="max-width: 580px; line-height: 1.6;">
                    {{ __('dashboard.edit_order_data') }}@if(!empty($order->customer_name)) — <strong class="text-white">{{ $order->customer_name }}</strong>@endif
                </p>
            </div>
            <div class="col-lg-5 text-lg-end">
                <div class="d-flex flex-wrap gap-2 justify-content-lg-end">
                    <a href="{{ route('supplier.order', $order->id) }}"
                        class="btn btn-outline-light text-white fw-bold px-3.5 py-2 rounded-pill border-2 shadow-sm d-inline-flex align-items-center justify-content-center gap-2 w-100 w-sm-auto">
                        <i class="fa-solid fa-eye"></i>
                        <span>{{ __('dashboard.order_details') }}</span>
                    </a>
                    <a href="{{ route('supplier.orders') }}"
                        class="btn btn-light text-dark fw-bold px-4 py-2 rounded-pill border-0 shadow-sm d-inline-flex align-items-center justify-content-center gap-2 w-100 w-sm-auto">
                        <i class="fas fa-arrow-right text-navy"></i>
                        <span>{{ __('dashboard.orders_list') }}</span>
                    </a>
                </div>
            </div>
        </div>
    </div>

    <div class="row g-4 align-items-start">
        {{-- العمود الأيمن: فورم التعديل --}}
        <div class="col-12 col-xl-7">
            <div class="card border-0 shadow-sm rounded-4 bg-white overflow-hidden">
                <div class="card-header bg-white py-3 px-3 px-md-4 border-bottom d-flex flex-wrap justify-content-between align-items-center gap-2">
                    <h5 class="fw-bold mb-0 text-dark d-flex align-items-center gap-2">
                        <span class="edit-icon-badge bg-navy-subtle text-navy">
                            <i class="fas fa-edit"></i>
                        </span>
                        <span>{{ __('dashboard.edit_order') }} <span class="text-navy dir-ltr font-monospace">#{{ $order->order_number }}</span></span>
                    </h5>
                    <button type="button" class="btn btn-supplier-primary btn-sm rounded-pill px-3 py-1.5 fw-semibold d-inline-flex align-items-center gap-1.5 w-100 w-sm-auto justify-content-center" data-bs-toggle="modal"
                        data-bs-target="#addItemModal">
                        <i class="fas fa-plus"></i> {{ __('dashboard.add_item') }}
                    </button>
                </div>
                <div class="card-body p-3 p-md-4">
                    <form id="editOrderForm" action="{{ route('supplier.order.update', $order->id) }}" method="POST"
                        enctype="multipart/form-data">
                        @csrf
                        @method('PUT')

                        {{-- بيانات العميل والحالة --}}
                        <div class="row g-3 mb-4">
                            <div class="col-12 col-md-6">
                                <label class="form-label fw-bold text-dark small">{{ __('dashboard.customer_name') }}</label>
                                <input type="text" name="customer_name" class="form-control rounded-3"
                                    value="{{ old('customer_name', $order->customer_name) }}">
                            </div>

                            <div class="col-12 col-md-6">
                                <label class="form-label fw-bold text-dark small">{{ __('dashboard.phone') }}</label>
                                @if($order->phone_visiblity)
                                    <input type="text" name="phone" class="form-control rounded-3 font-monospace"
                                        value="{{ old('phone', $order->phone) }}" required disabled>
                                @else
                                    <div class="p-2 border rounded-3 bg-light">
                                        {!! supplier_order_display_phone($order->id) !!}
                                    </div>
                                @endif
                            </div>

                            <div class="col-12">
                                <label class="form-label fw-bold text-dark small">{{ __('dashboard.address') }}</label>
                                <input type="text" name="address" class="form-control rounded-3"
                                    value="{{ old('address', $order->shipping_address) }}">
                            </div>

                            {{-- تأكيد الطلب --}}
                            <div class="col-12 col-md-6">
                                <label class="form-label fw-bold text-dark small">{{ __('dashboard.order_confirmation') }}</label>
                                <select name="confirmation_status" class="form-select rounded-3">
                                    @php
                                        $confirmation_status = [
                                            'pending' => __('dashboard.call_status_pending'),
                                            'call1' => __('dashboard.call_status_call1'),
                                            'call2' => __('dashboard.call_status_call2'),
                                            'call3' => __('dashboard.call_status_call3'),
                                            'error_phone' => __('dashboard.call_status_error_phone'),
                                            'no_answer' => __('dashboard.call_status_no_answer'),
                                            'confirmed' => __('dashboard.call_status_confirmed'),
                                        ];
                                    @endphp
                                    @foreach ($confirmation_status as $value => $label)
                                        <option value="{{ $value }}"
                                            {{ $order->confirmation == $value ? 'selected' : '' }}
                                            @if ($order->confirmation_status == $value) selected @endif>{{ $label }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>

                            {{-- حالة الطلب --}}
                            <div class="col-12 col-md-6">
                                <label class="form-label fw-bold text-dark small">{{ __('dashboard.shipping_status') }}</label>
                                <select name="status" class="form-select rounded-3">
                                    @foreach (['pending' => __('dashboard.call_status_pending'), 'processing' => __('dashboard.status_processing'), 'shipped' => __('dashboard.status_shipped'), 'delivered' => __('dashboard.status_delivered'), 'canceled' => __('dashboard.status_cancelled')] as $value => $label)
                                        <option value="{{ $value }}"
                                            {{ $order->status == $value ? 'selected' : '' }}>{{ $label }}</option>
                                    @endforeach
                                </select>
                            </div>
                        </div>

                        {{-- المنتجات داخل الطلب --}}
                        <div class="d-flex align-items-center justify-content-between mb-3 pt-2 border-top">
                            <h6 class="fw-bold text-dark mb-0 d-flex align-items-center gap-2">
                                <i class="fas fa-box text-navy"></i>
                                <span>{{ __('dashboard.order_items') }}</span>
                            </h6>
                        </div>
                        <div class="table-responsive mb-4">
                            <table class="table table-hover table-bordered align-middle mb-0 edit-order-items-table">
                                <thead class="bg-light text-muted small">
                                    <tr>
                                        <th>{{ __('dashboard.product') }}</th>
                                        <th>{{ __('dashboard.option') }}</th>
                                        <th>{{ __('dashboard.attribute') }}</th>
                                        <th>{{ __('dashboard.quantity') }}</th>
                                        <th>{{ __('dashboard.unit_price') }}</th>
                                        <th>{{ __('dashboard.total') }}</th>
                                        <th class="text-center">{{ __('dashboard.delete') }}</th>
                                    </tr>
                                </thead>
                                <tbody id="orderItemsTable">
                                    @foreach ($order->items as $item)
                                        <tr>
                                            <td class="item-name fw-semibold text-dark" data-label="{{ __('dashboard.product') }}">{{ $item->product->name ?? '---' }}</td>

                                            {{-- variation_id --}}
                                            <td data-label="{{ __('dashboard.option') }}">
                                                <select name="items[{{ $item->id }}][variation_id]"
                                                    class="form-select form-select-sm rounded-3">
                                                    <option value="">{{ __('dashboard.none') }}</option>
                                                    @foreach ($item->product->variations ?? [] as $variation)
                                                        <option value="{{ $variation->id }}"
                                                            {{ $item->variation_id == $variation->id ? 'selected' : '' }}>
                                                            {{ $variation->sku }}
                                                        </option>
                                                    @endforeach
                                                </select>
                                            </td>

                                            {{-- attribute_id --}}
                                            <td data-label="{{ __('dashboard.attribute') }}">
                                                <select name="items[{{ $item->id }}][attribute_id]"
                                                    class="form-select form-select-sm rounded-3">
                                                    <option value="">{{ __('dashboard.none') }}</option>
                                                    @foreach ($item->product->attributes ?? [] as $attribute)
                                                        <option value="{{ $attribute->id }}"
                                                            data-additional_price="{{ $attribute->additional_price }}"
                                                            {{ $item->attribute_id == $attribute->id ? 'selected' : '' }}>
                                                            {{ $attribute->value }}
                                                        </option>
                                                    @endforeach
                                                </select>
                                            </td>

                                            <td data-label="{{ __('dashboard.quantity') }}">
                                                <input type="number" min="1"
                                                    name="items[{{ $item->id }}][quantity]"
                                                    value="{{ $item->quantity }}" class="form-control form-control-sm rounded-3 item-qty">
                                            </td>

                                            <td data-label="{{ __('dashboard.unit_price') }}">
                                                <input type="number" step="0.01"
                                                    name="items[{{ $item->id }}][unit_price]"
                                                    value="{{ $item->unit_price }}" class="form-control form-control-sm rounded-3 item-price">
                                            </td>

                                            <td class="item-total fw-bold text-dark font-monospace" data-label="{{ __('dashboard.total') }}">
                                                {{ number_format($item->unit_price * $item->quantity, 2) }}</td>

                                            <td class="text-center" data-label="{{ __('dashboard.delete') }}">
                                                <button type="button" class="btn btn-outline-danger btn-sm rounded-3 delete-item-btn"
                                                    data-item-id="{{ $item->id ?? '' }}">
                                                    <i class="fas fa-trash-alt"></i>
                                                </button>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>

                        {{-- الأسعار الإجمالية --}}
                        <input type="hidden" step="0.01" name="total_price" id="total_price"
                            class="form-control" value="{{ old('total_price', $order->total_price) }}">

                        @if ($order->free_shipping === 'no')
                            <div class="p-3 p-md-4 border rounded-4 bg-light-subtle mb-4">
                                <h6 class="fw-bold text-dark mb-3 d-flex align-items-center gap-2">
                                    <i class="fa-solid fa-truck-fast text-navy"></i>
                                    <span>{{ __('dashboard.calculate_shipping_cost') }}</span>
                                </h6>
                                <div class="row g-3 align-items-end">
                                    <div class="col-12 col-md-4">
                                        <label for="wilaya" class="form-label fw-bold text-dark small">{{ __('dashboard.state') }}</label>
                                        <select name="wilaya" id="wilaya" class="form-select rounded-3">
                                            <option value="0" selected>{{ __('dashboard.select_state') }}</option>
                                            @foreach ($wilayas as $wilaya)
                                                <option value="{{ $wilaya->id }}"
                                                    {{ $order->wilaya_id == $wilaya->id ? 'selected' : '' }}>
                                                    {{ get_wilaya_data($wilaya->id)->ar_name }}
                                                </option>
                                            @endforeach
                                        </select>
                                    </div>
                                    <div class="col-12 col-md-4">
                                        <label for="dayra" class="form-label fw-bold text-dark small">{{ __('dashboard.dayra') }}</label>
                                        <select name="dayra" id="dayra" class="form-select rounded-3">
                                            <option value="0" selected>{{ __('dashboard.select_dayra') }}</option>
                                            @if (get_dayras_of_wilaya($order->wilaya_id) != null)
                                                @foreach (get_dayras_of_wilaya($order->wilaya_id) as $dayra)
                                                    <option value="{{ $dayra->id }}"
                                                        {{ $order->dayra_id == $dayra->id ? 'selected' : '' }}>
                                                        {{ get_dayra_data($dayra->id)->ar_name }}
                                                    </option>
                                                @endforeach
                                            @endif
                                        </select>
                                    </div>
                                    <div class="col-12 col-md-4">
                                        <label for="baladia" class="form-label fw-bold text-dark small">{{ __('dashboard.baladia') }}</label>
                                        <select name="baladia" id="baladia" class="form-select rounded-3">
                                            <option value="0" selected>{{ __('dashboard.select_baladia') }}</option>
                                            @if (get_baladias_of_dayra($order->dayra_id) != null)
                                                @foreach (get_baladias_of_dayra($order->dayra_id) as $baladia)
                                                    <option value="{{ $baladia->id }}"
                                                        {{ $order->baladia_id == $baladia->id ? 'selected' : '' }}>
                                                        {{ get_baladia_data($baladia->id)->ar_name }}
                                                    </option>
                                                @endforeach
                                            @endif
                                        </select>
                                    </div>
                                    <div class="col-12 col-sm-6 col-md-4">
                                        <div class="form-check p-2.5 border rounded-3 bg-white">
                                            <input type="radio" name="shipping_type"
                                                @if ($order->shipping_type == 'to_home') checked @endif value="to_home"
                                                id="to_home" class="form-check-input ms-0 me-2">
                                            <label for="to_home" class="form-check-label fw-semibold small cursor-pointer">{{ __('dashboard.home_delivery') }}</label>
                                        </div>
                                    </div>
                                    <div class="col-12 col-sm-6 col-md-4">
                                        <div class="form-check p-2.5 border rounded-3 bg-white">
                                            <input type="radio" name="shipping_type"
                                                @if ($order->shipping_type == 'to_descktop') checked @endif value="to_descktop"
                                                id="to_descktop" class="form-check-input ms-0 me-2">
                                            <label for="to_descktop" class="form-check-label fw-semibold small cursor-pointer">{{ __('dashboard.desk_delivery') }}</label>
                                        </div>
                                    </div>
                                    <div class="col-12 col-md-4">
                                        <input class="btn btn-outline-primary fw-bold w-100 py-2 rounded-3" type="button" value="{{ __('dashboard.calculate_shipping_cost') }}"
                                            onclick="calculateShipping()">
                                    </div>
                                </div>
                            </div>
                        @endif

                        <div class="row g-3 mb-3">
                            <div class="col-12 col-md-6">
                                <label class="form-label fw-bold text-dark small">{{ __('dashboard.discount') }}</label>
                                <input type="number" step="0.01" name="discount" id="discount" class="form-control rounded-3"
                                    value="{{ old('discount', $order->discount) }}">
                            </div>

                            <div class="col-12 col-md-6">
                                <label class="form-label fw-bold text-dark small">{{ __('dashboard.shipping_cost') }}</label>
                                <input type="number" step="0.01" name="shipping_cost" id="shipping_cost"
                                    class="form-control rounded-3" value="{{ old('shipping_cost', $order->shipping_cost) }}">
                            </div>
                        </div>

                        {{-- ملاحظات --}}
                        <div class="mb-4">
                            <label class="form-label fw-bold text-dark small">{{ __('dashboard.notes') }}</label>
                            <textarea name="note" class="form-control rounded-3" rows="3">{{ old('note', $order->note) }}</textarea>
                        </div>

                        {{-- زر الحفظ --}}
                        <div class="d-grid">
                            <button type="button" id="saveOrderBtn" class="btn btn-supplier-primary py-2.5 rounded-3 fw-bold shadow-sm">
                                <i class="fa-solid fa-floppy-disk me-1"></i> {{ __('dashboard.save_changes') }}
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        {{-- العمود الأيسر: ملخص الطلب --}}
        <div class="col-12 col-xl-5">
            <div class="sticky-top edit-order-sticky" style="top: 20px; z-index: 1;">
                <div class="card border-0 shadow-sm rounded-4 bg-white overflow-hidden">
                    <div class="card-header bg-white py-3 px-3 px-md-4 border-bottom">
                        <h5 class="fw-bold mb-0 text-dark d-flex align-items-center gap-2">
                            <span class="edit-icon-badge bg-navy-subtle text-navy">
                                <i class="fas fa-receipt"></i>
                            </span>
                            <span>{{ __('dashboard.order_summary') }}</span>
                        </h5>
                    </div>
                    <div class="card-body p-3 p-md-4">
                        <div class="order-summary p-3 border rounded-4 bg-light-subtle">
                            <div id="summaryItems" class="d-flex flex-column gap-2">
                                @php
                                    $subtotal = 0;
                                @endphp
                                @foreach ($order->items as $item)
                                    @php
                                        $subtotal += $item->unit_price * $item->quantity;
                                    @endphp
                                    <div class="d-flex justify-content-between align-items-center gap-2 small">
                                        <span class="text-dark fw-semibold">{{ $item->product->name ?? '---' }} × {{ $item->quantity }}</span>
                                        <span class="font-monospace text-dark text-nowrap">{{ number_format($item->product->price ?? $item->unit_price, 2) }} {{ __('dashboard.currency') }}</span>
                                    </div>
                                @endforeach
                            </div>

                            <hr class="my-3">

                            <div class="d-flex justify-content-between mb-2 small">
                                <span class="text-muted fw-semibold">{{ __('dashboard.subtotal') }}</span>
                                <span id="summary_sub_total" class="fw-bold text-dark font-monospace">{{ number_format($subtotal, 2) }} {{ __('dashboard.currency') }}</span>
                            </div>

                            <div class="d-flex justify-content-between mb-2 small">
                                <span class="text-muted fw-semibold">{{ __('dashboard.shipping') }}</span>
                                <span id="summary_shipping" class="fw-bold text-dark font-monospace">{{ number_format($order->shipping_cost, 2) }} {{ __('dashboard.currency') }}</span>
                            </div>

                            <div class="d-flex justify-content-between mb-3 small">
                                <span class="text-muted fw-semibold">{{ __('dashboard.discount') }}</span>
                                <span id="summary_discount" class="fw-bold text-danger font-monospace">{{ number_format($order->discount, 2) }} {{ __('dashboard.currency') }}</span>
                            </div>

                            <div class="d-flex justify-content-between align-items-center total-price py-2.5 px-3 rounded-3 bg-white border">
                                <span class="fw-bold text-dark">{{ __('dashboard.total_amount') }}</span>
                                <span id="summary_total" class="fs-5 fw-bolder text-navy font-monospace">{{ number_format($order->total_price, 2) }} {{ __('dashboard.currency') }}</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Modal add item -->
<div class="modal fade" id="addItemModal" tabindex="-1" aria-labelledby="addItemModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-dialog-scrollable modal-lg">
        <div class="modal-content border-0 shadow-lg rounded-4 overflow-hidden">
            <div class="modal-header text-white border-0 py-3" style="background: linear-gradient(135deg, #0f172a 0%, #1e293b 50%, #2563eb 100%);">
                <h5 class="modal-title fw-bold mb-0 text-white fs-6" id="addItemModalLabel">
                    <i class="fas fa-plus-circle me-2"></i>{{ __('dashboard.add_new_item') }}
                </h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body p-3 p-md-4">

                {{-- اختيار المنتج --}}
                <div class="mb-3">
                    <label class="form-label fw-bold text-dark small">{{ __('dashboard.product') }}</label>
                    <select id="new_product" class="form-select rounded-3">
                        <option value="null">{{ __('dashboard.select_product') }}</option>
                        @foreach ($products as $product)
                            <option value="{{ $product->id }}" data-variations='@json($product->variations)'
                                data-attributes='@json($product->attributes)'>
                                {{ $product->name }}
                            </option>
                        @endforeach
                    </select>
                </div>

                {{-- اختيار الخيار (variation) --}}
                <div class="mb-3">
                    <label class="form-label fw-bold text-dark small">{{ __('dashboard.option') }}</label>
                    <select id="new_variation" class="form-select rounded-3">
                        <option value="">{{ __('dashboard.none') }}</option>
                    </select>
                </div>

                {{-- اختيار الصفة (attribute) --}}
                <div class="mb-3">
                    <label class="form-label fw-bold text-dark small">{{ __('dashboard.attribute') }}</label>
                    <select id="new_attribute" class="form-select rounded-3">
                        <option value="">{{ __('dashboard.none') }}</option>
                    </select>
                </div>

                <div class="row g-3">
                    {{-- الكمية --}}
                    <div class="col-12 col-sm-6">
                        <label class="form-label fw-bold text-dark small">{{ __('dashboard.quantity') }}</label>
                        <input type="number" id="new_quantity" class="form-control rounded-3" value="1" min="1">
                    </div>

                    {{-- سعر الوحدة --}}
                    <div class="col-12 col-sm-6">
                        <label class="form-label fw-bold text-dark small">{{ __('dashboard.unit_price') }}</label>
                        <input type="number" step="0.01" id="new_unit_price" class="form-control rounded-3" value="0.00">
                    </div>
                </div>

            </div>
            <div class="modal-footer bg-light-subtle border-top px-3 px-md-4 py-3 d-flex flex-column-reverse flex-sm-row justify-content-end gap-2">
                <button type="button" class="btn btn-light text-dark rounded-3 px-4 fw-bold w-100 w-sm-auto" data-bs-dismiss="modal">{{ __('dashboard.cancel') }}</button>
                <button type="button" class="btn btn-supplier-primary rounded-3 px-4 py-2 fw-bold w-100 w-sm-auto" id="addItemBtn">
                    <i class="fas fa-check me-1"></i> {{ __('dashboard.add') }}
                </button>
            </div>
        </div>
    </div>
</div>

<style>
    /* Supplier Color Tokens */
    :root {
        --supplier-navy: #0f172a;
        --supplier-navy-hover: #1e293b;
        --supplier-navy-dark: #020617;
    }

    .text-navy {
        color: var(--supplier-navy) !important;
    }

    .bg-navy-subtle {
        background-color: rgba(15, 23, 42, 0.1) !important;
    }

    .btn-supplier-primary {
        background: linear-gradient(135deg, var(--supplier-navy) 0%, var(--supplier-navy-hover) 100%) !important;
        color: #ffffff !important;
        border: none !important;
        transition: all 0.25s ease;
    }

    .btn-supplier-primary:hover {
        background: linear-gradient(135deg, var(--supplier-navy-dark) 0%, var(--supplier-navy) 100%) !important;
        color: #ffffff !important;
        box-shadow: 0 4px 12px rgba(15, 23, 42, 0.25) !important;
    }

    .edit-icon-badge {
        width: 34px;
        height: 34px;
        border-radius: 10px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        flex-shrink: 0;
    }

    .cursor-pointer {
        cursor: pointer;
    }

    .delete-item-btn i {
        pointer-events: none;
    }

    /* Certified Ideal Hero Banner (Supplier) */
    .edit-order-hero-banner {
        background: linear-gradient(135deg, #0f172a 0%, #1e293b 50%, #2563eb 100%);
        border-radius: 1.25rem;
        color: #ffffff;
        position: relative;
        overflow: hidden;
        box-shadow: 0 10px 30px rgba(15, 23, 42, 0.22);
        padding: 2.25rem 2rem;
        margin-bottom: 2rem;
    }

    .edit-order-hero-banner::before {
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

    .edit-order-hero-banner::after {
        content: '';
        position: absolute;
        width: 280px;
        height: 280px;
        background: radial-gradient(circle, rgba(255, 193, 7, 0.15) 0%, rgba(255, 255, 255, 0) 70%);
        bottom: -90px;
        right: -60px;
        border-radius: 50%;
        pointer-events: none;
    }

    /* Layout Flexbox & Table Containment (responsive-table-layout-fixer skill) */
    .content-side {
        min-width: 0 !important;
        max-width: 100% !important;
    }

    .edit-order-container {
        max-width: 100%;
        overflow-x: hidden;
    }

    .card-body .table-responsive {
        width: 100% !important;
        max-width: 100% !important;
        overflow-x: auto !important;
        -webkit-overflow-scrolling: touch;
    }

    @media (max-width: 1199.98px) {
        .edit-order-sticky {
            position: static !important;
            top: auto !important;
        }
    }

    @media (max-width: 991.98px) {
        .edit-order-hero-banner {
            padding: 1.75rem 1.5rem;
        }

        /* Pure CSS Responsive Card Transformation for Order Items Table */
        .edit-order-items-table,
        .edit-order-items-table tbody,
        .edit-order-items-table tr,
        .edit-order-items-table td {
            display: block;
            width: 100% !important;
            box-sizing: border-box;
        }

        .edit-order-items-table thead {
            display: none !important;
        }

        .edit-order-items-table tbody tr {
            background: #ffffff;
            border: 1px solid #e9ecef !important;
            border-radius: 14px;
            margin-bottom: 1rem;
            padding: 0.5rem 0.75rem;
            box-shadow: 0 4px 14px rgba(0, 0, 0, 0.03);
        }

        .edit-order-items-table tbody td {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 0.6rem 0.5rem !important;
            border: none !important;
            border-bottom: 1px dashed #e9ecef !important;
            white-space: normal !important;
            text-align: start;
            gap: 0.75rem;
        }

        .edit-order-items-table tbody td:last-child {
            border-bottom: none !important;
            padding-top: 0.75rem !important;
            justify-content: stretch;
        }

        .edit-order-items-table tbody td::before {
            content: attr(data-label);
            font-weight: 700;
            color: #495057;
            font-size: 0.85rem;
            margin-inline-end: 0.75rem;
            flex-shrink: 0;
        }

        .edit-order-items-table tbody td input,
        .edit-order-items-table tbody td select {
            max-width: 60%;
        }

        .edit-order-items-table .delete-item-btn {
            width: 100%;
        }
    }

    @media (max-width: 767.98px) {
        .edit-order-hero-banner {
            padding: 1.35rem 1.15rem;
            border-radius: 1rem;
            margin-bottom: 1.5rem;
        }
    }
</style>
