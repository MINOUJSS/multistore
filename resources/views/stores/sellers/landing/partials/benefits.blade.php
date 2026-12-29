{{-- Features & Benefits Section --}}
@php
    $extractedSpecs = $content['specs'] ?? ($content['infographic']['specs'] ?? []);
@endphp
@if (!empty($content['benefits']) || !empty($extractedSpecs))
    <section class="py-5 bg-light">
        <div class="container">
            @if (!empty($content['benefits']))
                <div class="text-center mb-5">
                    <span class="badge-offer mb-2">{{ __('store.exclusive_features') }}</span>
                    <h2 class="fw-bold text-dark">{{ __('store.what_you_will_receive') }}</h2>
                </div>
                <div class="row g-4">
                    @foreach ($content['benefits'] as $benefit)
                        <div class="col-md-6 col-lg-3">
                            <div class="feature-card">
                                <div class="feature-icon">
                                    <i class="fa-solid fa-check"></i>
                                </div>
                                <h5 class="fw-bold text-dark mb-2">{{ $benefit['title'] ?? '' }}</h5>
                                <p class="text-muted small mb-0 lh-base">{{ $benefit['description'] ?? '' }}</p>
                            </div>
                        </div>
                    @endforeach
                </div>
            @endif

            @if (!empty($extractedSpecs) && is_array($extractedSpecs))
                <div class="mt-5">
                    <div class="card border-0 shadow-sm rounded-4 p-4 spec-sheet-card">
                        <div class="d-flex align-items-center justify-content-between mb-3 flex-wrap gap-2">
                            <h5 class="fw-bold text-dark mb-0">
                                <i class="fa-solid fa-list-check text-plum me-2"></i>{{ __('store.key_features') }}
                            </h5>
                            <span class="badge-offer small">{{ $product->name }}</span>
                        </div>
                        <div class="row g-2">
                            @foreach ($extractedSpecs as $spec)
                                @if (!empty($spec['label']) || !empty($spec['value']))
                                    <div class="col-md-6">
                                        <div class="d-flex align-items-center justify-content-between p-2.5 rounded-3 bg-light border spec-item-box">
                                            <span class="text-muted small fw-semibold">{{ $spec['label'] ?? '' }}</span>
                                            <span class="fw-bold text-dark small text-end">{{ $spec['value'] ?? '' }}</span>
                                        </div>
                                    </div>
                                @endif
                            @endforeach
                        </div>
                    </div>
                </div>
            @endif
        </div>
    </section>
@endif
