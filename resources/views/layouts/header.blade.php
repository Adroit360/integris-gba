<header class="c-navbar u-mb-medium">
    <a class="c-navbar__brand" href="{{ route('home') }}">
        <img src="{{ URL::asset('img/logo.png') }}" alt="Dashboard's Logo">
    </a>
   
    <div class="c-field c-field--inline u-text-right u-hidden-down@tablet u-ml-auto u-mr-small">
        @auth {{ Auth::user()->fullName() }} @endauth
    </div>

    @auth
    <div class="c-dropdown dropdown">
        <a  class="c-avatar c-avatar--xsmall has-dropdown dropdown-toggle" href="#" id="dropdwonMenuAvatar" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
            <img class="c-avatar__img" src="{{ URL::asset('/uploads/avatars/'.Auth::user()->avatar) }}" alt="User's Profile Picture">
        </a>

        <div class="c-dropdown__menu dropdown-menu dropdown-menu-right" aria-labelledby="dropdwonMenuAvatar">
            <!-- Authentication Links -->
            @guest
                <a class="nav-link" href="{{ route('login') }}">{{ __('Login') }}</a>
                @if (Route::has('register'))
                    <a class="nav-link" href="{{ route('register') }}">{{ __('Register') }}</a>
                @endif
            @else
                <a class="c-dropdown__item dropdown-item" href="{{ route('receipts.index') }}">View Receipts</a>
                <a class="c-dropdown__item dropdown-item" href="{{ route('changePass') }}">Change Password</a>
                <a class="c-dropdown__item dropdown-item" href="{{ route('settings') }}">Settings</a>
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
    @endauth
</header>

<div class="container">
    @include('partials.status')
</div>