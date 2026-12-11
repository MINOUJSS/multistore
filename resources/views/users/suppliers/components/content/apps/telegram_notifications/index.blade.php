<div class="container-fluid py-3 px-3 px-md-4">
    @php
        $plan_id = get_supplier_data(auth()->user()->tenant_id)->plan_subscription->plan_id;
        $telegrame_chat_id = get_user_data(auth()->user()->tenant_id)->telegrame_chat_id;
        $apps_count = $telegrame_chat_id->count();
    @endphp

    <!-- Hero Welcome Banner -->
    <div class="tg-hero-banner">
        <div class="row align-items-center position-relative" style="z-index: 2;">
            <div class="col-lg-7 mb-3 mb-lg-0">
                <div class="d-inline-flex flex-wrap align-items-center gap-2 px-3 py-1 rounded-pill bg-white text-dark small fw-semibold mb-3 shadow-sm">
                    <i class="fab fa-telegram text-navy"></i>
                    <span>{{ __('dashboard.badge_telegram_notifications_supplier') }}</span>
                    <span class="opacity-50">|</span>
                    <span class="text-muted fw-normal">{{ now()->locale('ar')->translatedFormat('l, j F Y') }}</span>
                </div>
                <h1 class="fw-bold mb-2 text-white text-start fs-3 fs-md-2">
                    {{ __('dashboard.telegram_wholesale_settings_header') }}
                </h1>
                <p class="text-white-50 mb-0 fs-6" style="max-width: 580px; line-height: 1.6;">
                    {{ __('dashboard.telegram_wholesale_connect_desc') }}
                </p>
            </div>
            <div class="col-lg-5 text-lg-end">
                <div class="d-flex flex-wrap gap-2 justify-content-lg-end">
                    <a href="https://t.me/MinouDZShopbot?start=start" target="_blank"
                        class="btn btn-telegram-connect fw-bold px-4 py-2 rounded-pill border-0 shadow-sm d-inline-flex align-items-center justify-content-center gap-2 flex-fill flex-lg-grow-0">
                        <i class="fab fa-telegram fs-5"></i>
                        <span>{{ __('dashboard.connect_telegram_account') }}</span>
                    </a>
                    <a href="{{ route('supplier.apps') }}"
                        class="btn btn-light text-dark fw-bold px-4 py-2 rounded-pill border-0 shadow-sm d-inline-flex align-items-center justify-content-center gap-2 flex-fill flex-lg-grow-0">
                        <i class="fas fa-arrow-right text-navy"></i>
                        <span>{{ __('dashboard.back_to_apps') }}</span>
                    </a>
                    <button
                        class="btn btn-warning text-dark fw-bold px-4 py-2 rounded-pill border-0 shadow-sm d-inline-flex align-items-center justify-content-center gap-2 flex-fill flex-lg-grow-0"
                        data-bs-toggle="modal" data-bs-target="#addTelegramModal"
                        @if (($plan_id == 1 && $apps_count >= 1) || ($plan_id == 2 && $apps_count >= 1) || ($plan_id == 3 && $apps_count >= 1)) disabled @endif>
                        <i class="fas fa-plus"></i>
                        <span>{{ __('dashboard.add_chat_id') }}</span>
                    </button>
                </div>
            </div>
        </div>
    </div>

    <!-- Help & Tutorial Guide Collapsible Section -->
    <div class="card border-0 shadow-sm rounded-4 mb-4 overflow-hidden bg-white tg-help-card">
        <!-- Interactive Card Header / Collapse Trigger -->
        <div class="card-header bg-white border-0 p-3 p-md-3.5 d-flex flex-wrap align-items-center justify-content-between gap-3 cursor-pointer"
            data-bs-toggle="collapse" data-bs-target="#telegramHelpCollapse" aria-expanded="false"
            aria-controls="telegramHelpCollapse" id="telegramHelpHeader">
            <div class="d-flex align-items-center gap-3">
                <div class="stat-icon-wrapper rounded-3 text-white shadow-sm"
                    style="background: linear-gradient(135deg, #0f172a 0%, #2563eb 100%); width: 44px; height: 44px;">
                    <i class="fa-solid fa-circle-question fs-5"></i>
                </div>
                <div>
                    <div class="d-flex align-items-center gap-2 mb-0.5">
                        <h5 class="fw-bold text-dark mb-0 fs-6">{{ __('dashboard.telegram_wholesale_guide_header') }}
                        </h5>
                        <span class="badge bg-primary-subtle text-primary rounded-pill px-2.5 py-0.5 small fw-bold">
                            {{ __('dashboard.quick_guide') }}</span>
                    </div>
                    <p class="text-muted small mb-0">{{ __('dashboard.telegram_wholesale_guide_subtitle') }}
                    </p>
                </div>
            </div>

            <div class="d-flex align-items-center gap-2 ms-auto ms-md-0">
                <!-- Video Trigger Button (Stop propagation so clicking it directly opens modal without toggling collapse) -->
                <button type="button"
                    class="btn btn-danger btn-sm text-white fw-bold px-3 py-2 rounded-pill shadow-xs d-inline-flex align-items-center gap-2"
                    data-bs-toggle="modal" data-bs-target="#telegramVideoModal" onclick="event.stopPropagation();">
                    <i class="fa-brands fa-youtube fs-6"></i>
                    <span>{{ __('dashboard.watch_video_tutorial') }}</span>
                </button>

                <!-- Collapse Arrow Icon Indicator -->
                <div class="btn btn-light btn-sm rounded-circle p-2 d-flex align-items-center justify-content-center"
                    style="width: 34px; height: 34px;">
                    <i class="fa-solid fa-chevron-down text-secondary tg-chevron transition-transform"></i>
                </div>
            </div>
        </div>

        <!-- Collapsible Content Body -->
        <div class="collapse" id="telegramHelpCollapse">
            <div class="card-body p-4 pt-1 bg-white border-top border-light">

                <!-- Steps Grid (4 Visual Steps) -->
                <div class="row g-3 my-2">
                    <!-- Step 1 -->
                    <div class="col-md-6 col-xl-3">
                        <div class="p-3.5 rounded-4 border bg-light h-100 tg-step-box position-relative">
                            <div class="d-flex align-items-center justify-content-between mb-3">
                                <span
                                    class="badge bg-primary text-white rounded-circle fs-6 fw-bold d-flex align-items-center justify-content-center"
                                    style="width: 32px; height: 32px;">1</span>
                                <i class="fab fa-telegram fs-4 text-info"></i>
                            </div>
                            <h6 class="fw-bold text-dark mb-1 fs-6">{{ __('dashboard.telegram_step_1_title') }}</h6>
                            <p class="text-muted small mb-2.5 leading-relaxed">
                                {{ __('dashboard.telegram_step_1_desc') }}

                            </p>
                            <a href="https://t.me/MinouDZShopbot?start=start" target="_blank"
                                class="btn btn-sm btn-info text-white rounded-pill px-3 py-1 fw-bold small d-inline-flex align-items-center gap-1.5 shadow-2xs">
                                <i class="fab fa-telegram-plane"></i>
                                <span>{{ __('dashboard.open_bot_directly') }}</span>
                            </a>
                        </div>
                    </div>

                    <!-- Step 2 -->
                    <div class="col-md-6 col-xl-3">
                        <div class="p-3.5 rounded-4 border bg-light h-100 tg-step-box position-relative">
                            <div class="d-flex align-items-center justify-content-between mb-3">
                                <span
                                    class="badge bg-primary text-white rounded-circle fs-6 fw-bold d-flex align-items-center justify-content-center"
                                    style="width: 32px; height: 32px;">2</span>
                                <i class="fa-solid fa-id-card-clip fs-4 text-warning"></i>
                            </div>
                            <h6 class="fw-bold text-dark mb-1 fs-6">{{ __('dashboard.telegram_step_2_title') }}</h6>
                            <p class="text-muted small mb-0 leading-relaxed">
                                {{ __('dashboard.telegram_step_2_desc') }}

                            </p>
                        </div>
                    </div>

                    <!-- Step 3 -->
                    <div class="col-md-6 col-xl-3">
                        <div class="p-3.5 rounded-4 border bg-light h-100 tg-step-box position-relative">
                            <div class="d-flex align-items-center justify-content-between mb-3">
                                <span
                                    class="badge bg-primary text-white rounded-circle fs-6 fw-bold d-flex align-items-center justify-content-center"
                                    style="width: 32px; height: 32px;">3</span>
                                <i class="fa-solid fa-plus-circle fs-4 text-success"></i>
                            </div>
                            <h6 class="fw-bold text-dark mb-1 fs-6">{{ __('dashboard.telegram_step_3_title') }}</h6>
                            <p class="text-muted small mb-0 leading-relaxed">
                                {{ __('dashboard.telegram_step_3_desc') }}

                            </p>
                        </div>
                    </div>

                    <!-- Step 4 -->
                    <div class="col-md-6 col-xl-3">
                        <div class="p-3.5 rounded-4 border bg-light h-100 tg-step-box position-relative">
                            <div class="d-flex align-items-center justify-content-between mb-3">
                                <span
                                    class="badge bg-success text-white rounded-circle fs-6 fw-bold d-flex align-items-center justify-content-center"
                                    style="width: 32px; height: 32px;">4</span>
                                <i class="fa-solid fa-boxes-stacked fs-4 text-primary"></i>
                            </div>
                            <h6 class="fw-bold text-dark mb-1 fs-6">
                                {{ __('dashboard.telegram_wholesale_step_4_title') }}</h6>
                            <p class="text-muted small mb-0 leading-relaxed">
                                {{ __('dashboard.telegram_wholesale_step_4_desc') }}

                            </p>
                        </div>
                    </div>
                </div>

                <!-- Bottom Video Highlight Bar -->
                <div
                    class="p-3 mt-3 rounded-3 bg-danger-subtle border border-danger-subtle d-flex flex-wrap align-items-center justify-content-between gap-3">
                    <div class="d-flex align-items-center gap-2.5">
                        <i class="fa-brands fa-youtube fs-3 text-danger"></i>
                        <div>
                            <div class="fw-bold text-dark small">{{ __('dashboard.prefer_video_explanation') }}</div>
                            <div class="text-muted" style="font-size: 0.8rem;">
                                {{ __('dashboard.watch_short_video_desc') }}</div>
                        </div>
                    </div>
                    <button type="button"
                        class="btn btn-danger text-white fw-bold px-3.5 py-2 rounded-pill shadow-xs d-inline-flex align-items-center gap-2"
                        data-bs-toggle="modal" data-bs-target="#telegramVideoModal">
                        <i class="fa-solid fa-play"></i>
                        <span>{{ __('dashboard.play_video_tutorial') }}</span>
                    </button>
                </div>

            </div>
        </div>
    </div>

    <!-- Statistical Indicator Cards Grid -->
    <div class="row g-3 mb-4">
        <!-- 1. Total Configured Telegram Chats -->
        <div class="col-6 col-md-3">
            <div class="card border-0 shadow-sm rounded-4 h-100 bg-white hover-lift transition-all">
                <div class="card-body p-3.5">
                    <div class="d-flex align-items-center justify-content-between mb-3">
                        <span class="avatar avatar-md rounded-3 bg-navy-subtle text-navy fw-bold">
                            <i class="fab fa-telegram-plane fs-5"></i>
                        </span>
                        <span
                            class="badge bg-light text-secondary rounded-pill small">{{ __('dashboard.all') }}</span>
                    </div>
                    <h3 class="fw-bold mb-1 text-dark fs-4">{{ $telegramSettings->count() }}</h3>
                    <p class="text-muted small mb-0 fw-semibold">{{ __('dashboard.total_chat_ids_added') }}</p>
                </div>
            </div>
        </div>

        <!-- 2. Active Telegram Chats -->
        <div class="col-6 col-md-3">
            <div class="card border-0 shadow-sm rounded-4 h-100 bg-white hover-lift transition-all">
                <div class="card-body p-3.5">
                    <div class="d-flex align-items-center justify-content-between mb-3">
                        <span class="avatar avatar-md rounded-3 bg-success-subtle text-success fw-bold">
                            <i class="fa-solid fa-circle-check fs-5"></i>
                        </span>
                        <span
                            class="badge bg-success-subtle text-success rounded-pill small">{{ __('dashboard.active') }}</span>
                    </div>
                    <h3 class="fw-bold mb-1 text-dark fs-4">
                        {{ $telegramSettings->where('status', 'active')->count() }}
                    </h3>
                    <p class="text-muted small mb-0 fw-semibold">{{ __('dashboard.active_telegram_notifications') }}
                    </p>
                </div>
            </div>
        </div>

        <!-- 3. Inactive Telegram Chats -->
        <div class="col-6 col-md-3">
            <div class="card border-0 shadow-sm rounded-4 h-100 bg-white hover-lift transition-all">
                <div class="card-body p-3.5">
                    <div class="d-flex align-items-center justify-content-between mb-3">
                        <span class="avatar avatar-md rounded-3 bg-secondary-subtle text-secondary fw-bold">
                            <i class="fa-solid fa-circle-pause fs-5"></i>
                        </span>
                        <span
                            class="badge bg-secondary-subtle text-secondary rounded-pill small">{{ __('dashboard.disabled') }}</span>
                    </div>
                    <h3 class="fw-bold mb-1 text-dark fs-4">
                        {{ $telegramSettings->where('status', '!=', 'active')->count() }}</h3>
                    <p class="text-muted small mb-0 fw-semibold">{{ __('dashboard.disabled_telegram_notifications') }}
                    </p>
                </div>
            </div>
        </div>

        <!-- 4. Plan Limit -->
        <div class="col-6 col-md-3">
            <div class="card border-0 shadow-sm rounded-4 h-100 bg-white hover-lift transition-all">
                <div class="card-body p-3.5">
                    <div class="d-flex align-items-center justify-content-between mb-3">
                        <span class="avatar avatar-md rounded-3 bg-info-subtle text-info fw-bold">
                            <i class="fa-solid fa-layer-group fs-5"></i>
                        </span>
                        <span
                            class="badge bg-info-subtle text-info rounded-pill small">{{ __('dashboard.plan_limit') }}</span>
                    </div>
                    <h3 class="fw-bold mb-1 text-dark fs-4">1</h3>
                    <p class="text-muted small mb-0 fw-semibold">{{ __('dashboard.max_plan_limit') }}</p>
                </div>
            </div>
        </div>
    </div>

    <!-- Telegram Data Table Card -->
    <div class="card border-0 shadow-sm rounded-4 overflow-hidden mb-4 bg-white">
        <div
            class="card-header bg-white border-0 py-3.5 px-3 px-md-4 d-flex flex-wrap align-items-center justify-content-between gap-2 border-bottom border-light">
            <div class="d-flex flex-wrap align-items-center gap-2">
                <span class="avatar avatar-md rounded-3 bg-navy-subtle text-navy fw-bold me-1"
                    style="width: 38px; height: 38px; display: inline-flex; align-items: center; justify-content: center;">
                    <i class="fab fa-telegram fs-6"></i>
                </span>
                <h5 class="fw-bold mb-0 text-dark fs-6">{{ __('dashboard.telegram_wholesale_settings_list') }}</h5>
            </div>
            <div class="d-flex align-items-center gap-2">
                <a href="https://t.me/MinouDZShopbot?start=start" target="_blank"
                    class="btn btn-outline-info rounded-3 px-3 py-2 fs-6 fw-bold d-inline-flex align-items-center gap-2">
                    <i class="fab fa-telegram"></i>
                    <span>{{ __('dashboard.connect_telegram_account') }}</span>
                </a>
                <button
                    class="btn btn-supplier-primary rounded-3 px-3 py-2 fs-6 fw-bold shadow-sm d-inline-flex align-items-center gap-2"
                    data-bs-toggle="modal" data-bs-target="#addTelegramModal"
                    @if (($plan_id == 1 && $apps_count >= 1) || ($plan_id == 2 && $apps_count >= 1) || ($plan_id == 3 && $apps_count >= 1)) disabled @endif>
                    <i class="fas fa-plus"></i>
                    <span>{{ __('dashboard.add_chat_id') }}</span>
                </button>
            </div>
        </div>
        <div class="card-body p-0 p-md-3">
            <div class="table-responsive telegram-table-responsive custom-table-scroll">
                <table class="table table-hover align-middle mb-0 telegram-table">
                    <thead class="bg-light-subtle text-secondary small text-uppercase fw-bold border-bottom">
                        <tr>
                            <th width="60" class="ps-4 text-nowrap">#</th>
                            <th class="text-nowrap">{{ __('dashboard.telegram_chat_id') }}</th>
                            <th width="140" class="text-center text-nowrap">{{ __('dashboard.status') }}</th>
                            <th width="180" class="text-center pe-4 text-nowrap">{{ __('dashboard.action') }}</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($telegramSettings as $index => $telegram)
                            <tr id="row-{{ $telegram->id }}">
                                <td scope="row" data-label="#" class="ps-md-4 fw-bold text-secondary">
                                    {{ $index + 1 }}
                                </td>
                                <td data-label="{{ __('dashboard.telegram_chat_id') }}">
                                    <div class="d-flex align-items-center gap-2">
                                        <span class="avatar avatar-xs rounded-circle text-white fw-bold me-1"
                                            style="width: 28px; height: 28px; display: inline-flex; align-items: center; justify-content: center; font-size: 11px; background-color: #0088cc;">
                                            <i class="fab fa-telegram-plane"></i>
                                        </span>
                                        <span class="fw-bold text-dark font-monospace fs-6">
                                            {{ json_decode($telegram->data)->chat_id }}
                                        </span>
                                    </div>
                                </td>
                                <td data-label="{{ __('dashboard.status') }}" class="text-center">
                                    <span
                                        class="badge {{ $telegram->status === 'active' ? 'bg-success-subtle text-success border border-success' : 'bg-secondary-subtle text-secondary border border-secondary' }} rounded-pill px-3 py-1.5 fw-semibold">
                                        {{ $telegram->status === 'active' ? __('dashboard.active') : __('dashboard.disabled') }}
                                    </span>
                                </td>
                                <td data-label="{{ __('dashboard.action') }}" class="text-center pe-md-4">
                                    <div class="d-flex align-items-center justify-content-center gap-2">
                                        <!-- زر التعديل -->
                                        <button
                                            class="btn btn-warning btn-sm rounded-3 px-3 py-1.5 edit-btn d-inline-flex align-items-center gap-1"
                                            data-id="{{ $telegram->id }}"
                                            data-chat_id="{{ json_decode($telegram->data)->chat_id }}"
                                            data-status="{{ $telegram->status }}">
                                            <i class="fas fa-edit"></i>
                                            <span>{{ __('dashboard.edit') }}</span>
                                        </button>

                                        <!-- زر الحذف -->
                                        <button
                                            class="btn btn-danger btn-sm rounded-3 px-3 py-1.5 delete-btn d-inline-flex align-items-center gap-1"
                                            data-id="{{ $telegram->id }}">
                                            <i class="fas fa-trash"></i>
                                            <span>{{ __('dashboard.delete') }}</span>
                                        </button>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<!-- مودال (نموذج إضافة الإعدادات) -->
