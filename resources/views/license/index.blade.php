@extends('layouts.app')

@section('content')

<div class="row">
    <div class="col-md-12 c-card--responsive ">
        @include('layouts.back')
        <h2 class="u-h3 u-mb-small u-text-center"> &nbsp;</h2>
        <table class="c-table">
            <caption class="c-table__title u-text-center">
                License Application & Renewal
                <p>Note that have to be in Good Standing and should have completed pupilage in order to Apply for Solicitors Licence.</p>
                @if(!inGoodStanding($user->bar_number))<h4 class="u-text-danger u-mt-small">You are not in Good Standing - Pay Dues</h4>@endif
                @if (!$user->pupilComplete())
                    <?php $licenses = []; ?>
                @endif
            </caption>
            <thead class="c-table__head c-table__head--slim">
                <tr class="c-table__row">
                  <th class="c-table__cell c-table__cell--head">#</th>
                  <th class="c-table__cell c-table__cell--head">Details</th>
                  <th class="c-table__cell c-table__cell--head">Amount</th>
                  <th class="c-table__cell c-table__cell--head">Status</th>
                  <th class="c-table__cell c-table__cell--head"></th>
                </tr>
            </thead>
            <tbody>
                @php $oldstatus = 0; @endphp
                @if ($license2020)
                    <tr class="c-table__row">
                        <td class="c-table__cell">#</td>
                        <td class="c-table__cell">2020 Solicitors' License Renewal</td>
                        <td class="c-table__cell">250.00</td>
                        <td class="c-table__cell">Paid</td>
                        <td class="c-table__cell u-text-center">
                            <a class="c-btn c-btn--success u-ml-small" href="{{ route('license.show', $license2020->id) }}"><i class="fa fa-certificate"></i> </a>
                        </td>
                    </tr>
                @endif
        		@forelse($licenses as $license)
                    @php
                        $order = $license->userOrder($user->bar_number);
                        $status = $order->status ?? '';
                    @endphp
                    <tr class="c-table__row">
                        <td class="c-table__cell">{{ $loop->iteration}}</td>
                        <td class="c-table__cell">{{ $license->name }}</td>
                        <td class="c-table__cell">{{ $license->amount }}</td>
                        <td class="c-table__cell">{{ $status ? 'Paid' : 'Unpaid' }}</td>
                        <td class="c-table__cell u-text-center">
                            @if($loop->iteration == 1 || $oldstatus)
                                @if($order)
                                    @if ($status)
                                        <a class="c-btn c-btn--primary u-ml-small" href="{{ route('orders.show', $order->id) }}">View Receipt</a>
                                        <a class="c-btn c-btn--success u-ml-small" href="{{ route('orders.cert', $order->id) }}"><i class="fa fa-certificate"></i> </a>
                                    @else
                                        <a class="c-btn c-btn--success u-ml-small" href="{{ route('orders.show', $order->id) }}">Make Payment</a>
                                    @endif
                                @elseif($license->expired())
                                    <a class="c-btn c-btn--primary is-disabled u-ml-small" href="#"> Make Payment </a>
                                @elseif(inGoodStanding($user->bar_number))
                                    <a class="c-btn c-btn--success u-ml-small" href="javascript:void(0)"
                                        onclick="document.getElementById('renewChambers-{{ $loop->iteration }}').submit();">Make Payment
                                    </a>
                                    <form id="renewChambers-{{ $loop->iteration }}" action="{{ route('orders.store', ['post_type' => 'license', 'product_id' => $license->id ]) }}" method="POST" style="display: none;">
                                        @csrf
                                    </form>
                                @else
                                    <a class="c-btn c-btn--primary is-disabled u-ml-small" href="#"> Make Payment </a>
                                @endif
                            @else
                                <a class="c-btn c-btn--primary is-disabled u-ml-small" href="#"> Make Payment </a>
                            @endif
                        </td>
                        @php $oldstatus = $status @endphp
                    </tr>
				@empty
	                <tr class="c-table__row">
	                	<td colspan="5" class="c-table__cell u-text-center">No License Application and Renewal available for you. Check back soon.</td>
	                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection