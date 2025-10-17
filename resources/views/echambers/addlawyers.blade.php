@extends('layouts.app')

@section('content')

<div class="row">
    <div class="col-md-10 offset-md-1">
        @include('layouts.back')
        <h2 class="u-mb-xsmall u-text-center">Chambers Lawyers</h2>
        <div class="c-card u-mb-large">
            <div class="row c-card__body">
                <div class="col-md-6">
                    <form class="" method="POST" action="{{ route('echambers.addHead', $chambers->id) }}">
                        @csrf
                        <h6>Add Members & Date Joined</h6>
                        <div class="c-field d-md-flex">
                            <input id="s-lawyer" type="text" name="bar_number" value="" class="col c-input {{ errorClass('bar_number', $errors) }}" placeholder="Enter Bar Number" required>
                            <input type="date" name="date_joined" class="col c-input u-ml-small {{ errorClass('date_joined', $errors) }}" required>
                            <button class="c-btn c-btn--success u-ml-small u-text-bold" type="submit">+ Add</button>
                        </div>
                        {!! errorText('bar_number', $errors) !!}
                        <p class="u-mt-xsmall sl-success">&nbsp;</p>

                        <div class="u-mt-medium">
                            <h4 class="u-text-bold">List of Members of Chambers</h4>
                            <ol>
                                @foreach($members as $k => $v)
                                    @if ($lawyer = getLawyer($k))
                                        <li>{{ theDate($v) . ' - ' . $lawyer->fullName() }} ({{ $lawyer->doc()->year }}) <span>{{$k}} <a href="{{ route('delHead', [$chambers->id, $k])}}"><i class="fa fa-times u-color-danger u-ml-small"></i></a></span></li>
                                    @endif
                                @endforeach
                            </ol>
                        </div>

                        {{-- <div class="u-mt-medium">
                            <h4 class="u-text-bold">Admin</h4>
                            <ol>
                                @php $lawyer = getLawyer($chambers->head); @endphp
                                <li><i>Head 1:</i> {{ $lawyer->fullName() }} ({{ $lawyer->doc()->year }}) <span>{{$lawyer->bar_number}} <a href="javascript:void(0)"><i class="fa fa-times u-color-white u-ml-small is-disabled"></i></a></span></li>

                                @if($lawyer = getLawyer($chambers->deputy))
                                    <li><i>Head 2:</i> {{ $lawyer->fullName() }} ({{ $lawyer->doc()->year }}) <span>{{$lawyer->bar_number}} <a href="javascript:void(0)"><i class="fa fa-times u-color-white u-ml-small is-disabled"></i></a></span></li>
                                @endif
                            </ol>
                        </div> --}}
                    </form>
                </div>
                <div class="col-md-6">
                    <form class="" method="POST" action="{{ route('echambers.addJunior', $chambers->id) }}">
                        @csrf
                        <h6>Add Pupils & Date Joined</h6>
                        <div class="c-field d-md-flex">
                            <input id="j-lawyer" type="text" name="bar_number" value="" class="col c-input {{ errorClass('bar_number', $errors) }}" placeholder="Enter Bar Number" required>
                            <input type="date" name="date_joined" class="col c-input u-ml-small {{ errorClass('date_joined', $errors) }}" required>
                            <button class="c-btn c-btn--success u-ml-small u-text-bold" type="submit">+ Add</button>
                        </div>
                        {!! errorText('bar_number', $errors) !!}
                        <p class="u-mt-xsmall jl-success">&nbsp;</p>

                        <div class="u-mt-medium">
                            <h4 class="u-text-bold">List of Pupils</h4>
                            @if (count($juniors))
                                <ol>
                                    @foreach($juniors as $k => $v)
                                        @if ($lawyer = getLawyer($k))
                                            <li>{{ theDate($v) . ' - ' . $lawyer->fullName() }} ({{ $lawyer->doc()->year }}) <span>{{$k}} <a href="{{ route('delJunior', [$chambers->id, $k])}}"><i class="fa fa-times u-color-danger u-ml-small"></i></a></span></li>
                                        @endif
                                    @endforeach
                                </ol>
                            @else
                                <p>You have 0 Pupil Lawyers</p>
                            @endif
                        </div>
                    </form>
                </div>
                <div class="col-md-12 u-mt-large u-text-center">
                    @include('partials.truestmt')
                    <a class="c-btn c-btn--primary u-mh-small" href="{{route('echambers.edit', $chambers->id)}}">Previous (Edit Details)</a>
                    <a class="c-btn c-btn--success u-mh-small" href="{{ route('echambers.uploads', $chambers->id) }}">Next (Upload Files)</a>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
@section('scripts')
<script>
    $(function() {
        $('#s-lawyer').on("blur", function(){
            var searchVal = $('#s-lawyer').val();
            if (searchVal != '') {
                $.ajax({
                    url: '{{ url('search/whitelist/data?id=') }}' + $('#s-lawyer').val(),
                    dataType: 'json',
                    success: function (data) {
                        if(data == 'error'){
                            $('.sl-success').text('Bar # does not exist in our records');
                        }else{
                            $('.sl-success').html('<strong>Lawyer\'s Name:</strong> ' + data);
                        }
                    },
                    error: function (data) {
                    }
                });
            }
        })
        $('#j-lawyer').on("blur", function(){
            var searchVal = $('#j-lawyer').val();
            if (searchVal != '') {
                $.ajax({
                    url: '{{ url('search/whitelist/data?id=') }}' + $('#j-lawyer').val(),
                    dataType: 'json',
                    success: function (data) {
                        if(data == 'error'){
                            $('.jl-success').text('Bar # does not exist in our records');
                        }else{
                            $('.jl-success').html('<strong>Lawyer\'s Name:</strong> ' + data);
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
