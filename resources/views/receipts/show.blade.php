@extends('layouts.app')

@section('content')

<div class="row">
    <div class="col-md-10 offset-md-1">
        @include('layouts.back')
        <h2 class="u-mb-xsmall u-text-center">Receipt Details</h2>
        <div class="c-invoice u-mb-large">
            <div class="c-invoice__header">
                <div class="c-invoice__brand">
                    <img class="c-invoice__brand-img" src="{{ URL::asset('img/logo.png') }}" alt="GBA Logo"> 
                </div>
                <div class="c-invoice__title">
                    <h4>Receipt</h4>
                    <div class="c-invoice__date">
                        {{ date('d M, Y', strtotime($receipts->updated_at)) }} <br>
                        # GhBar{{ substr("0000{$receipts->serial_number}", -5) }}
                    </div>
                </div>
            </div>
            <div class="c-invoice__details">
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
                        {{ $receipts->name }}
                    </div>

                    <div class="c-invoice__company-address">
                        {{-- {{ $receipts->address }} --}}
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
                            @php $total = 0; @endphp
                            @forelse (json_decode($receipts->details) as $detail)
                                @php $amount = (($detail->qty ?? 1) * ($detail->amount ?? 0)); @endphp
                                <tr class="c-table__row">
                                    <td class="c-table__cell">{{ $detail->description }}</td>
                                    <td class="c-table__cell u-text-right">{{ $detail->qty ?? 1 }}</td>
                                    <td class="c-table__cell u-text-right">{{ moneyFormat($detail->amount) }}</td>
                                    <td class="c-table__cell u-text-right">{{ moneyFormat($amount) }}</td>
                                </tr>
                                @php $total += $amount; @endphp
                            @empty
                            @endforelse
                        </tbody>

                        <tfoot>
                            <tr class="c-table__row">
                                <td class="c-table__cell" colspan="3"><strong>Total</strong></td>
                                <td class="c-table__cell u-text-right"><strong>Ghc {{ moneyFormat($total) ?? 0 }}</strong></td>
                            </tr>
                        </tfoot>
                    </table>
                </div>
            </div>
            
            <div class="c-invoice__footer">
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
