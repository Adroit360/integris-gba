@php
    use Illuminate\Support\Str;
@endphp

@extends('layouts.app')

@section('content')

<div class="row">
    <div class="col-md-6 offset-md-3">
        @include('layouts.back')
        <h2 class="u-mb-xsmall u-text-center">Register for a Slot</h2>
        <div class="c-card u-mb-large">
            <form class="c-card__body u-mt-medium" method="POST" action="{{ route('biometrics.store') }}">
                            @csrf
                    {{-- <div class="row">
                        <div class="col-md-10 offset-md-1">
                        <h4 class="mr-b-20">Status: {{ $biometric && $biometric->status ? '' : 'Not'}} Paid</h4>
                        <div class="row">
                            <div class="c-field u-mb-small col-md-12">
                                @foreach (\App\Schedule::all() as $schedule)
                                    <div class="c-choice c-choice--radio" data-children-count="1">
                                        <input class="c-choice__input" id="radio-{{ $loop->iteration }}" name="schedule_id" type="radio" value="{{ $schedule->id }}" required {{ $biometric && $biometric->schedule_id == $schedule->id ? 'checked' : ''}}>
                                        <label class="c-choice__label" for="radio-{{ $loop->iteration }}">{{ $schedule->day_time }}
                                            <div class="u-text-mute mr-l-10">&nbsp;({{ $schedule->total - \App\Biometric::where(['schedule_id' => $schedule->id, 'status' => 1])->count() }} remaining)</div>
                                        </label>
                                        
                                    </div>
                                @endforeach
                                {!! errorText('schedule', $errors) !!}
                            </div>
                        </div>
                    </div>
                </div> --}}
                <div class="u-text-center">
                    <a class="c-btn c-btn--primary u-m-small" href="{{ route('home') }}">Cancel</a>
                    <button class="c-btn c-btn--success u-mh-small" type="submit">Submit {{ $biometric && $biometric->status ? '' : ' & Pay (Ghc' . bioAmount() .')' }} </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
