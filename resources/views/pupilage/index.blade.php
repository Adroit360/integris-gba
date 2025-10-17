@extends('layouts.app')

@section('content')

<div class="row">
    <div class="col-md-10 offset-md-1">
        @include('layouts.back')
        <h2 class="u-h3 u-mb-small u-text-center"> &nbsp;</h2>
        <table class="c-table">
            <caption class="c-table__title u-text-center">
                Pupilage Requests
            </caption>
            <thead class="c-table__head c-table__head--slim">
                <tr class="c-table__row">
                  <th class="c-table__cell c-table__cell--head">Pupil Details</th>
                  <th class="c-table__cell c-table__cell--head">Start Date</th>
                  <th class="c-table__cell c-table__cell--head">End Date</th>
                  <th class="c-table__cell c-table__cell--head">Status</th>
                  <th class="c-table__cell c-table__cell--head"></th>
                </tr>
            </thead>
            @if ($pupils->count())
                <tbody>
            		@foreach($pupils as $pupil)
	                    <tr class="c-table__row">
	                        <td class="c-table__cell">
	                            <div class="o-media">
	                                <div class="o-media__img u-mr-xsmall">
	                                    <div class="c-avatar c-avatar--xsmall">
	                                        <img class="c-avatar__img" src="{{ URL::asset('/uploads/avatars/'.$user->avatar) }}">
	                                    </div>
	                                </div>
	                                <div class="o-media__body"> {{ $pupil->user->fullName() }}
	                                    <small class="u-block u-text-mute">Bar #: {{ $pupil->user->bar_number }}</small>
	                                </div>
	                            </div>
	                        </td>
	                        <td class="c-table__cell">{{ $pupil->start_date }}</td>
	                        <td class="c-table__cell">{{ $pupil->end_date ?: 'Not Completed' }}</td>
                        	<td class="c-table__cell">{{ pupilageStatus()[$pupil->status] }}</td>
                        	<td class="c-table__cell u-text-right">
                        		@if(in_array($pupil->status, [1, 4]))
                        			<a class="c-btn c-btn--success u-ml-small confirm-action" href="{{ route('actionPupilage', $pupil->id) }}">Approve</a>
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