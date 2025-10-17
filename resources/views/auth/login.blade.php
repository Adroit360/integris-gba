@extends('layouts.headless')
@section('content')
<div class="o-page__card">
    <div class="c-card u-mb-xsmall">
        <header class="c-card__header u-pt-medium u-text-center">
            <img src="{{ URL::asset('img/logo.png') }}" width="240px" alt="GBA Logo">
            <h1 class="u-h3 u-mb-zero">Please login.</h1>
        </header>
        
        <form class="c-card__body" method="POST" action="{{ route('login') }}">
            @csrf
            <div class="c-field u-mb-small">
                <label class="c-field__label" for="username">Username</label>
                <input id="username" type="text" class="c-input{{ $errors->has('username') ? ' c-input--danger' : '' }}" name="username" value="{{ old('username') }}" id="username" placeholder="Enter your username" required autofocus>

                @if ($errors->has('username'))
                    <small class="c-field__message u-color-danger">
                        <i class="fa fa-times-circle"></i>{{ $errors->first('username') }}
                    </small>
                @endif
            </div>

            <div class="c-field u-mb-small">
                <label class="c-field__label" for="password">Password</label> 
                <input class="c-input{{ $errors->has('password') ? ' c-input--danger' : '' }}" type="password" name="password" id="password" placeholder="Enter Password" autocomplete="off" required>
                @if ($errors->has('password'))
                    <small class="c-field__message u-color-danger">
                        <i class="fa fa-times-circle"></i>{{ $errors->first('password') }}
                    </small>
                @endif
            </div>

            <button class="c-btn c-btn--info c-btn--fullwidth" type="submit">Sign In</button>

        </form>
    </div>

    <div class="o-line u-ph-small">
        <a class="u-text-mute u-text-small" href="{{ route('register') }}">Don’t have an account? Register</a>
        <a class="u-text-mute u-text-small" href="{{ route('password.request') }}">Forgot Password?</a>
    </div>
</div>
@endsection