<div class="modal fade" id="addTelegramModal" tabindex="-1" aria-labelledby="addTelegramModalLabel"
    aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow-lg rounded-4 overflow-hidden">
            <div class="modal-header text-white py-3.5 px-4"
                style="background: linear-gradient(135deg, #0f172a 0%, #1e293b 100%);">
                <div class="d-flex align-items-center gap-2">
                    <span class="avatar avatar-sm rounded-3 bg-white bg-opacity-20 text-white"
                        style="width: 32px; height: 32px; display: inline-flex; align-items: center; justify-content: center;">
                        <i class="fab fa-telegram-plane"></i>
                    </span>
                    <h5 class="modal-title fw-bold mb-0 fs-6 text-white" id="addTelegramModalLabel">
                        {{ __('dashboard.add_telegram_settings') }}</h5>
                </div>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"
                    aria-label="{{ __('dashboard.close') }}"></button>
            </div>
            <div class="modal-body p-4 bg-white">
                <form id="AddTelegramNotificationForm">
                    <input type="hidden" name="app_name" value="telegram_notifications">

                    <div class="mb-3.5">
                        <label class="form-label fw-bold text-dark small">{{ __('dashboard.telegram_chat_id') }} <span
                                class="text-danger">*</span></label>
                        <div class="input-group">
                            <span class="input-group-text bg-light border-end-0 rounded-start-3 text-muted"><i
                                    class="fab fa-telegram"></i></span>
                            <input type="text" name="chat_id" id="chat_id"
                                class="form-control rounded-end-3 shadow-none border-start-0"
                                placeholder="{{ __('dashboard.enter_chat_id') }}">
                        </div>
                        <div class="invalid-feedback d-block mt-1 small" id="error-chat_id"></div>
                    </div>

                    <div class="p-3 bg-light rounded-3 border mb-4">
                        <div class="form-check form-switch d-flex align-items-center justify-content-between p-0 mb-0">
                            <label class="form-check-label fw-bold text-dark small mb-0" for="status">
                                {{ __('dashboard.auto_activate_notifications') }}</label>
                            <input class="form-check-input ms-0 shadow-none" type="checkbox" name="status"
                                id="status" checked style="width: 2.5em; height: 1.25em;">
                        </div>
                    </div>

                    <button type="submit"
                        class="btn btn-supplier-primary w-100 rounded-3 py-2.5 fw-bold shadow-sm d-inline-flex align-items-center justify-content-center gap-2">
                        <i class="fa-solid fa-floppy-disk"></i>
                        <span>{{ __('dashboard.save_and_add_settings') }}</span>
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>

