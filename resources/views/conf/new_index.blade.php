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
                @if ($confs)
                    @foreach ($confs as $product)
                        @php
                            $conf_order = $product->userOrder($user->bar_number);
                        @endphp
                        <tr class="c-table__row">
                            <td class="c-table__cell">#</td>
                            <td class="c-table__cell">{{ $product->name }}</td>
                            <td class="c-table__cell">
                                {{ $user->confExempt() ? '0.00 ' : ($conf_order ? $conf_order->orderTotal() : confAmount(null, $product)) }}
                            </td>
                            <td class="c-table__cell">
                                {{ $user->confExempt() ? 'Exempted' : ($conf_order ? ($conf_order->status ? 'Paid' : 'Unpaid') : 'Unpaid') }}
                            </td>
                            <td class="c-table__cell u-text-center">
                                @php $myconfoption = $product->confOption($user->bar_number) ?? null; @endphp

                                @unless (confExpire())

                                <a class="c-btn c-btn--fancy u-ml-small" href="{{ route('products.coptions', $product->id ) }}">
                                    </i> {{ $myconfoption ? 'Preferences' : 'Register' }}
                                </a>

                                @endunless
                                @if ($myconfoption)
                                    @if ($conf_order)
                                        @if ($conf_order->status)
                                            <a class="c-btn c-btn--primary u-ml-small" href="{{ route('orders.show', $conf_order->id) }}">View Receipt</a>
                                            @if($product->meta['options']['hotel'] ?? false )
                                                <a class="c-btn c-btn--default u-ml-small" href="{{ route('products.sub', $product->id) }}"><i class="fa fa-building-o"></i> &nbsp; Hotels</a>
                                            @endif
                                            {{-- <a class="c-btn c-btn--warning u-ml-small" href="{{ route('products.confiles', $product->id) }}"><i class="fa fa-file-text"></i> &nbsp; Files</a> --}}
                                            @if ($product->meta['options']['flight'] ?? null)
                                                @php
                                                    $flight = $user->getFlight($product->id);
                                                @endphp
                                                @if ($flight->status)
                                                    <a class="c-btn c-btn--primary u-ml-small" href="{{ route('orders.show', $flight->order) }}">View Flight Receipt</a>
                                                @else
                                                    <a class="c-btn c-btn--warning u-ml-small" href="{{ route('products.flight', $product->id ) }}">
                                                        <i class="fa fa-plane"></i> Flight
                                                    </a>
                                                @endif
                                            @endif
                                        @else
                                            <a class="c-btn c-btn--success u-ml-small" href="{{ route('orders.show', $conf_order->id) }}">Register</a>
                                        @endif
                                    @else
                                    @unless (confExpire())
                                        <a class="c-btn c-btn--success u-ml-small" href="javascript:void(0)"
                                            onclick="document.getElementById('getConf').submit();">Make Payment
                                        </a>
                                        <form id="getConf" action="{{ route('orders.store', ['post_type' => 'conference', 'product_id' => $product->id ]) }}" method="POST" style="display: none;">
                                            @csrf
                                        </form>
                                    @endunless
                                    @endif
                                @endif
                            </td>
                        </tr>
                    @endforeach
                @endif
            </tbody>
        </table>
    </div>
</div>
@endsection
