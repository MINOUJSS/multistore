@extends('layouts.users.dashboard.app')

@section('google_analitics')
        @if(
          get_platform_data('google_analitics') &&
          get_platform_data('google_analitics')->status == 'active' &&
          !empty(get_platform_data('google_analitics')->value)
      )

      @php
          $measurementId = get_platform_data('google_analitics')->value;
      @endphp

      <script async src="https://www.googletagmanager.com/gtag/js?id={{ $measurementId }}"></script>

      <script>
      window.dataLayer = window.dataLayer || [];

      function gtag() {
          dataLayer.push(arguments);
      }

      gtag('js', new Date());
      gtag('config', '{{ $measurementId }}');
      </script>

      @endif     
@endsection

@section('style')
@include('users.suppliers.components.content.shipping.css.style')
@endsection

@section('meta')
<meta name="csrf-token" content="{{ csrf_token() }}">
@endsection

@section('title')
  {{ __('dashboard.shipping_page_title') }}
@endsection

@section('navbar')
    @include('users.suppliers.components.navbar.navbar')
@endsection

@section('sidbar')
    @include('users.suppliers.components.sidbar.sidbar')
@endsection

@section('content')
{{-- Your Content Here   --}}
  @include('users.suppliers.components.content.shipping.index')
@endsection

@section('footer_js')
    @include('users.suppliers.components.content.shipping.js.yalidin_js')
    @include('users.suppliers.components.content.shipping.js.zrexpress_js')
    @include('users.suppliers.components.content.shipping.js.dhd_js')
    @include('users.suppliers.components.content.shipping.js.maystro_js')
    @include('users.suppliers.components.content.shipping.js.delete_company_js')
@endsection