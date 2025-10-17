@extends('layouts.app')

@section('content')

<div class="row">
    <div class="col-md-12 c-card--responsive u-mb-large">
        @include('layouts.back')
        <h2 class="u-h3 u-mb-small u-text-center"> &nbsp;</h2>
        <table class="c-table">
            <caption class="c-table__title u-text-center">
                Invoices, Receipts & Certs
            </caption>
            <thead class="c-table__head c-table__head--slim">
                <tr class="c-table__row">
                  <th class="c-table__cell c-table__cell--head">#</th>
                  <th class="c-table__cell c-table__cell--head">Details</th>
                  <th class="c-table__cell c-table__cell--head">Type</th>
                  <th class="c-table__cell c-table__cell--head">Status</th>
                  <th class="c-table__cell c-table__cell--head"></th>
                  <th class="c-table__cell c-table__cell--head"></th>
                </tr>
            </thead>
            <tbody>
        		@forelse($orders as $order)
                    @php $status = $order->status; @endphp
                    <tr class="c-table__row">
                        <td class="c-table__cell">{{ $loop->iteration}}</td>
                        <td class="c-table__cell">
                            {{ $order->product->name . ' ' . ucfirst($order->sub_type) }}
                        </td>
                        <td class="c-table__cell">
                            {{ ucfirst($order->post_type) }}
                        </td>
                        <td class="c-table__cell">{{ $status ? 'Paid' : 'Unpaid' }}</td>
                        <td class="c-table__cell u-text-center">
                            <a href="{{ route('orders.show', $order->id) }}">
                                {{$status ? 'View Receipt' : 'Make Payment'}}
                            </a>
                        </td>
                        <td class="c-table__cell u-text-center">
                            @if($status && in_array($order->post_type, certOrders()))
                                <a class="u-text-danger" href="{{ route('orders.cert', $order->id) }}">View Cert</a>
                            @endif
                        </td>
                        @php $oldstatus = $status @endphp
                    </tr>
				@empty
	                <tr class="c-table__row">
	                	<td colspan="5" class="c-table__cell u-text-center">
                            You don't have any orders
                        </td>
	                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection