<!doctype html>
<html lang="{{ app()->getLocale() }}" dir="{{ app()->getLocale() == 'ar' ? 'rtl' : 'ltr' }}">

<head>
    <!-- Required meta tags -->
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    @yield('meta')
    <link rel="icon" type="image/png" href="{{ asset('asset/v1/site/defaulte')}}/img/favicon.png">
    <!-- Bootstrap CSS -->
    @if (app()->getLocale() == 'ar')
        <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.rtl.min.css"
            integrity="sha384-dpuaG1suU0eT09tx5plTaGMLBsfDLzUCCUXOY2j/LSvXYuG6Bqs43ALlhIqAJVRb" crossorigin="anonymous">
    @else
        <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
            integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
    @endif
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
    <!-- styles  -->
    <link rel="stylesheet" href="{{ asset('asset/v1/users/dashboard') }}/test/css/style.css">
    <link rel="stylesheet" href="{{ asset('asset/v1/users/dashboard') }}/test/css/default-theme.css">
    <link rel="stylesheet" href="{{ asset('asset/v1/users/dashboard') }}/test/css/appmedia.css">
    @yield('css')
    <!-- fonts  -->
    <link rel="stylesheet" href="{{ asset('asset/v1/users/dashboard') }}/fonts/all.css">
    <link rel="stylesheet" href="{{ asset('asset/v1/users/dashboard') }}/css/appfont.css">
    @yield('fonts')
    <!-- js files -->
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    @yield('header_js')
    <!-- google analitics -->
    @yield('google_analitics')

    <title>@yield('title')</title>
    <!--page style-->
    @yield('style')
    <style>
        /* Multi-Store RTL/LTR Directional Fixes & Layout Flexbox Containment */
        .app-wraper {
            overflow-x: hidden !important;
        }
        .content-side {
            min-width: 0 !important;
            max-width: 100% !important;
        }
        html[dir="ltr"] .app-sidebar.side {
            margin-left: -250px !important;
            margin-right: 0 !important;
        }
        html[dir="rtl"] .app-sidebar.side {
            margin-right: -250px !important;
            margin-left: 0 !important;
        }
        .navbar {
            justify-content: space-between !important;
        }
        html[dir="ltr"] .left-nav-menu {
            margin-left: auto !important;
            margin-right: 0 !important;
        }
        html[dir="rtl"] .left-nav-menu {
            margin-right: auto !important;
            margin-left: 0 !important;
        }
    </style>
</head>

<body>
    {{ last_seen_user() }}
    <!-- Start Main  -->
    <div class="container-fluid app-wraper ">
    <div class="content-side">
        @yield('navbar')
        
        @yield('content')

        <!-- Footer -->
        <div class="footer">
            <div class="text-center">
                <small>{{ __('dashboard.all_rights_reserved') }} 
                    <a href="{{ route('site.index') }}" target="_blank">
                        {!! get_platform_data('platform_name')->value !!}
                    </a> 
                    &copy; <script>document.write(new Date().getFullYear())</script>
                </small>
            </div>
        </div>
    </div>
        @yield('sidbar')   <!-- صححت sidbar إلى sidebar -->
</div>

    <!-- End Main  -->

    <!-- Bootstrap js -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"
        integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous">
    </script>
    <!--App js-->
    <script src="{{ asset('asset/v1/users/dashboard') }}/js/jQuery-v3-7-1.js"></script>
    <script src="{{ asset('asset/v1/users/dashboard') }}/js/app.js"></script>
    @include('users/sellers/components/navbar/js/user_notification_js')
    @include('users/suppliers/components/navbar/js/user_notification_js')
    @include('sweetalert::alert')
    @yield('footer_js')
</body>

</html>
