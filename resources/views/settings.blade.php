@extends('layouts.app')
@section('content')
    <div class="row">
        <div class="col-md-6 offset-md-3">
            @include('layouts.back')
            <h2 class="u-mb-xsmall u-text-center">User Settings</h2>
            <div class="c-card u-mb-large">
                <form class="c-card__body" method="POST" action="{{ route('upSettings') }}">
                    {{ csrf_field() }}
        
                    <h5 class="">Lawyer Locator Settings</h5>
                    <hr class="u-mv-small brd">

                    <div class="row">
                        @foreach (locatorSettings() as $setting)    
                            <div class="col-md-6">
                                <div class="u-block u-mb-xsmall">
                                    <div class="c-switch {{ !showSetting($setting) ? 'is-active' : '' }}">
                                        <input class="c-switch__input" name="{{ $setting }}" value="true" type="checkbox" {{ !showSetting($setting) ? 'checked' : '' }}>
                                        <label class="c-switch__label">{{ upperSnake($setting) }}</label>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>
        
                    <div class="u-text-center u-mt-small">
                        <button class="c-btn c-btn--primary" type="submit">Update Settings</button>
                    </div>
        
                </form>
            </div>
        </div>
    </div>
@endsection