<!-- مودال تعديل الإعدادات -->
<div class="modal fade" id="editTelegramModal" tabindex="-1" aria-labelledby="editTelegramModalLabel"
    aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow-lg rounded-4 overflow-hidden">
            <div class="modal-header text-white py-3.5 px-4"
                style="background: linear-gradient(135deg, #0f172a 0%, #1e293b 100%);">
                <div class="d-flex align-items-center gap-2">
                    <span class="avatar avatar-sm rounded-3 bg-white bg-opacity-20 text-white"
                        style="width: 32px; height: 32px; display: inline-flex; align-items: center; justify-content: center;">
                        <i class="fas fa-edit"></i>
                    </span>
                    <h5 class="modal-title fw-bold mb-0 fs-6 text-white" id="editTelegramModalLabel">
                        {{ __('dashboard.edit_telegram_settings') }}</h5>
                </div>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"
                    aria-label="{{ __('dashboard.close') }}"></button>
            </div>
            <div class="modal-body p-4 bg-white">
                <form id="EditTelegramNotificationForm">
                    <input type="hidden" name="id" id="edit_id">
                    <input type="hidden" name="app_name" value="telegram_notifications">

                    <div class="mb-3.5">
                        <label class="form-label fw-bold text-dark small">{{ __('dashboard.telegram_chat_id') }} <span
                                class="text-danger">*</span></label>
                        <div class="input-group">
                            <span class="input-group-text bg-light border-end-0 rounded-start-3 text-muted"><i
                                    class="fab fa-telegram"></i></span>
                            <input type="text" name="chat_id" id="edit_chat_id"
                                class="form-control rounded-end-3 shadow-none border-start-0"
                                placeholder="{{ __('dashboard.enter_chat_id') }}">
                        </div>
                        <div class="invalid-feedback d-block mt-1 small" id="error-chat_id"></div>
                    </div>

                    <div class="p-3 bg-light rounded-3 border mb-4">
                        <div class="form-check form-switch d-flex align-items-center justify-content-between p-0 mb-0">
                            <label class="form-check-label fw-bold text-dark small mb-0" for="edit_status">
                                {{ __('dashboard.activate_notifications') }}</label>
                            <input class="form-check-input ms-0 shadow-none" type="checkbox" name="status"
                                id="edit_status" checked style="width: 2.5em; height: 1.25em;">
                        </div>
                    </div>

                    <button type="submit"
                        class="btn btn-supplier-primary w-100 rounded-3 py-2.5 fw-bold shadow-sm d-inline-flex align-items-center justify-content-center gap-2">
                        <i class="fa-solid fa-floppy-disk"></i>
                        <span>{{ __('dashboard.save_changes') }}</span>
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>

