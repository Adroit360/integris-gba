@extends('layouts.app')

@section('content')

<div class="row">
    <div class="col-md-12 c-card--responsive ">
        @include('layouts.back')
        <h2 class="u-h3 u-mb-small u-text-center"> &nbsp;</h2>
        <table class="c-table u-mb-large">
            <caption class="c-table__title u-text-center">
                Hotel Booking - {{ $product->name }}
                <p>Note that you can only pay for one hotel.</p>
            </caption>
            <thead class="c-table__head c-table__head--slim">
                <tr class="c-table__row">
                  <th class="c-table__cell c-table__cell--head">#</th>
                  <th class="c-table__cell c-table__cell--head">Details</th>
                  <th class="c-table__cell c-table__cell--head">Amount</th>
                  <th class="c-table__cell c-table__cell--head">Status</th>
                  <th></th>
                </tr>
            </thead>
            <tbody>
                @forelse($hotels as $hotel)
                    @php
                        $order = getSubOrder($user->bar_number, $product->id, $hotel->id);
                    @endphp
                    @continue(!isHotelAvailable($hotel->id) && !($order->status ?? null))

                    <tr class="c-table__row">
                        <td class="c-table__cell">{{ $loop->iteration}}</td>
                        <td class="c-table__cell">
                            {{ $hotel->name }}
                            @unless ($order->status ?? null)
                                - ({{ $hotel->qty - hotelCount($hotel->id)}} Remaining)
                            @endunless
                        </td>
                        <td class="c-table__cell">{{ moneyFormat($hotel->amount) }}</td>
                        <td class="c-table__cell">{{ $paid_hotel ? 'Paid' : 'Unpaid' }}</td>
                        <td class="c-table__cell u-text-center">
                            @if ($order)
                                @if ($order->status)
                                    <a class="c-btn c-btn--primary" href="{{ route('orders.show', $order->id) }}">View Receipt</a>
                                @else
                                    <a class="c-btn c-btn--success" href="{{ route('orders.show', $order->id) }}">Make Payment
                                    </a>
                                @endif
                            @else
                                <a class="c-btn c-btn--success" href="javascript:void(0)"
                                    onclick="document.getElementById('payhotel-{{ $hotel->id }}').submit();">Make Payment
                                </a>
                                <form id="payhotel-{{ $hotel->id }}" action="{{ route('orders.store', ['post_type' => 'hotel', 'product_id' => $product->id, 'post_id' => $hotel->id ]) }}" method="POST" style="display: none;">
                                    @csrf
                                </form>
                            @endif

                            <button type="button" class="c-btn c-btn--secondary u-ml-small" data-toggle="modal" data-target="#{{ $hotel->id }}">
                                Details
                            </button>

                            <div class="c-modal c-modal--xlarge modal fade" id="{{ $hotel->id }}" tabindex="-1" role="dialog" aria-labelledby="myModal3">
                                <div class="c-modal__dialog modal-dialog" role="document">
                                    <div class="modal-content">
                                        <div class="c-card u-p-medium u-mh-auto" style="max-width:800px; white-space: normal; text-align: left;">
                                            <h3 class="u-mb-medium">Hotel Details — {{ $hotel->name }}</h3>
                                            <p class="u-text-mute u-mb-medium"> {!! nl2br($hotel->details) !!}.</p>
                                            <button class="c-btn c-btn--info" data-dismiss="modal">
                                                Ok, Close.
                                            </button>
                                        </div>
                                    </div>
                                </div>
                            </div>

                        </td>
                    </tr>
                @empty
                    <tr class="c-table__row">
                        <td class="c-table__cell u-text-center" colspan="100">No Regional Dues Exist.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
