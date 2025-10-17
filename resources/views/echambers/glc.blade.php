@extends('layouts.app')

@section('content')

<div class="row">
    <div class="col-md-12 c-card--responsive mr-b-30">
        @include('layouts.back')
        <h2 class="u-h3 u-mb-small u-text-center"> &nbsp;</h2>
        <table class="c-table">
            <caption class="c-table__title u-text-center">
                GLC - Chambers Requests
            </caption>
            <thead class="c-table__head c-table__head--slim">
                <tr class="c-table__row">
                  <th class="c-table__cell c-table__cell--head">Name</th>
                  <th class="c-table__cell c-table__cell--head">Members</th>
                  {{-- <th class="c-table__cell c-table__cell--head">Puipls</th> --}}
                  {{-- <th class="c-table__cell c-table__cell--head">Chambers / LD</th>
                  <th class="c-table__cell c-table__cell--head">Date</th> --}}
                  <th class="c-table__cell c-table__cell--head"></th>
                  <th class="c-table__cell c-table__cell--head">Status</th>
                  <th class="c-table__cell c-table__cell--head"></th>
                  <th class="c-table__cell c-table__cell--head"></th>
                </tr>
            </thead>
            @if ($chambers->count())
                <tbody>
            		@foreach($chambers as $ch)
                        @php
                            $juniors = $ch->juniors['juniors'] ?? [];
                            $heads =  $ch->members['members'] ?? [];
                        @endphp
	                    <tr class="c-table__row">
                            <td class="c-table__cell">
                                {{ $ch->name }} ({{ $ch->type == 'legal_dept' ? 'LD' : 'PP' }})
                                <small class="u-block u-text-mute">Date: {{ theDate($ch->created_at) }}</small>
                            </td>
                            <td class="c-table__cell">
                                @php $head = getLawyer($ch->head); @endphp
	                            Head: {{ $head->fullName()}} ({{ $head->doc()->year }})
                                <small class="u-block u-text-mute">Members: {{ count($heads) }} &nbsp; | &nbsp; Pupils: {{ count($juniors) }}</small>
                            </td>
                            <td class="c-table__cell gba-actions" style="white-space: normal;">
                                @include('comps.chambers_details_modal', [
                                    'chambers' => $ch,
                                    'heads' => $heads,
                                    'juniors' => $juniors,
                                    'u_practice_areas' => ($u = json_decode($ch->practice_areas)) ? $u->practice_areas : []
                                ]) | 
                                @include('comps.files_modal', [
                                    'files' => json_decode($ch->files, true)
                                ])
                            </td>
                            <td class="c-table__cell" style="white-space: normal;">
                                @if ($ch->rejected)
                                    <strike class="u-text-danger">
                                        {{ chambersStatus()[$ch->stage] }}
                                    </strike>
                                    <p>Rejected: {{ $ch->rejected_note }}</p>
                                @else
                                    {{ chambersStatus()[$ch->stage] }}
                                    @if ($ch->stage == 2)
                                        {{ $ch->inspect_date ? ': '.theDate($ch->inspect_date) : '' }}
                                        @if ($ch->inspect_date)
                                            &nbsp; @include('comps.inspect_modal')
                                        @endif
                                    @endif
                                @endif
                            </td>
                            <td class="c-table__cell" style="white-space: normal;">
                                @if($ch->stage == 2 && !json_decode($ch->reports, true))
                                    @if (!$ch->inspect_date)
                                        @include('comps.inspect_modal', ['title' => 'Inspect Date'])
                                    @else
                                        @include('comps.upload_report_modal', [
                                            'chambers'  => $ch,
                                            'title'     => 'Chambers/Legal Dept Report',
                                            'type'      => 'report'
                                        ])
                                    @endif
                                @else
                                    @if($ch->stage < 4)
                                        @if ($ch->stage == 3 && !json_decode($ch->reports, true))
                                            @include('comps.upload_report_modal', [
                                                'chambers'  => $ch,
                                                'title'     => 'Chambers/Legal Dept Report',
                                                'type'      => 'report'
                                            ])
                                        @else
                                            @if ($ch->stage == 3)
                                                @include('comps.add_fees_modal', [
                                                    'chambers'  => $ch,
                                                    'title'     => 'Chambers/Legal Dept Report',
                                                    'type'      => 'report'
                                                ])
                                            @else
                                                <a class="c-btn c-btn--success" href="javascript:void(0)"
                                                    onclick="event.preventDefault();
                                                    if (confirm('Are you sure?')) {
                                                        document.getElementById('glc-approve-{{ $loop->iteration }}').submit();
                                                    }">
                                                    {{ chambersButtons()[$ch->stage] }}
                                                </a>
                                                <form id="glc-approve-{{ $loop->iteration }}" action="{{ route('echambers.glcapprove', $ch->id) }}" method="POST" style="display: none;">
                                                    @csrf
                                                </form>
                                            @endif
                                        @endif
                                    @else
                                        <a class="c-btn c-btn--success is-disabled" href="javascript:void(0)">No Action</a>
                                    @endif
                                @endif
                            </td>
                            <td class="c-table__cell" style="white-space: normal;">
                                @if($ch->stage < 4)
                                    @include('comps.reject_modal')
                                @endif
                            </td>
	                    </tr>
	                @endforeach
                </tbody>
            @else
                <tr class="c-table__row">
                	<td colspan="5" class="c-table__cell u-text-center">No Chambers / LD Application Available</td>
                </tr>
            @endif
        </table>

        <div>
            {{ $chambers->links() }}
            <p class="pull-right mr-t-20">Showing Page {{ $chambers->currentPage() }} of {{ $chambers->lastPage() }}</p>
        </div>
    </div>
</div>
@endsection