<!-- YouTube Tutorial Video Modal -->
<div class="modal fade" id="telegramVideoModal" tabindex="-1" aria-labelledby="telegramVideoModalLabel"
    aria-hidden="true" dir="rtl">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content border-0 shadow-lg rounded-4 overflow-hidden">
            <div class="modal-header bg-dark text-white py-3 px-4 border-0">
                <div class="d-flex align-items-center gap-2.5">
                    <i class="fa-brands fa-youtube text-danger fs-4"></i>
                    <h5 class="modal-title fw-bold fs-6 mb-0 text-white" id="telegramVideoModalLabel">
                        {{ __('dashboard.video_tutorial_title') }}
                    </h5>
                </div>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"
                    aria-label="{{ __('dashboard.close') }}"></button>
            </div>
            <div class="modal-body p-0 bg-black">
                <div class="ratio ratio-16x9">
                    <iframe id="telegramTutorialIframe"
                        src="https://www.youtube.com/embed/nA_yWLP2ruk?start=19&enablejsapi=1"
                        title="{{ __('dashboard.video_modal_title_tooltip') }}"
                        allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share"
                        allowfullscreen>
                    </iframe>
                </div>
            </div>
            <div class="modal-footer bg-light py-2 px-4 border-0 d-flex justify-content-between align-items-center">
                <small class="text-muted">
                    <i class="fa-solid fa-info-circle me-1 text-primary"></i>
                    {{ __('dashboard.can_follow_steps_while_watching') }}
                </small>
                <button type="button" class="btn btn-secondary btn-sm px-3 rounded-pill"
                    data-bs-dismiss="modal">{{ __('dashboard.close') }}</button>
            </div>
        </div>
    </div>
