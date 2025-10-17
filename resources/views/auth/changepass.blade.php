@extends('layouts.app')
@section('content')
    <div class="row">
        <div class="col-md-6 offset-md-3">
            @include('layouts.back')
            <h2 class="u-mb-xsmall u-text-center">Change Password</h2>
            <div class="c-card u-mb-large">
                <form class="c-card__body" method="POST" action="{{ route('changePassword') }}">
                    {{ csrf_field() }}
        
                    <div class="c-field u-mb-small form-group{{ $errors->has('current-password') ? ' has-error' : '' }}">
                        <label for="new-password" class="c-field__label">Current Password</label>
                        <input id="current-password" type="password" class="c-input" name="current-password" placeholder="Current Password" autocomplete="off" required>
                        @if ($errors->has('current-password'))
                        <span class="help-block">
                            <strong>{{ $errors->first('current-password') }}</strong>
                        </span>
                        @endif
                    </div>
        
                    <div class="c-field u-mb-small form-group{{ $errors->has('new-password') ? ' has-error' : '' }}">
                        <label for="new-password" class="c-field__label">New Password</label>
                        <input id="new-password" placeholder="New Password" type="password" class="c-input" name="new-password" autocomplete="off" required>
        
                        @if ($errors->has('new-password'))
                        <span class="help-block">
                            <strong>{{ $errors->first('new-password') }}</strong>
                        </span>
                        @endif
                    </div>
        
                    <div class="form-group">
                        <label for="new-password-confirm" class="c-field__label">Confirm New Password</label>
                        <input id="new-password-confirm" type="password" class="c-input" name="new-password_confirmation" placeholder="Confirm New Password" autocomplete="off" required>
                    </div>
        
                    <div class="u-text-center u-mt-small">
                        <button class="c-btn c-btn--primary" type="submit">Change Password</button>
                    </div>
        
                </form>
            </div>
        </div>
    </div>
@endsection