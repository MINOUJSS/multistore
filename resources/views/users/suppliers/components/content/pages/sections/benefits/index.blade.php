<style>
/* ================= SUPPLIER BENEFITS PAGE MODERN STYLES ================= */
.text-navy {
    color: #2563eb !important;
}

.bg-supplier-gradient {
    background: linear-gradient(135deg, #0f172a 0%, #1e293b 50%, #2563eb 100%) !important;
}

.btn-supplier-primary {
    background: linear-gradient(135deg, #0f172a 0%, #2563eb 100%);
    color: #ffffff;
    border: none;
    transition: all 0.25s ease;
}

.btn-supplier-primary:hover {
    background: linear-gradient(135deg, #090e1a 0%, #1d4ed8 100%);
    color: #ffffff;
    transform: translateY(-1px);
    box-shadow: 0 4px 12px rgba(37, 99, 235, 0.25);
}

.icon-preview-box {
    width: 44px;
    height: 44px;
    background: rgba(37, 99, 235, 0.08);
    color: #2563eb;
    border-radius: 12px;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    font-size: 1.25rem;
    transition: all 0.2s ease;
}

.icon-preview-box:hover {
    background: #2563eb;
    color: #ffffff;
    transform: scale(1.08);
}

.table > :not(caption) > * > * {
    padding: 0.95rem 1rem;
    vertical-align: middle;
}

.btn-circle {
    width: 34px;
    height: 34px;
    padding: 0;
    border-radius: 50%;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    font-size: 0.825rem;
    transition: all 0.2s ease;
}

.btn-circle:hover {
    transform: scale(1.1);
}

/* ================= TABLE RESPONSIVE CONTAINMENT ================= */
.card-body .table-responsive {
    width: 100% !important;
    max-width: 100% !important;
    overflow-x: auto !important;
    -webkit-overflow-scrolling: touch;
}

.pagination {
    flex-wrap: wrap !important;
    justify-content: center !important;
    margin-bottom: 0 !important;
    gap: 4px;
}

.pagination .page-item .page-link {
    font-size: 0.85rem;
    padding: 0.35rem 0.65rem;
    border-radius: 6px !important;
}

/* ================= RESPONSIVE ADJUSTMENTS ================= */
.benefits-hero-banner {
    background: linear-gradient(135deg, #0f172a 0%, #1e293b 50%, #2563eb 100%);
    border-radius: 1.25rem;
    color: #ffffff;
    position: relative;
    overflow: hidden;
    box-shadow: 0 10px 30px rgba(15, 23, 42, 0.22);
    padding: 2.25rem 2rem;
    margin-bottom: 1.75rem;
}

.benefits-hero-banner::before {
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

.benefits-hero-banner::after {
    content: '';
    position: absolute;
    width: 280px;
    height: 280px;
    background: radial-gradient(circle, rgba(37, 99, 235, 0.22) 0%, rgba(255, 255, 255, 0) 70%);
    bottom: -90px;
    right: -60px;
    border-radius: 50%;
    pointer-events: none;
}

@media (max-width: 991.98px) {
    .benefits-hero-banner {
        padding: 1.75rem 1.5rem;
    }
}

@media (max-width: 767.98px) {
    .benefits-hero-banner {
        padding: 1.35rem 1.15rem;
        border-radius: 1rem;
        margin-bottom: 1.5rem;
    }
    .card-header-actions {
        flex-direction: column;
        align-items: stretch !important;
        gap: 0.75rem;
    }
    .card-header-actions .btn {
        width: 100%;
    }
}

/* ================= PURE CSS RESPONSIVE TABLE CARD TRANSFORMATION (< 992px) ================= */
@media (max-width: 991.98px) {
    #elementsTable,
    #elementsTable tbody,
    #elementsTable tr,
    #elementsTable td {
        display: block;
        width: 100% !important;
        box-sizing: border-box;
    }

    #elementsTable thead {
        display: none !important;
    }

    #elementsTable tbody tr {
        background: #ffffff;
        border: 1px solid #e9ecef !important;
        border-radius: 14px;
        margin-bottom: 1.25rem;
        padding: 0.5rem 0.75rem;
        box-shadow: 0 4px 14px rgba(0, 0, 0, 0.03);
    }

    #elementsTable tbody td {
        display: flex;
        justify-content: space-between;
        align-items: center;
        padding: 0.65rem 0.75rem;
        border: none !important;
        border-bottom: 1px dashed #e9ecef !important;
        white-space: normal !important;
        text-align: left;
    }

    #elementsTable tbody td:last-child {
        border-bottom: none !important;
    }

    #elementsTable tbody td::before {
        content: attr(data-label);
        font-weight: 700;
        color: #495057;
        font-size: 0.85rem;
        margin-left: 1rem;
        flex-shrink: 0;
        text-align: right;
    }

    /* Empty state row on mobile */
    #elementsTable tbody td.empty-cell,
    #elementsTable tbody td[colspan] {
        display: block !important;
        text-align: center !important;
        border: none !important;
        padding: 2.5rem 1rem !important;
    }

    #elementsTable tbody td.empty-cell::before,
    #elementsTable tbody td[colspan]::before {
        display: none !important;
    }
}
</style>

