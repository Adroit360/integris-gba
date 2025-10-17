@extends('layouts.headless')
@section('content')
<div class="o-page__card">
    <div class="c-card u-mb-xsmall">
        <header class="c-card__header u-pt-medium u-text-center">
            <img src="{{ URL::asset('img/logo.png') }}" width="240px" alt="GBA Logo">
            <h1 class="u-h3 u-mb-zero">Reset Password</h1>
        </header>
        
        <form class="c-card__body" method="POST" action="{{ route('password.update') }}">
            @csrf
            <input type="hidden" name="token" value="{{ $token }}">

            <div class="c-field u-mb-small">
                <label class="c-field__label" for="email">Email Address</label>
                <input id="email" type="email" class="c-input form-control{{ $errors->has('email') ? ' is-invalid' : '' }}" name="email" value="{{ old('email') }}" id="email" placeholder="Enter your email" required autofocus>

                @if ($errors->has('email'))
                    <span class="invalid-feedback" role="alert">
                        <strong>{{ $errors->first('email') }}</strong>
                    </span>
                @endif
            </div>
            <div class="c-field u-mb-small">
                <label class="c-field__label" for="password">Password</label> 
                <input class="c-input form-control{{ $errors->has('password') ? ' is-invalid' : '' }}" type="password" name="password" id="password" placeholder="Enter Password" autocomplete="off" required>
                @if ($errors->has('password'))
                    <span class="invalid-feedback" role="alert">
                        <strong>{{ $errors->first('password') }}</strong>
                    </span>
                @endif
            </div>

            <div class="c-field u-mb-small">
                <label class="c-field__label" for="password-confirm">Confirm Password</label> 
                <input class="c-input" type="password" name="password_confirmation" id="password-confirm" placeholder="Confirm Password" autocomplete="off" required>
            </div>
            <button class="c-btn c-btn--info c-btn--fullwidth" type="submit">Reset Password</button>

        </form>
    </div>
</div>
@endsection