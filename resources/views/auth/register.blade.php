@extends('layouts.headless')
@section('content')
<div class="o-page__card">
    <div class="c-card u-mb-xsmall">
        <header class="c-card__header u-pt-medium u-text-center">
            <img src="{{ URL::asset('img/logo.png') }}" width="240px" alt="GBA Logo">
            <h1 class="u-h3 u-mb-zero">Create an Account</h1>
        </header>
        
        <form class="c-card__body" method="POST" action="{{ route('register') }}">
            @csrf

            {{-- <input type="text" id="search" placeholder="search employee..."> --}}

            <div class="c-field">
                <label class="c-field__label" for="search">My Bar Number</label>
                <input id="search" type="text" class="c-input{{ $errors->has('bar_number') ? ' c-input--danger' : '' }}" name="bar_number" value="{{ old('bar_number') }}" id="bar_number" placeholder="Enter Bar Number (eg. 0000)" required autofocus>
                @if ($errors->has('bar_number'))
                    <small class="c-field__message u-color-danger">
                        <i class="fa fa-times-circle"></i>{{ $errors->first('bar_number') }}
                    </small>
                @endif
            </div>

            <p class="u-mt-small u-mb-zero v-success u-text-center"></p>

            <hr class="u-mt-medium u-mb-small">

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
                <label class="c-field__label" for="email">Email Address</label>
                <input id="email" type="text" class="c-input{{ $errors->has('email') ? ' c-input--danger' : '' }}" name="email" value="{{ old('email') }}" id="email" placeholder="Enter your Email" required autofocus>

                @if ($errors->has('email'))
                    <small class="c-field__message u-color-danger">
                        <i class="fa fa-times-circle"></i>{{ $errors->first('email') }}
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

            <div class="c-field u-mb-small">
                <label class="c-field__label" for="password-confirm">Confirm Password</label> 
                <input class="c-input" type="password" name="password_confirmation" id="password-confirm" placeholder="Confirm Password" autocomplete="off" required>
            </div>

            @include('partials.truestmt')

            <button class="c-btn c-btn--info c-btn--fullwidth" type="submit">Register</button>

        </form>
    </div>

    <div class="o-line u-ph-small">
        <a class="u-text-mute u-text-small" href="{{ route('login') }}">Already Have an Account? Login</a>
    </div>
</div>
@endsection

@section('scripts')
<script>
    $(function() {
        $('#search').on("blur", function(){
            var searchVal = $('#search').val();
            if (searchVal != '') {
                $.ajax({
                    url: '{{ url('search/whitelist/data?id=') }}' + $('#search').val(),
                    dataType: 'json',
                    success: function (data) {
                        if(data == 'error'){
                            $('.v-success').text('Bar # does not exist in our records');
                        }else{
                            $('.v-success').html('<strong>My Name:</strong> ' + data);
                        }
                    },
                    error: function (data) {
                    }
                });
            }
        })
    });
</script>
@endsection