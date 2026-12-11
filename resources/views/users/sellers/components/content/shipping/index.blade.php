@if (session('success'))
    <script>
        Swal.fire({
            title: "{{ __('dashboard.success_title') }}",
            text: "{{ session('success') }}",
            icon: 'success',
            confirmButtonText: "{{ __('dashboard.ok_btn') }}"
        });
    </script>
@endif

<div class="container-fluid py-3 px-3 px-md-4">
    <!-- Hero Welcome Banner -->
    <div class="shipping-hero-banner">
        <div class="row align-items-center position-relative" style="z-index: 2;">
            <div class="col-lg-7 mb-3 mb-lg-0">
                <div class="d-inline-flex flex-wrap align-items-center gap-2 px-3 py-1 rounded-pill bg-white text-dark small fw-semibold mb-3 shadow-sm">
                    <i class="fa-solid fa-truck-fast text-plum"></i>
                    <span>{{ __('dashboard.shipping_company_integrations_badge') }}</span>
                    <span class="opacity-50">|</span>
                    <span class="text-muted fw-normal">{{ now()->locale(app()->getLocale())->translatedFormat('l, j F Y') }}</span>
                </div>
                <h1 class="fw-bold mb-2 text-white text-start fs-3 fs-md-2">
                    {{ __('dashboard.manage_shipping_companies_title') }}
                </h1>
                <p class="text-white-50 mb-0 fs-6" style="max-width: 580px; line-height: 1.6;">
                    {{ __('dashboard.manage_shipping_companies_desc') }}
                </p>
            </div>
            <div class="col-lg-5 text-lg-end">
                <div class="d-flex flex-wrap gap-2 justify-content-lg-end">
                    <button type="button" class="btn btn-light text-dark fw-bold px-4 py-2 rounded-pill border-0 shadow-sm d-inline-flex align-items-center justify-content-center gap-2 w-100 w-sm-auto"
                        data-bs-toggle="modal" data-bs-target="#ShippingCompaniesModal">
                        <i class="fas fa-plus text-plum"></i>
                        <span>{{ __('dashboard.add_shipping_company') }}</span>
                    </button>
                    <a class="btn btn-outline-light text-white fw-bold px-3.5 py-2 rounded-pill border-2 shadow-sm d-inline-flex align-items-center justify-content-center gap-2 w-100 w-sm-auto"
                        href="{{ route('seller.shipping.edit') }}">
                        <i class="fas fa-calculator me-1"></i>
                        <span>{{ __('dashboard.shipping_pricing') }}</span>
                    </a>
                </div>
            </div>
        </div>
    </div>

    <!-- Statistical Indicator Cards Grid -->
    <div class="row g-3 mb-4">
        <!-- 1. Total Integrated Companies -->
        <div class="col-6 col-md-4">
            <div class="card border-0 shadow-sm rounded-4 h-100 bg-white hover-lift transition-all">
                <div class="card-body p-3.5">
                    <div class="d-flex align-items-center justify-content-between mb-3">
                        <span class="avatar avatar-md rounded-3 bg-plum-subtle text-plum fw-bold">
                            <i class="fa-solid fa-truck-ramp-box fs-5"></i>
                        </span>
                        <span class="badge bg-light text-secondary rounded-pill small">{{ __('dashboard.integrated_badge') }}</span>
                    </div>
                    <h3 class="fw-bold mb-1 text-dark fs-4">{{ $companies->count() }}</h3>
                    <p class="text-muted small mb-0 fw-semibold">{{ __('dashboard.total_integrated_companies') }}</p>
                </div>
            </div>
        </div>

        <!-- 2. Active Services -->
        <div class="col-6 col-md-4">
            <div class="card border-0 shadow-sm rounded-4 h-100 bg-white hover-lift transition-all">
                <div class="card-body p-3.5">
                    <div class="d-flex align-items-center justify-content-between mb-3">
                        <span class="avatar avatar-md rounded-3 bg-success-subtle text-success fw-bold">
                            <i class="fa-solid fa-circle-check fs-5"></i>
                        </span>
                        <span class="badge bg-success-subtle text-success rounded-pill small">{{ __('dashboard.active') }}</span>
                    </div>
                    <h3 class="fw-bold mb-1 text-dark fs-4">{{ $companies->where('status', 'active')->count() }}</h3>
                    <p class="text-muted small mb-0 fw-semibold">{{ __('dashboard.active_shipping_services') }}</p>
                </div>
            </div>
        </div>

        <!-- 3. Available Gateways -->
        <div class="col-12 col-md-4">
            <div class="card border-0 shadow-sm rounded-4 h-100 bg-white hover-lift transition-all">
                <div class="card-body p-3.5">
                    <div class="d-flex align-items-center justify-content-between mb-3">
                        <span class="avatar avatar-md rounded-3 bg-info-subtle text-info fw-bold">
                            <i class="fa-solid fa-plug-circle-check fs-5"></i>
                        </span>
                        <span class="badge bg-info-subtle text-info rounded-pill small">{{ __('dashboard.gateways_badge') }}</span>
                    </div>
                    <h3 class="fw-bold mb-1 text-dark fs-4">11</h3>
                    <p class="text-muted small mb-0 fw-semibold">{{ __('dashboard.available_courier_gateways') }}</p>
                </div>
            </div>
        </div>
    </div>

    <!-- Integrated Shipping Companies Section -->
    <div class="card border-0 shadow-sm rounded-4 overflow-hidden mb-4 bg-white">
        <div class="card-header bg-white border-0 py-3.5 px-3 px-md-4 d-flex flex-wrap align-items-center justify-content-between gap-2 border-bottom border-light">
            <div class="d-flex flex-wrap align-items-center gap-2">
                <span class="avatar avatar-md rounded-3 bg-plum-subtle text-plum fw-bold me-1" style="width: 38px; height: 38px; display: inline-flex; align-items: center; justify-content: center;">
                    <i class="fa-solid fa-boxes-packing fs-6"></i>
                </span>
                <h5 class="fw-bold mb-0 text-dark fs-6">{{ __('dashboard.connected_shipping_companies') }}</h5>
            </div>
            <button class="btn btn-sm btn-seller-primary rounded-3 px-3 py-1.5 fw-bold d-inline-flex align-items-center gap-1.5" data-bs-toggle="modal" data-bs-target="#ShippingCompaniesModal">
                <i class="fa-solid fa-plus"></i>
                <span>{{ __('dashboard.connect_new_company') }}</span>
            </button>
        </div>
        <div class="card-body p-3.5 p-md-4">
            <div class="row g-3">
                @if ($companies->count() > 0)
                    @foreach ($companies as $company)
                        @php
                            $companyData = json_decode($company->data);
                        @endphp
                        <div class="col-12 col-md-6 col-lg-4">
                            <div class="card integration-card h-100 shadow-sm rounded-4 position-relative border border-light-subtle bg-white hover-lift transition-all">
                                {{-- حالة التفعيل --}}
                                @if ($company->status == 'active')
                                    <span class="badge bg-success-subtle text-success border border-success position-absolute top-0 end-0 m-3 px-3 py-1.5 rounded-pill fw-bold small">
                                        <i class="fa-solid fa-circle-check me-1"></i>{{ __('dashboard.active') }}
                                    </span>
                                @else
                                    <span class="badge bg-secondary-subtle text-secondary border position-absolute top-0 end-0 m-3 px-3 py-1.5 rounded-pill fw-bold small">
                                        <i class="fa-solid fa-circle-pause me-1"></i>{{ __('dashboard.disabled') }}
                                    </span>
                                @endif

                                <div class="card-body text-center p-4">
                                    {{-- شعار الشركة --}}
                                    <div class="integration-icon mb-3 d-flex align-items-center justify-content-center p-2 rounded-3 bg-light" style="height: 70px;">
                                        <img src="{{ $companyData->logo ?? asset('default-logo.png') }}"
                                            alt="{{ $company->name }}" height="45" class="img-fluid object-fit-contain" style="max-height: 48px;">
                                    </div>

                                    {{-- اسم الشركة --}}
                                    <h5 class="card-title fw-bold text-dark mb-2 fs-5">{{ $company->name }}</h5>

                                    {{-- وصف --}}
                                    <p class="card-text text-muted small mb-4 leading-relaxed">
                                        {!! __('dashboard.push_orders_to_courier_desc', ['name' => '<strong class="text-plum">' . $company->name . '</strong>']) !!}
                                    </p>

                                    {{-- أدوات التحكم --}}
                                    <div class="d-flex justify-content-center align-items-center flex-wrap gap-2 pt-2 border-top border-light">
                                        {{-- مفتاح التفعيل --}}
                                        <div class="form-check form-switch bg-light px-3 py-1.5 rounded-3 d-inline-flex align-items-center mb-0">
                                            <input class="form-check-input toggle-shipping me-2 ms-0" type="checkbox"
                                                data-company-id="{{ $company->id }}"
                                                {{ $company->status == 'active' ? 'checked' : '' }}>
                                            <label class="form-check-label small fw-semibold text-secondary mb-0">{{ __('dashboard.enable_shipping') }}</label>
                                        </div>

                                        {{-- زر الإعدادات --}}
                                        <button class="btn btn-sm btn-outline-plum rounded-3 px-3 py-1.5 fw-semibold" data-bs-toggle="modal"
                                            data-bs-target="#{{ $company->name }}Modal">
                                            <i class="fa-solid fa-gear me-1"></i> {{ __('dashboard.settings') }}
                                        </button>

                                        {{-- زر الحذف --}}
                                        <form action="{{ route('seller.shipping-company.delete', $company->id) }}"
                                            method="POST" class="d-inline"
                                            onsubmit="return confirm('{{ __('dashboard.confirm_delete_shipping_company') }}')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit"
                                                class="btn btn-sm btn-outline-danger rounded-3 px-3 py-1.5 fw-semibold delete-shipping-btn">
                                                <i class="fa-solid fa-trash me-1"></i> {{ __('dashboard.delete') }}
                                            </button>
                                        </form>
                                    </div>
                                </div>
                            </div>
                        </div>
                    @endforeach
                @else
                    <div class="col-12">
                        <div class="card h-100 text-center p-5 shadow-sm border border-2 border-dashed rounded-4 bg-light-subtle">
                            <div class="card-body py-4">
                                <div class="integration-icon text-primary mb-3">
                                    <img src="{{ asset('asset/v1/users/dashboard/img/other/Delivery-1.png') }}"
                                        alt="delivery" height="80" class="img-fluid mb-2">
                                </div>

                                <h4 class="card-title fw-bold text-dark mb-2">{{ __('dashboard.no_shipping_companies_connected') }}</h4>
                                <p class="text-muted mb-4 max-w-md mx-auto fs-6">{{ __('dashboard.connect_courier_hint') }}</p>

                                <div class="d-flex justify-content-center">
                                    <button class="btn btn-seller-primary rounded-3 px-4 py-2.5 fw-bold shadow-sm d-inline-flex align-items-center gap-2" data-bs-toggle="modal"
                                        data-bs-target="#ShippingCompaniesModal">
                                        <i class="fa-solid fa-plus"></i>
                                        <span>{{ __('dashboard.add_new_shipping_company') }}</span>
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>