<div class="container-fluid px-3 px-md-4 py-3">

    <!-- Dynamic Hero Welcome Banner -->
    <div class="benefits-hero-banner">
        <div class="row align-items-center position-relative" style="z-index: 2;">
            <div class="col-lg-8 mb-3 mb-lg-0">
                <div class="d-inline-flex flex-wrap align-items-center gap-2 px-3 py-1 rounded-pill bg-white text-dark small fw-semibold mb-3 shadow-sm">
                    <i class="fa-solid fa-truck-ramp-box text-navy"></i>
                    <span>{{ __('dashboard.wholesale_page_customization_badge') }}</span>
                    <span class="opacity-50">|</span>
                    <span class="text-muted fw-normal">{{ now()->locale(app()->getLocale())->translatedFormat('l, j F Y') }}</span>
                </div>
                <h1 class="fw-bold mb-2 text-white text-start fs-3 fs-md-2">
                    ⚙️ {{ __('dashboard.manage_wholesale_benefits_hero_title') }} {{ $benefit->title }}
                </h1>
                <p class="text-white-50 mb-0 fs-6 text-start" style="max-width: 580px; line-height: 1.6;">
                    {{ __('dashboard.manage_wholesale_benefits_hero_desc') }}
                </p>
            </div>
            <div class="col-lg-4 text-lg-end">
                <div class="d-flex flex-wrap gap-2 justify-content-lg-end">
                    <a href="{{ route('supplier.dashboard') }}"
                        class="btn btn-light text-dark fw-bold px-4 py-2 rounded-pill border-0 shadow-sm d-inline-flex align-items-center justify-content-center gap-2 w-100 w-lg-auto">
                        <i class="fas fa-arrow-right text-navy"></i>
                        <span>{{ __('dashboard.dashboard') }}</span>
                    </a>
                </div>
            </div>
        </div>
    </div>

    <!-- Section Overview & Status Card -->
    <div class="card border-0 shadow-sm rounded-4 mb-4 bg-white overflow-hidden">
        <div class="card-body p-4">
            <div class="row align-items-center gy-3">
                <div class="col-12 col-lg-7">
                    <div class="d-flex align-items-start gap-3">
                        <div class="rounded-3 d-flex align-items-center justify-content-center text-white flex-shrink-0 shadow-sm"
                            style="width: 50px; height: 50px; background: linear-gradient(135deg, #0f172a 0%, #2563eb 100%);">
                            <i class="fa-solid fa-layer-group fs-4"></i>
                        </div>
                        <div class="flex-grow-1">
                            <div class="d-flex align-items-center gap-2 flex-wrap mb-1">
                                <h4 class="fw-bold text-dark mb-0">{{ $benefit->title }}</h4>
                                @if ($benefit->status == 'active')
                                    <span class="badge bg-success-subtle text-success border border-success-subtle px-2.5 py-1 rounded-pill small fw-bold">
                                        <i class="fa-solid fa-circle-check me-1"></i> {{ __('dashboard.enabled_on_wholesale_store') }}
                                    </span>
                                @else
                                    <span class="badge bg-secondary-subtle text-muted border border-secondary-subtle px-2.5 py-1 rounded-pill small fw-bold">
                                        <i class="fa-solid fa-circle-xmark me-1"></i> {{ __('dashboard.disabled') }}
                                    </span>
                                @endif
                            </div>
                            <p class="text-muted small mb-0 lh-base">
                                {{ $benefit->description ?? __('dashboard.no_description_for_section') }}
                            </p>
                        </div>
                    </div>
                </div>

                <div class="col-12 col-lg-5">
                    <div class="d-flex align-items-center justify-content-lg-end gap-3 flex-wrap pt-2 pt-lg-0 border-top border-lg-0 border-light-subtle">
                        <!-- Edit Benefit Button -->
                        <button class="btn btn-outline-primary rounded-3 px-3 py-2 fw-semibold edit-benefit d-inline-flex align-items-center gap-1.5 shadow-none"
                            data-id="{{ $benefit->id }}">
                            <i class="fas fa-pen-to-square"></i>
                            <span>{{ __('dashboard.edit_section_details') }}</span>
                        </button>

                        <!-- Status Form -->
                        <form action="{{ route('supplier.benefits.updateStatus') }}" method="POST" class="d-inline-flex align-items-center gap-2 m-0">
                            @csrf
                            <input type="hidden" name="benefit_id" value="{{ $benefit->id }}">
                            <div class="form-check form-switch mb-0 d-flex align-items-center gap-2 p-0">
                                <input class="form-check-input cursor-pointer ms-0 me-2" type="checkbox" id="sluster_status" name="benefit_status"
                                    style="width: 2.75rem; height: 1.4rem;"
                                    @if ($benefit->status == 'active') checked @endif>
                                <label class="form-check-label fw-bold text-dark small cursor-pointer" for="sluster_status">
                                    {{ $benefit->status == 'active' ? __('dashboard.enable_section') : __('dashboard.disable_section') }}
                                </label>
                            </div>
                            <button type="submit" class="btn btn-supplier-primary btn-sm rounded-3 px-3 py-1.5 fw-bold shadow-sm">
                                <i class="fa-solid fa-check me-1"></i> {{ __('dashboard.save') }}
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Elements List Card -->
    <div class="card border-0 shadow-sm rounded-4 mb-4 bg-white overflow-hidden">
        <div class="card-header bg-white py-3.5 px-4 border-bottom border-light-subtle d-flex align-items-center justify-content-between flex-wrap gap-2 card-header-actions">
            <div class="d-flex align-items-center gap-2.5">
                <i class="fa-solid fa-list-check text-navy fs-5"></i>
                <h5 class="fw-bold mb-0 text-dark">{{ __('dashboard.wholesale_section_elements_title') }}</h5>
                <span class="badge bg-secondary-subtle text-secondary rounded-pill px-2.5 py-1 small fw-bold">
                    {{ count($benefits_elements) }} {{ __('dashboard.item_unit') }}
                </span>
            </div>
            <button id="addElementBtn" class="btn btn-supplier-primary px-3.5 py-2 rounded-3 fw-bold shadow-sm d-inline-flex align-items-center gap-2">
                <i class="fas fa-plus"></i>
                <span>{{ __('dashboard.add_new_item') }}</span>
            </button>
        </div>

        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0 text-nowrap" id="elementsTable">
                    <thead class="table-light text-muted small">
                        <tr>
                            <th class="ps-4" style="width: 60px;">#</th>
                            <th style="width: 80px;" class="text-center">{{ __('dashboard.icon') }}</th>
                            <th>{{ __('dashboard.title') }}</th>
                            <th>{{ __('dashboard.description') }}</th>
                            <th style="width: 100px;" class="text-center">{{ __('dashboard.display_order') }}</th>
                            <th style="width: 120px;" class="text-center pe-4">{{ __('dashboard.actions') }}</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($benefits_elements as $index => $element)
                            <tr>
                                <td class="ps-4 text-muted fw-bold small" data-label="#">
                                    {{ $index + 1 }}
                                </td>
                                <td class="text-center" data-label="{{ __('dashboard.icon') }}">
                                    <div class="icon-preview-box shadow-sm mx-auto">
                                        {!! $element->icon !!}
                                    </div>
                                </td>
                                <td data-label="{{ __('dashboard.title') }}">
                                    <span class="fw-bold text-dark fs-7 d-block">
                                        {{ Str::limit($element->title, 40) }}
                                    </span>
                                </td>
                                <td data-label="{{ __('dashboard.description') }}">
                                    <span class="text-muted small text-wrap d-block" style="max-width: 420px; line-height: 1.4;">
                                        {{ Str::limit($element->description, 70) }}
                                    </span>
                                </td>
                                <td class="text-center" data-label="{{ __('dashboard.display_order') }}">
                                    <span class="badge bg-light text-dark border px-2.5 py-1.5 rounded-pill font-monospace fw-bold">
                                        {{ $element->order }}
                                    </span>
                                </td>
                                <td class="text-center pe-4" data-label="{{ __('dashboard.actions') }}">
                                    <div class="d-inline-flex align-items-center gap-1.5">
                                        <button class="btn btn-circle btn-primary edit-element text-white shadow-sm"
                                            data-id="{{ $element->id }}" title="{{ __('dashboard.edit_item') }}">
                                            <i class="fas fa-edit"></i>
                                        </button>
                                        <button class="btn btn-circle btn-danger delete-element text-white shadow-sm"
                                            data-id="{{ $element->id }}" title="{{ __('dashboard.delete_item') }}">
                                            <i class="fas fa-trash"></i>
                                        </button>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="text-center py-5 empty-cell">
                                    <div class="d-flex flex-column align-items-center justify-content-center">
                                        <div class="rounded-circle bg-light d-flex align-items-center justify-content-center mb-3"
                                            style="width: 70px; height: 70px;">
                                            <i class="fa-solid fa-box-open text-muted fs-2"></i>
                                        </div>
                                        <h6 class="fw-bold text-dark mb-1">{{ __('dashboard.no_benefits_yet') }}</h6>
                                        <p class="text-muted small mb-3">{{ __('dashboard.no_wholesale_benefits_hint') }}</p>
                                    </div>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

