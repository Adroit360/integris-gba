@extends('layouts.app')

@section('content')

<div class="row">
    <div class="col-md-8 c-card--responsive offset-md-2">
        @include('layouts.back')
        <h2 class="u-h3 u-mb-small u-text-center"> &nbsp;</h2>
        <table class="c-table">
            <caption class="c-table__title u-text-center">
                Receipts
            </caption>
            <thead class="c-table__head c-table__head--slim">
                <tr class="c-table__row">
                  <th class="c-table__cell c-table__cell--head">#</th>
                  <th class="c-table__cell c-table__cell--head">Title</th>
                  <th class="c-table__cell c-table__cell--head">Date Created</th>
                  <th class="c-table__cell c-table__cell--head">Action</th>
                </tr>
            </thead>
            <tbody>
        		@forelse($receipts ?? [] as $receipt)
                    <tr class="c-table__row">
                        <td class="c-table__cell">{{ $loop->iteration}}</td>
                        <td class="c-table__cell col">
                        	<a href="{{ route('receipts.show', $receipt->id )}}">Receipt - {{ $receipt->title }}</a>
                        </td>
                        <td class="c-table__cell">
                            {{ theDate($receipt->created_at)}}
                        </td>
                        <td class="c-table__cell u-text-right">
                        	<a href="{{ route('receipts.show', $receipt->id )}}">View</a>
                        </td>
                    </tr>
				@empty
	                <tr class="c-table__row">
	                	<td colspan="3" class="c-table__cell u-text-center">No Receipts Available</td>
	                </tr>
                @endforelse
            </tbody>
        </table>
        {{-- <div class="u-mt-medium u-text-center">
            <a class="c-btn c-btn--info" href="{{ route('echambers.create') }}">Application</a>
			<a class="c-btn c-btn--primary u-ml-small" href="{{ route('echambers.renew')}}">Renewal</a>
        </div> --}}
    </div>
</div>
@endsection