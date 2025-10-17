@extends('layouts.app')

@section('content')

<div class="row">
    <div class="col-md-10 offset-md-1">
        @include('layouts.back')
        <h2 class="u-h3 u-mb-small u-text-center">Upload Files</h2>
        <div class="c-card u-p-medium u-text-small u-mb-small">

            <p class="u-text-center u-mt-medium"><strong>NB</strong>: {{ uploadFileMessage() }}</p>
            <hr class="u-mt-medium">
            <div class="row u-mt-medium">
                @foreach(echambersUploads() as $type => $title)
                    @include('comps.upload', ['type' => $type, 'title' => $title])
                @endforeach
            </div>
            <div class="col-md-12 u-text-center">
                @include('partials.truestmt')
                <a class="c-btn c-btn--primary u-mh-small" href="{{route('echambers.addlawyers', $chambers->id)}}">Previous (Add Members)</a>
                <a class="c-btn c-btn--success u-mh-small" href="{{ route('echambers.show', $chambers->id) }}">Final (Submit)</a>
            </div>
        </div>
    </div>
</div>
@endsection