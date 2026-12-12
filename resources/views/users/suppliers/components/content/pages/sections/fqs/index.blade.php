<style>
/* ================= SUPPLIER FAQS PAGE MODERN STYLES ================= */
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
.faqs-hero-banner {
    background: linear-gradient(135deg, #0f172a 0%, #1e293b 50%, #2563eb 100%);
    border-radius: 1.25rem;
    color: #ffffff;
    position: relative;
    overflow: hidden;
    box-shadow: 0 10px 30px rgba(15, 23, 42, 0.22);
    padding: 2.25rem 2rem;
    margin-bottom: 1.75rem;
}

.faqs-hero-banner::before {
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

.faqs-hero-banner::after {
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
    .faqs-hero-banner {
        padding: 1.75rem 1.5rem;
    }
}

@media (max-width: 767.98px) {
    .faqs-hero-banner {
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
    #faqsTable,
    #faqsTable tbody,
    #faqsTable tr,
    #faqsTable td {
        display: block;
        width: 100% !important;
        box-sizing: border-box;
    }

    #faqsTable thead {
        display: none !important;
    }

    #faqsTable tbody tr {
        background: #ffffff;
        border: 1px solid #e9ecef !important;
        border-radius: 14px;
        margin-bottom: 1.25rem;
        padding: 0.5rem 0.75rem;
        box-shadow: 0 4px 14px rgba(0, 0, 0, 0.03);
    }

    #faqsTable tbody td {
        display: flex;
        justify-content: space-between;
        align-items: center;
        padding: 0.65rem 0.75rem;
        border: none !important;
        border-bottom: 1px dashed #e9ecef !important;
        white-space: normal !important;
        text-align: left;
    }

    #faqsTable tbody td:last-child {
        border-bottom: none !important;
    }

    #faqsTable tbody td::before {
        content: attr(data-label);
        font-weight: 700;
        color: #495057;
        font-size: 0.85rem;
        margin-left: 1rem;
        flex-shrink: 0;
        text-align: right;
    }

    /* Empty state row on mobile */
    #faqsTable tbody td.empty-cell,
    #faqsTable tbody td[colspan] {
        display: block !important;
        text-align: center !important;
        border: none !important;
        padding: 2.5rem 1rem !important;
    }

    #faqsTable tbody td.empty-cell::before,
    #faqsTable tbody td[colspan]::before {
        display: none !important;
    }
}
</style>

