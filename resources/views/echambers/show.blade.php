@extends('layouts.app')

@section('content')

<div class="row">
    <div class="col-md-10 offset-md-1">
        @include('layouts.back')
        <h2 class="u-h3 u-mb-small u-text-center">View Chambers Request</h2>
        <div class="c-card u-p-medium u-text-small u-mb-small">
            <h6 class="u-text-bold">Request Details</h6>
            
            @include('echambers.p.details', [
                'chambers' => $chambers,
                'heads' => c_members($chambers),
                'juniors' => c_juniors($chambers),
                'u_practice_areas' => ($u = json_decode($chambers->practice_areas)) ? $u->practice_areas : []
            ])
            
            <div class="u-mt-medium u-text-center">
                <a class="c-btn c-btn--info u-mh-small" href="{{route('echambers.edit', $chambers->id)}}">Edit Chambers</a>
                @if (isChambersHead($chambers, request()->user()->bar_number))
                    @if($chambers->exp_date || $chambers->stage == 4)
                        <a href="{{ route('echambers.invoices', $chambers->id )}}" class="c-btn c-btn--primary"> Pay / Renew / Certs</a>
                    @else
                        <a href="javascript:void(0)" class="c-btn is-disabled"> Pay / Renew / Certs </a>
                    @endif
                @endif
            </div>
            @if (!$chambers->renewal && !$chambers->status)
                <p class="u-text-large u-text-left u-mt-medium">
                    @if ($chambers->rejected)
                        <strike class="u-text-danger">
                            {{ chambersStatus()[$chambers->stage] }}
                            @if ($chambers->stage == 2)
                                {{ $chambers->inspect_date ? ': '.theDate($chambers->inspect_date) : ''}}
                            @endif
                        </strike>
                        <p>Rejected: {{ $chambers->rejected_note }}</p>
                    @else
                        {{ chambersStatus()[$chambers->stage] }}
                        @if ($chambers->stage == 2)
                            {{ $chambers->inspect_date ? ': '.theDate($chambers->inspect_date) : ''}}
                        @endif
                        @if ($chambers->stage == 4 && $chambers->add_amount)
                            <dl>
                                <p>Additional Fees: {{ $chambers->add_amount }}</p>
                                <p>Description: {{ $chambers->add_amount_details }}</p>
                            </dl>
                        @endif
                    @endif
                </p>
            @endif
        </div>
    </div>
</div>
@endsection