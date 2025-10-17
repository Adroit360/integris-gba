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
            @include('shop.header_cart')
        </div>
    </div>
    <div class="col-md-12">
        <div class="row">
            @forelse ($products as $product)
                <div class="col-sm-6 col-lg-6 col-xl-3">
                    <div class="c-project-card u-mb-medium">
                        <div class="shop-img">
                            <img class="c-project-card__img" src="{{ $product->photo }}">
                        </div>
                        <div class="c-project-card__content">
                            <div class="c-project-card__head">
                                <h4 class="c-project-card__title">{{ $product->item }}</h4>
                                <p><strong>Ghc {{ $product->price }}</strong></p>
                                <a class="c-btn c-btn--success u-mt-xsmall w-100 add-to-cart" href="javascript:void(0);"  data-id="{{ $product->id }}" role="button">
                                    <i class="fa fa-cart-plus u-mr-xsmall"></i>Add to Cart
                                </a>
                                <i class="fa fa-circle-o-notch fa-spin btn-loading" style="font-size:24px; display: none"></i>
                            </div>
                        </div>
                    </div>
                </div>
            @empty
                <p>No Products are available in shop.</p>
            @endforelse
        </div>
    </div>
    <div class="col-md-12 u-text-center">
        <a class="c-btn c-btn--danger u-mb-medium" href="{{ route('shop.cart') }}">Click to View / Update Cart</a>
    </div>
</div>

@endsection

@section('scripts')
<script type="text/javascript">
    $(function() {
        $(".add-to-cart").click(function (e) {
            e.preventDefault();

            var ele = $(this);

            ele.siblings('.btn-loading').show();

            $.ajax({
                url: '{{ url('shop/add-to-cart') }}' + '/' + ele.attr("data-id"),
                method: "get",
                data: {_token: '{{ csrf_token() }}'},
                dataType: "json",
                success: function (response) {

                    ele.siblings('.btn-loading').hide();

                    // $("span#status").html('<div class="c-alert c-alert--success alert fade show u-mb-medium"><i class="c-alert__icon fa fa-check-circle"></i>'+response.msg+'<button class="c-close" data-dismiss="alert" type="button">&times;</button></div>');
                    $("span#status").html('<div class="alert alert-success">'+response.msg+'</div>');
                    $("#header-bar").html(response.data);
                }
            });
        });
    });
</script>
@endsection