<!-- ==========================================
     START SHIPPING COMPANIES SELECTION MODAL
     ========================================== -->
<div class="modal fade" id="ShippingCompaniesModal" tabindex="-1" aria-labelledby="ShippingCompaniesModalLabel"
    aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content border-0 shadow-lg rounded-4 overflow-hidden">
            <div class="modal-header bg-seller-header py-3.5 px-4">
                <h5 class="modal-title fw-bold text-white fs-6" id="ShippingCompaniesModalLabel">
                    <i class="fa-solid fa-truck-ramp-box me-2"></i>{{ __('dashboard.connect_and_integrate_couriers') }}
                </h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body p-4">
                <p class="text-muted small mb-3">{{ __('dashboard.select_courier_to_connect_desc') }}</p>
                
                <div class="row g-3">
                    <!-- 1. YALIDINE -->
                    <div class="col-6 col-sm-4 col-md-3">
                        <div class="card h-100 border border-light-subtle rounded-3 text-center p-3 cursor-pointer hover-lift company-select-card"
                            data-bs-toggle="modal" data-bs-target="#YALIDINEModal">
                            <div class="d-flex align-items-center justify-content-center" style="height: 50px;">
                                <img src="https://i.imgur.com/LNDFb1h.png" alt="YALIDINE" class="img-fluid" style="max-height: 40px;" />
                            </div>
                            <span class="fw-bold text-dark small mt-2 d-block">Yalidine</span>
                        </div>
                    </div>

                    <!-- 2. Zrexpress -->
                    <div class="col-6 col-sm-4 col-md-3">
                        <div class="card h-100 border border-light-subtle rounded-3 text-center p-3 cursor-pointer hover-lift company-select-card"
                            data-bs-toggle="modal" data-bs-target="#ZrexpressModal">
                            <div class="d-flex align-items-center justify-content-center" style="height: 50px;">
                                <img src="https://i.imgur.com/eL1fmUM.jpeg" alt="Zrexpress" class="img-fluid" style="max-height: 40px;" />
                            </div>
                            <span class="fw-bold text-dark small mt-2 d-block">ZR Express</span>
                        </div>
                    </div>

                    <!-- 3. Ecotrack -->
                    <div class="col-6 col-sm-4 col-md-3">
                        <div class="card h-100 border border-light-subtle rounded-3 text-center p-3 cursor-pointer hover-lift company-select-card"
                            data-bs-toggle="modal" data-bs-target="#EcotrackModal">
                            <div class="d-flex align-items-center justify-content-center" style="height: 50px;">
                                <img src="https://i.imgur.com/aNXHaac.png" alt="Ecotrack" class="img-fluid" style="max-height: 40px;" />
                            </div>
                            <span class="fw-bold text-dark small mt-2 d-block">Ecotrack</span>
                        </div>
                    </div>

                    <!-- 4. Yalitec -->
                    <div class="col-6 col-sm-4 col-md-3">
                        <div class="card h-100 border border-light-subtle rounded-3 text-center p-3 cursor-pointer hover-lift company-select-card"
                            data-bs-toggle="modal" data-bs-target="#YalitecModal">
                            <div class="d-flex align-items-center justify-content-center" style="height: 50px;">
                                <img src="https://i.imgur.com/IsBfZGd.png" alt="Yalitec" class="img-fluid" style="max-height: 40px;" />
                            </div>
                            <span class="fw-bold text-dark small mt-2 d-block">Yalitec</span>
                        </div>
                    </div>

                    <!-- 5. MAYSTRO_DELIVERY -->
                    <div class="col-6 col-sm-4 col-md-3">
                        <div class="card h-100 border border-light-subtle rounded-3 text-center p-3 cursor-pointer hover-lift company-select-card"
                            data-bs-toggle="modal" data-bs-target="#MAYSTRO_DELIVERYModal">
                            <div class="d-flex align-items-center justify-content-center" style="height: 50px;">
                                <img src="https://i.imgur.com/Pjv1wp2.png" alt="MAYSTRO_DELIVERY" class="img-fluid" style="max-height: 40px;" />
                            </div>
                            <span class="fw-bold text-dark small mt-2 d-block">Maystro Delivery</span>
                        </div>
                    </div>

                    <!-- 6. ProColis -->
                    <div class="col-6 col-sm-4 col-md-3">
                        <div class="card h-100 border border-light-subtle rounded-3 text-center p-3 cursor-pointer hover-lift company-select-card"
                            data-bs-toggle="modal" data-bs-target="#ProColisModal">
                            <div class="d-flex align-items-center justify-content-center" style="height: 50px;">
                                <img src="https://i.imgur.com/DJqdUc3.png" alt="Procolis" class="img-fluid" style="max-height: 40px;" />
                            </div>
                            <span class="fw-bold text-dark small mt-2 d-block">ProColis</span>
                        </div>
                    </div>

                    <!-- 7. Noest -->
                    <div class="col-6 col-sm-4 col-md-3">
                        <div class="card h-100 border border-light-subtle rounded-3 text-center p-3 cursor-pointer hover-lift company-select-card"
                            data-bs-toggle="modal" data-bs-target="#NoestModal">
                            <div class="d-flex align-items-center justify-content-center" style="height: 50px;">
                                <img src="https://noest-dz.com/assets/img/logo_colors_new.png" alt="Noest" class="img-fluid" style="max-height: 40px;" />
                            </div>
                            <span class="fw-bold text-dark small mt-2 d-block">Noest</span>
                        </div>
                    </div>

                    <!-- 8. Expedigo -->
                    <div class="col-6 col-sm-4 col-md-3">
                        <div class="card h-100 border border-light-subtle rounded-3 text-center p-3 cursor-pointer hover-lift company-select-card"
                            data-bs-toggle="modal" data-bs-target="#ExpedigoModal">
                            <div class="d-flex align-items-center justify-content-center" style="height: 50px;">
                                <img src="https://i.imgur.com/P7Yma2X.png" alt="Expedigo" class="img-fluid" style="max-height: 40px;" />
                            </div>
                            <span class="fw-bold text-dark small mt-2 d-block">Expedigo</span>
                        </div>
                    </div>

                    <!-- 9. Elogistia -->
                    <div class="col-6 col-sm-4 col-md-3">
                        <div class="card h-100 border border-light-subtle rounded-3 text-center p-3 cursor-pointer hover-lift company-select-card"
                            data-bs-toggle="modal" data-bs-target="#ElogistiaModal">
                            <div class="d-flex align-items-center justify-content-center" style="height: 50px;">
                                <img src="https://i.imgur.com/aHASodC.png" alt="Elogistia" class="img-fluid" style="max-height: 40px;" />
                            </div>
                            <span class="fw-bold text-dark small mt-2 d-block">Elogistia</span>
                        </div>
                    </div>

                    <!-- 10. Guepex -->
                    <div class="col-6 col-sm-4 col-md-3">
                        <div class="card h-100 border border-light-subtle rounded-3 text-center p-3 cursor-pointer hover-lift company-select-card"
                            data-bs-toggle="modal" data-bs-target="#GuepexModal">
                            <div class="d-flex align-items-center justify-content-center" style="height: 50px;">
                                <img src="https://imgur.com/JkV2HXl.png" alt="Guepex" class="img-fluid" style="max-height: 40px;" />
                            </div>
                            <span class="fw-bold text-dark small mt-2 d-block">Guepex</span>
                        </div>
                    </div>

                    <!-- 11. DHD -->
                    <div class="col-6 col-sm-4 col-md-3">
                        <div class="card h-100 border border-light-subtle rounded-3 text-center p-3 cursor-pointer hover-lift company-select-card"
                            data-bs-toggle="modal" data-bs-target="#DHDModal">
                            <div class="d-flex align-items-center justify-content-center" style="height: 50px;">
                                <img src="https://i.imgur.com/PrM01pT.png" alt="DHD" class="img-fluid" style="max-height: 40px;" />
                            </div>
                            <span class="fw-bold text-dark small mt-2 d-block">DHD Express</span>
                        </div>
                    </div>
                </div>
            </div>
            <div class="modal-footer bg-light border-0 py-3 px-4">
                <button type="button" class="btn btn-light rounded-3 px-4 fw-semibold" data-bs-dismiss="modal">{{ __('dashboard.close') }}</button>
            </div>
        </div>
    </div>
</div>
<!-- END SHIPPING COMPANIES SELECTION MODAL -->


<!-- Start Yalidin Modal -->
<div class="modal fade" id="YALIDINEModal" tabindex="-1" aria-labelledby="YALIDINEModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow-lg rounded-4 overflow-hidden">
            <form id="YALIDINEForm">
                @csrf
                <input type="hidden" name="name" value="YALIDINE">

                <div class="modal-header bg-seller-header py-3.5 px-4">
                    <h5 class="modal-title fw-bold text-white fs-6">
                        <i class="fa-solid fa-plug me-2"></i>{{ __('dashboard.connect_courier_prefix') }} Yalidine Express
                    </h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>

                <div class="modal-body p-4">
                    <div class="mb-4 text-center p-3 rounded-3 bg-light border">
                        <img src="https://i.imgur.com/LNDFb1h.png" alt="yalidine" height="45" class="img-fluid" />
                    </div>

                    <div class="mb-3">
                        <label for="yl-wilaya" class="form-label fw-semibold text-secondary small">{{ __('dashboard.origin_shipping_wilaya') }}:</label>
                        <input type="text" class="form-control rounded-3 shadow-none" id="yl-wilaya" name="wilaya"
                            value="{{ old('wilaya', isset($yalidin) && $yalidin->count() ? json_decode($yalidin->data)->wilaya : '') }}" placeholder="{{ __('dashboard.example_alger') }}">
                        <div class="invalid-feedback" id="error-yl-wilaya"></div>
                    </div>

                    <div class="mb-3">
                        <label for="yl-api_id" class="form-label fw-semibold text-secondary small">API ID:</label>
                        <input type="text" class="form-control rounded-3 shadow-none font-monospace" id="yl-api_id" name="api_id"
                            value="{{ old('api_id', isset($yalidin) && $yalidin->count() ? json_decode($yalidin->data)->api_id : '') }}" placeholder="{{ __('dashboard.enter_yalidine_api_id') }}">
                        <div class="invalid-feedback" id="error-yl-api_id"></div>
                    </div>

                    <div class="mb-3">
                        <label for="yl-api_token" class="form-label fw-semibold text-secondary small">API TOKEN:</label>
                        <input type="text" class="form-control rounded-3 shadow-none font-monospace" id="yl-api_token" name="api_token"
                            value="{{ old('api_token', isset($yalidin) && $yalidin->count() ? json_decode($yalidin->data)->api_token : '') }}" placeholder="{{ __('dashboard.enter_yalidine_api_token') }}">
                        <div class="invalid-feedback" id="error-yl-api_token"></div>
                    </div>
                </div>

                <div class="modal-footer bg-light border-0 py-3 px-4">
                    <button type="button" class="btn btn-outline-success rounded-3 px-3 fw-bold" id="testYalidineConnection">
                        <i class="fa-solid fa-wifi me-1"></i>{{ __('dashboard.test_connection') }}
                    </button>
                    <button type="button" class="btn btn-light rounded-3 px-3 fw-semibold" data-bs-dismiss="modal">{{ __('dashboard.close') }}</button>
                    <button type="submit" class="btn btn-seller-primary rounded-3 px-4 fw-bold shadow-sm">
                        <i class="fa-solid fa-save me-1"></i>{{ __('dashboard.save_data') }}
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
<!-- End Yalidin Modal -->

<!-- Start ZRexpress Modal -->
<div class="modal fade" id="ZrexpressModal" tabindex="-1" aria-labelledby="ZrexpressModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow-lg rounded-4 overflow-hidden">
            <form id="zrexpressForm">
                @csrf
                <input type="hidden" name="name" value="Zrexpress">

                <div class="modal-header bg-seller-header py-3.5 px-4">
                    <h5 class="modal-title fw-bold text-white fs-6">
                        <i class="fa-solid fa-plug me-2"></i>{{ __('dashboard.connect_courier_prefix') }} ZR Express
                    </h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>

                <div class="modal-body p-4">
                    <div class="mb-4 text-center p-3 rounded-3 bg-light border">
                        <img src="https://i.imgur.com/eL1fmUM.jpeg" alt="zrexpress" height="45" class="img-fluid" />
                    </div>

                    <div class="mb-3">
                        <label for="zr-token" class="form-label fw-semibold text-secondary small">{{ __('dashboard.token_key') }}:</label>
                        <input type="text" class="form-control rounded-3 shadow-none font-monospace" id="zr-token" name="token"
                            value="{{ old('token', isset($zrexpress) && $zrexpress->count() ? json_decode($zrexpress->data)->token : '') }}" placeholder="{{ __('dashboard.enter_token') }}">
                        <div class="invalid-feedback" id="error-zr-token"></div>
                    </div>

                    <div class="mb-3">
                        <label for="zr-cle" class="form-label fw-semibold text-secondary small">{{ __('dashboard.cle_secret') }}:</label>
                        <input type="text" class="form-control rounded-3 shadow-none font-monospace" id="zr-cle" name="cle"
                            value="{{ old('cle', isset($zrexpress) && $zrexpress->count() ? json_decode($zrexpress->data)->cle : '') }}" placeholder="{{ __('dashboard.enter_cle') }}">
                        <div class="invalid-feedback" id="error-zr-cle"></div>
                    </div>
                </div>

                <div class="modal-footer bg-light border-0 py-3 px-4">
                    <button type="button" class="btn btn-light rounded-3 px-3 fw-semibold" data-bs-dismiss="modal">{{ __('dashboard.close') }}</button>
                    <button type="submit" class="btn btn-seller-primary rounded-3 px-4 fw-bold shadow-sm">
                        <i class="fa-solid fa-save me-1"></i>{{ __('dashboard.save_data') }}
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
<!-- End ZRexpress Modal -->

