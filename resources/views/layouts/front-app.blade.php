<!doctype html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <!-- CSRF Token -->
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ config('app.name') }}  @yield('title')</title>

    <meta name="description" content="" />
    <meta name="author" content="" /> 
    <link href="{{asset('/frontend-assets/css/styles.css')}}" rel="stylesheet" />
    <link rel="icon" type="image/x-icon" href="{{asset('/frontend-assets/img/favicon.ico')}}" />
    <script data-search-pseudo-elements defer src="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.11.2/js/all.min.js" crossorigin="anonymous"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/feather-icons/4.24.1/feather.min.js" crossorigin="anonymous"></script>
    @stack('css')
</head>
<body>
    <div id="layoutDefault">
        <div id="layoutDefault_content">
            <main>
                @include('layouts.frontend-partials.nav')
                @yield('content')
            </main>
        </div>
        <div id="layoutDefault_footer">
            @include('layouts.frontend-partials.footer')
        </div>
    </div>
    <script src="https://code.jquery.com/jquery-3.4.1.min.js"></script>
    <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.3.1/js/bootstrap.bundle.min.js" crossorigin="anonymous"></script>
    <script src="{{asset('frontend-assets/js/scripts.js')}}"></script>
    @stack('script')
</body>
</html>