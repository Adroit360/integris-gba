@php
    use Illuminate\Support\Str;
@endphp

@extends('layouts.app')

@section('content')

<div class="row">
    <div class="col-md-10 offset-md-1">
        @include('layouts.back')
        <h2 class="u-mb-xsmall u-text-center">Update Menu Preference</h2>
        <div class="c-card u-mb-large">
            <form class="c-card__body u-mt-medium" method="POST" action="{{ route('conference.menu.update', $menu->id ) }}">
                @csrf
                <input type="hidden" name="_method" value="PUT">
                @php $cm = false; @endphp
                <div class="row">
                    <div class="col-md-10 offset-md-1">
                        <div class="row">
                            @include('conf.menu.form')
                        </div>
                    </div>
                </div>
                <div class="u-text-center">
                    <a class="c-btn c-btn--primary u-m-small" href="{{ route('home') }}">Cancel</a>
                    <button class="c-btn c-btn--success u-mh-small" type="submit">Submit Application</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
