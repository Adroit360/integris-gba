<!doctype html>
<html lang="en-us">
<head>
    <meta charset="utf-8">
    <meta http-equiv="x-ua-compatible" content="ie=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <!-- Google Font -->
    <link href="https://fonts.googleapis.com/css?family=Source+Sans+Pro:400,400i,600" rel="stylesheet">

    <!-- Stylesheet -->
    <!-- CSRF Token -->
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ config('app.name', 'GhBar Portal') }}</title>
    <link rel="stylesheet" href="{{ URL::asset('css/carousel.min.css') }}">
    <link rel="stylesheet" href="{{ URL::asset('css/main.min.css') }}">
    <link rel="stylesheet" href="{{ URL::asset('css/helpers.css') }}">
    <link rel="stylesheet" href="{{ URL::asset('css/custom.css') }}">
</head>
<body>
    <!--[if lte IE 9]>
        <p class="browserupgrade">You are using an <strong>outdated</strong> browser. Please <a href="http://browsehappy.com/">upgrade your browser</a> to improve your experience and security.</p>
    <![endif]-->

    @include('layouts.header')

    <div class="container">
        @yield('content')
    </div>

    <!-- Main javascsript -->
    <script src="{{ URL::asset('js/main.js') }}"></script>
    <script src="{{ URL::asset('js/main.min.js') }}"></script>
    <script src="{{ URL::asset('js/custom.js') }}"></script>
    {{-- <script src="{{ URL::asset('js/jquery.min.js') }}"></script> --}}
    <script src="{{ URL::asset('js/bootstrap.min.js') }}"></script>

    @yield('scripts')
</body>
</html>