<div class="container-fluid px-3 px-md-4 py-3">

    <!-- Dynamic Hero Welcome Banner -->
    <div class="faqs-hero-banner">
        <div class="row align-items-center position-relative" style="z-index: 2;">
            <div class="col-lg-8 mb-3 mb-lg-0">
                <div class="d-inline-flex flex-wrap align-items-center gap-2 px-3 py-1 rounded-pill bg-white text-dark small fw-semibold mb-3 shadow-sm">
                    <i class="fa-solid fa-circle-question text-navy"></i>
                    <span>{{ __('dashboard.customize_faqs_wholesale') }}</span>
                    <span class="opacity-50">|</span>
                    <span class="text-muted fw-normal">{{ now()->locale(app()->getLocale())->translatedFormat('l, j F Y') }}</span>
                </div>
                <h1 class="fw-bold mb-2 text-white text-start fs-3 fs-md-2">
                    {{ __('dashboard.faqs_wholesale_page_title') }}
                </h1>
                <p class="text-white-50 mb-0 fs-6 text-start" style="max-width: 580px; line-height: 1.6;">
                    {{ __('dashboard.faqs_wholesale_page_desc') }}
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

    <!-- Alert Notifications -->
    @if (session()->has('message'))
        <div class="alert alert-info border-0 shadow-sm rounded-3 p-3 mb-4 d-flex align-items-center justify-content-between">
            <div class="d-flex align-items-center gap-2">
                <i class="fa-solid fa-circle-info fs-5"></i>
                <span class="fw-semibold">{{ session()->get('message') }}</span>
            </div>
            <button type="button" class="btn-close shadow-none" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    <!-- Section Overview & Display Status Card -->
    <div class="card border-0 shadow-sm rounded-4 mb-4 bg-white overflow-hidden">
        <div class="card-body p-4">
            <div class="row align-items-center gy-3">
                <div class="col-12 col-lg-7">
                    <div class="d-flex align-items-center gap-3">
                        <div class="rounded-3 d-flex align-items-center justify-content-center text-white flex-shrink-0 shadow-sm"
                            style="width: 50px; height: 50px; background: linear-gradient(135deg, #0f172a 0%, #2563eb 100%);">
                            <i class="fa-solid fa-comments-question-check fs-4"></i>
                        </div>
                        <div class="flex-grow-1">
                            <div class="d-flex align-items-center gap-2 flex-wrap mb-1">
                                <h5 class="fw-bold text-dark mb-0">{{ __('dashboard.show_faqs_section_wholesale') }}</h5>
                                @if ($faqs_status->value == 'true')
                                    <span class="badge bg-success-subtle text-success border border-success-subtle px-2.5 py-1 rounded-pill small fw-bold">
                                        <i class="fa-solid fa-circle-check me-1"></i> {{ __('dashboard.enabled_on_storefront') }}
                                    </span>
                                @else
                                    <span class="badge bg-secondary-subtle text-muted border border-secondary-subtle px-2.5 py-1 rounded-pill small fw-bold">
                                        <i class="fa-solid fa-circle-xmark me-1"></i> {{ __('dashboard.currently_disabled') }}
                                    </span>
                                @endif
                            </div>
                            <p class="text-muted small mb-0 lh-base">
                                {{ __('dashboard.show_faqs_section_wholesale_desc') }}
                            </p>
                        </div>
                    </div>
                </div>

                <div class="col-12 col-lg-5">
                    <div class="d-flex align-items-center justify-content-lg-end gap-3 flex-wrap pt-2 pt-lg-0 border-top border-lg-0 border-light-subtle">
                        <form action="{{ route('supplier.faqs.updateStatus') }}" method="POST" class="d-inline-flex align-items-center gap-2 m-0">
                            @csrf
                            <div class="form-check form-switch mb-0 d-flex align-items-center gap-2 p-0">
                                <input class="form-check-input cursor-pointer ms-0 me-2" type="checkbox" id="faqs_status" name="faqs_status"
                                    style="width: 2.75rem; height: 1.4rem;"
                                    @if ($faqs_status->value == 'true') checked @endif>
                                <label class="form-check-label fw-bold text-dark small cursor-pointer" for="faqs_status">
                                    {{ $faqs_status->value == 'true' ? __('dashboard.enable_display') : __('dashboard.disable_display') }}
                                </label>
                            </div>
                            <button type="submit" class="btn btn-supplier-primary btn-sm rounded-3 px-3.5 py-1.5 fw-bold shadow-sm">
                                <i class="fa-solid fa-check me-1"></i> {{ __('dashboard.save_setting') }}
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- FAQs Table Card -->
    <div class="card border-0 shadow-sm rounded-4 mb-4 bg-white overflow-hidden">
        <div class="card-header bg-white py-3.5 px-4 border-bottom border-light-subtle d-flex align-items-center justify-content-between flex-wrap gap-2 card-header-actions">
            <div class="d-flex align-items-center gap-2.5">
                <i class="fa-solid fa-list-ol text-navy fs-5"></i>
                <h5 class="fw-bold mb-0 text-dark">{{ __('dashboard.wholesale_faqs_list_title') }}</h5>
                <span class="badge bg-secondary-subtle text-secondary rounded-pill px-2.5 py-1 small fw-bold">
                    {{ count($faqs) }} {{ __('dashboard.faq_unit') }}
                </span>
            </div>
            <button id="addFaqBtn" class="btn btn-supplier-primary px-3.5 py-2 rounded-3 fw-bold shadow-sm d-inline-flex align-items-center gap-2">
                <i class="fas fa-plus"></i>
                <span>{{ __('dashboard.add_new_faq_btn') }}</span>
            </button>
        </div>

        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0 text-nowrap" id="faqsTable">
                    <thead class="table-light text-muted small">
                        <tr>
                            <th class="ps-4" style="width: 60px;">#</th>
                            <th style="width: 30%;">{{ __('dashboard.faq_question_label') }}</th>
                            <th>{{ __('dashboard.faq_answer_label') }}</th>
                            <th style="width: 100px;" class="text-center">{{ __('dashboard.display_order') }}</th>
                            <th style="width: 110px;" class="text-center">{{ __('dashboard.status') }}</th>
                            <th style="width: 120px;" class="text-center pe-4">{{ __('dashboard.actions') }}</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($faqs as $index => $faq)
                            <tr>
                                <td class="ps-4 text-muted fw-bold small" data-label="#">
                                    {{ $index + 1 }}
                                </td>
                                <td data-label="{{ __('dashboard.faq_question_label') }}">
                                    <span class="fw-bold text-dark fs-7 d-block">
                                        {{ Str::limit($faq->question, 50) }}
                                    </span>
                                </td>
                                <td data-label="{{ __('dashboard.faq_answer_label') }}">
                                    <span class="text-muted small text-wrap d-block" style="max-width: 480px; line-height: 1.45;">
                                        {{ Str::limit($faq->answer, 80) }}
                                    </span>
                                </td>
                                <td class="text-center" data-label="{{ __('dashboard.display_order') }}">
                                    <span class="badge bg-light text-dark border px-2.5 py-1.5 rounded-pill font-monospace fw-bold">
                                        {{ $faq->order }}
                                    </span>
                                </td>
                                <td class="text-center" data-label="{{ __('dashboard.status') }}">
                                    @if ($faq->status == 'active')
                                        <span class="badge bg-success-subtle text-success border border-success-subtle px-2.5 py-1 rounded-pill small fw-semibold">
                                            <i class="fa-solid fa-circle-check me-1"></i> {{ __('dashboard.active') }}
                                        </span>
                                    @else
                                        <span class="badge bg-danger-subtle text-danger border border-danger-subtle px-2.5 py-1 rounded-pill small fw-semibold">
                                            <i class="fa-solid fa-circle-xmark me-1"></i> {{ __('dashboard.inactive') }}
                                        </span>
                                    @endif
                                </td>
                                <td class="text-center pe-4" data-label="{{ __('dashboard.actions') }}">
                                    <div class="d-inline-flex align-items-center gap-1.5">
                                        <button class="btn btn-circle btn-primary edit-faq text-white shadow-sm"
                                            data-id="{{ $faq->id }}" title="{{ __('dashboard.edit_faq_btn') }}">
                                            <i class="fas fa-edit"></i>
                                        </button>
                                        <button class="btn btn-circle btn-danger delete-faq text-white shadow-sm"
                                            data-id="{{ $faq->id }}" title="{{ __('dashboard.delete_faq_btn') }}">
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
                                            <i class="fa-solid fa-circle-question text-muted fs-2"></i>
                                        </div>
                                        <h6 class="fw-bold text-dark mb-1">{{ __('dashboard.no_faqs_added_yet') }}</h6>
                                        <p class="text-muted small mb-3">{{ __('dashboard.no_wholesale_faqs_desc') }}</p>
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

<!-- Add FAQ Modal -->
<div class="modal fade" id="addFaqModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content border-0 shadow-lg rounded-4 overflow-hidden">
            <div class="modal-header bg-supplier-gradient text-white py-3 px-4">
                <h5 class="modal-title fw-bold fs-6 d-flex align-items-center gap-2">
                    <i class="fa-solid fa-plus-circle"></i>
                    <span>{{ __('dashboard.add_new_faq_btn') }}</span>
                </h5>
                <button type="button" class="btn-close btn-close-white shadow-none" data-bs-dismiss="modal"
                    aria-label="Close"></button>
            </div>
            <form id="addFaqForm">
                @csrf
                <div class="modal-body p-4">
                    <div class="form-group mb-3">
                        <label for="question" class="form-label fw-bold text-dark small">{{ __('dashboard.faq_question_label') }} <span class="text-danger">*</span></label>
                        <input type="text" class="form-control rounded-3 py-2" id="question" name="question" placeholder="{{ __('dashboard.faq_wholesale_question_placeholder') }}" required>
                        <div class="invalid-feedback error-question"></div>
                    </div>

                    <div class="form-group mb-3">
                        <label for="answer" class="form-label fw-bold text-dark small">{{ __('dashboard.faq_answer_label') }} <span class="text-danger">*</span></label>
                        <textarea class="form-control rounded-3" id="answer" name="answer" rows="4" placeholder="{{ __('dashboard.faq_answer_placeholder') }}" required></textarea>
                        <div class="invalid-feedback error-answer"></div>
                    </div>

                    <div class="row">
                        <div class="col-md-6 mb-3 mb-md-0">
                            <div class="form-group mb-0">
                                <label for="order" class="form-label fw-bold text-dark small">{{ __('dashboard.display_order') }}</label>
                                <input type="number" class="form-control rounded-3 py-2" id="order" name="order" value="0" min="0">
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group mb-0">
                                <label for="status" class="form-label fw-bold text-dark small">{{ __('dashboard.faq_status') }}</label>
                                <select class="form-select rounded-3 py-2" id="status" name="status">
                                    <option value="active" selected>{{ __('dashboard.faq_active_status') }}</option>
                                    <option value="inactive">{{ __('dashboard.faq_inactive_status') }}</option>
                                </select>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="modal-footer bg-light border-top-0 py-3 px-4">
                    <button type="button" class="btn btn-outline-secondary rounded-3 px-4" data-bs-dismiss="modal">{{ __('dashboard.cancel') }}</button>
                    <button type="submit" class="btn btn-supplier-primary rounded-3 px-4 fw-bold shadow-sm">{{ __('dashboard.save_faq_btn') }}</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Edit FAQ Modal -->
<div class="modal fade" id="editFaqModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content border-0 shadow-lg rounded-4 overflow-hidden">
            <div class="modal-header bg-supplier-gradient text-white py-3 px-4">
                <h5 class="modal-title fw-bold fs-6 d-flex align-items-center gap-2">
                    <i class="fa-solid fa-pen-to-square"></i>
                    <span>{{ __('dashboard.edit_faq_btn') }}</span>
                </h5>
                <button type="button" class="btn-close btn-close-white shadow-none" data-bs-dismiss="modal"
                    aria-label="Close"></button>
            </div>
            <form id="editFaqForm">
                @csrf
                @method('PUT')
                <input type="hidden" id="edit_faq_id" name="id">
                <div class="modal-body p-4">
                    <div class="form-group mb-3">
                        <label for="edit_question" class="form-label fw-bold text-dark small">{{ __('dashboard.faq_question_label') }} <span class="text-danger">*</span></label>
                        <input type="text" class="form-control rounded-3 py-2" id="edit_question" name="question" required>
                        <div class="invalid-feedback error-question"></div>
                    </div>

                    <div class="form-group mb-3">
                        <label for="edit_answer" class="form-label fw-bold text-dark small">{{ __('dashboard.faq_answer_label') }} <span class="text-danger">*</span></label>
                        <textarea class="form-control rounded-3" id="edit_answer" name="answer" rows="4" required></textarea>
                        <div class="invalid-feedback error-answer"></div>
                    </div>

                    <div class="row">
                        <div class="col-md-6 mb-3 mb-md-0">
                            <div class="form-group mb-0">
                                <label for="edit_order" class="form-label fw-bold text-dark small">{{ __('dashboard.display_order') }}</label>
                                <input type="number" class="form-control rounded-3 py-2" id="edit_order" name="order" min="0">
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group mb-0">
                                <label for="edit_status" class="form-label fw-bold text-dark small">{{ __('dashboard.faq_status') }}</label>
                                <select class="form-select rounded-3 py-2" id="edit_status" name="status">
                                    <option value="active">{{ __('dashboard.faq_active_status') }}</option>
                                    <option value="inactive">{{ __('dashboard.faq_inactive_status') }}</option>
                                </select>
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

{{-- sweet alert --}}
@if (session('success'))
    <script>
        Swal.fire({
            title: '{{ __('dashboard.success_exclamation') }}',
            text: "{{ session('success') }}",
            icon: 'success',
            confirmButtonText: '{{ __('dashboard.ok_btn') }}'
        });
    </script>
@endif
