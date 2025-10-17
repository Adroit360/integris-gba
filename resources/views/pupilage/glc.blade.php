@extends('layouts.app')

@section('content')

<div class="row">
    <div class="col-md-12 c-card--responsive ">
        @include('layouts.back')
        <h2 class="u-h3 u-mb-small u-text-center"> &nbsp;</h2>
        <table class="c-table">
            <caption class="c-table__title u-text-center">
                GLC - Pupilage Requests
            </caption>
            <thead class="c-table__head c-table__head--slim">
                <tr class="c-table__row">
                  <th class="c-table__cell c-table__cell--head">Pupil Details</th>
                  <th class="c-table__cell c-table__cell--head">Master Details</th>
                  <th class="c-table__cell c-table__cell--head">Chambers / LD</th>
                  <th class="c-table__cell c-table__cell--head">Date</th>
                  <th class="c-table__cell c-table__cell--head">Status</th>
                  <th class="c-table__cell c-table__cell--head"></th>
                </tr>
            </thead>
            @if ($pupils->count())
                <tbody>
            		@foreach($pupils as $pupil)
	                    <tr class="c-table__row">
                            <td class="c-table__cell">
                                {{ $pupil->user->fullName() }}
                                <small class="u-block u-text-mute">Bar #: {{ $pupil->user->bar_number }} ({{ getLawyer($pupil->user->bar_number)->doc()->year }})</small>
                            </td>
	                        <td class="c-table__cell">
	                            {{ $pupil->master->fullName() }}
                                <small class="u-block u-text-mute">Bar #: {{ $pupil->master->bar_number }} ({{ getLawyer($pupil->master->bar_number)->doc()->year }})</small>
	                        </td>
                            <td class="c-table__cell" style="white-space: normal;">{{ $pupil->chamber_name }}</td>
	                        <td class="c-table__cell">
                                Start: {{ $pupil->start_date }} <br>
                                End: {{ $pupil->end_date ?: 'Not Completed' }} <br>
                                Accept: {{ $pupil->accept_date }}
                            </td>
                        	<td class="c-table__cell" style="white-space: normal;">{{ pupilageStatus()[$pupil->status] }}</td>
                        	<td class="c-table__cell u-text-right">
                        		@if(in_array($pupil->status, [2, 5]))
                                    <a class="c-btn c-btn--success u-mh-small" href="javascript:void(0)"
                                        onclick="event.preventDefault();
                                        if (confirm('Are you sure?')) {
                                            document.getElementById('glc-approve-{{ $loop->iteration }}').submit();
                                        }">
                                        Approve
                                    </a>
                                    <form id="glc-approve-{{ $loop->iteration }}" action="{{ route('glcApprove', $pupil->id) }}" method="POST" style="display: none;">
                                        @csrf
                                    </form>
                        		@else
                        			<a class="c-btn c-btn--success is-disabled" href="javascript:void(0)">No Action</a>
                        		@endif
                        	</td>
	                    </tr>
	                @endforeach
                </tbody>
            @else
                <tr class="c-table__row">
                	<td colspan="5" class="c-table__cell u-text-center">No Pupils Available</td>
                </tr>
            @endif
        </table>
    </div>
</div>
@endsection