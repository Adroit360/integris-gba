@extends('layouts.app')

@section('content')

<div class="row">
    <div class="col-md-10 offset-md-1">
        @include('layouts.back')
        <h2 class="u-mb-xsmall u-text-center">Pupillage</h2>
        <div class="c-card">
            <form class="c-card__body u-mt-medium" method="POST" action="{{ route('pupilage.store') }}">
                @csrf
                @php $cm = true; @endphp
                @include('pupilage.form')
            </form>
        </div>
    </div>
</div>
@endsection
@section('scripts')
    @include('pupilage.ajax')
@endsection