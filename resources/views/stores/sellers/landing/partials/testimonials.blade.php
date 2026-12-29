{{-- Testimonials Section --}}
@if (!empty($content['testimonials']))
    <section class="py-5 bg-light">
        <div class="container">
            <div class="text-center mb-5">
                <h2 class="fw-bold text-dark">{{ __('store.customer_reviews_heading') }}</h2>
                <p class="text-muted">{{ __('store.verified_buyers_count') }}</p>
            </div>
            <div class="row g-4">
                @foreach ($content['testimonials'] as $testimonial)
                    <div class="col-md-4">
                        <div class="card border-0 shadow-sm rounded-4 p-4 h-100">
                            <div class="text-warning mb-2">
                                @for ($i = 0; $i < ($testimonial['rating'] ?? 5); $i++)
                                    <i class="fa-solid fa-star"></i>
                                @endfor
                            </div>
                            <p class="text-dark fw-semibold mb-3">"{{ $testimonial['comment'] ?? '' }}"</p>
                            <div class="mt-auto d-flex align-items-center gap-2">
                                <div class="avatar bg-primary-subtle text-plum rounded-circle d-flex align-items-center justify-content-center fw-bold"
                                    style="width: 38px; height: 38px;">
                                    <i class="fa-solid fa-user"></i>
                                </div>
                                <div>
                                    <h6 class="mb-0 fw-bold">{{ $testimonial['name'] ?? '' }}</h6>
                                    <small class="text-muted">{{ $testimonial['city'] ?? '' }}</small>
                                </div>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </section>
@endif
