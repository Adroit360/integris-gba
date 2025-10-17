@extends('layouts.app')

@section('content')

<div class="row">
    <div class="col-md-10 offset-md-1">
        @include('layouts.back')
        <h2 class="u-mb-xsmall u-text-center">Renew Chambers License</h2>
        <div class="c-card u-mb-large">
            <form class="c-card__body" method="POST" action="{{ route('chambers.update', $chambers->id) }}">
                @csrf
                <input type="hidden" name="_method" value="PUT">
                <div class="c-field u-mb-small col-md-6 offset-md-3">
                    <label for="chamber_num" class="c-field__label">Chambers / Legal Department #</label>
                    <input id="search" type="text" name="chamber_num" value="" class="c-input {{ errorClass('chamber_num', $errors) }}" placeholder="Eg. LD 0000000 / 18 or PP 0000000 / 18" required="">
                    {!! errorText('chamber_num', $errors) !!}

                    <p class="u-mt-small u-mb-zero v-success u-text-center"></p>

                </div>
                <div class="c-field u-mb-small col-md-6 offset-md-3">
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
            </form>
        </div>
    </div>
</div>
@endsection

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
@endsection