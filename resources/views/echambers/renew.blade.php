@extends('layouts.app')

@section('content')

<div class="row">
    <div class="col-md-10 offset-md-1">
        @include('layouts.back')
        <h2 class="u-mb-xsmall u-text-center">Update Chambers Records</h2>
        <div class="c-card u-mb-large">
            <form class="c-card__body u-mt-medium" method="POST" action="{{ route('echambers.renewal') }}">
                @csrf
                <div class="c-field u-mb-small col-md-8 offset-md-2">
                    <label for="chamber_num" class="c-field__label">Chambers / Legal Department No.</label>
                    <input id="chamber_search" type="text" name="chamber_num" value="" class="c-input {{ errorClass('chamber_num', $errors) }}" placeholder="Eg. LD 0000000 / 18 or PP 0000000 / 18" required="">
                    {!! errorText('chamber_num', $errors) !!}

                    <p class="u-mt-small u-mb-zero p-success u-text-center"></p>

                </div>

                <div class="c-field u-mb-small col-md-8 offset-md-2">
                    <div class="row">
                        <div class="col-md-6">
                            <label class="c-field__label" for="search">Bar No. of Head (1) of Chambers / LD</label>
                            <input id="search" type="text" class="c-input {{ errorClass('head', $errors) }}" name="head" value="" placeholder="Enter Bar Number (eg. 0000)" required>
                            {!! errorText('head', $errors) !!}
                                            
                            <p class="u-mt-small u-mb-zero v-success u-text-center"></p>
                        </div>
                        <div class="col-md-6">
                            <label class="c-field__label" for="search">Bar Number of Head (2)</label>
                            <input id="deputy" type="text" class="c-input {{ errorClass('deputy', $errors) }}" name="deputy" value="" placeholder="Enter Bar Number (eg. 0000)">
                            {!! errorText('deputy', $errors) !!}
                                            
                            <p class="u-mt-small u-mb-zero d-success u-text-center"></p>
                        </div>
                    </div>
                </div>

                <div class="c-field u-mb-small col-md-8 offset-md-2">
                    <label class="c-field__label" for="type">Select Type *</label> 
                    <select class="c-select" id="type" name="type" required>
                        <option value="">-- Select Chambers/Legal Department --</option>
                        <option value="chambers">Chambers</option>
                        <option value="legal_dept">Legal Department</option>
                    </select>
                    {!! errorText('gender', $errors) !!}
                </div>

                <div class="u-text-center">
                    <a class="c-btn c-btn--primary u-m-small" href="{{ route('home') }}">Cancel</a>
                    <button class="c-btn c-btn--success u-mh-small" type="submit">Submit Application</button>
                </div>

                <div class="col-md-8 offset-md-2">
                    <p class="u-text-center u-text-danger u-mt-small">Note that you will have to call the GBA Sect. in order to change the Bar Numbers of head of chambers after submitting this form.</p>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script>
    $(function() {
        $('#chamber_search').on("blur", function(){
            var searchVal = $('#chamber_search').val();
            if (searchVal != '') {
                $.ajax({
                    url: '{{ url('search/chambers/data?id=') }}' + $('#chamber_search').val(),
                    dataType: 'json',
                    success: function (data) {
                        if(data == 'error'){
                            $('.p-success').text('Chambers/Legal Department does not exist in our records');
                        }else{
                            $('.p-success').html('<strong>Chambers/LD Name:</strong> ' + data);
                        }
                    },
                    error: function (data) {
                    }
                });
            }
        })
    });

    $(function() {
        $('#search').on("blur", function(){
            var searchVal = $('#search').val();
            if (searchVal != '') {
                $.ajax({
                    url: '{{ url('search/whitelist/data?id=') }}' + $('#search').val(),
                    dataType: 'json',
                    success: function (data) {
                        if(data == 'error'){
                            $('.v-success').text('Bar # does not exist in our records');
                        }else{
                            $('.v-success').html('<strong>Name:</strong> ' + data);
                        }
                    },
                    error: function (data) {
                    }
                });
            }
        })
    });

    $(function() {
        $('#deputy').on("blur", function(){
            var searchVal = $('#deputy').val();
            if (searchVal != '') {
                $.ajax({
                    url: '{{ url('search/whitelist/data?id=') }}' + $('#deputy').val(),
                    dataType: 'json',
                    success: function (data) {
                        if(data == 'error'){
                            $('.d-success').text('Bar # does not exist in our records');
                        }else{
                            $('.d-success').html('<strong>Name:</strong> ' + data);
                        }
                    },
                    error: function (data) {
                    }
                });
            }
        })
    });
</script>
@endsection