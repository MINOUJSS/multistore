    <style>
        :root {
            --primary-color: #5a6f80;
            --secondary-color: #f8f9fa;
            --accent-color: #e9ecef;
        }

        body {
            background-color: var(--secondary-color);
            font-family: 'Tajawal', sans-serif;
            min-height: 100vh;
            display: flex;
            flex-direction: column;
        }

        .checkout-container {
            width: 100%;
            max-width: 1200px;
            margin: 20px auto;
            padding: 20px;
            background: white;
            border-radius: 10px;
            box-shadow: 0 0 15px rgba(0, 0, 0, 0.1);
        }

        .form-control:focus,
        .form-select:focus {
            border-color: var(--primary-color);
            box-shadow: 0 0 0 0.25rem rgba(90, 111, 128, 0.25);
        }

        .btn-primary {
            background-color: var(--primary-color);
            border-color: var(--primary-color);
            padding: 12px;
            font-size: 1.1rem;
        }

        .btn-primary:hover {
            background-color: #4a5b69;
            border-color: #3e4b56;
        }

        .order-summary {
            background-color: var(--accent-color);
            border-radius: 8px;
            padding: 15px;
            height: 100%;
        }

        .product-item {
            border-bottom: 1px solid #dee2e6;
            padding: 12px 0;
        }

        .total-price {
            font-weight: bold;
            font-size: 1.2rem;
            color: var(--primary-color);
        }

        /* تحسينات التجاوب */
        @media (max-width: 992px) {
            .checkout-container {
                margin: 10px auto;
                padding: 15px;
            }

            .btn-primary {
                padding: 10px;
                font-size: 1rem;
            }
        }

        @media (max-width: 768px) {
            .checkout-container {
                border-radius: 0;
                box-shadow: none;
                margin: 0;
                padding: 10px;
            }

            .col-md-7,
            .col-md-5 {
                padding: 0 5px;
            }

            h2 {
                font-size: 1.5rem;
            }

            h5 {
                font-size: 1.2rem;
            }
        }

        @media (max-width: 576px) {
            body {
                font-size: 14px;
            }

            .form-control,
            .form-select,
            .btn {
                font-size: 14px;
            }

            .product-item {
                padding: 8px 0;
            }
        }
    </style>

    <div class="checkout-container">
        <h2 class="mb-4 text-center">
            {{-- <i class="fas fa-shopping-cart me-2"></i>إتمام الطلب --}}
            <img src="{{ asset('asset/v1/users/dashboard') }}/img/payments/chargily.jpg" class="img-fluid" alt="chargily"
                width="200px" />
        </h2>

        <div class="row g-3">
            <div class="col-lg-7 col-md-6">
                @if ($order->items->count() ==1 && $order->items->first()->product_type =="digital")
<div class="sticky-top" style="top: 20px; z-index: 1019;">
                    <h5 class="mb-3"><i class="fas fa-truck me-2"></i>{{ __("store.personal_information") }}</h5>
                    <div class="row g-3">
                        {{-- test --}}
                        <div class="col-md-6">
                            <label for="name" class="form-label">{{ __("store.fullname") }}</label>
                            <input type="name" name="name"
                                class="form-control @error('name') is-invalid @enderror" id="name"
                                value="@if (old('name')) {{ old('name') }}@else{{ $order->customer_name }} @endif"
                                disabled>
                            @error('name')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="col-md-6">
                            <label for="phone" class="form-label">{{ __("store.phone") }}</label>
                            <input type="phone" name="phone"
                                class="form-control @error('phone') is-invalid @enderror" id="phone"
                                value="@if (old('phone')) {{ old('phone') }}@else{{ $order->phone }} @endif"
                                disabled>
                            @error('phone')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="col-md-6">
                            <label for="email" class="form-label">{{ __("store.email") }}</label>
                            <input type="email" name="email"
                                class="form-control @error('email') is-invalid @enderror" id="email"
                                value="@if (old('email')) {{ old('email') }}@else{{ $order->email }} @endif"
                                disabled>
                            @error('email')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                </div>
                @else 
                <div class="sticky-top" style="top: 20px; z-index: 1019;">
                    <h5 class="mb-3"><i class="fas fa-truck me-2"></i>{{ __("store.shipping_information") }}</h5>
                    <div class="row g-3">
                        {{-- test --}}
                        <div class="col-md-6">
                            <label for="name" class="form-label">{{ __("store.fullname") }}</label>
                            <input type="name" name="name"
                                class="form-control @error('name') is-invalid @enderror" id="name"
                                value="@if (old('name')) {{ old('name') }}@else{{ $order->customer_name }} @endif"
                                disabled>
                            @error('name')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="col-md-6">
                            <label for="phone" class="form-label">{{ __("store.phone") }}</label>
                            <input type="phone" name="phone"
                                class="form-control @error('phone') is-invalid @enderror" id="phone"
                                value="@if (old('phone')) {{ old('phone') }}@else{{ $order->phone }} @endif"
                                disabled>
                            @error('phone')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="col-12">
                            <label for="address" class="form-label">{{ __("store.address") }}</label>
                            <input type="text" name="address"
                                class="form-control @error('address') is-invalid @enderror" id="address"
                                value="@if (old('address')) {{ old('address') }}@else{{ $order->shipping_address }} @endif"
                                placeholder="{{ __("store.address_placeholder") }}" disabled>
                            @error('address')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="col-md-4">
                            <label for="inputWilaya" class="form-label">{{ __("store.state") }}</label>
                            <select id="inputWilaya" name="wilaya"
                                class="form-select @error('wilaya') is-invalid @enderror" disabled>
                                <option value="0" selected>{{ __("store.select_wilaya") }}</option>
                                @foreach ($wilayas as $wilaya)
                                    <option value="{{ $wilaya->id }}"
                                        {{ old('wilaya') == $wilaya->id || $order->wilaya_id == $wilaya->id ? 'selected' : '' }}>
                                        {{ app()->getLocale() == 'ar' ? (get_wilaya_data($wilaya->id)->ar_name ?? get_wilaya_data($wilaya->id)->en_name) : (get_wilaya_data($wilaya->id)->en_name ?? get_wilaya_data($wilaya->id)->ar_name) }}
                                    </option>
                                    {{-- <option value="{{ $wilaya->id }}" {{ old('wilaya') == $wilaya->id ? 'selected' : '' }}>
                              {{ app()->getLocale() == 'ar' ? (get_wilaya_data($wilaya->id)->ar_name ?? get_wilaya_data($wilaya->id)->en_name) : (get_wilaya_data($wilaya->id)->en_name ?? get_wilaya_data($wilaya->id)->ar_name) }}
                          </option> --}}
                                @endforeach
                            </select>

                            @error('wilaya')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="col-md-4">
                            <label for="inputDayra" class="form-label">{{ __("store.dayra") }}</label>
                            <select id="inputDayra" name="dayra"
                                class="form-select @error('dayrea') is-invalid @enderror" disabled>
                                <option value="0" selected>{{ __("store.not_specified") }}</option>
                                @if ($order->wilaya_id != null)
                                    @foreach (get_wilaya_data($order->wilaya_id)->dayras as $dayra)
                                        <option value="{{ $dayra->id }}"
                                            {{ old('dayra') == $dayra->id || $order->dayra_id == $dayra->id ? 'selected' : '' }}>
                                            {{ app()->getLocale() == 'ar' ? (get_dayra_data($dayra->id)->ar_name ?? get_dayra_data($dayra->id)->en_name) : (get_dayra_data($dayra->id)->en_name ?? get_dayra_data($dayra->id)->ar_name) }}
                                        </option>
                                    @endforeach
                                @else
                                    <option value="0">...</option>
                                @endif
                                {{-- <option value="0">...</option> --}}
                            </select>
                            @error('dayrea')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="col-md-4">
                            <label for="inputBaladia" class="form-label">{{ __("store.municipality") }}</label>
                            <select id="inputBaladia" name="baladia"
                                class="form-select @error('baladia') is-invalid @enderror" disabled>
                                <option value="0" selected>{{ __("store.not_specified") }}</option>
                                @if ($order->dayra_id != null && is_object(get_dayra_data($order->dayra_id)))
                                    @foreach (get_dayra_data($order->dayra_id)->baladias as $baladia)
                                        <option value="{{ $baladia->id }}"
                                            {{ old('baladia') == $baladia->id || $order->baladia_id == $baladia->id ? 'selected' : '' }}>
                                            {{ app()->getLocale() == 'ar' ? (get_baladia_data($baladia->id)->ar_name ?? get_baladia_data($baladia->id)->en_name) : (get_baladia_data($baladia->id)->en_name ?? get_baladia_data($baladia->id)->ar_name) }}
                                        </option>
                                    @endforeach
                                @else
                                    <option value="0">...</option>
                                @endif
                                {{-- <option value="0">...</option> --}}
                            </select>
                            @error('baladia')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        
                    </div>
                    
                </div>
                @endif
            </div>

            <div class="col-lg-5 col-md-6">
                <div class="sticky-top" style="top: 20px; z-index: 1019;">
                    <h5 class="mb-3"><i class="fas fa-receipt me-2"></i>{{ __("store.order_summary") }}</h5>
                    <div class="order-summary">
                        @php
                            $sub_total = 0;
                            $total = 0;
                            $discount = 0;
                        @endphp
                        @foreach ($order->items as $item)
                            <div class="product-item d-flex align-items-start">
                                <img src="{{ $item->product->image }}" alt="{{ $item->product->name }}"
                                    class="me-3 rounded" width="60" height="60">
                                <div class="flex-grow-1">
                                    <div class="d-flex justify-content-between">
                                        <span class="fw-semibold">{{ $item->product->name }}</span>
                                        
                                        <div style="text-align: left;">
                                            <span>{{ $item->product->price }}<sup>{{ __("store.currency") }}</sup></span>
                                        </div>
                                        {{-- @endif --}}
                                    </div>
                                    <small class="text-muted d-block">{{ __("store.quantity") }}: {{ $item->quantity }}</small>
                                    {{-- <small class="text-muted d-block">اللون: أبيض</small> --}}
                                    @if ($item->variation != null)
                                        <small class="text-muted d-block"> {{ $item->variation->sku }}</small>
                                    @endif
                                    @if ($item->attribute != null)
                                        <small class="text-muted d-block">{{ $item->attribute->attribute->name }} :
                                            {{ $item->attribute->value }}</small>
                                    @endif
                                </div>
                            </div>
                            @php
                                if ($item->product->activeDiscount) {
                                    $discount +=
                                        ($item->product->price - $item->product->activeDiscount->discount_amount) *
                                        $item->quantity;
                                }
                                $sub_total += $item->product->price * $item->quantity;
                                seller_product_has_discount($item->product->id)
                                    ? ($total += $item->product->activeDiscount->discount_amount * $item->quantity)
                                    : ($total += $item->product->price * $item->quantity);
                            @endphp
                        @endforeach


                        

                        <hr class="my-3">

                        <div class="d-flex justify-content-between mb-2">
                            <span>{{ __("store.subtotal") }}</span>
                            {{-- @if (seller_product_has_discount($item->product->id))
                        <span>{{$item->product->activeDiscount->discount_amount * $item->quantity}} <sup>{{ __("store.currency") }}</sup></span>
                        @else --}}
                            <span>{{ $sub_total }} <sup>{{ __("store.currency") }}</sup></span>
                            {{-- @endif --}}
                        </div>

                        <div class="d-flex justify-content-between mb-2">
                            <span>{{ __("store.shipping_cost") }}</span>
                            <span>{{ $order->shipping_cost }} <sup>{{ __("store.currency") }}</sup></span>
                        </div>

                        <div class="d-flex justify-content-between mb-3">
                            <span>{{ __("store.discount") }}</span>
                            <span class="text-danger"> {{ $order->discount }} <sup>{{ __("store.currency") }}</sup></span>
                            {{-- @if (seller_product_has_discount($item->product->id))
                        <span class="text-danger">- {{($item->product->price - $item->product->activeDiscount->discount_amount) * $item->quantity}} <sup>{{ __("store.currency") }}</sup></span>
                        @else
                        <span class="text-danger">- 0.00 <sup>{{ __("store.currency") }}</sup></span>
                        @endif --}}
                        </div>

                        <div class="d-flex justify-content-between total-price py-2 border-top border-bottom mb-3">
                            <span>{{ __("store.total") }}</span>
                            <span>{{ $total + $order->shipping_cost - $order->discount }} <sup>{{ __("store.currency") }}</sup></span>
                            {{-- @if (seller_product_has_discount($item->product->id))
                        <span>{{($item->product->activeDiscount->discount_amount * $item->quantity) + $order->shipping_cost}} <sup>{{ __("store.currency") }}</sup></span>
                        @else
                        <span>{{($item->unit_price * $item->quantity) + $order->shipping_cost}} <sup>{{ __("store.currency") }}</sup></span>
                        @endif --}}
                        </div>

                        {{-- <div class="form-check mt-4 mb-3">
                        <input class="form-check-input" type="checkbox" id="agreeTerms" required>
                        <label class="form-check-label" for="agreeTerms">
                            أوافق على <a href="#" class="text-decoration-underline">الشروط والأحكام</a> وسياسة الخصوصية
                        </label>
                    </div> --}}
                        <form action="{{ route('tenant.chargilypay.redirect') }}" method="POST">
                            @csrf
                            <input type="hidden" name="reference_id" value="{{ $order->id }}">
                            <input type="hidden" name="tenant_id" value="{{ tenant('id') }}">
                            @if (is_seller(tenant('id')))
                                <input type="hidden" name="payment_type" value="seller_order">
                            @else
                                <input type="hidden" name="payment_type" value="seller_order">
                            @endif
                            <div class="d-grid">
                                @if($order->payment_status != 'paid')
                                <button class="btn btn-primary">
                                    <i class="fas fa-check-circle me-2"></i>{{ __("store.confirm_order") }}
                                </button>
                                @endif
                            </div>
                        </form>

                        <div class="text-center mt-3">
                            <small class="text-muted">
                                <i class="fas fa-lock me-1"></i>{{ __("store.encrypted_payment_info") }}
                            </small>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- sweet alert --}}
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
@if (session('success'))
    <script>
        Swal.fire({
            title: '{{ __("store.success") }}',
            text: "{{ session('success') }}",
            icon: 'success',
            confirmButtonText: '{{ __("store.ok") }}'
        });
    </script>
@endif