</div>

<style>
    /* ================================
       PURE CSS RESPONSIVE TABLE PROTOCOL (SAFE-UI-STYLING SKILL)
       Targeting screens up to 1024.98px (Tablets / iPad / 1024px displays)
       ================================ */
    @media (max-width: 1024.98px) {

        .telegram-table-responsive table.telegram-table,
        .telegram-table-responsive table.telegram-table tbody,
        .telegram-table-responsive table.telegram-table tr,
        .telegram-table-responsive table.telegram-table td,
        .telegram-table-responsive table.telegram-table th {
            display: block !important;
            width: 100% !important;
            box-sizing: border-box !important;
        }

        .telegram-table-responsive table.telegram-table thead {
            display: none !important;
        }

        .telegram-table-responsive table.telegram-table tbody tr {
            background: #ffffff !important;
            border: 1px solid #e2e8f0 !important;
            border-radius: 16px !important;
            margin-bottom: 1.25rem !important;
            padding: 0.85rem 1.15rem !important;
            box-shadow: 0 4px 14px rgba(0, 0, 0, 0.04) !important;
            transition: transform 0.2s ease, box-shadow 0.2s ease;
        }

        .telegram-table-responsive table.telegram-table tbody tr:hover {
            box-shadow: 0 8px 20px rgba(0, 0, 0, 0.08) !important;
        }

        .telegram-table-responsive table.telegram-table tbody td,
        .telegram-table-responsive table.telegram-table tbody th {
            display: flex !important;
            justify-content: space-between !important;
            align-items: center !important;
            padding: 0.75rem 0.5rem !important;
            border: none !important;
            border-bottom: 1px dashed #e2e8f0 !important;
            white-space: normal !important;
            text-align: right !important;
            font-size: 0.9rem;
        }

        .telegram-table-responsive table.telegram-table tbody td:last-child {
            border-bottom: none !important;
        }

        .telegram-table-responsive table.telegram-table tbody td::before,
        .telegram-table-responsive table.telegram-table tbody th::before {
            content: attr(data-label);
            font-weight: 700;
            color: #64748b;
            font-size: 0.85rem;
            margin-left: 1rem;
            flex-shrink: 0;
        }
    }

    /* Responsive adjustments specifically for 768px - 1024px tablet landscape screens */
    @media (min-width: 768px) and (max-width: 1024.98px) {
        .telegram-table-responsive table.telegram-table tbody tr {
            display: grid !important;
            grid-template-columns: repeat(2, 1fr) !important;
            gap: 0.5rem 1.5rem !important;
            padding: 1.25rem !important;
        }

        .telegram-table-responsive table.telegram-table tbody td,
        .telegram-table-responsive table.telegram-table tbody th {
            border-bottom: 1px dashed #f1f5f9 !important;
        }

        .telegram-table-responsive table.telegram-table tbody th[data-label="#"] {
            grid-column: 1 / -1;
            border-bottom: 1px solid #e2e8f0 !important;
            padding-bottom: 0.5rem !important;
        }

        .telegram-table-responsive table.telegram-table tbody td[data-label="الإجراء"],
        .telegram-table-responsive table.telegram-table tbody td[data-label="{{ __('dashboard.action') }}"] {
            grid-column: 1 / -1;
            border-bottom: none !important;
            padding-top: 0.5rem !important;
        }
    }

    /* Optimization for Desktop Screens > 1024px */
    @media (min-width: 1025px) {
        .telegram-table th {
            font-size: 0.82rem;
            letter-spacing: 0.3px;
            padding: 0.9rem 0.75rem;
        }

        .telegram-table td,
        .telegram-table th {
            padding: 0.85rem 0.75rem;
            font-size: 0.875rem;
        }
    }

    .card,
    .card-body {
        min-width: 0 !important;
        max-width: 100% !important;
    }

    .table-responsive {
        width: 100% !important;
        max-width: 100% !important;
        min-width: 0 !important;
        overflow-x: auto !important;
        -webkit-overflow-scrolling: touch;
        display: block;
    }

    .custom-table-scroll {
        -webkit-overflow-scrolling: touch;
        overflow-x: auto !important;
        scrollbar-width: thin;
        scrollbar-color: #cbd5e1 #f8fafc;
    }

    .custom-table-scroll::-webkit-scrollbar {
        height: 6px;
    }

    .custom-table-scroll::-webkit-scrollbar-track {
        background: #f8fafc;
        border-radius: 4px;
    }

    .custom-table-scroll::-webkit-scrollbar-thumb {
        background: #cbd5e1;
        border-radius: 4px;
    }

    .custom-table-scroll::-webkit-scrollbar-thumb:hover {
        background: #94a3b8;
    }

    .tg-hero-banner {
        background: linear-gradient(135deg, #0f172a 0%, #1e293b 50%, #2563eb 100%);
        border-radius: 1.25rem;
        color: #ffffff;
        position: relative;
        overflow: hidden;
        box-shadow: 0 10px 30px rgba(15, 23, 42, 0.22);
        padding: 2.25rem 2rem;
        margin-bottom: 1.75rem;
    }

    .tg-hero-banner::before {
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

    .tg-hero-banner::after {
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

    .btn-telegram-connect {
        background: #0088cc !important;
        color: #ffffff !important;
        transition: background-color 0.2s ease, transform 0.2s ease;
    }

    .btn-telegram-connect:hover {
        background: #0077b3 !important;
        color: #ffffff !important;
    }

    @media (max-width: 991.98px) {
        .tg-hero-banner {
            padding: 1.75rem 1.5rem;
        }
    }

    @media (max-width: 767.98px) {
        .tg-hero-banner {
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

    .hover-lift {
        transition: transform 0.2s ease, box-shadow 0.2s ease;
    }

    .hover-lift:hover {
        transform: translateY(-4px);
        box-shadow: 0 10px 20px rgba(0, 0, 0, 0.08) !important;
    }

    .avatar-md {
        width: 48px;
        height: 48px;
        display: flex;
        align-items: center;
        justify-content: center;
    }

    /* Help Section Custom Styles */
    .tg-help-card {
        border: 1px solid rgba(15, 23, 42, 0.15) !important;
        transition: all 0.25s ease;
    }

    .tg-help-card:hover {
        border-color: rgba(37, 99, 235, 0.35) !important;
    }

    .tg-step-box {
        transition: transform 0.2s ease, box-shadow 0.2s ease;
        border-color: #e2e8f0 !important;
    }

    .tg-step-box:hover {
        transform: translateY(-3px);
        box-shadow: 0 8px 18px rgba(0, 0, 0, 0.05);
        border-color: #cbd5e1 !important;
    }

    .tg-chevron {
        transition: transform 0.3s cubic-bezier(0.4, 0, 0.2, 1);
    }

    .cursor-pointer {
        cursor: pointer;
    }
</style>

<!-- Tutorial Video Modal Control & Collapse Listener Script -->
<script>
    document.addEventListener('DOMContentLoaded', function() {
        const videoModal = document.getElementById('telegramVideoModal');
        if (videoModal) {
            // Stop YouTube video audio when modal is closed
            videoModal.addEventListener('hidden.bs.modal', function() {
                const iframe = document.getElementById('telegramTutorialIframe');
                if (iframe) {
                    const currentSrc = iframe.src;
                    iframe.src = '';
                    iframe.src = currentSrc;
                }
            });
        }

        // Toggle chevron rotation on collapse show/hide
        const helpCollapse = document.getElementById('telegramHelpCollapse');
        const helpHeader = document.getElementById('telegramHelpHeader');
        if (helpCollapse && helpHeader) {
            helpCollapse.addEventListener('show.bs.collapse', function() {
                const chevron = helpHeader.querySelector('.tg-chevron');
                if (chevron) {
                    chevron.style.transform = 'rotate(180deg)';
                }
            });
            helpCollapse.addEventListener('hide.bs.collapse', function() {
                const chevron = helpHeader.querySelector('.tg-chevron');
                if (chevron) {
                    chevron.style.transform = 'rotate(0deg)';
                }
            });
        }
    });
</script>
