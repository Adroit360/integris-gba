@extends('layouts.app')

@section('content')

@php $faker = Faker\Factory::create(); @endphp

@include('locator.hotel_list')

{{-- <div class="row">
    <div class="col-md-10 offset-md-1">
        @include('layouts.back')
        <h2 class="u-mb-xsmall u-text-center">Recommended Hotels</h2>

        @for ($i = 0; $i < 13; $i++)
            <div class="c-card u-mb-small">
                <div class="c-card__body">
                    <div class="row">
                        <div class="col-md-5">
                            // <img src="{{ URL::asset('images/properties/'.($i%8 + 1).'.jpg') }}" alt="San Francisco's Buildings">
                            @include('conf/slides')
                        </div>
                        <div class="col-md-7 u-text-mute">
                            <h4 class="u-text-bold">Hotel {{ $faker->company }}</h4>
                            <p class="u-mb-small">{{ $faker->sentence(20, true) }}</p>
                            <ul class="col2 u-text-small">
                                <li class="u-pv-xsmall">
                                    <i class="fa fa-map-pin u-mr-small"></i> {{ $faker->streetAddress }}
                                </li>
                                <li class="u-pv-xsmall">
                                    <i class="fa fa-phone u-mr-small"></i> {{ $faker->phoneNumber }}
                                </li>
                                <li class="u-pv-xsmall">
                                    <i class="fa fa-globe u-mr-small"></i> http://{{ $faker->domainName }}
                                </li>
                                <li class="u-pv-xsmall">
                                    <i class="fa fa-money u-mr-small"></i> Ghc {{ mt_rand(221,999)}}.00
                                </li>
                                <li class="u-pv-xsmall">
                                    <i class="fa fa-envelope u-mr-small"></i> {{ $faker->email }}
                                </li>
                                <li class="u-pv-xsmall">
                                    <i class="fa fa-car u-mr-small"></i> {{ mt_rand(3, 10)}} mins
                                </li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
        @endfor
    </div>
</div> --}}

@endsection