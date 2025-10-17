@extends('layouts.app')

@section('content')

<div class="row">
    <div class="col-md-10 offset-md-1">
        @include('layouts.back')
        <h2 class="u-h3 u-mb-small u-text-center">Pupilage Action</h2>
        <div class="c-card u-p-medium u-text-small u-mb-small gba-letter">

            <h4 class="u-text-bold u-text-center u-mt-medium">NOTIFICATION TO COUNCIL OF PROPOSED PUPILAGE <br>PROFESSIONAL CONDUCT AND ETIQUETTE) RULES, 1969 L.I. 613, R4(6)</h4>

            <p class="u-text-large u-mv-medium">I <strong>{{ $user->fullName() }} </strong> of <strong>{{ $pupil->chamber_name }}</strong> having been a lawyer since <strong>{{ $lawyer->doc()->year }}</strong> hereby notify the Council under R4 (6) of L.I. 613 of the proposed pupilage of <strong>{{ $pupil->user->fullName() }}</strong> under me as a member of the above named Chambers/Legal Department/Publishing Entity.</p>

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
                        document.getElementById('accept-pupil').submit();
                    }">
                    Accept Pupilage Request
                </a>
                <form id="accept-pupil" action="{{ route('acceptPupilage', $pupil->id) }}" method="POST" style="display: none;">
                    @csrf
                </form>
            </div>
        </div>
    </div>
</div>
@endsection