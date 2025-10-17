@extends('layouts.app')

@section('content')

<div class="row">
    <div class="col-md-12">
        {{-- @include('layouts.back') --}}
        <h2 class="u-mb-medium u-text-center ">{{ $conf->title }} — Registration.</h2>
    </div>
</div>
<div class="row no-gutters bg-white d-flex event-details">
    <div class="col-md-8">
        <img src="{{ URL::asset('images/conference.jpg') }}" alt="" class="img-fluid">
    </div>
    <div class="col-md-4 c-card--responsive">
        <div class="pd-20 eb-details">
            <div>
                <h3 class="lh1-3">Theme:</h3>
                {{ $conf->sub_title }}
                {{-- <h3 class="lh1-3">About Conference:</h3> --}}
                {{-- <p>The year's national conference will employ two methods of participation; in-person and virtual attendance. Kindly proceed to select your attendance preference, choose conference materials delivery method, any meal preferences, and also make payment by clicking the below.</p> --}}
                {{-- <p class="mr-t-10"><strong>Status:</strong></p> --}}
            </div>
            <div>
                <a class="c-btn c-btn--success" href="{{ route('conference.index') }}">Get Started</a>
            </div>
        </div>
    </div>

    <div class="clear-fix"></div>

    <hr class="mh-30 brd">

    <div class="col-md-8">
        <div class="eb-text">
            <h3>Description</h3>
            <p>{!! nl2br($conf->desc) !!}.</p>
        </div>
    </div>
    <div class="col-md-4">
        <div class="pd-20 eb-info">
            <dl>
                <dt>Date And Time</dt>
                <dd>
                    <strong>Start Date</strong>: <br>
                    {{ \Carbon\Carbon::parse($conf->start_date)->format('l, jS F, Y') }}
                    <br><br>
                    <strong>End Date</strong>: <br>
                    {{ \Carbon\Carbon::parse($conf->end_date)->format('l, jS F, Y') }} <br>
                </dd>

                <dt>Venue</dt>
                <dd>
                   {!! nl2br(e($conf->location)) !!}
                    {{-- <br>
                    <br>
                    <iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3975.3442781931976!2d-1.7573294853845667!3d4.881882996455348!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0xfe77752cbf73ff1%3A0x4b61b15440c64d60!2sBest+Western+Plus+Atlantic+Hotel!5e0!3m2!1sen!2sgh!4v1561613191220!5m2!1sen!2sgh" width="100%" height="200" frameborder="0" style="border:0" allowfullscreen></iframe> --}}
                </dd>
            </dl>
        </div>
    </div>

</div>
@endsection
@section('scripts')
    <script src="https://cdn.jsdelivr.net/npm/vue@2"></script>
    <script>
        var app = new Vue({
            el: '#app',
            data: {
                product_id: '',
                deloption: '',
                delivery: '',
                tour: ''
            }
        })
    </script>
@endsection
