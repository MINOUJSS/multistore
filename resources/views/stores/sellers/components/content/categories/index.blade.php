<div class="container">
@if (!empty($categories))
<section class="featured-products py-5">
  <div class="container">
    <h2 class="text-center mb-5 fade-in title">{{ __('store.featured_categories') }}</h2>
    <div class="row g-3 justify-content-center">

      <!-- All Categories Card -->
      <div class="col-6 col-sm-4 col-md-3 col-lg-2">
        <div class="card text-center shadow-sm border-0 zoom-hover p-2 h-100">
          <img src="{{ asset('asset/v1/users/store/img/categories/0.png') }}" class="rounded-circle mx-auto d-block" alt="{{ __('store.all_categories') }}" width="80" height="80">
          <div class="card-body p-2">
            <h6 class="card-title fw-bold mb-1 small">{{ __('store.all_categories') }}</h6>
            <p class="text-muted small mb-2">{{ __('store.latest_products') }}</p>
            <a href="/products" class="btn btn-sm btn-outline-primary btn-ripple w-100">{{ __('store.view') }}</a>
          </div>
        </div>
      </div>

      <!-- Dynamic Category Cards -->
      @foreach ($categories as $key => $category)
      <div class="col-6 col-sm-4 col-md-3 col-lg-2">
        <div class="card text-center shadow-sm border-0 zoom-hover p-2 h-100">
          <img src="{{ asset($category->image) }}" class="rounded-circle mx-auto d-block" alt="{{ $category->category->name }}" width="80" height="80">
          <div class="card-body p-2">
            <h6 class="card-title fw-bold mb-1 small">{{ $category->category->name }}</h6>
            <p class="text-muted small mb-2">{{ Str::limit($category->category->description, 30) }}</p>
            <a href="/products-by-category/{{ $category->category_id }}" class="btn btn-sm btn-outline-primary btn-ripple w-100">{{ __('store.view') }}</a>
          </div>
        </div>
      </div>
      @endforeach

    </div>
  </div>
</section>
@endif
</div>
