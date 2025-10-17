@extends('layouts.app')

@section('content')

<div class="row">
    <div class="col-md-10 offset-md-1">
        @include('layouts.back')

        <h2 class="u-h3 u-mb-small u-text-center">Your Certificate</h2>

        <div class="c-card u-p-medium u-text-small u-mb-small">
            <div id="print-area">
                <img class="" src="{{ URL::asset('certs/'.$order->id.'.jpg') }}" alt="License Certificate">
            </div>
            <div class="u-mt-small u-text-center">
                <a class="c-btn c-btn--primary u-mh-small" href="javascript:window.print()">Print Certificate</a>
            </div>
        </div>
    </div>
</div>
@endsection