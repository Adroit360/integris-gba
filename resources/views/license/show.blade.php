@extends('layouts.app')

@section('content')

@php
    $fees = gbaFees()['solicitors'];
@endphp
<div class="row">
    <div class="col-md-10 offset-md-1">
        @include('layouts.back')
        @if(!$license->status)
            <h2 class="u-h3 u-mb-small u-text-center">View License Request</h2>
            <div class="c-card u-p-medium u-text-small u-mb-small">
                <h6 class="u-text-bold">Request Details</h6>

                <div class="row">
                    <div class="col-md-6">
                        <dl class="u-flex u-pv-small u-border-bottom">
                            <dt class="u-width-35">Name</dt>
                            <dd>{{ $license->name }}</dd>
                        </dl>
                    </div>                    
                    <div class="col-md-6">
                        <dl class="u-flex u-pv-small u-border-bottom">
                            <dt class="u-width-35">Email</dt>
                            <dd>{{ $license->email }}</dd>
                        </dl>
                    </div>
                    <div class="col-md-6">
                        <dl class="u-flex u-pv-small u-border-bottom">
                            <dt class="u-width-35">Telephone</dt>
                            <dd>{{ $license->telephone }}</dd>
                        </dl>
                    </div>
                    <div class="col-md-6">
                        <dl class="u-flex u-pv-small u-border-bottom">
                            <dt class="u-width-35">Region</dt>
                            <dd>{{ ghRegions()[$license->region] }}</dd>
                        </dl>
                    </div>
                    <div class="col-md-6">
                        <dl class="u-flex u-pv-small u-border-bottom">
                            <dt class="u-width-35">Previous Sol. Lic. #</dt>
                            <dd>{{ $license->prev_solicitor }}</dd>
                        </dl>
                    </div>
                    <div class="col-md-6">
                        <dl class="u-flex u-pv-small u-border-bottom">
                            <dt class="u-width-35">Category</dt>
                            <dd>{{ $license->employer_type }}</dd>
                        </dl>
                    </div>
                    <div class="col-md-6">
                        <dl class="u-flex u-pv-small u-border-bottom">
                            <dt class="u-width-35">{{ $license->employer_type }} Name</dt>
                            <dd>{{ $license->chamber_name }}</dd>
                        </dl>
                    </div>
                    <div class="col-md-6">
                        <dl class="u-flex u-pv-small u-border-bottom">
                            <dt class="u-width-35">{{ $license->employer_type }} Address</dt>
                            <dd>{{ $license->chamber_address }}</dd>
                        </dl>
                    </div>
                    {{-- <div class="col-md-6">
                        <dl class="u-flex u-pv-small u-border-bottom">
                            <dt class="u-width-35">Employer Details</dt>
                            <dd>{{ $license->employer_details }}</dd>
                        </dl>
                    </div> --}}
                    <div class="col-md-6">
                        <dl class="u-flex u-pv-small u-border-bottom">
                            <dt class="u-width-35">{{ $license->employer_type }} Status</dt>
                            <dd>{{ $license->chamber_status }}</dd>
                        </dl>
                    </div>
                    <div class="col-md-6">
                        <dl class="u-flex u-pv-small u-border-bottom">
                            <dt class="u-width-35">{{ $license->employer_type }} Number</dt>
                            <dd>{{ $license->chamber_num }}</dd>
                        </dl>
                    </div>
                    <div class="col-md-6">
                        <dl class="u-flex u-pv-small u-border-bottom">
                            <dt class="u-width-35">Misconduct</dt>
                            <dd>{{ $license->misconduct }}</dd>
                        </dl>
                    </div>
                </div>
                <div class="d-flex u-mt-medium justify-content-center">
                    <a class="c-btn c-btn--primary u-mh-small d-table" href="{{route('license.edit', $license->id)}}">Edit Request</a>
                    <a class="c-btn c-btn--default u-mh-small d-table" href="{{route('home', ['manual' => true])}}">Manual Payment</a>
                    <div class="u-text-center">
                        <a class="c-btn c-btn--success u-mh-small d-table" href="{{ route('makePayment', $license->id) }}"
                            onclick="event.preventDefault();
                            document.getElementById('make-payment').submit();">
                            Online Payment ({{ $fees['amount'] }} ghc)
                        </a>
                        <p class="t-charges">Transaction Charges Ghc {{ $fees['fees'] }}</p>
                        <form id="make-payment" action="{{ route('makePayment', $license->id) }}" method="POST" style="display: none;">
                            @csrf
                        </form>
                    </div>
                    {{-- <p class="u-text-danger u-mt-small u-text-large">Please DO NOT close the Browser or Page while making payment.</p> --}}
                </div>

            </div>
        @else
            <h2 class="u-h3 u-mb-small u-text-center">Your License</h2>
            <div class="c-card u-p-medium u-text-small u-mb-small"">
                <div id="print-area">
                    <img class="" src="{{ URL::asset('certs/'.$license->id.'.jpg') }}" alt="License Certificate">
                </div>
                <div class="u-mt-small u-text-center">
                    <a class="c-btn c-btn--primary u-mh-small" href="javascript:window.print()">Print License</a>
                </div>
            </div>
        @endif
    </div>
</div>
@endsection
