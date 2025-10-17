<div class="col-md-{{ $cols ?? 12 }}">
    <div class="form-group {{ $containerClasses ?? '' }}">
        @isset($label)
            <label for="{{ $id ?? $name }}" class="control-label">{{ $label }} {{ (!isset($req) || $req == true) ? '*' : '' }}</label>
        @endisset
        <textarea
            name="{{$name}}"
            rows="3"
            class="form-control {{ $inputClasses ?? '' }}"
            {{ (!isset($req) || $req == true) ? 'required' : '' }}
        ></textarea>
    </div>
</div>
