@extends('layouts.app')

@section('content')

<div class="row">
    <div class="col-md-10 offset-md-1">
        @include('layouts.back')
        <h2 class="u-mb-xsmall u-text-center">Conference Registration</h2>
        <div class="c-card u-mb-large">
            <form class="c-card__body" method="POST" action="#">
                @csrf
                <input type="hidden" name="_method" value="PUT">
                @php $cm = false; @endphp
                {{-- @include('echambers.form') --}}
            </form>
        </div>
    </div>
</div>
@endsection
@section('scripts')
    @include('echambers.ajax')
@endsection