<div class="row g-3 mt-2">
    <div class="col-sm-12 col-md-6 col-lg-3">
        <div class="card border-0 shadow-sm rounded-4 h-100 bg-white dashboard-stat-card">
            <div class="card-body p-3">
                <div class="d-flex align-items-center justify-content-between mb-3">
                    <span class="stat-icon-wrapper bg-indigo-subtle text-indigo">
                        <i class="fa-solid fa-cart-arrow-down fa-lg"></i>
                    </span>
                    <span class="badge bg-indigo-subtle text-indigo px-2.5 py-1 rounded-pill fw-semibold small">{{ __("dashboard.this_week") }}</span>
                </div>
                <h6 class="text-muted fw-semibold small mb-1">{{ __("dashboard.week_orders") }}</h6>
                <h3 class="fw-bold mb-2 text-dark">{{ $supplier->ordersThisWeek->count() }}</h3>
                <div class="d-flex align-items-center gap-1 small">
                    @if ($isWeekAllIncrease)
                        <span class="badge bg-emerald-subtle text-emerald border-0 rounded-pill"><i class="fa-solid fa-arrow-up me-1"></i>{{ $percentageAllWeekChange }}%</span>
                    @else
                        <span class="badge bg-rose-subtle text-rose border-0 rounded-pill"><i class="fa-solid fa-arrow-down me-1"></i>{{ $percentageAllWeekChange }}%</span>
                    @endif
                    <span class="text-muted small ms-1">{{ __("dashboard.vs_last_week") }}</span>
                </div>
            </div>
        </div>
    </div>
    <div class="col-sm-12 col-md-6 col-lg-3">
        <div class="card border-0 shadow-sm rounded-4 h-100 bg-white dashboard-stat-card">
            <div class="card-body p-3">
                <div class="d-flex align-items-center justify-content-between mb-3">
                    <span class="stat-icon-wrapper bg-emerald-subtle text-emerald">
                        <i class="fa-solid fa-cart-plus fa-lg"></i>
                    </span>
                    <span class="badge bg-emerald-subtle text-emerald px-2.5 py-1 rounded-pill fw-semibold small">{{ __("dashboard.this_week") }}</span>
                </div>
                <h6 class="text-muted fw-semibold small mb-1">{{ __("dashboard.confirmed_week") }}</h6>
                <h3 class="fw-bold mb-2 text-dark">{{ $supplier->ordersConfirmedThisWeek->count() }}</h3>
                <div class="d-flex align-items-center gap-1 small">
                    @if ($isWeekDeliveredIncrease)
                        <span class="badge bg-emerald-subtle text-emerald border-0 rounded-pill"><i class="fa-solid fa-arrow-up me-1"></i>{{ $percentageDeliveredWeekChange }}%</span>
                    @else
                        <span class="badge bg-rose-subtle text-rose border-0 rounded-pill"><i class="fa-solid fa-arrow-down me-1"></i>{{ $percentageDeliveredWeekChange }}%</span>
                    @endif
                    <span class="text-muted small ms-1">{{ __("dashboard.vs_last_week") }}</span>
                </div>
            </div>
        </div>
    </div>
    <div class="col-sm-12 col-md-6 col-lg-3">
        <div class="card border-0 shadow-sm rounded-4 h-100 bg-white dashboard-stat-card">
            <div class="card-body p-3">
                <div class="d-flex align-items-center justify-content-between mb-3">
                    <span class="stat-icon-wrapper bg-rose-subtle text-rose">
                        <i class="fa-solid fa-cart-shopping fa-lg"></i>
                    </span>
                    <span class="badge bg-rose-subtle text-rose px-2.5 py-1 rounded-pill fw-semibold small">{{ __("dashboard.this_week") }}</span>
                </div>
                <h6 class="text-muted fw-semibold small mb-1">{{ __("dashboard.cancelled_week") }}</h6>
                <h3 class="fw-bold mb-2 text-dark">{{ $supplier->ordersCanceledThisWeek->count() }}</h3>
                <div class="d-flex align-items-center gap-1 small">
                    @if ($isWeekCanceledIncrease)
                        <span class="badge bg-rose-subtle text-rose border-0 rounded-pill"><i class="fa-solid fa-arrow-up me-1"></i>{{ $PercentageCanceledWeekChange }}%</span>
                    @else
                        <span class="badge bg-emerald-subtle text-emerald border-0 rounded-pill"><i class="fa-solid fa-arrow-down me-1"></i>{{ $PercentageCanceledWeekChange }}%</span>
                    @endif
                    <span class="text-muted small ms-1">{{ __("dashboard.vs_last_week") }}</span>
                </div>
            </div>
        </div>
    </div>
    <div class="col-sm-12 col-md-6 col-lg-3">
        <div class="card border-0 shadow-sm rounded-4 h-100 bg-white dashboard-stat-card">
            <div class="card-body p-3">
                <div class="d-flex align-items-center justify-content-between mb-3">
                    <span class="stat-icon-wrapper bg-indigo-subtle text-indigo">
                        <i class="fa-solid fa-dolly fa-lg"></i>
                    </span>
                    <span class="badge bg-indigo-subtle text-indigo px-2.5 py-1 rounded-pill fw-semibold small">{{ __("dashboard.this_week") }}</span>
                </div>
                <h6 class="text-muted fw-semibold small mb-1">{{ __('dashboard.completed_this_week') }}</h6>
                <h3 class="fw-bold mb-2 text-dark">{{ $supplier->ordersdeliveredThisWeek->count() }}</h3>
                <div class="d-flex align-items-center gap-1 small">
                    @if ($isWeekConfirmedIncrease)
                        <span class="badge bg-emerald-subtle text-emerald border-0 rounded-pill"><i class="fa-solid fa-arrow-up me-1"></i>{{ $percentageConfirmedWeekChange }}%</span>
                    @else
                        <span class="badge bg-rose-subtle text-rose border-0 rounded-pill"><i class="fa-solid fa-arrow-down me-1"></i>{{ $percentageConfirmedWeekChange }}%</span>
                    @endif
                    <span class="text-muted small ms-1">{{ __("dashboard.vs_last_week") }}</span>
                </div>
            </div>
        </div>
    </div>
</div>