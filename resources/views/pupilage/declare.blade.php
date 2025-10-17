@extends('layouts.app')

@section('content')

<div class="row">
    <div class="col-md-10 offset-md-1">
        @include('layouts.back')
        <h2 class="u-h3 u-mb-small u-text-center">Pupilage Action</h2>
        <div class="c-card u-p-medium u-text-small u-mb-small gba-letter">

            <h4 class="u-text-bold u-text-center u-mt-medium">DECLARATION OF COMPLETION OF PUPILAGE</h4>

            <p class="u-text-large u-mv-medium">
                PURSUANT to S.8 (3) and (4) of the Legal Profession Act, 1960 (Act 32) as amended,
            </p>
            <p class="u-text-large u-mv-medium">
                I <strong>{{ $user->fullName() }}</strong> of <strong>{{ $pupil->chamber_name }}</strong> hereby notify the Council that consequent upon my earlier notification to you of proposed pupilage, <strong>{{ $pupil->user->fullName() }}</strong> has duly completed his/her pupilage since qualifying as a lawyer, having read for a period of not less than six (6) months from <strong>{{ $pupil->start_date }}</strong> to <strong>{{ $pupil->end_date }}</strong> under me and is entitled to be issued with Pupilage Completion Certificate.
            </p>

            <p class="u-text-large u-mv-medium">Dated this <strong>{{ date('d') }}</strong> day of <strong>{{ date('M, Y') }}</strong>.</p>

            <p class="u-mv-medium">
                <i>
                    The General Legal Council <br>
                    GLC Committee on Chambers Registration <br>
                    Ghana Bar Center <br>
                    Accra
                </i>
            </p>

            <hr>
            @include('partials.truestmt')
            
            <div class="u-mt-medium u-text-center">
                <a class="c-btn c-btn--success u-mh-small" href="javascript:void(0)"
                    onclick="event.preventDefault();
                    if (confirm('Are you sure?')) {
                        document.getElementById('approve-pupil').submit();
                    }">
                    Approve Pupilage Completion
                </a>
                <form id="approve-pupil" action="{{ route('approvePupilage', $pupil->id) }}" method="POST" style="display: none;">
                    @csrf
                </form>
            </div>
        </div>
    </div>
</div>
@endsection