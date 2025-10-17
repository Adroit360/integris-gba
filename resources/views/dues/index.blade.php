@extends('layouts.app')

@section('content')

<div class="row">
    <div class="col-md-12 c-card--responsive ">
        @include('layouts.back')
        <h2 class="u-h3 u-mb-small u-text-center"> &nbsp;</h2>
        <table class="c-table">
            <caption class="c-table__title u-text-center">
                Dues Payment
                <p>Please note that you have to pay for previous year's dues before paying for the next .</p>
            </caption>
            <thead class="c-table__head c-table__head--slim">
                <tr class="c-table__row">
                  <th class="c-table__cell c-table__cell--head">#</th>
                  <th class="c-table__cell c-table__cell--head">Details</th>
                  <th class="c-table__cell c-table__cell--head">Status</th>
                  <th class="c-table__cell c-table__cell--head"></th>
                </tr>
            </thead>
            <tbody>
                @php
                    $oldstatus = 0;
                    $exempted = $user->duesExempt();
                @endphp
        		@forelse($dues as $mydues)
                    @php
                        $order = $mydues->userOrder($user->bar_number);
                        $status = $order->status ?? '';
                    @endphp
                    <tr class="c-table__row">
                        <td class="c-table__cell">{{ $loop->iteration}}</td>
                        <td class="c-table__cell">{{ $mydues->name }}</td>
                        <td class="c-table__cell">
                            {{ ($status && $order->post_type != 'regdues') ? 'Paid' : ($exempted ? 'Exempted' : 'Unpaid') }}
                        </td>
                        <td class="c-table__cell u-text-center">
                            @if($loop->iteration == 1 || $oldstatus)
                                @if($order)
                                    @if ($status)
                                        @unless ($order->post_type == 'regdues')
                                            <a class="c-btn c-btn--primary" href="{{ route('orders.show', $order->id) }}">View Receipt</a>
                                        @endunless
                                        @if ($mydues->meta['regional'] ?? [])
                                            <a class="c-btn c-btn--warning" href="{{ route('products.regdues', $mydues->id) }}">Regional Dues</a>
                                        @endif
                                    @else
                                        <a class="c-btn c-btn--success" href="{{ route('orders.show', $order->id) }}">Make Payment</a>
                                    @endif
                                @elseif ($exempted)
                                    @if ($mydues->meta['regional'] ?? [])
                                        <a class="c-btn c-btn--warning" href="{{ route('products.regdues', $mydues->id) }}">Regional Dues</a>
                                    @endif
                                @else
                                    <a class="c-btn c-btn--success" href="javascript:void(0)"
                                        onclick="document.getElementById('renewChambers-{{ $loop->iteration }}').submit();">Make Payment
                                    </a>
                                    <form id="renewChambers-{{ $loop->iteration }}" action="{{ route('orders.store', ['post_type' => 'dues', 'product_id' => $mydues->id ]) }}" method="POST" style="display: none;">
                                        @csrf
                                    </form>
                                @endif
                            @else
                                <a class="c-btn c-btn--primary is-disabled" href="#"> Make Payment </a>
                            @endif
                        </td>
                        @php $oldstatus = $status @endphp
                    </tr>
				@empty
	                <tr class="c-table__row">
	                	<td colspan="5" class="c-table__cell u-text-center">
                            {{-- @if ($user->duesExempt())
                                You are exempted from paying Dues
                            @else --}}
                                No Dues Payment Available. Check back soon.
                            {{-- @endif --}}
                        </td>
	                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection