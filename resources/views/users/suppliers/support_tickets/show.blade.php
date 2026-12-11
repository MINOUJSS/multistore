@extends('layouts.users.dashboard.app')

@section('title', __('dashboard.ticket_chat_title_prefix') . ' - ' . $ticket->ticket_number)

@section('sidbar')
    @include('users.suppliers.components.sidbar.sidbar')
@endsection

@section('navbar')
    @include('users.suppliers.components.navbar.navbar')
@endsection

@section('content')
<div class="container-fluid py-3 px-3 px-md-4">
    <!-- Hero Welcome Banner -->
    <div class="ticket-show-hero-banner">
        <div class="row align-items-center position-relative" style="z-index: 2;">
            <div class="col-lg-7 mb-3 mb-lg-0">
                <div class="d-inline-flex flex-wrap align-items-center gap-2 px-3 py-1 rounded-pill bg-white text-dark small fw-semibold mb-3 shadow-sm">
                    <i class="fa-solid fa-comments text-navy"></i>
                    <span>{{ __('dashboard.chat_details_direct_support_supplier') }}</span>
                    <span class="opacity-50">|</span>
                    <span class="text-muted fw-normal">{{ now()->locale(app()->getLocale())->translatedFormat('l، j F Y') }}</span>
                </div>
                <h1 class="fs-3 fs-md-2 fw-bold mb-2 text-white text-start d-flex flex-wrap align-items-center gap-2">
                    <span>{{ __('dashboard.ticket_chat') }}</span>
                    <span class="text-warning dir-ltr font-monospace">#{{ $ticket->ticket_number }}</span>
                </h1>
                <p class="text-white-50 mb-0 fs-6" style="max-width: 580px; line-height: 1.6;">
                    {{ __('dashboard.ticket_subject_label') }} <strong class="text-white">{{ $ticket->subject }}</strong>
                </p>
            </div>
            <div class="col-lg-5 text-lg-end">
                <div class="d-flex flex-wrap gap-2 justify-content-lg-end">
                    @if($ticket->status !== 'closed')
                        <form action="{{ route('supplier.support_tickets.close', $ticket->id) }}" method="POST" onsubmit="return confirm('{{ __('dashboard.confirm_close_ticket') }}')" class="flex-fill flex-lg-grow-0">
                            @csrf
                            <button type="submit" class="btn btn-outline-light text-white fw-bold border-2 px-4 py-2 rounded-pill shadow-sm d-inline-flex align-items-center justify-content-center gap-2 w-100">
                                <i class="fa-solid fa-lock"></i>
                                <span>{{ __('dashboard.close_ticket') }}</span>
                            </button>
                        </form>
                    @endif
                    <a href="{{ route('supplier.support_tickets.index') }}"
                        class="btn btn-light text-dark fw-bold px-4 py-2 rounded-pill border-0 shadow-sm d-inline-flex align-items-center justify-content-center gap-2 flex-fill flex-lg-grow-0">
                        <i class="fas fa-arrow-right text-navy"></i>
                        <span>{{ __('dashboard.tickets_log') }}</span>
                    </a>
                </div>
            </div>
        </div>
    </div>

    <!-- Ticket Summary Banner Grid -->
    <div class="card border-0 shadow-sm rounded-4 bg-white p-3 p-md-4 mb-4">
        <div class="row align-items-center g-2 g-md-3 text-center text-md-start">
            <div class="col-6 col-md-3 border-end-md">
                <div class="p-2 p-md-0 rounded-3 bg-light bg-md-transparent h-100 d-flex flex-column justify-content-center">
                    <small class="text-muted d-block fw-bold mb-1">{{ __('dashboard.ticket_status_label') }}</small>
                    @switch($ticket->status)
                        @case('answered') <span class="badge bg-success text-white px-3 py-1.5 rounded-pill fs-7"><i class="fa-solid fa-check me-1"></i>{{ __('dashboard.status_answered') }}</span> @break
                        @case('in_progress') <span class="badge bg-info text-white px-3 py-1.5 rounded-pill fs-7"><i class="fa-solid fa-spinner fa-spin me-1"></i>{{ __('dashboard.status_in_progress') }}</span> @break
                        @case('closed') <span class="badge bg-secondary text-white px-3 py-1.5 rounded-pill fs-7">{{ __('dashboard.status_closed') }}</span> @break
                        @default <span class="badge bg-warning text-dark px-3 py-1.5 rounded-pill fs-7"><i class="fa-solid fa-clock me-1"></i>{{ __('dashboard.status_open') }}</span>
                    @endswitch
                </div>
            </div>

            <div class="col-6 col-md-3 border-end-md">
                <div class="p-2 p-md-0 rounded-3 bg-light bg-md-transparent h-100 d-flex flex-column justify-content-center">
                    <small class="text-muted d-block fw-bold mb-1">{{ __('dashboard.support_department_label') }}</small>
                    <span class="fw-bold text-dark fs-6">
                        @switch($ticket->category)
                            @case('technical') <i class="fa-solid fa-code text-primary me-1"></i> {{ __('dashboard.dept_wholesale_technical') }} @break
                            @case('financial') <i class="fa-solid fa-coins text-success me-1"></i> {{ __('dashboard.dept_wholesale_financial') }} @break
                            @case('shipping') <i class="fa-solid fa-truck text-warning me-1"></i> {{ __('dashboard.dept_wholesale_shipping') }} @break
                            @default <i class="fa-solid fa-circle-info text-info me-1"></i> {{ __('dashboard.dept_general') }}
                        @endswitch
                    </span>
                </div>
            </div>

            <div class="col-6 col-md-3 border-end-md">
                <div class="p-2 p-md-0 rounded-3 bg-light bg-md-transparent h-100 d-flex flex-column justify-content-center">
                    <small class="text-muted d-block fw-bold mb-1">{{ __('dashboard.priority_level_label') }}</small>
                    <span class="fw-bold text-dark fs-6">
                        @switch($ticket->priority)
                            @case('urgent') <span class="badge bg-danger-subtle text-danger border border-danger border-opacity-25 px-2.5 py-1 rounded-pill">{{ __('dashboard.priority_urgent_emoji') }}</span> @break
                            @case('high') <span class="badge bg-warning-subtle text-warning-emphasis border border-warning border-opacity-25 px-2.5 py-1 rounded-pill">{{ __('dashboard.priority_high_emoji') }}</span> @break
                            @case('medium') <span class="badge bg-info-subtle text-info border border-info border-opacity-25 px-2.5 py-1 rounded-pill">{{ __('dashboard.priority_medium') }}</span> @break
                            @default <span class="badge bg-light text-muted border px-2.5 py-1 rounded-pill">{{ __('dashboard.priority_normal') }}</span>
                        @endswitch
                    </span>
                </div>
            </div>

            <div class="col-6 col-md-3">
                <div class="p-2 p-md-0 rounded-3 bg-light bg-md-transparent h-100 d-flex flex-column justify-content-center">
                    <small class="text-muted d-block fw-bold mb-1">{{ __('dashboard.creation_date_label') }}</small>
                    <span class="fw-semibold text-dark fs-6">{{ $ticket->created_at->format('Y-m-d H:i') }}</span>
                </div>
            </div>
        </div>
    </div>

    <!-- Chat Thread Section -->
    <div class="card border-0 shadow-sm rounded-4 bg-white mb-4 overflow-hidden">
        <div class="card-header bg-white py-3 px-3 px-md-4 border-bottom">
            <h5 class="fw-bold mb-0 text-dark d-flex align-items-center gap-2">
                <i class="fa-solid fa-comments text-navy"></i>
                <span>{{ __('dashboard.chat_and_replies_log') }}</span>
            </h5>
        </div>

        <div class="card-body p-3 p-md-4 bg-light-subtle">
            <!-- Initial Message -->
            <div class="d-flex flex-column align-items-start mb-4">
                <div class="d-flex align-items-center gap-2 mb-2">
                    <span class="badge bg-navy-subtle text-navy rounded-circle p-2 d-inline-flex align-items-center justify-content-center" style="width: 36px; height: 36px;">
                        <i class="fa-solid fa-user fs-6"></i>
                    </span>
                    <div>
                        <strong class="text-dark small d-block">{{ $ticket->user_name }} {{ __('dashboard.supplier_role_tag') }}</strong>
                        <small class="text-muted fs-7">{{ $ticket->created_at->diffForHumans() }}</small>
                    </div>
                </div>
                <div class="p-3 p-md-4 bg-white border rounded-4 shadow-sm max-w-2xl text-dark leading-relaxed ms-md-4 w-100">
                    <h6 class="fw-bold text-navy mb-2 border-bottom pb-2">{{ $ticket->subject }}</h6>
                    {!! nl2br(e($ticket->message)) !!}

                    @if(!empty($ticket->attachments))
                        <div class="mt-3 pt-3 border-top">
                            <small class="fw-bold text-muted d-block mb-2"><i class="fa-solid fa-paperclip me-1"></i>{{ __('dashboard.attached_files_label') }}</small>
                            <div class="d-flex flex-wrap gap-2">
                                @foreach($ticket->attachments as $attachment)
                                    <a href="{{ asset($attachment) }}" target="_blank" class="btn btn-sm btn-outline-navy rounded-3 small fw-semibold">
                                        <i class="fa-solid fa-file-arrow-down me-1"></i> {{ __('dashboard.preview_attached_file') }}
                                    </a>
                                @endforeach
                            </div>
                        </div>
                    @endif
                </div>
            </div>

            <!-- Replies Thread -->
            @foreach($ticket->replies as $reply)
                @if($reply->sender_type === 'user')
                    <div class="d-flex flex-column align-items-start mb-4">
                        <div class="d-flex align-items-center gap-2 mb-2">
                            <span class="badge bg-navy-subtle text-navy rounded-circle p-2 d-inline-flex align-items-center justify-content-center" style="width: 36px; height: 36px;">
                                <i class="fa-solid fa-user fs-6"></i>
                            </span>
                            <div>
                                <strong class="text-dark small d-block">{{ $reply->sender_name }} {{ __('dashboard.supplier_role_tag') }}</strong>
                                <small class="text-muted fs-7">{{ $reply->created_at->diffForHumans() }}</small>
                            </div>
                        </div>
                        <div class="p-3 p-md-4 bg-white border rounded-4 shadow-sm max-w-2xl text-dark leading-relaxed ms-md-4 w-100">
                            {!! nl2br(e($reply->message)) !!}

                            @if(!empty($reply->attachments))
                                <div class="mt-3 pt-3 border-top">
                                    <small class="fw-bold text-muted d-block mb-2"><i class="fa-solid fa-paperclip me-1"></i>{{ __('dashboard.attached_files_label') }}</small>
                                    <div class="d-flex flex-wrap gap-2">
                                        @foreach($reply->attachments as $attachment)
                                            <a href="{{ asset($attachment) }}" target="_blank" class="btn btn-sm btn-outline-navy rounded-3 small fw-semibold">
                                                <i class="fa-solid fa-file-arrow-down me-1"></i> {{ __('dashboard.preview_attached_file') }}
                                            </a>
                                        @endforeach
                                    </div>
                                </div>
                            @endif
                        </div>
                    </div>
                @else
                    <div class="d-flex flex-column align-items-end mb-4 text-start">
                        <div class="d-flex align-items-center gap-2 mb-2">
                            <div class="text-end">
                                <strong class="text-navy small d-block">{{ __('dashboard.call_center_team') }}</strong>
                                <small class="text-muted fs-7">{{ $reply->created_at->diffForHumans() }}</small>
                            </div>
                            <span class="badge bg-supplier-primary text-white rounded-circle p-2 d-inline-flex align-items-center justify-content-center shadow-xs" style="width: 36px; height: 36px;">
                                <i class="fa-solid fa-headset fs-6"></i>
                            </span>
                        </div>
                        <div class="p-3 p-md-4 text-white rounded-4 shadow-sm max-w-2xl leading-relaxed me-md-4 w-100" style="background: linear-gradient(135deg, #0f172a 0%, #1e293b 100%);">
                            {!! nl2br(e($reply->message)) !!}

                            @if(!empty($reply->attachments))
                                <div class="mt-3 pt-3 border-top border-white border-opacity-25">
                                    <small class="fw-bold text-white-50 d-block mb-2"><i class="fa-solid fa-paperclip me-1"></i>{{ __('dashboard.attachments_from_support') }}</small>
                                    <div class="d-flex flex-wrap gap-2">
                                        @foreach($reply->attachments as $attachment)
                                            <a href="{{ asset($attachment) }}" target="_blank" class="btn btn-sm btn-light text-dark rounded-3 small fw-semibold shadow-xs">
                                                <i class="fa-solid fa-download me-1"></i> {{ __('dashboard.download_preview') }}
                                            </a>
                                        @endforeach
                                    </div>
                                </div>
                            @endif
                        </div>
                    </div>
                @endif
            @endforeach
        </div>

        <!-- Add Reply Form -->
        @if($ticket->status !== 'closed')
            <div class="card-footer bg-white p-3 p-md-4 border-top">
                <h6 class="fw-bold text-dark mb-3"><i class="fa-solid fa-reply me-1 text-navy"></i>{{ __('dashboard.add_new_reply') }}</h6>
                <form action="{{ route('supplier.support_tickets.reply', $ticket->id) }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    <div class="mb-3">
                        <textarea name="message" rows="4" class="form-control rounded-3 p-3" placeholder="{{ __('dashboard.write_reply_placeholder') }}" required></textarea>
                    </div>

                    <div class="d-flex flex-column flex-sm-row justify-content-between align-items-start align-items-sm-center gap-3">
                        <div class="w-100 w-sm-auto">
                            <input type="file" name="attachments[]" class="form-control rounded-3" multiple accept="image/*,.pdf,.doc">
                        </div>
                        <button type="submit" class="btn btn-supplier-primary px-5 py-2.5 rounded-3 fw-bold shadow-sm w-100 w-sm-auto">
                            <i class="fa-solid fa-paper-plane me-1"></i> {{ __('dashboard.send_reply') }}
                        </button>
                    </div>
                </form>
            </div>
        @else
            <div class="card-footer bg-light p-3 p-md-4 text-center text-muted border-top">
                <i class="fa-solid fa-lock me-1"></i> {{ __('dashboard.ticket_closed_notice') }}
            </div>
        @endif
    </div>

</div>

<style>
    .ticket-show-hero-banner {
        background: linear-gradient(135deg, #0f172a 0%, #1e293b 50%, #2563eb 100%);
        border-radius: 1.25rem;
        color: #ffffff;
        position: relative;
        overflow: hidden;
        box-shadow: 0 10px 30px rgba(15, 23, 42, 0.22);
        padding: 2.25rem 2rem;
        margin-bottom: 1.75rem;
    }

    .ticket-show-hero-banner::before {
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

    .ticket-show-hero-banner::after {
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
        .ticket-show-hero-banner {
            padding: 1.75rem 1.5rem;
        }
    }

    @media (max-width: 767.98px) {
        .ticket-show-hero-banner {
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

    @media (min-width: 768px) {
        .border-end-md {
            border-left: 1px solid #e2e8f0 !important;
        }
    }
</style>
@endsection
