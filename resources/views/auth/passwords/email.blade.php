@extends('layouts.headless')
@section('content')
<div class="o-page__card">
    <div class="c-card u-mb-xsmall">
        <header class="c-card__header u-pt-medium u-text-center">
            <img src="{{ URL::asset('img/logo.png') }}" width="240px" alt="GBA Logo">
            <h1 class="u-h3 u-mb-zero">Reset Password</h1>
        </header>
        
        <form class="c-card__body" method="POST" action="{{ route('password.email') }}">
            @csrf
            <div class="c-field u-mb-small">
                <label class="c-field__label" for="email">Email Address</label>
                <input id="email" type="email" class="c-input {{ errorClass('email', $errors) }}" name="email" value="{{ old('email') }}" id="email" placeholder="Enter your email" required autofocus>
                {!! errorText('email', $errors) !!}
            </div>
            <button class="c-btn c-btn--info c-btn--fullwidth" type="submit">Send Password Reset Link</button>

        </form>
    </div>

    <div class="o-line u-ph-small">
        <a class="u-text-mute u-text-small" href="{{ route('register') }}">Don’t have an account? Register</a>
        <a class="u-text-mute u-text-small" href="{{ route('login') }}">Login</a>
    </div>
</div>
@endsection