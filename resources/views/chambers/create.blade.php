@extends('layouts.app')

@section('content')

<div class="row">
    <div class="col-md-10 offset-md-1">
        @include('layouts.back')
        <h2 class="u-mb-xsmall u-text-center">Chambers License</h2>
        <div class="c-card u-mb-large">
            <form class="c-card__body" method="POST" action="{{ route('chambers.store') }}">
                @csrf
                @php $cm = true; @endphp
                @include('chambers.form')
            </form>
        </div>
    </div>
</div>
@endsection