@extends('layouts.app')

@section('content')

<div class="row">
    <div class="col-md-12 c-card--responsive ">
        @include('layouts.back')
        <h2 class="u-h3 u-mb-small u-text-center"> &nbsp;</h2>
        <table class="c-table">
            <caption class="c-table__title u-text-center">
                Chambers & Legal Departments
            </caption>
            <thead class="c-table__head c-table__head--slim">
                <tr class="c-table__row">
                  <th class="c-table__cell c-table__cell--head">#</th>
                  <th class="c-table__cell c-table__cell--head">Details</th>
                  <th class="c-table__cell c-table__cell--head">Head (1)</th>
                  <th class="c-table__cell c-table__cell--head">Status</th>
                  <th class="c-table__cell c-table__cell--head"></th>
                </tr>
            </thead>
            <tbody>
        		@forelse($chambers as $ch)
                    <tr class="c-table__row">
                        <td class="c-table__cell">{{ $loop->iteration}}</td>
                        <td class="c-table__cell">
                        	<a href="{{ route('echambers.show', $ch->id )}}">{{ $ch->name }}</a>
                        </td>
                        <td class="c-table__cell">
                            {{ $ch->head ? getLawyer($ch->head)->fullName() ?? '' : ''}}
                        </td>
                        <td class="c-table__cell">
                        	@if($ch->exp_date)
                                Expiry :  {{ $ch->exp_date->format('d/m/Y') }}
                            @else
                                @if ($ch->rejected)
                                    <p>Rejected: {{ $ch->rejected_note }}</p>
                                @else
                                    {{ $ch->renewal ? 'Pending Payment' : chambersStatus()[$ch->stage] }}
                                    @if ($ch->stage == 2)
                                        {{ $ch->inspect_date ? ': '.theDate($ch->inspect_date) : ''}}
                                    @endif
                                @endif
                            @endif
                        </td>
                        <td class="c-table__cell">
                        	<a href="{{ route('echambers.edit', $ch->id )}}" class="c-btn c-btn--info">Edit</a>
                            @if($ch->exp_date || $ch->stage == 4)
                                <a href="{{ route('echambers.invoices', $ch->id )}}" class="c-btn c-btn--primary"> Pay / Renew / Certs</a>
                            @else
                                <a href="javascript:void(0)" class="c-btn is-disabled"> Pay / Renew / Certs </a>
                            @endif
                        </td>
                    </tr>
				@empty
	                <tr class="c-table__row">
	                	<td colspan="5" class="c-table__cell u-text-center">No Chambers / LD Application Available</td>
	                </tr>
                @endforelse
            </tbody>
        </table>
        <div class="u-mt-medium u-text-center">
            <a class="c-btn c-btn--info" href="{{ route('echambers.create') }}">Apply for New Chambers</a>
        </div>
    </div>
</div>
@endsection