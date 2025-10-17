@php
    use Illuminate\Support\Str;
    extract(flightDetails());
@endphp

@extends('layouts.app')

@section('content')

    <div class="row">
        <div class="col-md-10 offset-md-1">
            @include('layouts.back')
            <h2 class="u-mb-xsmall u-text-center">&nbsp;</h2>
            <div class="c-card u-mb-large">

                <div class="c-card__body u-mt-medium u-mh-medium">
                    <h3 class="u-text-center">2021 GBA Bolga Conference – Air Transportation Arrangements</h3>

                    <br/>

                    <p>There are 2 outward flights available to Tamale with Africa World Airlines(AWA) for Saturday, 11th September and Sunday, 12th September 2021 and 2 return flights to Accra on Friday 17th September and Saturday, 18th September 2021. Transportation from Tamale Airport to Bolga and back has also been catered for as part of the package.</p>

                    <br/>

                    <p>The cost of the Package is <strong>GHc 1,200.00</strong> comprising GHc 1,000.00 for round-trip air fare and GHc200.00 for the ground transportation. There are a limited number of seats available and a place on the flight can only be reserved bypaying the full amount. </p>

                    <form class="" method="POST" action="{{ route('products.flightUpdate', $product->id) }}">
                        @csrf
                        <input type="hidden" name="_method" value="PUT">
                        @php $cm = false; @endphp

                        <br>

                        <div class="flight-cat-wrap">
                            <br/>
                            <h4 class="flight-cat u-text-center">Departure Options — Kotoka</h4>
                            <div class="radio-tile-group">
                                {{-- @if ($departureStatus ?? null) --}}
                                    @if ($departureSaturday['status'] ?? null)
                                        <div class="input-container">
                                            <input id="dept-sat" class="radio-button" type="radio" name="departure" value="Saturday" {{ $flight->departure == 'Saturday' ? 'checked' : ''}} required/>
                                            <div class="radio-tile">
                                                <label for="dept-sat" class="radio-tile-label">Saturday, 11th September, 2021 @ 10am <br/> <small class="u-text-danger">({{ $departureSaturday['remaining'] }} remaining)</small></label>
                                            </div>
                                        </div>
                                    @endif
                                    @if ($departureSunday['status'] ?? null)
                                    <div class="input-container">
                                        <input id="dept-sun" class="radio-button" type="radio" name="departure" value="Sunday" {{ $flight->departure == 'Sunday' ? 'checked' : ''}}/>
                                        <div class="radio-tile">
                                            <label for="dept-sun" class="radio-tile-label">Sunday, 12th September 2021 @ 10am <br/> <small class="u-text-danger">({{ $departureSunday['remaining'] }} remaining)</small></label>
                                        </div>
                                    </div>
                                    @endif
                                {{-- @else
                                    No Flights Available
                                @endif --}}
                            </div>
                        </div>

                        <br>
                        <hr>
                        <br>

                        <div class="flight-cat-wrap">
                            <h4 class="flight-cat u-text-center">Return Options — Tamale</h4>
                            <div class="radio-tile-group">
                                {{-- @if ($arrivalStatus ?? null) --}}
                                    @if ($arrivalFriday['status'] ?? null)
                                        <div class="input-container">
                                            <input id="ret-fri" class="radio-button" type="radio" name="arrival" value="Friday" {{ $flight->arrival == 'Friday' ? 'checked' : ''}} required/>
                                            <div class="radio-tile">
                                                <label for="ret-fri" class="radio-tile-label">Friday, 17th September 2021 @ 3pm <br/> <small class="u-text-danger">({{ $arrivalFriday['remaining'] }} remaining)</small></label>
                                            </div>
                                        </div>
                                    @endif
                                    @if ($arrivalSaturday['status'] ?? null)
                                        <div class="input-container">
                                            <input id="ret-sat" class="radio-button" type="radio" name="arrival" value="Saturday" {{ $flight->arrival == 'Saturday' ? 'checked' : ''}}/>
                                            <div class="radio-tile">
                                                <label for="ret-sat" class="radio-tile-label">Saturday, 18th September 2021 @ 12pm <br/> <small class="u-text-danger">({{ $arrivalSaturday['remaining'] }} remaining)</small></label>
                                            </div>
                                        </div>
                                    @endif
                                {{-- @else
                                    No Flights Available
                                @endif --}}
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-10 offset-md-1">
                                <div class="row">
                                </div>
                            </div>
                        </div>
                        <br/>
                        <div class="u-text-center">
                            <a class="c-btn c-btn--primary u-m-small" href="{{ route('home') }}">Cancel</a>
                            <button class="c-btn c-btn--success" type="submit">Submit & Make Payment</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection
