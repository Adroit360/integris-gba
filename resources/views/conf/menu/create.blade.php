@extends('layouts.app')

@section('content')

<div class="row">
    <div class="col-md-10 offset-md-1">
        @include('layouts.back')
        <h2 class="u-mb-xsmall u-text-center">Select Conference Preferences</h2>
        <div class="c-card u-mb-large">
            <form class="c-card__body u-mt-medium" method="POST" action="{{ route('conference.pay') }}">
                @csrf
                @php $cm = !$menu ? true : false; @endphp
                <div class="row">
                    <div class="col-md-10 offset-md-1">
                        <div class="row">
                            @include('conf.menu.form')
                        </div>
                    </div>
                </div>
                <div class="u-text-center">
                    <a class="c-btn c-btn--primary u-m-small" href="{{ route('home') }}">Cancel</a>
                    <button class="c-btn c-btn--success u-mh-small" type="submit">
                        Submit
                        @if ($cm || !getPaidConference()->status)
                            and Register @if (!isExempted())- {{ confAmount(request()->user()->age()) }} Ghc @endif
                        @endif
                    </button>
                    @if ($cm || !getPaidConference()->status)
                        @if (!isExempted())
                            <p class="t-charges">(Transaction Charges: Ghc {{ confAmount(request()->user()->age()) * (0.031) }}).</p>
                        @endif
                    @endif
                </div>
            </form>
        </div>
    </div>
</div>
@endsection