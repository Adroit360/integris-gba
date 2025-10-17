@extends('layouts.app')

@section('content')

<div class="row">
    <div class="col-md-12 c-card--responsive ">
        @include('layouts.back')
        <h2 class="u-h3 u-mb-small u-text-center"> &nbsp;</h2>
        <table class="c-table">
            <caption class="c-table__title u-text-center">
                Regional Dues - {{ $product->name }}
            </caption>
            <thead class="c-table__head c-table__head--slim">
                <tr class="c-table__row">
                  <th class="c-table__cell c-table__cell--head">#</th>
                  <th class="c-table__cell c-table__cell--head">Details</th>
                  <th class="c-table__cell c-table__cell--head u-text-center">Amount</th>
                  <th class="c-table__cell c-table__cell--head u-text-center">Status</th>
                  <th class="c-table__cell c-table__cell--head"></th>
                </tr>
            </thead>
            <tbody>
                @php $oldstatus = 0; @endphp
        		@forelse($rdues as $k => $v)
                    @php $status = $product->userOrder($user->bar_number)->desc['rdues'][$k]; @endphp
                    <tr class="c-table__row">
                        <td class="c-table__cell">{{ $loop->iteration}}</td>
                        <td class="c-table__cell">{{ getRegion($k)->name}}</td>
                        <td class="c-table__cell u-text-center">{{ moneyFormat($v) }}</td>
                        <td class="c-table__cell u-text-center">{{ !$status ? 'Not Paid' : 'Paid' }}</td>
                        <td class="c-table__cell u-text-center">
                            <a class="c-btn c-btn--success" href="#"> Make Payment </a>
                        </td>
                    </tr>
				@empty
	                <tr class="c-table__row">
	                	<td colspan="5" class="c-table__cell u-text-center">
                            @if ($user->duesExempt())
                                You are exempted from paying Dues
                            @else
                                No Dues Payment Available. Check back soon.
                            @endif
                        </td>
	                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection