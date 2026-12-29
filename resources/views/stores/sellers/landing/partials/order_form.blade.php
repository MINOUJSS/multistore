{{-- ============================================================== --}}
{{-- ORDER CHECKOUT SECTION (ADAPTIVE: DIGITAL VS PHYSICAL) --}}
{{-- ============================================================== --}}
<section id="order-section" class="py-5 bg-white">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-8">
                <div class="order-container">
                    <div class="text-center mb-4">
                        <span class="badge bg-success-subtle text-success px-3 py-1.5 rounded-pill fw-bold fs-6 mb-2">
                            @if ($is_digital)
                                <i class="fa-solid fa-download me-1"></i> {{ __('store.fast_checkout_form') }}
                            @else
                                <i class="fa-solid fa-bag-shopping me-1"></i> {{ __('store.fast_checkout_form') }}
                            @endif
                        </span>
                        <h2 class="fw-bold text-dark">
                            @if ($is_digital)
                                {{ __('store.get_instant_copy_now') }}
                            @else
                                {{ __('store.order_now_cod') }}
                            @endif
                        </h2>
                        <p class="text-muted small">
                            @if ($is_digital)
                                {{ __('store.instant_download_perk_desc') }}
                            @else
                                {{ __('store.cod_landing_notice') }}
                            @endif
                        </p>
                    </div>

                    {{-- Order Form (Action /order handled by TenantsController::order) --}}
                    <form action="/order" method="POST" id="landingOrderForm">
                        @csrf
                        <input type="hidden" name="device_fingerprint" id="device_fingerprint">
                        <input type="hidden" name="product_id" value="{{ $product->id }}">
                        <input type="hidden" name="landing_page_id" value="{{ $landingPage->id }}">

                        @if ($is_digital)
                            {{-- ============================================================== --}}
                            {{-- DIGITAL PRODUCT FORM FIELDS --}}
                            {{-- ============================================================== --}}
                            <input type="hidden" name="qty" id="orderQty" value="1">
                            <input type="hidden" name="shipping_and_point" value="home">

                            <div class="row g-3">
                                <div class="col-md-6">
                                    <label class="form-label fw-bold">{{ __('store.fullname') }} <span class="text-danger">*</span></label>
                                    <div class="input-group">
                                        <span class="input-group-text bg-light border-0"><i class="fa-solid fa-user text-muted"></i></span>
                                        <input type="text" name="name" class="form-control form-control-lg border-0 bg-light"
                                            placeholder="{{ __('store.fullname_placeholder') }}" value="{{ old('name') }}" required>
                                    </div>
                                </div>

                                <div class="col-md-6">
                                    <label class="form-label fw-bold">{{ __('store.phone') }} <span class="text-danger">*</span></label>
                                    <div class="input-group">
                                        <span class="input-group-text bg-light border-0"><i class="fa-solid fa-phone text-muted"></i></span>
                                        <input type="tel" name="phone" class="form-control form-control-lg border-0 bg-light"
                                            placeholder="0555123456" pattern="^0[5-7][0-9]{8}$" value="{{ old('phone') }}" required>
                                    </div>
                                </div>

                                <div class="col-md-12">
                                    <label class="form-label fw-bold">{{ __('store.email') }} <span class="text-danger">*</span></label>
                                    <div class="input-group">
                                        <span class="input-group-text bg-light border-0"><i class="fa-solid fa-envelope text-plum"></i></span>
                                        <input type="email" name="email" class="form-control form-control-lg border-0 bg-light"
                                            placeholder="yourname@email.com" value="{{ old('email') }}" required>
                                    </div>
                                    <small class="text-muted"><i class="fa-solid fa-circle-info text-plum me-1"></i> {{ __('store.file_access_email') }}</small>
                                </div>

                                {{-- Digital Product Pricing Summary Box --}}
                                <div class="col-12 mt-3">
                                    <div class="p-3 bg-light rounded-4 border d-flex align-items-center justify-content-between">
                                        <div>
                                            <span class="text-muted small d-block">{{ __('store.order_summary') }}:</span>
                                            <strong class="text-dark">{{ $product->name }}</strong>
                                        </div>
                                        <div class="text-end">
                                            <span class="fs-4 fw-bold text-plum" id="totalPriceDisplay">{{ number_format($effectiveUnitPrice, 0) }} {{ __('store.currency') }}</span>
                                            <span class="badge bg-success-subtle text-success d-block" style="font-size: 0.72rem;">{{ __('store.digital_delivery_immediate') }} ⚡</span>
                                        </div>
                                    </div>
                                </div>

                                {{-- Digital Payment Options --}}
                                <div class="col-12 mt-4">
                                    <h6 class="fw-bold text-dark mb-3">
                                        <i class="fa-solid fa-credit-card text-plum me-1"></i> {{ __('store.payment_methods') }}:
                                    </h6>

                                    @if (!$is_digital_file_available)
                                        <div class="alert alert-warning border border-warning-subtle shadow-sm rounded-4 p-3 text-center mb-0">
                                            <div class="d-flex align-items-center justify-content-center gap-2 mb-2">
                                                <i class="fa-solid fa-triangle-exclamation text-warning fs-4"></i>
                                                <strong class="text-dark">{{ __('store.digital_product_not_available') }}</strong>
                                            </div>
                                            <p class="small text-muted mb-0">
                                                {{ __('store.digital_file_preparing') }}
                                            </p>
                                        </div>
                                    @elseif (!$has_digital_payment_methods)
                                        <div class="alert alert-warning border border-warning-subtle shadow-sm rounded-4 p-3 text-center mb-0">
                                            <div class="d-flex align-items-center justify-content-center gap-2 mb-2">
                                                <i class="fa-solid fa-credit-card text-warning fs-4"></i>
                                                <strong class="text-dark">{{ __('store.payment_methods_not_available') }}</strong>
                                            </div>
                                            <p class="small text-muted mb-0">
                                                {{ __('store.payment_methods_not_available_desc') }}
                                            </p>
                                        </div>
                                    @else
                                        <div class="row g-2">
                                            @if ($is_chargily_ready)
                                                <div class="col-md-6">
                                                    <label class="digital-payment-card d-block h-100 selected" id="chargilyLabel" for="payChargily">
                                                        <div class="d-flex align-items-center gap-3">
                                                            <input type="radio" name="payment_method" id="payChargily" value="chargily"
                                                                class="form-check-input mt-0" checked onchange="togglePaymentSelection('chargily')">
                                                            <div>
                                                                <div class="fw-bold text-dark">
                                                                    <i class="fa-solid fa-credit-card text-success me-1"></i> Chargily Pay
                                                                </div>
                                                                <small class="text-muted d-block" style="font-size: 0.78rem;">{{ __('store.instant_digital_payment_methods') }}</small>
                                                            </div>
                                                        </div>
                                                    </label>
                                                </div>
                                            @endif

                                            @if ($is_slick_pay_ready)
                                                <div class="col-md-6">
                                                    <label class="digital-payment-card d-block h-100 {{ !$is_chargily_ready ? 'selected' : '' }}" id="slickPayLabel" for="paySlickPay">
                                                        <div class="d-flex align-items-center gap-3">
                                                            <input type="radio" name="payment_method" id="paySlickPay" value="slick_pay"
                                                                class="form-check-input mt-0" {{ !$is_chargily_ready ? 'checked' : '' }} onchange="togglePaymentSelection('slick_pay')">
                                                            <div>
                                                                <div class="fw-bold text-dark">
                                                                    <i class="fa-solid fa-bolt text-warning me-1"></i> Slick Pay
                                                                </div>
                                                                <small class="text-muted d-block" style="font-size: 0.78rem;">{{ __('store.slick_pay') }}</small>
                                                            </div>
                                                        </div>
                                                    </label>
                                                </div>
                                            @endif

                                            @if ($is_bank_transfer_ready)
                                                <div class="col-md-6">
                                                    <label class="digital-payment-card d-block h-100 {{ (!$is_chargily_ready && !$is_slick_pay_ready) ? 'selected' : '' }}" id="vermentsLabel" for="payVerments">
                                                        <div class="d-flex align-items-center gap-3">
                                                            <input type="radio" name="payment_method" id="payVerments" value="verments"
                                                                class="form-check-input mt-0" {{ (!$is_chargily_ready && !$is_slick_pay_ready) ? 'checked' : '' }} onchange="togglePaymentSelection('verments')">
                                                            <div>
                                                                <div class="fw-bold text-dark">
                                                                    <i class="fa-solid fa-building-columns text-primary me-1"></i> {{ __('store.bank_transfer_baridimob') }}
                                                                </div>
                                                                <small class="text-muted d-block" style="font-size: 0.78rem;">{{ __('store.baridimob_notice') }}</small>
                                                            </div>
                                                        </div>
                                                    </label>
                                                </div>
                                            @endif
                                        </div>
                                    @endif
                                </div>

                                {{-- Submit Button for Digital --}}
                                <div class="col-12 mt-4">
                                    @if ($is_order_possible)
                                        <button type="submit" class="btn w-100 py-3.5 text-white fw-bold fs-5 rounded-4 shadow-sm"
                                            style="background: linear-gradient(135deg, var(--primary-color) 0%, #d6479f 100%);">
                                            <i class="fa-solid fa-bolt me-1"></i> {{ !empty($content['cta_button_text']) ? $content['cta_button_text'] : __('store.complete_payment_and_download') }}
                                        </button>
                                    @else
                                        <button type="button" disabled class="btn w-100 py-3.5 btn-secondary opacity-50 fw-bold fs-5 rounded-4" style="cursor: not-allowed;">
                                            <i class="fa-solid fa-lock me-1"></i> {{ __('store.purchase_not_available') }}
                                        </button>
                                    @endif
                                </div>

                                {{-- Digital Trust Badges --}}
                                <div class="col-12 text-center mt-3 pt-2">
                                    <div class="d-flex align-items-center justify-content-center gap-4 flex-wrap text-muted small">
                                        <span><i class="fa-solid fa-bolt text-warning me-1"></i> {{ __('store.digital_delivery_immediate') }}</span>
                                        <span><i class="fa-solid fa-shield-check text-success me-1"></i> {{ __('store.secure_edahabia_payment') }}</span>
                                        <span><i class="fa-solid fa-envelope-circle-check text-primary me-1"></i> {{ __('store.file_access_email') }}</span>
                                    </div>
                                </div>
                            </div>
                        @else
                            {{-- ============================================================== --}}
                            {{-- PHYSICAL PRODUCT FORM FIELDS --}}
                            {{-- ============================================================== --}}
                            <input type="hidden" name="payment_method" value="cod">
                            <input type="hidden" name="shipping_and_point" value="home">

                            {{-- Packages / Bundles Cards Selector --}}
                            <div class="mb-4">
                                <div class="d-flex align-items-center justify-content-between mb-2">
                                    <label class="form-label fw-bold text-dark mb-0">
                                        <i class="fa-solid fa-gift text-plum me-1"></i> {{ __('store.choose_suitable_offer') }}
                                    </label>
                                    <span class="badge bg-danger-subtle text-danger px-2.5 py-1 rounded-pill small fw-bold">
                                        <i class="fa-solid fa-fire me-1"></i> {{ __('store.save_more_with_bundles') }}
                                    </span>
                                </div>
                                <div class="row g-2">
                                    @foreach ($bundles as $bIndex => $bundle)
                                        <div class="col-12">
                                            <div class="bundle-card {{ $bIndex === 1 ? 'active-bundle' : '' }}"
                                                onclick="selectBundle({{ $bIndex }}, {{ $bundle['qty'] }}, {{ $bundle['total_price'] }}, {{ $bundle['save_amount'] ?? 0 }})"
                                                id="bundleCard_{{ $bIndex }}">
                                                @if (!empty($bundle['badge']))
                                                    <span class="bundle-badge">{{ $bundle['badge'] }}</span>
                                                @endif
                                                <div class="d-flex align-items-center justify-content-between">
                                                    <div class="d-flex align-items-center gap-3">
                                                        <div class="bundle-radio-check" id="bundleRadio_{{ $bIndex }}">
                                                            <i class="fa-solid fa-check {{ $bIndex === 1 ? '' : 'd-none' }}"></i>
                                                        </div>
                                                        <div>
                                                            <h6 class="fw-bold mb-0 text-dark">{{ $bundle['title'] }}</h6>
                                                            <small class="text-muted d-block">{{ $bundle['shipping_note'] ?? ($bundle['subtitle'] ?? '') }}</small>
                                                        </div>
                                                    </div>
                                                    <div class="text-end">
                                                        <span class="fw-bold fs-5 text-plum d-block">{{ number_format($bundle['total_price'], 0) }} {{ __('store.currency') }}</span>
                                                        @if (!empty($bundle['save_amount']) && $bundle['save_amount'] > 0)
                                                            <span class="badge bg-success-subtle text-success px-2 py-0.5 rounded-pill" style="font-size: 0.72rem;">
                                                                {{ __('store.you_saved') }} {{ number_format($bundle['save_amount'], 0) }} {{ __('store.currency') }}
                                                            </span>
                                                        @endif
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    @endforeach
                                </div>
                            </div>

                            <div class="row g-3">
                                <div class="col-md-12">
                                    <label class="form-label fw-bold">{{ __('store.fullname') }} <span class="text-danger">*</span></label>
                                    <div class="input-group">
                                        <span class="input-group-text bg-light border-0"><i class="fa-solid fa-user text-muted"></i></span>
                                        <input type="text" name="name" class="form-control form-control-lg border-0 bg-light"
                                            placeholder="{{ __('store.fullname_placeholder') }}" value="{{ old('name') }}" required>
                                    </div>
                                </div>

                                <div class="col-md-12">
                                    <label class="form-label fw-bold">{{ __('store.phone') }} <span class="text-danger">*</span></label>
                                    <div class="input-group">
                                        <span class="input-group-text bg-light border-0"><i class="fa-solid fa-phone text-muted"></i></span>
                                        <input type="tel" name="phone" class="form-control form-control-lg border-0 bg-light"
                                            placeholder="0555123456" pattern="^0[5-7][0-9]{8}$" value="{{ old('phone') }}" required>
                                    </div>
                                    <small class="text-muted">{{ __('store.phone_confirmation_notice') }}</small>
                                </div>

                                <div class="col-md-6">
                                    <label class="form-label fw-bold">{{ __('store.state') }} <span class="text-danger">*</span></label>
                                    <select name="wilaya" class="form-select form-select-lg border-0 bg-light" required>
                                        <option value="">{{ __('store.select_your_state') }}</option>
                                        @foreach ($wilayas as $wilaya)
                                            <option value="{{ $wilaya->id }}">{{ $wilaya->zip_code }} -
                                                {{ app()->getLocale() == 'ar' ? ($wilaya->ar_name ?? $wilaya->en_name) : ($wilaya->en_name ?? $wilaya->ar_name) }}</option>
                                        @endforeach
                                    </select>
                                </div>

                                <div class="col-md-6">
                                    <label class="form-label fw-bold">{{ __('store.municipality_or_address') }} <span class="text-danger">*</span></label>
                                    <input type="text" name="address" class="form-control form-control-lg border-0 bg-light"
                                        placeholder="{{ __('store.municipality_address_placeholder') }}" value="{{ old('address') }}" required>
                                </div>

                                <div class="col-md-12">
                                    <label class="form-label fw-bold">{{ __('store.total_quantity') }}:</label>
                                    <div class="d-flex align-items-center gap-3">
                                        <div class="input-group" style="width: 140px;">
                                            <button type="button" class="btn btn-outline-secondary" onclick="changeQty(-1)"><i class="fa-solid fa-minus"></i></button>
                                            <input type="number" id="orderQty" name="qty" class="form-control text-center fw-bold"
                                                value="{{ $bundles[1]['qty'] ?? 1 }}" min="1" readonly>
                                            <button type="button" class="btn btn-outline-secondary" onclick="changeQty(1)"><i class="fa-solid fa-plus"></i></button>
                                        </div>
                                        <div class="ms-auto text-end">
                                            <span class="text-muted small d-block">{{ __('store.total') }}:</span>
                                            <span class="fw-bold fs-4 text-plum" id="totalPriceDisplay">{{ number_format($bundles[1]['total_price'] ?? $effectiveUnitPrice, 0) }} {{ __('store.currency') }}</span>
                                        </div>
                                    </div>
                                </div>

                                <div class="col-12 mt-4">
                                    <button type="submit" class="btn w-100 py-3.5 text-white fw-bold fs-5 rounded-4 shadow-sm"
                                        style="background: linear-gradient(135deg, var(--primary-color) 0%, #d6479f 100%);">
                                        <i class="fa-solid fa-truck-ramp-box me-1"></i>
                                        {{ $content['cta_button_text'] ?? __('store.confirm_order_now') }}
                                    </button>
                                </div>

                                {{-- Trust Badges Under Submit Button --}}
                                <div class="col-12 text-center mt-3 pt-2">
                                    <div class="d-flex align-items-center justify-content-center gap-4 flex-wrap text-muted small">
                                        <span><i class="fa-solid fa-shield-halved text-success me-1"></i> {{ __('store.secure_cod_inspect_first') }}</span>
                                        <span><i class="fa-solid fa-truck-fast text-plum me-1"></i> {{ __('store.fast_express_delivery') }}</span>
                                        <span><i class="fa-solid fa-rotate-left text-warning me-1"></i> {{ __('store.warranty_and_exchange') }}</span>
                                    </div>
                                </div>
                            </div>
                        @endif
                    </form>
                </div>
            </div>
        </div>
    </div>
</section>
