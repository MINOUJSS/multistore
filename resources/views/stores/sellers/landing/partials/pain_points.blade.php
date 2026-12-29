{{-- Pain Points / The Problem Section --}}
@if (!empty($content['pain_points']))
    <section class="py-5 bg-white">
        <div class="container">
            <div class="text-center max-w-700 mx-auto mb-5">
                <span class="badge bg-danger-subtle text-danger px-3 py-1.5 rounded-pill fw-bold fs-6">
                    <i class="fa-solid fa-triangle-exclamation me-1"></i> {{ __('store.facing_problems') }}
                </span>
                <h2 class="fw-bold text-dark mt-3">{{ __('store.why_you_need_product') }}</h2>
            </div>
            <div class="row justify-content-center">
                <div class="col-lg-8">
                    @foreach ($content['pain_points'] as $pain)
                        <div class="pain-box">
                            <i class="fa-solid fa-circle-xmark me-2 text-danger"></i> {{ $pain }}
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
    </section>
@endif
