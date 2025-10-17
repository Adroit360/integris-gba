@extends('layouts.app')

@section('content')

<div class="row">
    <div class="col-md-12 c-card--responsive ">
        @include('layouts.back')
        <h2 class="u-h3 u-mb-small u-text-center"> &nbsp;</h2>
        <table class="c-table">
            <caption class="c-table__title u-text-center">
                Chambers / Legal Department Renewal
                <h4 class="mr-t-10">{{ $post->name }}</h4>
                @if($post->exp_date)
                    <p> Expire Date : {{ $post->exp_date->format('d/m/Y') }}</p>
                    <p> {{ $post->exp_date->diffForHumans(null, null, null, 2) }}</p>
                @else
                    <p>{{ chambersStatus()[$post->stage] }}</p>
                @endif
            </caption>
            <thead class="c-table__head c-table__head--slim">
                <tr class="c-table__row">
                  <th class="c-table__cell c-table__cell--head">#</th>
                  <th class="c-table__cell c-table__cell--head">Details</th>
                  {{-- <th class="c-table__cell c-table__cell--head">Expires in</th> --}}
                  <th class="c-table__cell c-table__cell--head">Amount</th>
                  <th class="c-table__cell c-table__cell--head">Status</th>
                  <th class="c-table__cell c-table__cell--head"></th>
                </tr>
            </thead>
            <tbody>
                @php $oldstatus = 0; @endphp
        		@forelse($products as $product)
                    @php
                        $order = $product->chambersOrder($post->id);
                        $status = $order->status ?? '';
                        $dt = $post->exp_date ?? now();
                        $dt->year = $product->year;
                        $diff = now()->diffInDays($dt, false);
                    @endphp

                    @continue($diff > 30)

                    <tr class="c-table__row">
                        <td class="c-table__cell">{{ $loop->iteration}}</td>
                        <td class="c-table__cell">{{ $product->name }}</td>
                        {{-- <td class="c-table__cell {{ $diff < 1 ? 'u-color-danger' : '' }}">
                            {{ !$post->exp_date ? '-' : $diff . ' days' }}
                        </td> --}}
                        <td class="c-table__cell">
                            @php $trans_type = $post->exp_date ? 'renewal' : 'application'; @endphp
                            @if($order)
                                {{ moneyFormat($order->orderTotal()) }}
                            @elseif($post->exp_date)
                                {{ moneyFormat($product->meta['renewal']) }}
                            @else
                                {{ moneyFormat($product->meta['application'] + $post->add_amount) }}
                            @endif
                        </td>
                        <td class="c-table__cell">
                            {{ !$post->exp_date ? chambersStatus()[$post->stage] : ($status ? 'Paid' : 'Unpaid') }}
                        </td>
                        <td class="c-table__cell u-text-center">
                            @if($loop->iteration == 1 || $oldstatus)
                                @if($order)
                                    @if ($status)
                                        <a class="c-btn c-btn--primary u-ml-small" href="{{ route('orders.show', $order->id) }}">View Receipt</a>
                                        <a class="c-btn c-btn--success u-ml-small" href="{{ route('orders.cert', $order->id) }}"><i class="fa fa-certificate"></i> </a>
                                    @else
                                        <a class="c-btn c-btn--success u-ml-small" href="{{ route('orders.show', $order->id) }}">Make Payment</a>
                                    @endif
                                @elseif($post->exp_date || $post->stage == 4)
                                    <a class="c-btn c-btn--success u-ml-small" href="javascript:void(0)"
                                        onclick="document.getElementById('renewChambers-{{ $loop->iteration }}').submit();">Make Payment
                                    </a>
                                    <form id="renewChambers-{{ $loop->iteration }}" action="{{ route('orders.store', ['post_type' => 'chambers', 'product_id' => $product->id, 'post_id' => $post->id ?? '' ]) }}" method="POST" style="display: none;">
                                        @csrf
                                    </form>
                                @else
                                    <a class="c-btn is-disabled u-ml-small" href="javascript:void(0)">Make Payment</a>
                                @endif
                            @else
                                <a class="c-btn is-disabled u-ml-small" href="javascript:void(0)">Make Payment</a>
                            @endif
                            @php $oldstatus = $status @endphp
                        </td>
                    </tr>
				@empty
	                <tr class="c-table__row">
	                	<td colspan="5" class="c-table__cell u-text-center">No chambers Application and Renewal available for you. Check back soon.</td>
	                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection