@extends('layouts.app')

@section('content')

<div class="row">
    <div class="col-md-12 c-card--responsive ">
        @include('layouts.back')
        <h2 class="u-h3 u-mb-small u-text-center"> &nbsp;</h2>
        <table class="c-table u-mb-large">
            <caption class="c-table__title u-text-center">
                Regional Dues - {{ $product->name }}
            </caption>
            <thead class="c-table__head c-table__head--slim">
                <tr class="c-table__row">
                  <th class="c-table__cell c-table__cell--head">#</th>
                  <th class="c-table__cell c-table__cell--head">Details</th>
                  <th class="c-table__cell c-table__cell--head">Amount</th>
                  <th class="c-table__cell c-table__cell--head">Status</th>
                </tr>
            </thead>
            <tbody>
                @forelse($product->meta['regional'] ?? [] as $reg => $amount)
                    <tr class="c-table__row">
                        <td class="c-table__cell">{{ $loop->iteration}}</td>
                        <td class="c-table__cell">{{ ghRegions()[$reg] }} Regional Dues</td>
                        <td class="c-table__cell">{{ moneyFormat($amount) }}</td>
                        <td class="c-table__cell">
                            @php
                                $order = getRegOrder($product->id, $user->bar_number, $reg);
                            @endphp
                            @if ($order)
                                @if ($order->status)
                                    <a class="c-btn c-btn--primary" href="{{ route('orders.show', $order->id) }}">View Receipt</a>
                                @else
                                    <a class="c-btn c-btn--success" href="{{ route('orders.show', $order->id) }}">Make Payment
                                    </a>
                                @endif
                            @else
                                <a class="c-btn c-btn--success" href="javascript:void(0)"
                                    onclick="document.getElementById('payreg-{{ $reg }}').submit();">Make Payment
                                </a>
                                <form id="payreg-{{ $reg }}" action="{{ route('orders.store', ['post_type' => 'regdues', 'product_id' => $product->id ]) }}" method="POST" style="display: none;">
                                    @csrf
                                    <input type="hidden" name="region" value="{{ $reg }}">
                                </form>
                            @endif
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