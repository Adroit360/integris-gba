@php
    use Illuminate\Support\Str;
@endphp

@extends('layouts.app')

@section('content')

<div class="row">
    <div class="col-md-10 offset-md-1">
        @include('layouts.back')
        <h2 class="u-mb-xsmall u-text-center">Renew Chambers License</h2>
        <div class="c-card u-mb-large">
            <form class="c-card__body u-mt-medium" method="POST" action="{{ route('conference.menu.store') }}">
                <div class="row">
                    <div class="col-md-10 offset-md-1">
                        <h5>Select Daily Meals</h5>
                        <div class="row">
                            @csrf
                            @foreach (dayNames() as $day)
                                <div class="c-field u-mb-small col-md-6">
                                    <label class="c-field__label" for="type">{{ $day }} *</label> 
                                    <select class="c-select" id="{{strtolower($day)}}" name="{{ strtolower($day) }}" required>
                                        <option value="">-- Select Menu --</option>
                                        @foreach (getMenu() as $menu)
                                            @php $i = $loop->iteration; @endphp
                                            <option value="{{ $i }}">{{ getMenu()[$i] }}</option>
                                        @endforeach
                                    </select>
                                    {!! errorText(strtolower($day), $errors) !!}
                                </div>
                            @endforeach

                            <div class="clear-fix"></div>

                            <hr>

                            <div class="col-md-12 u-mt-medium">
                                <h5>Special Diet</h5>
                                <div class="row">
                                    @foreach (specialDiets() as $diet)
                                        <div class="col-md-3">
                                            <div class="c-choice c-choice--checkbox">
                                                <input class="c-choice__input" id="{{Str::snake($diet)}}" name="{{Str::snake($diet)}}" value="1" type="checkbox">
                                                <label class="c-choice__label" for="{{Str::snake($diet)}}">{{ $diet }}</label>
                                            </div>
                                        </div>
                                    @endforeach
                                </div>

                                <h4 class="u-mt-medium">Special Request</h4>

                                <div class="c-field">
                                    <textarea class="c-input" id="special_request" name="special_request" placeholder="Enter your Special Request (if any)..."></textarea>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="u-text-center">
                    <a class="c-btn c-btn--primary u-m-small" href="{{ route('home') }}">Cancel</a>
                    <button class="c-btn c-btn--success u-mh-small" type="submit">Submit Application</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
{{-- 
@section('scripts')
<script>
    $(function() {
        $('#search').on("blur", function(){
            var searchVal = $('#search').val();
            if (searchVal != '') {
                $.ajax({
                    url: '{{ url('search/chambers/data?id=') }}' + $('#search').val(),
                    dataType: 'json',
                    success: function (data) {
                        if(data == 'error'){
                            $('.v-success').text('Chambers/Legal Department does not exist in our records');
                        }else{
                            $('.v-success').html('<strong>Chambers/LD Name:</strong> ' + data);
                        }
                    },
                    error: function (data) {
                    }
                });
            }
        })
    });
</script>
@endsection --}}