@extends('layouts.app')

@section('content')

<div class="row">
    <div class="col-md-10 offset-md-1">
        @include('layouts.back')
        @if(!$chambers->status)
            <h2 class="u-h3 u-mb-small u-text-center">View Chambers Request</h2>
            <div class="c-card u-p-medium u-text-small u-mb-small">
                <h6 class="u-text-bold">Request Details</h6>
                <div class="row">
                    <div class="col-md-6">
                        <dl class="u-flex u-pv-small u-border-bottom">
                            <dt class="u-width-35">Name of Chambers</dt>
                            <dd>{{$chambers->name}}</dd>
                        </dl>
                    </div>
                    {{-- <div class="col-md-6">
                        <dl class="u-flex u-pv-small u-border-bottom">
                            <dt class="u-width-35">Registration #</dt>
                            <dd>{{$chambers->reg_num}}</dd>
                        </dl>
                    </div>
                    <div class="col-md-6">
                        <dl class="u-flex u-pv-small u-border-bottom">
                            <dt class="u-width-35">VAT #</dt>
                            <dd>{{$chambers->vat_num}}</dd>
                        </dl>
                    </div>
                    <div class="col-md-6">
                        <dl class="u-flex u-pv-small u-border-bottom">
                            <dt class="u-width-35">SSNIT #</dt>
                            <dd>{{$chambers->ssnit_num}}</dd>
                        </dl>
                    </div>
                    <div class="col-md-6">
                        <dl class="u-flex u-pv-small u-border-bottom">
                            <dt class="u-width-35">Postal Address</dt>
                            <dd>{{$chambers->postal_add}}</dd>
                        </dl>
                    </div>
                    <div class="col-md-6">
                        <dl class="u-flex u-pv-small u-border-bottom">
                            <dt class="u-width-35">Street Name / House #</dt>
                            <dd>{{$chambers->address}}</dd>
                        </dl>
                    </div>
                    <div class="col-md-6">
                        <dl class="u-flex u-pv-small u-border-bottom">
                            <dt class="u-width-35">Telephone</dt>
                            <dd>{{$chambers->telephone}}</dd>
                        </dl>
                    </div>
                    <div class="col-md-6">
                        <dl class="u-flex u-pv-small u-border-bottom">
                            <dt class="u-width-35">Fax</dt>
                            <dd>{{$chambers->fax}}</dd>
                        </dl>
                    </div>
                    <div class="col-md-6">
                        <dl class="u-flex u-pv-small u-border-bottom">
                            <dt class="u-width-35">Email Address</dt>
                            <dd>{{$chambers->email}}</dd>
                        </dl>
                    </div>
                    <div class="col-md-6">
                        <dl class="u-flex u-pv-small u-border-bottom">
                            <dt class="u-width-35">Names of Juniors</dt>
                            <dd>{{$chambers->juniors}}</dd>
                        </dl>
                    </div>
                    <div class="col-md-6">
                        <dl class="u-flex u-pv-small u-border-bottom">
                            <dt class="u-width-35"># of Staff</dt>
                            <dd>{{$chambers->staff_num}}</dd>
                        </dl>
                    </div>
                    <div class="col-md-6">
                        <dl class="u-flex u-pv-small u-border-bottom">
                            <dt class="u-width-35"># of Clerks</dt>
                            <dd>{{$chambers->clerks_num}}</dd>
                        </dl>
                    </div>
                    <div class="col-md-6">
                        <dl class="u-flex u-pv-small u-border-bottom">
                            <dt class="u-width-35">Accounts Pers. (PT)</dt>
                            <dd>{{$chambers->accounts_part}}</dd>
                        </dl>
                    </div>
                    <div class="col-md-6">
                        <dl class="u-flex u-pv-small u-border-bottom">
                            <dt class="u-width-35">Accounts Pers. (FT)</dt>
                            <dd>{{$chambers->accounts_full}}</dd>
                        </dl>
                    </div> --}}
                    {{-- <div class="col-md-6">
                        <dl class="u-flex u-pv-small u-border-bottom">
                            <dt class="u-width-35">Practice Areas</dt>
                            <dd>
                                @foreach($u_practice_areas as $p)
                                    {{ practiceAreas()[$p]. ', ' }}
                                @endforeach
                            </dd>
                        </dl>
                    </div> --}}
                    {{-- <div class="col-md-6">
                        <dl class="u-flex u-pv-small u-border-bottom">
                            <dt class="u-width-35">Equipments you have</dt>
                            <dd>{{$chambers->equipments}}</dd>
                        </dl>
                    </div> --}}
                </div>
                <div class="u-mt-medium u-text-center">
                    <a class="c-btn c-btn--primary u-mh-small" href="{{route('chambers.edit', $chambers->id)}}">Edit Request</a>
                    <a class="c-btn c-btn--success u-mh-small" href="{{ route('payChambers', $chambers->id) }}"
                        onclick="event.preventDefault();
                        document.getElementById('make-payment').submit();">
                        Make Payment
                    </a>
                    <form id="make-payment" action="{{ route('payChambers', $chambers->id) }}" method="POST" style="display: none;">
                        @csrf
                    </form>
                </div>
            </div>
        @else
            <h2 class="u-h3 u-mb-small u-text-center">Your License</h2>
            <div class="c-card u-p-medium u-text-small u-mb-small">
                <div id="print-area">
                    <img class="" src="{{ URL::asset('certs/'.$chambers->id.'.jpg') }}" alt="License Certificate">
                </div>
                <div class="u-mt-small u-text-center">
                    <a class="c-btn c-btn--primary u-mh-small" href="javascript:window.print()">Print License</a>
                </div>
            </div>
        @endif
    </div>
</div>
@endsection