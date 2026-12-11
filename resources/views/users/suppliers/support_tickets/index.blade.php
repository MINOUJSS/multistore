@extends('layouts.users.dashboard.app')

@section('title', __('dashboard.tickets_title_supplier'))

@section('sidbar')
    @include('users.suppliers.components.sidbar.sidbar')
@endsection

@section('navbar')
    @include('users.suppliers.components.navbar.navbar')
@endsection

@section('content')
<div class="container-fluid py-3 px-3 px-md-4">
    <!-- Hero Welcome Banner -->
    <div class="tickets-hero-banner">
        <div class="row align-items-center position-relative" style="z-index: 2;">
            <div class="col-lg-8 mb-3 mb-lg-0">
                <div class="d-inline-flex flex-wrap align-items-center gap-2 px-3 py-1 rounded-pill bg-white text-dark small fw-semibold mb-3 shadow-sm">
                    <i class="fa-solid fa-headset text-navy"></i>
                    <span>{{ __('dashboard.service_center_call_center_supplier') }}</span>
                    <span class="opacity-50">|</span>
                    <span class="text-muted fw-normal">{{ now()->locale(app()->getLocale())->translatedFormat('l، j F Y') }}</span>
                </div>
                <h1 class="fs-3 fs-md-2 fw-bold mb-2 text-white text-start">
                    {{ __('dashboard.wholesale_support_tickets_header') }}
                </h1>
                <p class="text-white-50 mb-0 fs-6" style="max-width: 580px; line-height: 1.6;">
                    {{ __('dashboard.wholesale_support_tickets_desc') }}
                </p>
            </div>
            <div class="col-lg-4 text-lg-end">
                <div class="d-flex flex-wrap gap-2 justify-content-lg-end">
                    <button type="button"
                        class="btn btn-light text-dark fw-bold px-4 py-2 rounded-pill border-0 shadow-sm d-inline-flex align-items-center justify-content-center gap-2 w-100 w-lg-auto"
                        data-bs-toggle="modal" data-bs-target="#newSupplierTicketModal">
                        <i class="fa-solid fa-plus-circle text-navy"></i>
                        <span>{{ __('dashboard.create_new_ticket') }}</span>
                    </button>
                </div>
            </div>
        </div>
    </div>

    <!-- Statistics Cards Grid -->
    <div class="row g-3 mb-4">
        <div class="col-12 col-md-4">
            <div class="card border-0 shadow-sm rounded-4 p-3 p-md-4 bg-white transition-all hover-lift">
                <div class="d-flex align-items-center justify-content-between">
                    <div>
                        <span class="text-muted small fw-bold d-block mb-1">{{ __('dashboard.total_registered_tickets') }}</span>
                        <h3 class="fw-bold mb-0 text-dark">{{ number_format($totalTicketsCount) }}</h3>
                    </div>
                    <div class="stat-icon-wrapper bg-navy-subtle text-navy p-3 rounded-3">
                        <i class="fa-solid fa-ticket fs-4"></i>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-12 col-md-4">
            <div class="card border-0 shadow-sm rounded-4 p-3 p-md-4 bg-white transition-all hover-lift">
                <div class="d-flex align-items-center justify-content-between">
                    <div>
                        <span class="text-muted small fw-bold d-block mb-1">{{ __('dashboard.tickets_under_processing') }}</span>
                        <h3 class="fw-bold mb-0 text-warning">{{ number_format($openTicketsCount) }}</h3>
                    </div>
                    <div class="stat-icon-wrapper bg-warning bg-opacity-10 text-warning p-3 rounded-3">
                        <i class="fa-solid fa-clock-rotate-left fs-4"></i>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-12 col-md-4">
            <div class="card border-0 shadow-sm rounded-4 p-3 p-md-4 bg-white transition-all hover-lift">
                <div class="d-flex align-items-center justify-content-between">
                    <div>
                        <span class="text-muted small fw-bold d-block mb-1">{{ __('dashboard.tickets_answered_inquiry') }}</span>
                        <h3 class="fw-bold mb-0 text-success">{{ number_format($answeredTicketsCount) }}</h3>
                    </div>
                    <div class="stat-icon-wrapper bg-success bg-opacity-10 text-success p-3 rounded-3">
                        <i class="fa-solid fa-circle-check fs-4"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Filter & Table Card -->
    <div class="card border-0 shadow-sm rounded-4 bg-white overflow-hidden mb-4">
        <div class="card-header bg-white py-3 px-3 px-md-4 border-bottom d-flex flex-wrap align-items-center justify-content-between gap-2.5">
            <h5 class="fw-bold mb-0 text-dark d-flex align-items-center gap-2">
                <i class="fa-solid fa-list-check text-navy"></i>
                <span>{{ __('dashboard.tickets_and_chats_log') }}</span>
            </h5>
            <div class="d-flex align-items-center gap-1.5 flex-wrap w-100 w-sm-auto">
                <a href="{{ route('supplier.support_tickets.index') }}"
                    class="btn btn-sm rounded-pill px-3 py-1.5 fw-bold transition-all {{ !request()->filled('status') ? 'btn-supplier-primary' : 'btn-light text-dark' }}">
                    {{ __('dashboard.all') }}
                </a>
                <a href="{{ route('supplier.support_tickets.index', ['status' => 'open']) }}"
                    class="btn btn-sm rounded-pill px-3 py-1.5 fw-bold transition-all {{ request('status') === 'open' ? 'btn-warning text-dark' : 'btn-light text-dark' }}">
                    {{ __('dashboard.status_open') }}
                </a>
                <a href="{{ route('supplier.support_tickets.index', ['status' => 'answered']) }}"
                    class="btn btn-sm rounded-pill px-3 py-1.5 fw-bold transition-all {{ request('status') === 'answered' ? 'btn-success text-white' : 'btn-light text-dark' }}">
                    {{ __('dashboard.status_answered') }}
                </a>
                <a href="{{ route('supplier.support_tickets.index', ['status' => 'closed']) }}"
                    class="btn btn-sm rounded-pill px-3 py-1.5 fw-bold transition-all {{ request('status') === 'closed' ? 'btn-dark text-white' : 'btn-light text-dark' }}">
                    {{ __('dashboard.status_closed') }}
                </a>
            </div>
        </div>

        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0 supplier-tickets-table">
                    <thead class="bg-light text-muted small">
                        <tr>
                            <th class="ps-4">{{ __('dashboard.ticket_number') }}</th>
                            <th>{{ __('dashboard.ticket_subject_details') }}</th>
                            <th>{{ __('dashboard.department') }}</th>
                            <th>{{ __('dashboard.priority') }}</th>
                            <th>{{ __('dashboard.status') }}</th>
                            <th>{{ __('dashboard.last_update') }}</th>
                            <th class="text-end pe-4">{{ __('dashboard.actions') }}</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($tickets as $ticket)
                            <tr>
                                <td class="ps-4" data-label="{{ __('dashboard.ticket_number') }}">
                                    <span class="fw-bold text-navy dir-ltr">#{{ $ticket->ticket_number }}</span>
                                </td>
                                <td data-label="{{ __('dashboard.ticket_subject_details') }}">
                                    <div class="ticket-subject-cell text-start">
                                        <div class="fw-bold text-dark mb-0.5">{{ Str::limit($ticket->subject, 35) }}</div>
                                        <small class="text-muted leading-tight d-block">{{ Str::limit($ticket->message, 45) }}</small>
                                    </div>
                                </td>
                                <td data-label="{{ __('dashboard.department') }}">
                                    <span class="badge bg-light text-dark border small rounded-2 px-2 py-1">
                                        @switch($ticket->category)
                                            @case('technical') <i class="fa-solid fa-code text-primary me-1"></i> {{ __('dashboard.dept_wholesale_technical') }} @break
                                            @case('financial') <i class="fa-solid fa-coins text-success me-1"></i> {{ __('dashboard.dept_wholesale_financial') }} @break
                                            @case('shipping') <i class="fa-solid fa-truck text-warning me-1"></i> {{ __('dashboard.dept_wholesale_shipping') }} @break
                                            @default <i class="fa-solid fa-circle-info text-info me-1"></i> {{ __('dashboard.dept_general') }}
                                        @endswitch
                                    </span>
                                </td>
                                <td data-label="{{ __('dashboard.priority') }}">
                                    @switch($ticket->priority)
                                        @case('urgent') <span class="badge bg-danger-subtle text-danger border border-danger border-opacity-25 px-2.5 py-1 rounded-pill">{{ __('dashboard.priority_urgent') }}</span> @break
                                        @case('high') <span class="badge bg-warning-subtle text-warning-emphasis border border-warning border-opacity-25 px-2.5 py-1 rounded-pill">{{ __('dashboard.priority_high') }}</span> @break
                                        @case('medium') <span class="badge bg-info-subtle text-info border border-info border-opacity-25 px-2.5 py-1 rounded-pill">{{ __('dashboard.priority_medium') }}</span> @break
                                        @default <span class="badge bg-light text-muted border px-2.5 py-1 rounded-pill">{{ __('dashboard.priority_normal') }}</span>
                                    @endswitch
                                </td>
                                <td data-label="{{ __('dashboard.status') }}">
                                    @switch($ticket->status)
                                        @case('answered') <span class="badge bg-success text-white px-2.5 py-1 rounded-pill"><i class="fa-solid fa-check me-1"></i>{{ __('dashboard.status_answered') }}</span> @break
                                        @case('in_progress') <span class="badge bg-info text-white px-2.5 py-1 rounded-pill"><i class="fa-solid fa-spinner fa-spin me-1"></i>{{ __('dashboard.status_in_progress') }}</span> @break
                                        @case('closed') <span class="badge bg-secondary text-white px-2.5 py-1 rounded-pill">{{ __('dashboard.status_closed') }}</span> @break
                                        @default <span class="badge bg-warning text-dark px-2.5 py-1 rounded-pill"><i class="fa-solid fa-clock me-1"></i>{{ __('dashboard.status_open') }}</span>
                                    @endswitch
                                </td>
                                <td class="text-muted small" data-label="{{ __('dashboard.last_update') }}">
                                    {{ $ticket->updated_at->diffForHumans() }}
                                </td>
                                <td class="text-end pe-4" data-label="{{ __('dashboard.actions') }}">
                                    <a href="{{ route('supplier.support_tickets.show', $ticket->id) }}"
                                        class="btn btn-sm btn-outline-navy rounded-3 px-3 fw-semibold w-100 w-lg-auto text-center justify-content-center d-inline-flex align-items-center">
                                        <i class="fa-solid fa-comments me-1"></i> {{ __('dashboard.open_chat') }}
                                    </a>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="text-center py-5 text-muted empty-cell">
                                    <div class="mb-3 display-4 text-navy opacity-50">🎫</div>
                                    <h6 class="fw-bold text-dark mb-1">{{ __('dashboard.no_tickets_supplier_title') }}</h6>
                                    <p class="small text-muted mb-3">{{ __('dashboard.no_tickets_supplier_desc') }}</p>
                                    <button type="button" class="btn btn-supplier-primary rounded-3 px-4 py-2 fw-bold"
                                        data-bs-toggle="modal" data-bs-target="#newSupplierTicketModal">
                                        <i class="fa-solid fa-plus-circle me-1"></i> {{ __('dashboard.create_first_ticket') }}
                                    </button>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            @if($tickets->hasPages())
                <div class="p-3 border-top bg-light-subtle d-flex justify-content-center">
                    {{ $tickets->links() }}
                </div>
            @endif
        </div>
    </div>
</div>

<!-- Modal Create Support Ticket for Supplier -->
<div class="modal fade" id="newSupplierTicketModal" tabindex="-1" aria-labelledby="newSupplierTicketModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-dialog-scrollable modal-lg">
        <div class="modal-content border-0 shadow-lg rounded-4 overflow-hidden">
            <div class="modal-header text-white border-0 py-3" style="background: linear-gradient(135deg, #0f172a 0%, #1e293b 100%);">
                <h5 class="modal-title fw-bold mb-0 text-white fs-6" id="newSupplierTicketModalLabel">
                    <i class="fa-solid fa-headset me-2"></i> {{ __('dashboard.create_supplier_ticket_modal_title') }}
                </h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="{{ __('dashboard.close') }}"></button>
            </div>
            <form action="{{ route('supplier.support_tickets.store') }}" method="POST" enctype="multipart/form-data">
                @csrf
                <div class="modal-body p-3 p-md-4 text-start">
                    <div class="row g-3 mb-3">
                        <div class="col-md-6">
                            <label for="category" class="form-label fw-bold small text-dark">{{ __('dashboard.support_department_label') }} <span class="text-danger">*</span></label>
                            <select name="category" id="category" class="form-select rounded-3" required>
                                <option value="technical" selected>{{ __('dashboard.technical_wholesale_issue') }}</option>
                                <option value="financial">{{ __('dashboard.financial_supplier_withdrawals') }}</option>
                                <option value="shipping">{{ __('dashboard.dept_wholesale_shipping') }}</option>
                                <option value="general">{{ __('dashboard.general_inquiry_suggestions') }}</option>
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label for="priority" class="form-label fw-bold small text-dark">{{ __('dashboard.priority_level_label') }} <span class="text-danger">*</span></label>
                            <select name="priority" id="priority" class="form-select rounded-3" required>
                                <option value="low">{{ __('dashboard.priority_low_desc') }}</option>
                                <option value="medium" selected>{{ __('dashboard.priority_med_desc') }}</option>
                                <option value="high">{{ __('dashboard.priority_high_desc') }}</option>
                                <option value="urgent">{{ __('dashboard.priority_urgent_desc') }}</option>
                            </select>
                        </div>
                    </div>

                    <div class="mb-3">
                        <label for="subject" class="form-label fw-bold small text-dark">{{ __('dashboard.ticket_title_label') }} <span class="text-danger">*</span></label>
                        <input type="text" name="subject" id="subject" class="form-control rounded-3" placeholder="{{ __('dashboard.enter_ticket_subject_placeholder') }}" required>
                    </div>

                    <div class="mb-3">
                        <label for="message" class="form-label fw-bold small text-dark">{{ __('dashboard.inquiry_details_label') }} <span class="text-danger">*</span></label>
                        <textarea name="message" id="message" rows="5" class="form-control rounded-3" placeholder="{{ __('dashboard.explain_supplier_issue_placeholder') }}" required></textarea>
                    </div>

                    <div class="mb-3">
                        <label for="attachments" class="form-label fw-bold small text-dark">{{ __('dashboard.optional_attachments_label') }}</label>
                        <input type="file" name="attachments[]" id="attachments" class="form-control rounded-3" multiple accept="image/*,.pdf,.doc,.docx">
                        <small class="text-muted">{{ __('dashboard.upload_supplier_invoices_help_desc') }}</small>
                    </div>
                </div>

                <div class="modal-footer bg-light-subtle border-top px-3 px-md-4 py-3 d-flex flex-column-reverse flex-sm-row justify-content-end gap-2">
                    <button type="button" class="btn btn-light text-dark rounded-3 px-4 fw-bold w-100 w-sm-auto" data-bs-dismiss="modal">{{ __('dashboard.cancel_btn') }}</button>
                    <button type="submit" class="btn btn-supplier-primary rounded-3 px-4 py-2 fw-bold w-100 w-sm-auto">
                        <i class="fa-solid fa-paper-plane me-1"></i> {{ __('dashboard.send_ticket_btn') }}
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<style>
    .tickets-hero-banner {
        background: linear-gradient(135deg, #0f172a 0%, #1e293b 50%, #2563eb 100%);
        border-radius: 1.25rem;
        color: #ffffff;
        position: relative;
        overflow: hidden;
        box-shadow: 0 10px 30px rgba(15, 23, 42, 0.22);
        padding: 2.25rem 2rem;
        margin-bottom: 1.75rem;
    }

    .tickets-hero-banner::before {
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

    .tickets-hero-banner::after {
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
        .tickets-hero-banner {
            padding: 1.75rem 1.5rem;
        }
    }

    @media (max-width: 767.98px) {
        .tickets-hero-banner {
            padding: 1.35rem 1.15rem;
            border-radius: 1rem;
            margin-bottom: 1.5rem;
        }
    }

    .bg-navy-subtle {
        background-color: rgba(15, 23, 42, 0.1);
    }

    .border-navy-subtle {
        border-color: rgba(15, 23, 42, 0.25) !important;
    }

    .text-navy {
        color: #0f172a !important;
    }

    .bg-supplier-header {
        background: linear-gradient(135deg, #0f172a 0%, #1e293b 100%) !important;
        color: #ffffff !important;
    }

    .btn-supplier-primary {
        background: linear-gradient(135deg, #0f172a 0%, #1e293b 100%) !important;
        color: #ffffff !important;
        border: none !important;
    }

    .btn-supplier-primary:hover {
        background: linear-gradient(135deg, #1e293b 0%, #334155 100%) !important;
        color: #ffffff !important;
    }

    .btn-outline-navy {
        border-color: #0f172a !important;
        color: #0f172a !important;
    }

    .btn-outline-navy:hover {
        background-color: #0f172a !important;
        color: #ffffff !important;
    }

    .hover-lift {
        transition: transform 0.25s ease, box-shadow 0.25s ease;
    }

    .hover-lift:hover {
        transform: translateY(-4px);
        box-shadow: 0 10px 20px rgba(0, 0, 0, 0.08) !important;
    }

    /* ========================================================
       RESPONSIVE TABLE & LAYOUT OVERFLOW CONTAINMENT (SKILL)
       ======================================================== */
    /* Step 1: Layout Flexbox Containment */
    .content-side {
        min-width: 0 !important;
        max-width: 100% !important;
    }

    /* Step 2: Table-Responsive Container Containment */
    .card-body .table-responsive {
        width: 100% !important;
        max-width: 100% !important;
        overflow-x: auto !important;
        -webkit-overflow-scrolling: touch;
    }

    /* Step 3: Multi-Page Pagination Wrapping */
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

    /* Step 4: Pure CSS Responsive Mobile & Tablet Table (Card Transformation <= 1024.98px) */
    @media (max-width: 1024.98px) {
        .supplier-tickets-table,
        .supplier-tickets-table tbody,
        .supplier-tickets-table tr,
        .supplier-tickets-table td {
            display: block;
            width: 100% !important;
            box-sizing: border-box;
        }

        .supplier-tickets-table thead {
            display: none !important;
        }

        .supplier-tickets-table tbody tr {
            background: #ffffff;
            border: 1px solid #e9ecef !important;
            border-radius: 14px;
            margin-bottom: 1.25rem;
            padding: 0.5rem 0.75rem;
            box-shadow: 0 4px 14px rgba(0, 0, 0, 0.03);
        }

        .supplier-tickets-table tbody td {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 0.65rem 0.75rem !important;
            border: none !important;
            border-bottom: 1px dashed #e9ecef !important;
            white-space: normal !important;
            text-align: start;
        }

        .supplier-tickets-table tbody td:last-child {
            border-bottom: none !important;
            padding-top: 0.75rem !important;
            justify-content: stretch;
        }

        .supplier-tickets-table tbody td:last-child .btn {
            width: 100%;
        }

        .supplier-tickets-table tbody td::before {
            content: attr(data-label);
            font-weight: 700;
            color: #495057;
            font-size: 0.85rem;
            margin-inline-end: 1rem;
            flex-shrink: 0;
            text-align: start;
        }

        .ticket-subject-cell {
            max-width: 65%;
            text-align: end;
        }

        .supplier-tickets-table tbody td.ps-4 {
            padding-left: 0.75rem !important;
        }

        .supplier-tickets-table tbody td.pe-4 {
            padding-right: 0.75rem !important;
        }

        /* Empty state row on mobile */
        .supplier-tickets-table tbody td.empty-cell,
        .supplier-tickets-table tbody td[colspan] {
            display: block !important;
            text-align: center !important;
            border: none !important;
            padding: 2.5rem 1rem !important;
        }

        .supplier-tickets-table tbody td.empty-cell::before,
        .supplier-tickets-table tbody td[colspan]::before {
            display: none !important;
        }
    }
</style>
@endsection
