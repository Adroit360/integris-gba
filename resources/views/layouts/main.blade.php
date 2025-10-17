<!doctype html>
<html lang="en-us">
<head>
    <meta charset="utf-8">
    <meta http-equiv="x-ua-compatible" content="ie=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <!-- Google Font -->
    <link href="https://fonts.googleapis.com/css?family=Source+Sans+Pro:400,400i,600" rel="stylesheet">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ config('app.name', 'GhBar Portal') }}</title>
    <link rel="stylesheet" href="{{ URL::asset('css/main.min.css') }}">
    <link rel="stylesheet" href="{{ URL::asset('css/custom.css') }}">
</head>
<body>
    <!--[if lte IE 9]>
        <p class="browserupgrade">You are using an <strong>outdated</strong> browser. Please <a href="http://browsehappy.com/">upgrade your browser</a> to improve your experience and security.</p>
    <![endif]-->
    
    <header class="c-navbar">
        <a class="c-navbar__brand" href="{{ route('home') }}">
            <img src="{{ URL::asset('img/logo.png') }}" alt="Dashboard's Logo">
        </a>
       
        <div class="c-field c-field--inline u-text-right u-hidden-down@tablet u-ml-auto u-mr-small">
            {{ Auth::user()->name }}
        </div>

        
        <div class="c-dropdown dropdown">
            <a  class="c-avatar c-avatar--xsmall has-dropdown dropdown-toggle" href="#" id="dropdwonMenuAvatar" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                <img class="c-avatar__img" src="{{ URL::asset('img/avatar-72.jpg') }}" alt="User's Profile Picture">
            </a>

            <div class="c-dropdown__menu dropdown-menu dropdown-menu-right" aria-labelledby="dropdwonMenuAvatar">
                <!-- Authentication Links -->
                @guest
                    <a class="nav-link" href="{{ route('login') }}">{{ __('Login') }}</a>
                    @if (Route::has('register'))
                        <a class="nav-link" href="{{ route('register') }}">{{ __('Register') }}</a>
                    @endif
                @else
                    <a class="c-dropdown__item dropdown-item" href="{{ route('changePass') }}">Settings</a>
                    <a class="c-dropdown__item dropdown-item" href="{{ route('logout') }}"
                       onclick="event.preventDefault();
                                     document.getElementById('logout-form').submit();">
                        {{ __('Logout') }}
                    </a>

                    <form id="logout-form" action="{{ route('logout') }}" method="POST" style="display: none;">
                        @csrf
                    </form>
                @endguest
            </div>
        </div>
    </header>

    <div class="container">
        <div class="row">
            <div class="col-sm-12">
                @include('partials.status')
                <div class="u-mv-large u-text-center">
                    @yield('salute')
                </div>
            </div>
        </div>

        @yield('content')
    </div>

    <!-- Main javascsript -->
    <script src="{{ URL::asset('js/main.min.js') }}"></script>
</body>
</html>