{{-- ================= MODALS ================= --}}

<!-- Add Element Modal -->
<div class="modal fade" id="addElementModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content border-0 shadow-lg rounded-4 overflow-hidden">
            <div class="modal-header bg-supplier-gradient text-white py-3 px-4">
                <h5 class="modal-title fw-bold fs-6 d-flex align-items-center gap-2">
                    <i class="fa-solid fa-plus-circle"></i>
                    <span>{{ __('dashboard.add_new_item') }}</span>
                </h5>
                <button type="button" class="btn-close btn-close-white shadow-none" data-bs-dismiss="modal"
                    aria-label="Close"></button>
            </div>
            <form id="addElementForm" enctype="multipart/form-data">
                @csrf
                <div class="modal-body p-4">
                    <div class="form-group mb-3">
                        <label for="title" class="form-label fw-bold text-dark small">{{ __('dashboard.title') }} <span class="text-danger">*</span></label>
                        <input type="text" class="form-control rounded-3 py-2" id="title" name="title" placeholder="{{ __('dashboard.example_wholesale_pricing') }}" required>
                        <div class="invalid-feedback error-title"></div>
                    </div>

                    <div class="form-group mb-3">
                        <label for="description" class="form-label fw-bold text-dark small">{{ __('dashboard.description') }}</label>
                        <textarea class="form-control rounded-3" id="description" name="description" rows="3" placeholder="{{ __('dashboard.write_brief_benefit_details') }}"></textarea>
                        <div class="invalid-feedback error-description"></div>
                    </div>

                    <!-- Font Awesome Instructions Alert -->
                    <div class="alert alert-info border-0 shadow-sm rounded-3 p-3 mb-3 position-relative" style="background-color: #f0f7ff; border-right: 4px solid #0d6efd !important;">
                        <div class="d-flex align-items-start gap-2.5">
                            <div class="rounded-circle d-flex align-items-center justify-content-center flex-shrink-0 mt-0.5"
                                 style="width: 32px; height: 32px; background: rgba(13, 110, 253, 0.12); color: #0d6efd;">
                                <i class="fa-solid fa-circle-info fs-6"></i>
                            </div>
                            <div class="flex-grow-1">
                                <h6 class="fw-bold text-dark mb-1 fs-7">{{ __('dashboard.icon_guide_title') }}</h6>
                                <p class="text-muted small mb-2 lh-base">
                                    {!! __('dashboard.icon_guide_desc') !!}
                                </p>
                                <a href="https://fontawesome.com/search?o=r&m=free" target="_blank" rel="noopener noreferrer" 
                                   class="btn btn-sm btn-outline-primary fw-bold rounded-pill px-3 py-1 d-inline-flex align-items-center gap-1.5 shadow-none">
                                    <i class="fa-solid fa-arrow-up-right-from-square"></i>
                                    <span>{{ __('dashboard.browse_free_icons') }}</span>
                                </a>
                            </div>
                        </div>
                    </div>

                    <div class="form-group mb-3">
                        <label for="icon" class="form-label fw-bold text-dark small">{{ __('dashboard.icon_html_tag') }}</label>
                        <input type="text" class="form-control font-monospace rounded-3 py-2 text-start" id="icon" name="icon" placeholder='<i class="fa-solid fa-truck-fast"></i>' dir="ltr">
                        <div class="invalid-feedback error-icon"></div>
                    </div>

                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group mb-0">
                                <label for="order" class="form-label fw-bold text-dark small">{{ __('dashboard.display_order') }}</label>
                                <input type="number" class="form-control rounded-3 py-2" id="order" name="order"
                                    value="0" min="0">
                            </div>
                        </div>
                    </div>
                </div>
                <div class="modal-footer bg-light border-top-0 py-3 px-4">
                    <button type="button" class="btn btn-outline-secondary rounded-3 px-4" data-bs-dismiss="modal">{{ __('dashboard.cancel') }}</button>
                    <button type="submit" class="btn btn-supplier-primary rounded-3 px-4 fw-bold shadow-sm">{{ __('dashboard.save_item') }}</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Edit Element Modal -->