<!-- Start Ecotrack Modal -->
<div class="modal fade" id="EcotrackModal" tabindex="-1" aria-labelledby="EcotrackModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow-lg rounded-4 overflow-hidden">
            <div class="modal-header bg-seller-header py-3.5 px-4">
                <h5 class="modal-title fw-bold text-white fs-6"><i class="fa-solid fa-plug me-2"></i>{{ __('dashboard.connect_courier_prefix') }} Ecotrack</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body p-4">
                <form action="" method="post">
                    <div class="mb-4 text-center p-3 rounded-3 bg-light border">
                        <img src="https://i.imgur.com/aNXHaac.png" alt="Ecotrack" height="45" class="img-fluid" />
                    </div>
                    <div class="mb-3">
                        <label for="ec-wilaya" class="form-label fw-semibold text-secondary small">{{ __('dashboard.origin_wilaya') }}:</label>
                        <input type="text" class="form-control rounded-3 shadow-none" id="ec-wilaya" name="wilaya">
                    </div>
                    <div class="mb-3">
                        <label for="ec-api_id" class="form-label fw-semibold text-secondary small">API ID:</label>
                        <input type="text" class="form-control rounded-3 shadow-none font-monospace" id="ec-api_id" name="api_id">
                    </div>
                    <div class="mb-3">
                        <label for="ec-api_token" class="form-label fw-semibold text-secondary small">API TOKEN:</label>
                        <input type="text" class="form-control rounded-3 shadow-none font-monospace" id="ec-api_token" name="api_token">
                    </div>
                </form>
            </div>
            <div class="modal-footer bg-light border-0 py-3 px-4">
                <button type="button" class="btn btn-light rounded-3 px-3 fw-semibold" data-bs-dismiss="modal">{{ __('dashboard.close') }}</button>
                <button type="button" class="btn btn-seller-primary rounded-3 px-4 fw-bold shadow-sm">{{ __('dashboard.save') }}</button>
            </div>
        </div>
    </div>
</div>
<!-- End Ecotrack Modal -->

<!-- Start Yalitec Modal -->
<div class="modal fade" id="YalitecModal" tabindex="-1" aria-labelledby="YalitecModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow-lg rounded-4 overflow-hidden">
            <div class="modal-header bg-seller-header py-3.5 px-4">
                <h5 class="modal-title fw-bold text-white fs-6"><i class="fa-solid fa-plug me-2"></i>{{ __('dashboard.connect_courier_prefix') }} Yalitec</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body p-4">
                <form action="" method="post">
                    <div class="mb-4 text-center p-3 rounded-3 bg-light border">
                        <img src="https://i.imgur.com/IsBfZGd.png" alt="Yalitec" height="45" class="img-fluid" />
                    </div>
                    <div class="mb-3">
                        <label for="yt-wilaya" class="form-label fw-semibold text-secondary small">{{ __('dashboard.origin_wilaya') }}:</label>
                        <input type="text" class="form-control rounded-3 shadow-none" id="yt-wilaya" name="wilaya">
                    </div>
                    <div class="mb-3">
                        <label for="yt-api_id" class="form-label fw-semibold text-secondary small">API ID:</label>
                        <input type="text" class="form-control rounded-3 shadow-none font-monospace" id="yt-api_id" name="api_id">
                    </div>
                    <div class="mb-3">
                        <label for="yt-api_token" class="form-label fw-semibold text-secondary small">API TOKEN:</label>
                        <input type="text" class="form-control rounded-3 shadow-none font-monospace" id="yt-api_token" name="api_token">
                    </div>
                </form>
            </div>
            <div class="modal-footer bg-light border-0 py-3 px-4">
                <button type="button" class="btn btn-light rounded-3 px-3 fw-semibold" data-bs-dismiss="modal">{{ __('dashboard.close') }}</button>
                <button type="button" class="btn btn-seller-primary rounded-3 px-4 fw-bold shadow-sm">{{ __('dashboard.save') }}</button>
            </div>
        </div>
    </div>
