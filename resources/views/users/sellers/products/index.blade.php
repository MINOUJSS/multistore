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
@section('meta')
<meta name="csrf-token" content="{{ csrf_token() }}">
@endsection
@section('css')
<!-- Modal css -->
<link rel="stylesheet" href="{{ asset('asset/v1/users/dashboard/css/modal.css') }}" />
<!-- Include stylesheet -->
<link href="https://cdn.jsdelivr.net/npm/quill@2.0.3/dist/quill.snow.css" rel="stylesheet" />
<link href="https://unpkg.com/filepond/dist/filepond.min.css" rel="stylesheet">
@endsection
@section('title')
  {{ __('dashboard.products_page_title') }}
@endsection

@section('style')
    <style>
      #logoPreview
      {
        height: 100px !important;
        width:100px !important;
      }
      #add_logoPreview
      {
        height: 100px !important;
        width:100px !important;
      }
      #dropzone {
        height: 100px;
        width:100px;
        cursor: pointer;
        border: 2px dashed #706c6cfd;
        border-radius: 5px;
        align-content: center;
        text-align: center;
      }
      #add_dropzone {
        height: 100px;
        width:100px;
        cursor: pointer;
        border: 2px dashed #706c6cfd;
        border-radius: 5px;
        align-content: center;
        text-align: center;
      }
      .dropzone {
        height: 100px;
        width:100%;
        cursor: pointer;
        border: 2px dashed #706c6cfd;
        border-radius: 5px;
        align-content: center;
        text-align: center;
      }
      .add_dropzone {
        height: 100px;
        width:100%;
        cursor: pointer;
        border: 2px dashed #706c6cfd;
        border-radius: 5px;
        align-content: center;
        text-align: center;
      }
    </style>
@endsection

@section('navbar')
    @include('users.sellers.components.navbar.navbar')
@endsection

@section('sidbar')
    @include('users.sellers.components.sidbar.sidbar')
@endsection

@section('content')
{{-- Your Content Here   --}}
  @include('users.sellers.components.content.products.index')
@endsection

@section('footer_js')
@include('users.sellers.components.content.products.js.multi-upload-image-js')
@include('users.sellers.components.content.products.js.quill-editor-js')
@include('users.sellers.components.content.products.js.edit-product-btn-action-js')
@include('users.sellers.components.content.products.js.add-product-variation-js')
@include('users.sellers.components.content.products.js.add-product-discount-js')
@include('users.sellers.components.content.products.js.product-offers-js')
@include('users.sellers.components.content.products.js.add-product-video-js')
@include('users.sellers.components.content.products.js.validate-and-update-edite-product-modal-js')
@include('users.sellers.components.content.products.js.single-upload-image-js')
@include('users.sellers.components.content.products.js.show-product-attribute-js')
@include('users.sellers.components.content.products.js.add-product-attribute-js')
@include('users.sellers.components.content.products.js.delete-product-js')
@include('users.sellers.components.content.products.js.save-product-js')
@include('users.sellers.components.content.products.js.search-product-js')
@include('users.sellers.components.content.products.js.digital-product-js')

<script src="https://unpkg.com/filepond/dist/filepond.min.js"></script>
@include('users.sellers.components.content.products.js.filepond-js')
@include('users.sellers.components.content.products.js.landing-pages-js')

@endsection