<div class="modal fade" id="editElementModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content border-0 shadow-lg rounded-4 overflow-hidden">
            <div class="modal-header bg-supplier-gradient text-white py-3 px-4">
                <h5 class="modal-title fw-bold fs-6 d-flex align-items-center gap-2">
                    <i class="fa-solid fa-pen-to-square"></i>
                    <span>{{ __('dashboard.edit_item') }}</span>
                </h5>
                <button type="button" class="btn-close btn-close-white shadow-none" data-bs-dismiss="modal"
                    aria-label="Close"></button>
            </div>
            <form id="editElementForm" enctype="multipart/form-data">
                @csrf
                @method('PUT')
                <input type="hidden" id="edit_element_id" name="id">
                <div class="modal-body p-4">
                    <div class="form-group mb-3">
                        <label for="edit_title" class="form-label fw-bold text-dark small">{{ __('dashboard.title') }} <span class="text-danger">*</span></label>
                        <input type="text" class="form-control rounded-3 py-2" id="edit_title" name="title" required>
                        <div class="invalid-feedback error-title"></div>
                    </div>

                    <div class="form-group mb-3">
                        <label for="edit_description" class="form-label fw-bold text-dark small">{{ __('dashboard.description') }}</label>
                        <textarea class="form-control rounded-3" id="edit_description" name="description" rows="3"></textarea>
                        <div class="invalid-feedback error-description"></div>
                    </div>

                    <!-- Font Awesome Instructions Alert -->
                    <div class="alert alert-info border-0 shadow-sm rounded-3 p-3 mb-3 position-relative" style="background-color: #f0f7ff; border-right: 4px solid #0d6efd !important;">
                        <div class="d-flex align-items-start gap-2.5">
                            <div class="rounded-circle d-flex align-items-center justify-content-center flex-shrink-0 mt-0.5"
                                 style="width: 32px; height: 32px; background: rgba(13, 110, 253, 0.12); color: #0d6efd;">
                                <i class="fa-solid fa-circle-info fs-6"></i>
                            </div>
                            <div class="flex-grow-1">
                                <h6 class="fw-bold text-dark mb-1 fs-7">{{ __('dashboard.icon_guide_title') }}</h6>
                                <p class="text-muted small mb-2 lh-base">
                                    {!! __('dashboard.icon_guide_desc') !!}
                                </p>
                                <a href="https://fontawesome.com/search?o=r&m=free" target="_blank" rel="noopener noreferrer" 
                                   class="btn btn-sm btn-outline-primary fw-bold rounded-pill px-3 py-1 d-inline-flex align-items-center gap-1.5 shadow-none">
                                    <i class="fa-solid fa-arrow-up-right-from-square"></i>
                                    <span>{{ __('dashboard.browse_free_icons') }}</span>
                                </a>
                            </div>
                        </div>
                    </div>

                    <div class="form-group mb-3">
                        <label for="edit_icon" class="form-label fw-bold text-dark small">{{ __('dashboard.icon_html_tag') }}</label>
                        <input type="text" class="form-control font-monospace rounded-3 py-2 text-start" id="edit_icon" name="icon" dir="ltr">
                        <div class="invalid-feedback error-icon"></div>
                    </div>

                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group mb-0">
                                <label for="edit_order" class="form-label fw-bold text-dark small">{{ __('dashboard.display_order') }}</label>
                                <input type="number" class="form-control rounded-3 py-2" id="edit_order" name="order"
                                    min="0">
                            </div>
                        </div>
                    </div>
                </div>
                <div class="modal-footer bg-light border-top-0 py-3 px-4">
                    <button type="button" class="btn btn-outline-secondary rounded-3 px-4" data-bs-dismiss="modal">{{ __('dashboard.cancel') }}</button>
                    <button type="submit" class="btn btn-supplier-primary rounded-3 px-4 fw-bold shadow-sm">{{ __('dashboard.save_changes') }}</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Edit Benefit Modal -->
