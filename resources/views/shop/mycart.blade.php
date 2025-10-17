@extends('layouts.app')

@section('content')

<span id="status"></span>

<div class="row shop-wrap">
    <div class="col-md-12 c-card--responsive u-mb-xsmall d-flex justify-content-between align-items-center">
        <a class="u-text-mute" href="{{ route('home')}}">
            <i class="fa fa-long-arrow-left u-mr-xsmall"></i>Back
        </a>
        <h2 class="u-text-center"> GhBar Shop - Cart</h2>
        <div class="row" id="header-bar">
            @include('shop.header_cart')
        </div>
    </div>
    <div class="col-md-12 c-card--responsive ">
        <table class="c-table u-mb-medium">
            <caption class="c-table__title u-text-center">
                <p>Update Cart Qty, Delete Items or Proceed to make payment.</p>
            </caption>
            <thead class="c-table__head c-table__head--slim">
                <tr class="c-table__row">
                  <th class="c-table__cell c-table__cell--head">#</th>
                  <th class="c-table__cell c-table__cell--head">Product</th>
                  <th class="c-table__cell c-table__cell--head">Price</th>
                  <th class="c-table__cell c-table__cell--head">Qty</th>
                  <th class="c-table__cell c-table__cell--head">Sub Total</th>
                  <th class="c-table__cell c-table__cell--head"></th>
                </tr>
            </thead>
            <tbody>
                <?php $total = 0; ?>
                @if(session('cart'))
                    @forelse(session('cart') as $id => $details)
                        <?php $total += $details['price'] * $details['qty']; ?>
                        <tr class="c-table__row">
                            <td class="c-table__cell">{{ $loop->iteration }}</td>
                            <td class="c-table__cell d-flex align-items-center">
                                <img src="{{ $details['photo'] }}" width="50" class="img-responsive"/>
                                <p class="u-ml-small">{{ $details['item'] }}</p>
                            </td>
                            <td class="c-table__cell">Ghc {{ $details['price'] }}</td>
                            <td class="c-table__cell">
                                <input type="number" value="{{ $details['qty'] }}" class="c-input qty" />
                            </td>
                            <td class="c-table__cell">Ghc {{ moneyFormat($details['price'] * $details['qty']) }}</td>
                            <td class="c-table__cell u-text-center">
                                <button class="c-btn c-btn--info btn-sm update-cart" data-id="{{ $id }}"><i class="fa fa-refresh"></i></button>
                                <button class="c-btn c-btn--danger btn-sm remove-from-cart" data-id="{{ $id }}"><i class="fa fa-trash-o"></i></button>
                                <i class="fa fa-circle-o-notch fa-spin btn-loading" style="font-size:24px; display: none"></i>
                            </td>
                        </tr>
                    @endforeach
                @else
                    <tr class="c-table__row">
                        <td class="c-table__cell u-text-center" colspan="50">
                            No Products in Cart.
                        </td>
                    </tr>
                @endif
            </tbody>
            <tfoot>
                <tr class="c-table__row">
                    <td class="c-table__cell" colspan="50">
                        <div class="d-flex align-items-center justify-content-between">
                            <a class="c-btn c-btn--primary add-to-cart" href="{{ url('/shop') }}" data-id="2" role="button">
                                <i class="fa fa-long-arrow-left u-mr-small"></i> Continue Shopping
                            </a>
                            <div class="fs16">
                                <strong class="u-mr-small">Total: </strong>
                                <span class="cart-total">Ghc {{ moneyFormat($total) }}</span>
                            </div>
                            @if(session('cart'))
                                <a class="c-btn c-btn--success" href="{{ route('shop.submit') }}" data-id="2" role="button">
                                    Proceed to Pay
                                </a>
                            @endif
                        </div>
                    </td>
                </tr>
            </tfoot>
        </table>
    </div>
</div>

@endsection

@section('scripts')


    <script type="text/javascript">

        $(".update-cart").click(function (e) {
            e.preventDefault();
            var ele = $(this);
            var parent_row = ele.parents("tr");
            var qty = parent_row.find(".qty").val();
            var product_subtotal = parent_row.find("span.product-subtotal");
            var cart_total = $(".cart-total");
            var loading = parent_row.find(".btn-loading");
            loading.show();

            $.ajax({
                url: '{{ url('shop/update-cart') }}',
                method: "patch",
                data: {_token: '{{ csrf_token() }}', id: ele.attr("data-id"), qty: qty},
                dataType: "json",
                success: function (response) {
                    loading.hide();
                    location.reload();
                    $("span#status").html('<div class="alert alert-success">'+response.msg+'</div>');
                    $("#header-bar").html(response.data);
                    product_subtotal.text(response.subTotal);
                    cart_total.text(response.total);
                }
            });

        });

        $(".remove-from-cart").click(function (e) {
            e.preventDefault();
            var ele = $(this);
            var parent_row = ele.parents("tr");
            var cart_total = $(".cart-total");
            if(confirm("Are you sure")) {
                $.ajax({
                    url: '{{ url('shop/remove-from-cart') }}',
                    method: "DELETE",
                    data: {_token: '{{ csrf_token() }}', id: ele.attr("data-id")},
                    dataType: "json",
                    success: function (response) {
                        parent_row.remove();
                        $("span#status").html('<div class="alert alert-success">'+response.msg+'</div>');
                        $("#header-bar").html(response.data);
                        cart_total.text(response.total);
                    }
                });
            }
        });

    </script>

@endsection