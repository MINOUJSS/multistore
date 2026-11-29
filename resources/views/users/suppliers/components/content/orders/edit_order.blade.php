<div class="container-fluid">
    <div class="row">
        {{-- العمود الأيمن: فورم التعديل --}}
        <div class="col-lg-7 col-md-6 mt-2 mb-2 ">
            <div class="card shadow-sm">
                <div class="card-header bg-primary text-white d-flex justify-content-between align-items-center">
                    <h5 class="mb-0">
                        <i class="fas fa-edit me-2"></i>{{ __('dashboard.edit_order') }} #{{ $order->order_number }}
                    </h5>
                    <button type="button" class="btn btn-light btn-sm" data-bs-toggle="modal"
                        data-bs-target="#addItemModal">
                        <i class="fas fa-plus"></i> {{ __('dashboard.add_item') }}
                    </button>
                </div>
                <div class="card-body">
                    <form id="editOrderForm" action="{{ route('supplier.order.update', $order->id) }}" method="POST"
                        enctype="multipart/form-data">
                        @csrf
                        @method('PUT')

                        {{-- بيانات العميل --}}
                        <div class="mb-3">
                            <label class="form-label">{{ __('dashboard.customer_name') }}</label>
                            <input type="text" name="customer_name" class="form-control"
                                value="{{ old('customer_name', $order->customer_name) }}">
                        </div>

                        <div class="mb-3">
                            <label class="form-label">{{ __('dashboard.phone') }}</label>
                            @if($order->phone_visiblity)
                            <input type="text" name="phone" class="form-control"
                                value="{{ old('phone', $order->phone) }}" required disabled>
                                @else
                                <br>
                                {!!supplier_order_display_phone($order->id)!!}
                                @endif
                        </div>

                        {{-- <div class="form-check mb-3">
                            <input class="form-check-input" type="checkbox" name="phone_visiblity" value="1"
                                {{ $order->phone_visiblity ? 'checked' : '' }}>
                            <label class="form-check-label">{{ __('dashboard.show_phone') }}</label>
                        </div> --}}
                        <div class="mb-3">
                            <label class="form-label">{{ __('dashboard.address') }}</label>
                            <input type="text" name="address" class="form-control"
                                value="{{ old('address', $order->shipping_address) }}">
                        </div>
                        {{-- تأكيد الطلب --}}
                        <div class="mb-3">
                            <label class="form-label">{{ __('dashboard.order_confirmation') }}</label>
                            <select name="confirmation_status" class="form-select">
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
                        <div class="mb-3">
                            <label class="form-label">{{ __('dashboard.shipping_status') }}</label>
                            <select name="status" class="form-select">
                                @foreach (['pending' => __('dashboard.call_status_pending'), 'processing' => __('dashboard.status_processing'), 'shipped' => __('dashboard.status_shipped'), 'delivered' => __('dashboard.status_delivered'), 'canceled' => __('dashboard.status_cancelled')] as $value => $label)
                                    <option value="{{ $value }}"
                                        {{ $order->status == $value ? 'selected' : '' }}>{{ $label }}</option>
                                @endforeach
                            </select>
                        </div>

                        {{-- المنتجات داخل الطلب --}}
                        <h5 class="mt-4 mb-3"><i class="fas fa-box me-2"></i>{{ __('dashboard.order_items') }}</h5>
                        <div class="table-responsive">
                        <table class="table table-bordered align-middle">
                            <thead class="table-light">
                                <tr>
                                    <th>{{ __('dashboard.product') }}</th>
                                    <th>{{ __('dashboard.option') }}</th>
                                    <th>{{ __('dashboard.attribute') }}</th>
                                    <th>{{ __('dashboard.quantity') }}</th>
                                    <th>{{ __('dashboard.unit_price') }}</th>
                                    <th>{{ __('dashboard.total') }}</th>
                                    <th>{{ __('dashboard.delete') }}</th>
                                </tr>
                            </thead>
                            <tbody id="orderItemsTable">
                                @foreach ($order->items as $item)
                                    <tr>
                                        <td class="item-name">{{ $item->product->name ?? '---' }}</td>

                                        {{-- variation_id --}}
                                        {{-- {{dd($order->items[1]->product->variations[0]) }} --}}
                                        <td>
                                            <select name="items[{{ $item->id }}][variation_id]"
                                                class="form-select">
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
                                        <td>
                                            <select name="items[{{ $item->id }}][attribute_id]"
                                                class="form-select">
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

                                        <td>
                                            <input type="number" min="1"
                                                name="items[{{ $item->id }}][quantity]"
                                                value="{{ $item->quantity }}" class="form-control item-qty">
                                        </td>

                                        <td>
                                            <input type="number" step="0.01"
                                                name="items[{{ $item->id }}][unit_price]"
                                                value="{{ $item->unit_price }}" class="form-control item-price">
                                        </td>

                                        <td class="item-total">
                                            {{ number_format($item->unit_price * $item->quantity, 2) }}</td>

                                        <td>
                                            {{-- <button type="button" class="btn btn-danger btn-sm remove-item">
                                                <i class="fas fa-trash"></i>
                                            </button> --}}
                                            <button type="button" class="btn btn-danger btn-sm delete-item-btn"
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
                        <div class="mb-3">
                            {{-- <label class="form-label">إجمالي السعر</label> --}}
                            <input type="hidden" step="0.01" name="total_price" id="total_price"
                                class="form-control" value="{{ old('total_price', $order->total_price) }}">
                        </div>

                        <div class="mb-3">
                            <label class="form-label">{{ __('dashboard.discount') }}</label>
                            <input type="number" step="0.01" name="discount" id="discount" class="form-control"
                                value="{{ old('discount', $order->discount) }}">
                        </div>
                        @if ($order->free_shipping === 'no')
                            <div class="row border p-3">
                                <h5>{{ __('dashboard.calculate_shipping_cost') }}</h5>
                                <div class="col-4">
                                    <label for="wilaya" class="form-label">{{ __('dashboard.state') }}</label>
                                    <select name="wilaya" id="wilaya" class="form-select">
                                        <option value="0" selected>{{ __('dashboard.select_state') }}</option>
                                        @foreach ($wilayas as $wilaya)
                                            <option value="{{ $wilaya->id }}"
                                                {{ $order->wilaya_id == $wilaya->id ? 'selected' : '' }}>
                                                {{ get_wilaya_data($wilaya->id)->ar_name }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class="col-4">
                                    <label for="dayra" class="form-label">{{ __('dashboard.dayra') }}</label>
                                    <select name="dayra" id="dayra" class="form-select">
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
                                <div class="col-4">
                                    <label for="baladia" class="form-label">{{ __('dashboard.baladia') }}</label>
                                    <select name="baladia" id="baladia" class="form-select">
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
                                <div class="col-4 mt-2">
                                    <input type="radio" name="shipping_type"
                                        @if ($order->shipping_type == 'to_home') checked @endif value="to_home"
                                        id="to_home" class="form-check-input">
                                    <label for="to_home" class="form-label">{{ __('dashboard.home_delivery') }}</label>
                                </div>
                                <div class="col-4 mt-2">
                                    <input type="radio" name="shipping_type"
                                        @if ($order->shipping_type == 'to_descktop') checked @endif value="to_descktop"
                                        id="to_descktop" class="form-check-input">
                                    <label for="to_descktop" class="form-label">{{ __('dashboard.desk_delivery') }}</label>
                                </div>
                                <div class="col-4 mt-2">
                                    <input class="btn btn-primary" type="button" value="{{ __('dashboard.calculate_shipping_cost') }}"
                                        onclick="calculateShipping()">
                                </div>
                            </div>
                        @endif

                        <div class="mb-3">
                            <label class="form-label">{{ __('dashboard.shipping_cost') }}</label>
                            <input type="number" step="0.01" name="shipping_cost" id="shipping_cost"
                                class="form-control" value="{{ old('shipping_cost', $order->shipping_cost) }}">
                        </div>

                        {{-- ملاحظات --}}
                        <div class="mb-3">
                            <label class="form-label">{{ __('dashboard.notes') }}</label>
                            <textarea name="note" class="form-control" rows="3">{{ old('note', $order->note) }}</textarea>
                        </div>

                        {{-- زر الحفظ --}}
                        <div class="d-grid">
                            {{-- <button type="submit" id="saveOrderBtn" class="btn btn-success">💾 حفظ التعديلات</button> --}}
                            <button type="button" id="saveOrderBtn" class="btn btn-success">💾 {{ __('dashboard.save_changes') }}</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        {{-- العمود الأيسر: ملخص الطلب --}}
        <div class="col-lg-5 col-md-6 mt-2">
            <div class="sticky-top" style="top: 20px; z-index: 0;">
                {{-- test  --}}
                <div class="card">
                    <div class="card-header">
                        <h5 class="mb-3"><i class="fas fa-receipt me-2"></i>{{ __('dashboard.order_summary') }}</h5>
                    </div>
                    <div class="card-body">
                        <div class="order-summary p-3 border rounded bg-white">
                            <div id="summaryItems">
                                @php
                                    $subtotal = 0;
                                @endphp
                                @foreach ($order->items as $item)
                                    @php
                                        $subtotal += $item->unit_price * $item->quantity;
                                    @endphp
                                    <div class="d-flex justify-content-between">
                                        <span>{{ $item->product->name }} × {{ $item->quantity }}</span>
                                        <span>{{ number_format($item->product->price, 2) }} {{ __('dashboard.currency') }}</span>
                                    </div>
                                @endforeach
                            </div>

                            <hr class="my-3">

                            <div class="d-flex justify-content-between mb-2">
                                <span>{{ __('dashboard.subtotal') }}</span>
                                <span id="summary_sub_total">{{ number_format($subtotal, 2) }} {{ __('dashboard.currency') }}</span>
                            </div>

                            <div class="d-flex justify-content-between mb-2">
                                <span>{{ __('dashboard.shipping') }}</span>
                                <span id="summary_shipping">{{ number_format($order->shipping_cost, 2) }} {{ __('dashboard.currency') }}</span>
                            </div>

                            <div class="d-flex justify-content-between mb-2">
                                <span>{{ __('dashboard.discount') }}</span>
                                <span id="summary_discount">{{ number_format($order->discount, 2) }} {{ __('dashboard.currency') }}</span>
                            </div>

                            <div class="d-flex justify-content-between total-price py-2 border-top border-bottom">
                                <span>{{ __('dashboard.total_amount') }}</span>
                                <span id="summary_total">{{ number_format($order->total_price, 2) }} {{ __('dashboard.currency') }}</span>
                            </div>
                        </div>
                    </div>
                </div>
                {{-- end test  --}}


            </div>
        </div>
    </div>
</div>


<!-- Modal add item -->
<div class="modal fade" id="addItemModal" tabindex="-1" aria-labelledby="addItemModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header bg-primary text-white">
                <h5 class="modal-title" id="addItemModalLabel">{{ __('dashboard.add_new_item') }}</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">

                {{-- اختيار المنتج --}}
                <div class="mb-3">
                    <label class="form-label">{{ __('dashboard.product') }}</label>
                    <select id="new_product" class="form-select">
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
                    <label class="form-label">{{ __('dashboard.option') }}</label>
                    <select id="new_variation" class="form-select">
                        <option value="">{{ __('dashboard.none') }}</option>
                    </select>
                </div>

                {{-- اختيار الصفة (attribute) --}}
                <div class="mb-3">
                    <label class="form-label">{{ __('dashboard.attribute') }}</label>
                    <select id="new_attribute" class="form-select">
                        <option value="">{{ __('dashboard.none') }}</option>
                    </select>
                </div>

                {{-- الكمية --}}
                <div class="mb-3">
                    <label class="form-label">{{ __('dashboard.quantity') }}</label>
                    <input type="number" id="new_quantity" class="form-control" value="1" min="1">
                </div>

                {{-- سعر الوحدة --}}
                <div class="mb-3">
                    <label class="form-label">{{ __('dashboard.unit_price') }}</label>
                    <input type="number" step="0.01" id="new_unit_price" class="form-control" value="0.00">
                </div>

            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">{{ __('dashboard.cancel') }}</button>
                <button type="button" class="btn btn-success" id="addItemBtn">
                    <i class="fas fa-check me-1"></i> {{ __('dashboard.add') }}
                </button>
            </div>
        </div>
    </div>
</div>
<style>
/* style */
    .sticky-top{
        position: relative !important;
        top:0 !important;
    }

    /* style */
    table{
        font-size:14px;
    }

}


/* style */
    .col-lg-7,
    .col-lg-5,
    .col-md-6{
        width:100%;
    }

    /* style */
    .card-header h5{
        font-size:16px;
    }

    /* style */
    .card-header button{
        font-size:13px;
        padding:5px 8px;
    }

    /* style */
    table{
        font-size:12px;
    }

    table th,
    table td{
        padding:6px;
    }

    /* style */
    .form-control,
    .form-select{
        font-size:14px;
        padding:6px;
    }

    /* style */
    .row.border .col-4{
        width:100%;
        margin-bottom:10px;
    }
    .table-responsive table thead {
        display: none;
    }

    .table-responsive table,
    .table-responsive tbody,
    .table-responsive tr,
    .table-responsive td {
        display: block;
        width: 100%;
    }

    .table-responsive tr {
        border: 1px solid #ddd;
        border-radius: 8px;
        margin-bottom: 12px;
        padding: 10px;
        background: #fff;
    }

    .table-responsive td {
        text-align: right;
        padding: 8px 10px;
        position: relative;
        border: none;
        border-bottom: 1px solid #eee;
    }

    .table-responsive td:last-child {
        border-bottom: none;
    }

    /* style */
    .table-responsive td::before {
        content: attr(data-label);
        font-weight: bold;
        display: block;
        margin-bottom: 4px;
        color: #555;
        text-align: right;
    }

    /* style */
    .table-responsive input,
    .table-responsive select {
        width: 100%;
        font-size: 14px;
    }

    .delete-item-btn {
        width: 100%;
    }



}


/* style */
    table{
        font-size:11px;
    }

    table th{
        white-space:nowrap;
    }

    /* style */
    table{
        display:block;
        overflow-x:auto;
        white-space:nowrap;
    }

    /* style */
    .order-summary{
        font-size:14px;
    }

    /* style */
    #saveOrderBtn{
        font-size:14px;
        padding:10px;
    }

  

}
</style>