<div class="modal fade" id="editBenefitModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content border-0 shadow-lg rounded-4 overflow-hidden">
            <div class="modal-header bg-supplier-gradient text-white py-3 px-4">
                <h5 class="modal-title fw-bold fs-6 d-flex align-items-center gap-2">
                    <i class="fa-solid fa-pen-to-square"></i>
                    <span>{{ __('dashboard.edit_section_details') }}</span>
                </h5>
                <button type="button" class="btn-close btn-close-white shadow-none" data-bs-dismiss="modal"
                    aria-label="Close"></button>
            </div>
            <form id="editBenefitForm" enctype="multipart/form-data">
                @csrf
                @method('PUT')
                <input type="hidden" id="edit_benefit_id" name="id">
                <div class="modal-body p-4">
                    <div class="form-group mb-3">
                        <label for="edit_benefit_title" class="form-label fw-bold text-dark small">{{ __('dashboard.section_title_label') }} <span class="text-danger">*</span></label>
                        <input type="text" class="form-control rounded-3 py-2" id="edit_benefit_title" name="title" required>
                        <div class="invalid-feedback error-title"></div>
                    </div>
                    <div class="form-group mb-0">
                        <label for="edit_benefit_description" class="form-label fw-bold text-dark small">{{ __('dashboard.section_desc_label') }} <span class="text-danger">*</span></label>
                        <textarea class="form-control rounded-3" id="edit_benefit_description" name="description" rows="3" required></textarea>
                        <div class="invalid-feedback error-description"></div>
                    </div>
                </div>
                <div class="modal-footer bg-light border-top-0 py-3 px-4">
                    <button type="button" class="btn btn-outline-secondary rounded-3 px-4" data-bs-dismiss="modal">{{ __('dashboard.cancel') }}</button>
                    <button type="submit" class="btn btn-supplier-primary rounded-3 px-4 fw-bold shadow-sm">{{ __('dashboard.save_changes') }}</button>
                </div>
            </form>
        </div>
    </div>
</div>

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
