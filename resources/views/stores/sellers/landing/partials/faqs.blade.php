{{-- FAQs Section --}}
@if (!empty($faqsList))
    <section class="py-5 bg-light">
        <div class="container">
            <div class="text-center mb-5">
                <span class="badge bg-primary-subtle text-plum px-3 py-1.5 rounded-pill fw-bold fs-6 mb-2">
                    <i class="fa-solid fa-circle-question me-1"></i> {{ __('store.faq_answers_badge') }}
                </span>
                <h2 class="fw-bold text-dark">{{ __('store.faq_heading') }}</h2>
                <p class="text-muted small">{{ __('store.faq_subheading') }}</p>
            </div>
            <div class="row justify-content-center">
                <div class="col-lg-8">
                    <div class="accordion" id="faqAccordion">
                        @foreach ($faqsList as $index => $faq)
                            <div class="accordion-item border-0 mb-3 rounded-4 shadow-sm overflow-hidden">
                                <h2 class="accordion-header">
                                    <button class="accordion-button fw-bold {{ $index === 0 ? '' : 'collapsed' }}"
                                        type="button" data-bs-toggle="collapse"
                                        data-bs-target="#faq-{{ $index }}">
                                        <i class="fa-solid fa-circle-question text-plum me-2"></i> {{ $faq['question'] ?? '' }}
                                    </button>
                                </h2>
                                <div id="faq-{{ $index }}"
                                    class="accordion-collapse collapse {{ $index === 0 ? 'show' : '' }}"
                                    data-bs-parent="#faqAccordion">
                                    <div class="accordion-body text-muted lh-base bg-white">
                                        {{ $faq['answer'] ?? '' }}
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>
    </section>
@endif
