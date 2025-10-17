@extends('layouts.app')

@section('content')

<span id="status"></span>

<div class="row shop-wrap">
    <div class="col-md-12 c-card--responsive u-mb-xsmall d-flex justify-content-between align-items-center">
        <a class="u-text-mute" href="{{ route('home')}}">
            <i class="fa fa-long-arrow-left u-mr-xsmall"></i>Back
        </a>
        <h2 class="u-text-center"> GhBar Shop</h2>
        <div class="row" id="header-bar">
            {{-- @include('shop.header_cart') --}}
        </div>
    </div>
    @forelse ($products as $product)
        <div class="col-sm-6 col-lg-6 col-xl-3">
            <div class="c-project-card u-mb-medium">
                <img class="c-project-card__img" height="170px" src="{{ $product->photo }}">
                <div class="c-project-card__content">
                    <div class="c-project-card__head">
                        <h4 class="c-project-card__title">{{ $product->name }}</h4>
                        <p><strong>Ghc {{ $product->price }}</strong></p>
                        <div class="d-flex">
                            <input type="number" name="quantity" class="c-input qty u-mr-xsmall" placeholder="0" />
                            <a class="c-btn c-btn--success add-to-cart w100" href="javascript:void(0);"  data-id="{{ $product->id }}" role="button">
                                Place Order
                            </a>
                            <i class="fa fa-circle-o-notch fa-spin btn-loading" style="font-size:24px; display: none"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    @empty
    @endforelse
</div>

@endsection