@extends('layouts.app')

@section('content')

<div class="row">
    <div class="col-md-10 offset-md-1">
        @include('layouts.back')
        <h2 class="u-h3 u-mb-small u-text-center">View Pupilage Request</h2>
        <div class="c-card u-p-medium u-text-small u-mb-small">
            <h6 class="u-text-bold">Request Details</h6>
            <div class="row">
                <div class="col-md-6">
                    <dl class="u-flex u-pv-small u-border-bottom">
                        <dt class="u-width-35">Name of Pupil</dt>
                        <dd>{{ $pupil->user->fullName() }}</dd>
                    </dl>
                </div>
                <div class="col-md-6">
                    <dl class="u-flex u-pv-small u-border-bottom">
                        <dt class="u-width-35">Senior's Name</dt>
                        <dd>{{ $lawyer->fullName() }}</dd>
                    </dl>
                </div>
                <div class="col-md-6">
                    <dl class="u-flex u-pv-small u-border-bottom">
                        <dt class="u-width-35">Chambers Name</dt>
                        <dd>{{ $pupil->chamber_name }}</dd>
                    </dl>
                </div>
                <div class="col-md-6">
                    <dl class="u-flex u-pv-small u-border-bottom">
                        <dt class="u-width-35">Chamber Number</dt>
                        <dd>{{ $pupil->chamber_num }}</dd>
                    </dl>
                </div>
                <div class="col-md-6">
                    <dl class="u-flex u-pv-small u-border-bottom">
                        <dt class="u-width-35">Start Date</dt>
                        <dd>{{ theDate($pupil->start_date) }}</dd>
                    </dl>
                </div>
                <div class="col-md-6">
                    <dl class="u-flex u-pv-small u-border-bottom">
                        <dt class="u-width-35">Region</dt>
                        <dd>{{ ghRegions()[$pupil->region] ?? '-' }}</dd>
                    </dl>
                </div>
                @if($pupil->end_date)
                    <div class="col-md-6">
                        <dl class="u-flex u-pv-small u-border-bottom">
                            <dt class="u-width-35">End Date</dt>
                            <dd>{{ theDate($pupil->end_date) }}</dd>
                        </dl>
                    </div>
                @endif
            </div>
            <div class="u-mt-medium u-text-center">
                @include('partials.truestmt')
                @if($pupil->status < 5)
                    <a class="c-btn c-btn--primary u-mh-small" href="{{route('pupilage.edit', $pupil->id)}}">Edit Request</a>
                @endif
                @if(!$pupil->status)
                    <a class="c-btn c-btn--success u-mh-small" href="javascript:void(0)"
                        onclick="event.preventDefault();
                        document.getElementById('submitApply').submit();">
                        Submit Application
                    </a>
                    <form id="submitApply" action="{{ route('submitPupilage', $pupil->id) }}" method="POST" style="display: none;">
                        @csrf
                    </form>
                @elseif($pupil->status == 3)
                    <form class="c-card__body u-mt-medium" method="POST" action="{{ route('completePupilage', $pupil->id) }}">@csrf
                        <input type="hidden" name="_method" value="PUT">
                        <div class="c-field u-mb-small col-md-6 offset-md-3">
                            <label class="c-field__label" for="end_date">Pupilage Completion Date (dd/mm/yyyy) *</label>
                            <input class="c-input {{ errorClass('end_date', $errors) }}" type="date" id="end_date" name="end_date" value="{{ old('end_date') ?? $pupil->end_date }}" required>

                            {!! errorText('end_date', $errors) !!}
                        </div>
                        @include('partials.truestmt')
                        <button class="c-btn c-btn--success u-mh-small" type="submit">Apply/Pay for Pupilage Completion</button>
                    </form>
                @endif
                @if(!$pupil->notified && $pupil->status != 6)
                    <p class="u-text-large u-text-left u-color-danger">
                        <span class="u-text-bold">Status:</span>
                        {{ pupilageStatus()[$pupil->status] }}
                    </p>
                @endif
                @if ($order && $pupil->status == 6)
                    <a href="{{ route('orders.cert', $order->id) }}" class="c-btn c-btn--success">View Cert</a>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection
