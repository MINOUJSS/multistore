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

@section('title')
    {{ __('dashboard.order_form_section_title') }}
@endsection

@section('style')
    <style>
        #logoPreview {
            height: 100px;
            width: 100px;
        }

        #dropzone {
            height: 100px;
            width: 100px;
            cursor: pointer;
            border: 2px dashed #706c6cfd;
            border-radius: 5px;
            align-content: center;
            text-align: center;
        }

        /*----------*/
        .order-form {
            border: 1px solid {{ get_store_parimary_color(auth()->user()->tenant_id) }} !important;
            box-shadow: 0 0 5px {{ get_store_parimary_color(auth()->user()->tenant_id) }} !important;
        }

        .form-btn-primary {
            border: 1px solid {{ get_store_parimary_color(auth()->user()->tenant_id) }} !important;
            background-color: {{ get_store_parimary_color(auth()->user()->tenant_id) }} !important;
            color: {{ get_store_footer_text_color(auth()->user()->tenant_id) }} !important;
        }

        .form-btn-primary:hover {
            box-shadow: 0 0 5px {{ get_store_parimary_color(auth()->user()->tenant_id) }} !important;
            background-color: {{ get_store_parimary_color(auth()->user()->tenant_id) }} !important;
        }

        .form-select {
            border: 1px solid {{ get_store_parimary_color(auth()->user()->tenant_id) }} !important;
        }

        .form-select:focus {
            box-shadow: 0 0 5px {{ get_store_parimary_color(auth()->user()->tenant_id) }} !important;
        }

        .form-input,
        .form-textarea {
            border: 1px solid {{ get_store_parimary_color(auth()->user()->tenant_id) }} !important;
        }

        .form-input.form-control:focus,
        .form-textarea:focus {
            box-shadow: 0 0 5px {{ get_store_parimary_color(auth()->user()->tenant_id) }} !important;
        }

        .form-btn {
            border: 1px solid {{ get_store_parimary_color(auth()->user()->tenant_id) }} !important;
        }

        /*----------*/
    </style>
@endsection

@section('navbar')
    @include('users.suppliers.components.navbar.navbar')
@endsection

@section('sidbar')
    @include('users.suppliers.components.sidbar.sidbar')
@endsection

@section('content')
    {{-- Your Content Here   --}}
    @include('users.suppliers.components.content.pages.sections.order_form.index')
@endsection

@section('footer_js')
    @include('users.suppliers.components.content.pages.sections.order_form.js.index_js')
    @include('users.suppliers.components.content.pages.sections.order_form.js.controller_js')
    @include('users.suppliers.components.content.pages.sections.order_form.js.submitform_js')
@endsection
