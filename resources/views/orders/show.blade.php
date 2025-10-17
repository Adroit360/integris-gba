@extends('layouts.app')

@section('content')

<div class="row">
    <div class="col-md-10 offset-md-1">
        @include('layouts.back')
        @php
            $charges = $order->charges / 100
        @endphp
        <h2 class="u-mb-xsmall u-text-center"> {{ $order->status ? 'Receipt' : 'Invoice' }} Details</h2>
        <div class="c-invoice u-mb-large">
            <div class="c-invoice__header u-mb-medium">
                <div class="c-invoice__brand">
                    <img class="c-invoice__brand-img" src="{{ URL::asset('img/logo.png') }}" alt="GBA Logo">
                </div>
                <div class="c-invoice__title">
                    <h4>{{ $order->status ? 'Receipt' : 'Invoice' }}</h4>
                    <div class="c-invoice__date">
                        {{ date('d M, Y', strtotime($order->date_paid ?? $order->updated_at)) }} <br>
                        # GhBar{{ substr("0000{$order->eReceipt->id}", -5) }}
                    </div>
                </div>
            </div>
            <div class="c-invoice__details u-mb-large">
                <div class="c-invoice__company">
                    <span class="u-text-mute u-text-uppercase u-text-xsmall">From:</span>
                    <div class="c-invoice__company-name">
                        Ghana Bar Association
                    </div>

                    <div class="c-invoice__company-address">
                        H/NO. 5, 2nd Ave. State House Road, <br>
                        South-East Ridge, Adjacent to <br>
                        Ghana International Press Centre, <br>
                        Accra
                    </div>
                </div>
                <div class="c-invoice__company">
                    <span class="u-text-mute u-text-uppercase u-text-xsmall">To:</span>
                    <div class="c-invoice__company-name">
                        {{ getLawyer($order->bar_number)->fullName() ?? '' }}
                    </div>

                    <div class="c-invoice__company-address">
                        {{ getLawyer($order->bar_number)->chamber_address ?? '' }}
                    </div>
                </div>
            </div>

            <div class="c-invoice__body">
                <div class="c-invoice__table">
                    <table class="c-table">
                        <thead class="c-table__head c-table__head--slim">
                            <tr class="c-table__row">
                                <th class="c-table__cell c-table__cell--head">Description</th>
                                <th class="c-table__cell c-table__cell--head u-text-right">Qty</th>
                                <th class="c-table__cell c-table__cell--head u-text-right">Price</th>
                                <th class="c-table__cell c-table__cell--head u-text-right">Total</th>
                            </tr>
                        </thead>
                        <tbody>
                            @unless ($order->post_type == 'shop')
                                <tr class="c-table__row">
                                    <td class="c-table__cell">
                                        {{ $order->product->name . ' ' . ucfirst($order->sub_type) }}
                                        @if ($order->post_type == 'hotel')
                                            - {{ \App\SubProduct::find($order->post_id)->name }}
                                        @endif
                                        @if ($order->post_type == 'flight')
                                            - Flight Booking
                                            @php
                                                $flight = \App\FlightBooking::find($order->post_id);
                                            @endphp
                                            <br/>
                                            <b>Departure</b>: {{ flightDays()['departure'][$flight->departure] }} <br/>
                                            <b>Arrival</b>: {{ flightDays()['arrival'][$flight->arrival] }}
                                        @endif
                                        @if ($order->post_type == 'regdues')
                                            - {{ ghRegions()[$order->meta['region']] }}
                                        @endif
                                        @if ($order->post_type == 'conference' && $order->amount == 0.00)
                                            - Exempted
                                        @endif
                                    </td>
                                    <td class="c-table__cell u-text-right"></td>
                                    <td class="c-table__cell u-text-right"></td>
                                    <td class="c-table__cell u-text-right">{{ moneyFormat($order->amount) ?? 0 }}</td>
                                </tr>
                            @endunless

                            @forelse ($sub_orders as $sub_order)
                                <tr class="c-table__row">
                                    <td class="c-table__cell">{{ $sub_order['item'] }}</td>
                                    <td class="c-table__cell u-text-right">{{ $sub_order['qty'] ?? '' }}</td>
                                    <td class="c-table__cell u-text-right">{{ $sub_order['price'] ?? '' }}</td>
                                    <td class="c-table__cell u-text-right">{{ moneyFormat($sub_order['amount']) ?? 0 }}</td>
                                </tr>
                            @empty
                            @endforelse

                            @if ($order->method)
                                <tr class="c-table__row">
                                    <td class="c-table__cell" colspan="3">Payment Processing - Charges</td>
                                    <td class="c-table__cell u-text-right">
                                        {{ (moneyFormat($total * $charges)) ?? 0 }}
                                    </td>
                                </tr>
                            @endif
                        </tbody>

                        <tfoot>
                            <tr class="c-table__row">
                                <td class="c-table__cell" colspan="3"><strong>Total</strong></td>
                                @if($order->method)
                                    <td class="c-table__cell u-text-right"><strong>Ghc {{ moneyFormat($total * (1 + $charges)) ?? 0 }}</strong></td>
                                @else
                                    <td class="c-table__cell u-text-right"><strong>Ghc {{ moneyFormat($total) ?? 0 }}</strong></td>
                                @endif
                            </tr>
                        </tfoot>
                    </table>

                    @if (!$order->status)
                        <div class="u-mt-large u-text-center">
                            <a class="c-btn c-btn--primary u-mh-small" href="{{route('manualOrder', $order->id)}}">Manual Payment</a>
                            <a class="c-btn c-btn--success u-mh-small" href="javascript:void(0)"
                                onclick="document.getElementById('make-payment').submit();">
                                Electronic Payment
                            </a>
                            <form id="make-payment" action="{{ route('payOrder', $order->id) }}" method="POST" style="display: none;">
                                @csrf
                            </form>
                            <p class="u-mt-xsmall t-charges">Please note that Transaction Charges of Ghc {{ $total * $charges }} applies to electronic payment.</p>
                        </div>
                    @else
                        <div class="u-mt-large"></div>
                    @endif
                </div>
            </div>

            <div class="c-invoice__footer u-mt-large">
                <div class="c-invoice__footer-brand">
                    <img src="{{ URL::asset('img/logo.png') }}" alt="GBA Logo">
                </div>
                <div class="c-invoice__footer-info">
                    <span class="u-text-xsmall">info@ghanabar.org</span>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