</div>
<!-- End Yalitec Modal -->

<!-- Start MAYSTRO_DELIVERY Modal -->
<div class="modal fade" id="MAYSTRO_DELIVERYModal" tabindex="-1" aria-labelledby="MAYSTRO_DELIVERYModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow-lg rounded-4 overflow-hidden">
            <form id="MAYSTRO_DELIVERYForm">
                @csrf
                <input type="hidden" name="name" value="MAYSTRO_DELIVERY">

                <div class="modal-header bg-seller-header py-3.5 px-4">
                    <h5 class="modal-title fw-bold text-white fs-6">
                        <i class="fa-solid fa-plug me-2"></i>{{ __('dashboard.connect_courier_prefix') }} Maystro Delivery
                    </h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>

                <div class="modal-body p-4">
                    <div class="mb-4 text-center p-3 rounded-3 bg-light border">
                        <img src="https://i.imgur.com/Pjv1wp2.png" alt="MAYSTRO_DELIVERY" height="45" class="img-fluid" />
                    </div>

                    <div class="mb-3">
                        <label for="api_id" class="form-label fw-semibold text-secondary small">API ID:</label>
                        <input type="text" class="form-control rounded-3 shadow-none font-monospace" id="api_id" name="id"
                            value="{{ old('id', isset($maystro) && $maystro->count() ? json_decode($maystro->data)->id : '') }}" placeholder="{{ __('dashboard.enter_api_id') }}">
                    </div>

                    <div class="mb-3">
                        <label for="api_token" class="form-label fw-semibold text-secondary small">API KEY:</label>
                        <input type="text" class="form-control rounded-3 shadow-none font-monospace" id="api_token" name="key"
                            value="{{ old('key', isset($maystro) && $maystro->count() ? json_decode($maystro->data)->key : '') }}" placeholder="{{ __('dashboard.enter_api_key') }}">
                    </div>
                </div>

                <div class="modal-footer bg-light border-0 py-3 px-4">
                    <button type="button" class="btn btn-outline-success rounded-3 px-3 fw-bold" id="testMAYSTRO_DELIVERYConnection">
                        <i class="fa-solid fa-wifi me-1"></i>{{ __('dashboard.test_connection') }}
                    </button>
                    <button type="button" class="btn btn-light rounded-3 px-3 fw-semibold" data-bs-dismiss="modal">{{ __('dashboard.close') }}</button>
                    <button type="submit" class="btn btn-seller-primary rounded-3 px-4 fw-bold shadow-sm">
                        <i class="fa-solid fa-save me-1"></i>{{ __('dashboard.save_data') }}
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
<!-- End MAYSTRO_DELIVERY Modal -->

<!-- Start ProColis Modal -->
<div class="modal fade" id="ProColisModal" tabindex="-1" aria-labelledby="ProColisModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow-lg rounded-4 overflow-hidden">
            <div class="modal-header bg-seller-header py-3.5 px-4">
                <h5 class="modal-title fw-bold text-white fs-6"><i class="fa-solid fa-plug me-2"></i>{{ __('dashboard.connect_courier_prefix') }} ProColis</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body p-4">
                <form action="" method="post">
                    <div class="mb-4 text-center p-3 rounded-3 bg-light border">
                        <img src="https://i.imgur.com/DJqdUc3.png" alt="ProColis" height="45" class="img-fluid" />
                    </div>
                    <div class="mb-3">
                        <label for="pc-wilaya" class="form-label fw-semibold text-secondary small">{{ __('dashboard.origin_wilaya') }}:</label>
                        <input type="text" class="form-control rounded-3 shadow-none" id="pc-wilaya" name="wilaya">
                    </div>
                    <div class="mb-3">
                        <label for="pc-api_id" class="form-label fw-semibold text-secondary small">API ID:</label>
                        <input type="text" class="form-control rounded-3 shadow-none font-monospace" id="pc-api_id" name="api_id">
                    </div>
                    <div class="mb-3">
                        <label for="pc-api_token" class="form-label fw-semibold text-secondary small">API TOKEN:</label>
                        <input type="text" class="form-control rounded-3 shadow-none font-monospace" id="pc-api_token" name="api_token">
                    </div>
                </form>
            </div>
            <div class="modal-footer bg-light border-0 py-3 px-4">
                <button type="button" class="btn btn-light rounded-3 px-3 fw-semibold" data-bs-dismiss="modal">{{ __('dashboard.close') }}</button>
                <button type="button" class="btn btn-seller-primary rounded-3 px-4 fw-bold shadow-sm">{{ __('dashboard.save') }}</button>
            </div>
        </div>
    </div>
</div>
<!-- End ProColis Modal -->

<!-- Start Noest Modal -->
<div class="modal fade" id="NoestModal" tabindex="-1" aria-labelledby="NoestModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow-lg rounded-4 overflow-hidden">
            <div class="modal-header bg-seller-header py-3.5 px-4">
                <h5 class="modal-title fw-bold text-white fs-6"><i class="fa-solid fa-plug me-2"></i>{{ __('dashboard.connect_courier_prefix') }} Noest</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body p-4">
                <form action="" method="post">
                    <div class="mb-4 text-center p-3 rounded-3 bg-light border">
                        <img src="https://noest-dz.com/assets/img/logo_colors_new.png" alt="Noest" height="45" class="img-fluid" />
                    </div>
                    <div class="mb-3">
                        <label for="no-wilaya" class="form-label fw-semibold text-secondary small">{{ __('dashboard.origin_wilaya') }}:</label>
                        <input type="text" class="form-control rounded-3 shadow-none" id="no-wilaya" name="wilaya">
                    </div>
                    <div class="mb-3">
                        <label for="no-api_id" class="form-label fw-semibold text-secondary small">API ID:</label>
                        <input type="text" class="form-control rounded-3 shadow-none font-monospace" id="no-api_id" name="api_id">
                    </div>
                    <div class="mb-3">
                        <label for="no-api_token" class="form-label fw-semibold text-secondary small">API TOKEN:</label>
                        <input type="text" class="form-control rounded-3 shadow-none font-monospace" id="no-api_token" name="api_token">
                    </div>
                </form>
            </div>
            <div class="modal-footer bg-light border-0 py-3 px-4">
                <button type="button" class="btn btn-light rounded-3 px-3 fw-semibold" data-bs-dismiss="modal">{{ __('dashboard.close') }}</button>
                <button type="button" class="btn btn-seller-primary rounded-3 px-4 fw-bold shadow-sm">{{ __('dashboard.save') }}</button>
            </div>
        </div>
    </div>
</div>
<!-- End Noest Modal -->

<!-- Start Expedigo Modal -->
<div class="modal fade" id="ExpedigoModal" tabindex="-1" aria-labelledby="ExpedigoModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow-lg rounded-4 overflow-hidden">
            <div class="modal-header bg-seller-header py-3.5 px-4">
                <h5 class="modal-title fw-bold text-white fs-6"><i class="fa-solid fa-plug me-2"></i>{{ __('dashboard.connect_courier_prefix') }} Expedigo</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body p-4">
                <form action="" method="post">
                    <div class="mb-4 text-center p-3 rounded-3 bg-light border">
                        <img src="https://i.imgur.com/P7Yma2X.png" alt="Expedigo" height="45" class="img-fluid" />
                    </div>
                    <div class="mb-3">
                        <label for="ex-wilaya" class="form-label fw-semibold text-secondary small">{{ __('dashboard.origin_wilaya') }}:</label>
                        <input type="text" class="form-control rounded-3 shadow-none" id="ex-wilaya" name="wilaya">
                    </div>
                    <div class="mb-3">
                        <label for="ex-api_id" class="form-label fw-semibold text-secondary small">API ID:</label>
                        <input type="text" class="form-control rounded-3 shadow-none font-monospace" id="ex-api_id" name="api_id">
                    </div>
                    <div class="mb-3">
                        <label for="ex-api_token" class="form-label fw-semibold text-secondary small">API TOKEN:</label>
                        <input type="text" class="form-control rounded-3 shadow-none font-monospace" id="ex-api_token" name="api_token">
                    </div>
                </form>
            </div>
            <div class="modal-footer bg-light border-0 py-3 px-4">
                <button type="button" class="btn btn-light rounded-3 px-3 fw-semibold" data-bs-dismiss="modal">{{ __('dashboard.close') }}</button>
                <button type="button" class="btn btn-seller-primary rounded-3 px-4 fw-bold shadow-sm">{{ __('dashboard.save') }}</button>
            </div>
        </div>
    </div>
</div>
<!-- End Expedigo Modal -->

<!-- Start Elogistia Modal -->
<div class="modal fade" id="ElogistiaModal" tabindex="-1" aria-labelledby="ElogistiaModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow-lg rounded-4 overflow-hidden">
            <div class="modal-header bg-seller-header py-3.5 px-4">
                <h5 class="modal-title fw-bold text-white fs-6"><i class="fa-solid fa-plug me-2"></i>{{ __('dashboard.connect_courier_prefix') }} Elogistia</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body p-4">
                <form action="" method="post">
                    <div class="mb-4 text-center p-3 rounded-3 bg-light border">
                        <img src="https://i.imgur.com/aHASodC.png" alt="Elogistia" height="45" class="img-fluid" />
                    </div>
                    <div class="mb-3">
                        <label for="el-wilaya" class="form-label fw-semibold text-secondary small">{{ __('dashboard.origin_wilaya') }}:</label>
                        <input type="text" class="form-control rounded-3 shadow-none" id="el-wilaya" name="wilaya">
                    </div>
                    <div class="mb-3">
                        <label for="el-api_id" class="form-label fw-semibold text-secondary small">API ID:</label>
                        <input type="text" class="form-control rounded-3 shadow-none font-monospace" id="el-api_id" name="api_id">
                    </div>
                    <div class="mb-3">
                        <label for="el-api_token" class="form-label fw-semibold text-secondary small">API TOKEN:</label>
                        <input type="text" class="form-control rounded-3 shadow-none font-monospace" id="el-api_token" name="api_token">
                    </div>
                </form>
            </div>
            <div class="modal-footer bg-light border-0 py-3 px-4">
                <button type="button" class="btn btn-light rounded-3 px-3 fw-semibold" data-bs-dismiss="modal">{{ __('dashboard.close') }}</button>
                <button type="button" class="btn btn-seller-primary rounded-3 px-4 fw-bold shadow-sm">{{ __('dashboard.save') }}</button>
            </div>
        </div>
    </div>
</div>
<!-- End Elogistia Modal -->

