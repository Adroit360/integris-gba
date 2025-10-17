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
                        {{ date('d M, Y', strtotime($post->updated_at)) }} <br>
                        # GBA-D {{ substr("0000{$post->serial_number}", -5) }}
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
                        {{ $post->user->fullName() }}
                    </div>

                    <div class="c-invoice__company-address">
                        {{ $post->user->chamber_address }}
                    </div>
                </div>
            </div>

            <div class="c-invoice__body">
                <div class="c-invoice__table">
                    <table class="c-table">
                        <thead class="c-table__head c-table__head--slim">
                            <tr class="c-table__row">
                                <th class="c-table__cell c-table__cell--head">Description</th>
                                <th class="c-table__cell c-table__cell--head">Qty</th>
                                <th class="c-table__cell c-table__cell--head">Price</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr class="c-table__row">
                                <td class="c-table__cell">Payment for Ghana Bar Association Dues - 2019</td>
                                <td class="c-table__cell">1</td>
                                <td class="c-table__cell">{{ $post->amount }}</td>
                            </tr>
                        </tbody>

                        <tfoot>
                            <tr class="c-table__row">
                                <td class="c-table__cell" colspan="2"><strong>Total</strong></td>
                                <td class="c-table__cell"><strong>Ghc {{ $post->amount }}</strong></td>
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
