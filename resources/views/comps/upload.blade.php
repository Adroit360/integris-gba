@if (!isset($files[$type]))
    <form class="col-md-8 offset-md-2 u-mb-medium" method="POST" action="{{ route('echambers.upload', $chambers->id) }}" enctype="multipart/form-data"> @csrf
        <label class="c-field__label">{{ $title }}</label>
        <div class="c-field d-md-flex">
            <input type="hidden" name="type" value="{{$type}}">
            <input id="s-lawyer" type="file" name="{{$type}}_file" value="" class="col c-input {{ errorClass($type.'_file', $errors) }}" required>
            <button class="c-btn c-btn--info u-ml-small u-text-bold" type="submit"><i class="fa fa-upload"></i> Upload</button>
        </div>
        {!! errorText($type.'_file', $errors) !!}
    </form>
@else
    <div class="col-md-8 offset-md-2 u-mb-medium">
        <p class="u-text-bold">
            <div class="pull-left"><i class="fa fa-file u-mr-small"></i>{{ $title }}</div>
            <div class="pull-right">
                <a href="{{ Storage::url($files[$type]) }}" class="u-text-mute u-text-normal" download><i class="fa fa-download"></i> Download</a>
                <a class="u-text-danger u-ml-small" href="javascript:void(0)"
                    onclick="event.preventDefault();
                    document.getElementById('up-del-{{ $loop->iteration }}').submit();">
                    <i class="fa fa-times"></i> 
                </a>
                <form id="up-del-{{ $loop->iteration }}" action="{{ route('echambers.delupload', [$chambers->id, $type]) }}" method="POST" style="display: none;">
                    @csrf
                </form>
            </div>
        </p>
    </div>
@endif