<!-- Start Guepex Modal -->
<div class="modal fade" id="GuepexModal" tabindex="-1" aria-labelledby="GuepexModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow-lg rounded-4 overflow-hidden">
            <div class="modal-header bg-seller-header py-3.5 px-4">
                <h5 class="modal-title fw-bold text-white fs-6"><i class="fa-solid fa-plug me-2"></i>{{ __('dashboard.connect_courier_prefix') }} Guepex</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body p-4">
                <form action="" method="post">
                    <div class="mb-4 text-center p-3 rounded-3 bg-light border">
                        <img src="https://www.guepex.com/assets/images/logo/logo-dark.webp" alt="Guepex" height="45" class="img-fluid" />
                    </div>
                    <div class="mb-3">
                        <label for="gu-wilaya" class="form-label fw-semibold text-secondary small">{{ __('dashboard.origin_wilaya') }}:</label>
                        <input type="text" class="form-control rounded-3 shadow-none" id="gu-wilaya" name="wilaya">
                    </div>
                    <div class="mb-3">
                        <label for="gu-api_id" class="form-label fw-semibold text-secondary small">API ID:</label>
                        <input type="text" class="form-control rounded-3 shadow-none font-monospace" id="gu-api_id" name="api_id">
                    </div>
                    <div class="mb-3">
                        <label for="gu-api_token" class="form-label fw-semibold text-secondary small">API TOKEN:</label>
                        <input type="text" class="form-control rounded-3 shadow-none font-monospace" id="gu-api_token" name="api_token">
                    </div>
                </form>
            </div>
            <div class="modal-footer bg-light border-0 py-3 px-4">
                <button type="button" class="btn btn-light rounded-3 px-3 fw-semibold" data-bs-dismiss="modal">{{ __('dashboard.close') }}</button>
                <button type="button" class="btn btn-seller-primary rounded-3 px-4 fw-bold shadow-sm">{{ __('dashboard.save') }}</button>
            </div>
        </div>
    </div>
</div>
<!-- End Guepex Modal -->

<!-- Start DHD Modal -->
<div class="modal fade" id="DHDModal" tabindex="-1" aria-labelledby="DHDModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow-lg rounded-4 overflow-hidden">
            <form id="dhdForm">
                @csrf
                <input type="hidden" name="name" value="DHD">

                <div class="modal-header bg-seller-header py-3.5 px-4">
                    <h5 class="modal-title fw-bold text-white fs-6">
                        <i class="fa-solid fa-plug me-2"></i>{{ __('dashboard.connect_courier_prefix') }} DHD Express
                    </h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>

                <div class="modal-body p-4">
                    <div class="mb-4 text-center p-3 rounded-3 bg-light border">
                        <img src="https://i.imgur.com/PrM01pT.png" alt="DHD" height="45" class="img-fluid" />
                    </div>

                    <div class="mb-3">
                        <label for="dhd-token" class="form-label fw-semibold text-secondary small">{{ __('dashboard.api_token') }}:</label>
                        <input type="text" class="form-control rounded-3 shadow-none font-monospace" id="dhd-token" name="token"
                            value="{{ old('token', isset($dhd) && $dhd->count() ? json_decode($dhd->data)->token : '') }}" placeholder="{{ __('dashboard.enter_api_token') }}">
                    </div>
                </div>

                <div class="modal-footer bg-light border-0 py-3 px-4">
                    <button type="button" class="btn btn-outline-success rounded-3 px-3 fw-bold" id="testDHDConnection">
                        <i class="fa-solid fa-wifi me-1"></i>{{ __('dashboard.test_connection') }}
                    </button>
                    <button type="button" class="btn btn-light rounded-3 px-3 fw-semibold" data-bs-dismiss="modal">{{ __('dashboard.close') }}</button>
                    <button type="submit" class="btn btn-seller-primary rounded-3 px-4 fw-bold shadow-sm">
                        <i class="fa-solid fa-save me-1"></i>{{ __('dashboard.save_data') }}
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
<!-- End DHD Modal -->

<style>
    /* Shipping Hero Banner (Certified Ideal Hero Pattern - Seller) */
    .shipping-hero-banner {
        background: linear-gradient(135deg, #42042d 0%, #680847 48%, #8e0b62 100%);
        border-radius: 1.25rem;
        color: #ffffff;
        position: relative;
        overflow: hidden;
        box-shadow: 0 10px 30px rgba(91, 7, 62, 0.22);
        padding: 2.25rem 2rem;
        margin-bottom: 2rem;
    }

    .shipping-hero-banner::before {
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

    .shipping-hero-banner::after {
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

    @media (max-width: 991.98px) {
        .shipping-hero-banner {
            padding: 1.75rem 1.5rem;
        }
    }

    @media (max-width: 767.98px) {
        .shipping-hero-banner {
            padding: 1.35rem 1.15rem;
            border-radius: 1rem;
            margin-bottom: 1.5rem;
        }
    }

    .bg-plum-subtle {
        background-color: rgba(164, 12, 114, 0.1);
    }

    .border-plum-subtle {
        border-color: rgba(164, 12, 114, 0.25) !important;
    }

    .text-plum {
        color: #a40c72 !important;
    }

    .bg-seller-header {
        background: linear-gradient(135deg, #5b073e 0%, #a40c72 50%, #be0681 100%) !important;
        color: #ffffff !important;
    }

    .btn-seller-primary {
        background: linear-gradient(135deg, #a40c72 0%, #790b54 100%) !important;
        color: #ffffff !important;
        border: none !important;
    }

    .btn-seller-primary:hover {
        background: linear-gradient(135deg, #790b54 0%, #5b073e 100%) !important;
        color: #ffffff !important;
    }

    .btn-outline-plum {
        color: #a40c72 !important;
        border-color: #a40c72 !important;
    }

    .btn-outline-plum:hover {
        background-color: #a40c72 !important;
        color: #ffffff !important;
    }

    .hover-lift {
        transition: transform 0.2s ease, box-shadow 0.2s ease;
    }

    .hover-lift:hover {
        transform: translateY(-4px);
        box-shadow: 0 10px 20px rgba(0, 0, 0, 0.08) !important;
    }

    .company-select-card {
        transition: border-color 0.2s ease, transform 0.2s ease;
    }

    .company-select-card:hover {
        border-color: #a40c72 !important;
        background-color: rgba(164, 12, 114, 0.02);
    }

    .avatar-md {
        width: 48px;
        height: 48px;
        display: flex;
        align-items: center;
        justify-content: center;
    }

    .cursor-pointer {
        cursor: pointer;
    }

    @media (max-width: 1024.98px) {
        .mobile-header-stack {
            flex-direction: column !important;
            align-items: flex-start !important;
            gap: 1rem !important;
        }
    }
</style>
