@extends('layouts.app')

@section('content')
@php
    $lawyer = getLawyer($conf_pay->bar_number);
@endphp

<div class="row">
    <div class="col-md-8 offset-md-2">
        @include('layouts.back')
        <h2 class="u-mb-xsmall u-text-center ">&nbsp;</h2>
        <div class="c-card u-mb-large">
            <div class="c-card__body conf_show">
                <div class="u-text-center u-mb-medium">
                    <h3 class="u-text-bold">{{ $conf_pay->conference->title }}</h3> 
                    <h5>Status: Registered</h5>
                </div>
                <div class="row">
                    <div class="col-md-6">
                        <dl class="u-flex u-pv-small u-border-bottom">
                            <dt class="u-width-35">Full Name:</dt>
                            <dd>{{ $lawyer->fullName() . ' (' . $lawyer->bar_number . ')' }}</dd>
                        </dl>
                    </div>
                    <div class="col-md-6">
                        <dl class="u-flex u-pv-small u-border-bottom">
                            <dt class="u-width-35">Chambers:</dt>
                            @if($conf_pay->user)
                                <dd>{{ $conf_pay->user->chamber_name }}</dd>
                            @endif
                        </dl>
                    </div>
                </div>

                <h5 class="u-mt-medium u-text-bold">Meal Preference:</h5>
                
                <div class="row">
                    @foreach (dayNames() as $day)    
                        <div class="col-md-6">
                            <dl class="u-flex u-pv-small u-border-bottom">
                                <dt class="u-width-35">{{ $day }}</dt>
                                @php
                                    $d = strtolower($day);
                                @endphp
                                <dd>{{ foodName($conf_pay->$d) }}</dd>
                            </dl>
                        </div>
                    @endforeach
                </div>

                <h5 class="u-mt-medium u-text-bold">Tour Preference:</h5>

                <div class="row">
                    <div class="col-md-6">
                        <dl class="u-flex u-pv-small u-border-bottom">
                            <dt class="u-width-35">Tour Option:</dt>
                            <dd>{{ \App\Tour::find($conf_pay->tour)->name }}</dd>
                        </dl>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
