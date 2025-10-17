@extends('layouts.app')

@section('content')

<div class="row">
    <div class="col-md-12 c-card--responsive ">
        @include('layouts.back')
        <h2 class="u-h3 u-mb-small u-text-center"> &nbsp;</h2>
        <table class="c-table">
            <caption class="c-table__title u-text-center">
                Conference Registration
                <p>Note that have to be in Good Standing in order to Register for Conference.</p>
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
                @foreach (($current_conf ?? []) as $curr_conf)
                    @php
                        $conf_order = $curr_conf->userOrder($user->bar_number);
                    @endphp
                    <tr class="c-table__row">
                        <td class="c-table__cell">{{ $loop->iteration }}</td>
                        <td class="c-table__cell">{{ $curr_conf->name }}</td>
                        <td class="c-table__cell">
                            {{ $user->confExempt() ? '0.00 ' : ($conf_order ? $conf_order->orderTotal() : confAmount(null, $curr_conf)) }}
                        </td>
                        <td class="c-table__cell">
                            {{ $user->confExempt() ? 'Exempted' : ($conf_order ? ($conf_order->status ? 'Paid' : 'Unpaid') : 'Unpaid') }}
                        </td>
                        <td class="c-table__cell u-text-center">
                            {{--<a class="c-btn c-btn--fancy u-ml-small" href="{{ route('products.coptions', $curr_conf->id ) }}">--}}
                                {{--<i class="fa fa-cutlery"></i> Select Menu--}}
                            {{--</a>--}}
{{--                            @if ($curr_conf->confOption($user->bar_number))--}}
                                @if ($conf_order)
                                    @if ($conf_order->status)
                                        <a class="c-btn c-btn--primary u-ml-small" href="{{ route('orders.show', $conf_order->id) }}">View Receipt</a>
                                        {{--<a class="c-btn c-btn--default u-ml-small" href="{{ route('products.sub', $curr_conf->id) }}"><i class="fa fa-building-o"></i> &nbsp; Hotels</a>--}}
                                        @if($curr_conf->meta['resources'] ?? '')
                                            <a class="c-btn c-btn--warning u-ml-small" href="{{ route('products.confiles', $curr_conf->id) }}"><i class="fa fa-file-text"></i> &nbsp; Files</a>
                                        @endif
                                        @if($curr_conf->meta['hotels'] ?? '')
                                            <a href="{{ $curr_conf->meta['hotels'] }}" class="c-btn c-btn--default u-ml-small" download><i class="fa fa-download"></i> Hotels List</a>
                                        @endif
                                        <a href="{{ $curr_conf->meta['hotels'] }}" class="c-btn c-btn--default u-ml-small" download><i class="fa fa-download"></i> Delivery</a>
                                    @else
                                        <a class="c-btn c-btn--success u-ml-small" href="{{ route('orders.show', $conf_order->id) }}">Register</a>
                                    @endif
                                @else
                                    <a class="c-btn c-btn--success u-ml-small" href="javascript:void(0)"
                                        onclick="document.getElementById('getConf-{{ $loop->index }}').submit();"> {{ $user->confExempt() ? 'Register' : 'Make Payment' }}
                                    </a>
                                    <form id="getConf-{{ $loop->index }}" action="{{ route('orders.store', ['post_type' => 'conference', 'product_id' => $curr_conf->id ]) }}" method="POST" style="display: none;">
                                        @csrf
                                    </form>
                                @endif
                            {{--@endif--}}
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
@endsection
