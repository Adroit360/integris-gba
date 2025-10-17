@extends('layouts.app')

@section('content')

<div class="row">
    <div class="col-md-12 c-card--responsive ">
        @include('layouts.back')
        <h2 class="u-h3 u-mb-small u-text-center"> &nbsp;</h2>
        <table class="c-table">
            <caption class="c-table__title u-text-center">
                Chambers Application / Renewals
            </caption>
            <thead class="c-table__head c-table__head--slim">
                <tr class="c-table__row">
                  <th class="c-table__cell c-table__cell--head">#</th>
                  <th class="c-table__cell c-table__cell--head">Details</th>
                  <th class="c-table__cell c-table__cell--head">Head</th>
                  <th class="c-table__cell c-table__cell--head">Date Created</th>
                  <th class="c-table__cell c-table__cell--head">Status</th>
                  <th class="c-table__cell c-table__cell--head"></th>
                </tr>
            </thead>
            <tbody>
        		@forelse($user->gChambers() as $ch)
                    <tr class="c-table__row">
                        <td class="c-table__cell">{{ $loop->iteration}}</td>
                        <td class="c-table__cell">{{ $ch->name }}</td>
                        <td class="c-table__cell">
                            {{ $ch->head ? getLawyer($ch->head)->fullName() ?? '' : ''}}
                        </td>
                        <td class="c-table__cell">
                        	{{ $ch->date }}
                        </td>
                        <td class="c-table__cell">
                            @if ($ch->eChambers)
                                @if ($ch->eChambers->status)
                                    Success!!!
                                @else
                                    {{ chambersStatus()[$ch->eChambers->stage] }}
                                    @if ($ch->eChambers->stage == 2)
                                        {{ $ch->eChambers->inspect_date ? ': '.theDate($ch->eChambers->inspect_date) : ''}}
                                    @endif
                                @endif
                            @else
                                Not Renewed
                            @endif
                        </td>
                        <td class="c-table__cell u-text-center">
                            @if ($ch->eChambers)
                                <a class="c-btn c-btn--success u-ml-small" href="{{ route('echambers.show', $ch->eChambers->id )}}">View</a>
                            @else
                                <a class="c-btn c-btn--primary u-ml-small" href="javascript:void(0)"
                                    onclick="event.preventDefault();
                                    if (confirm('Are you sure?')) {
                                        document.getElementById('renewChambers-{{ $loop->iteration }}').submit();
                                    }">Renew
                                </a>
                                <form id="renewChambers-{{ $loop->iteration }}" action="{{ route('echambers.newRenewal', $ch->id) }}" method="POST" style="display: none;">
                                    @csrf
                                </form>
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
            <a class="c-btn c-btn--info" href="{{ route('echambers.create') }}">Apply for new Chambers / Legal Department</a>
        </div>
    </div>
</div>
@endsection