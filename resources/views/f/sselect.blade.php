@isset($l)
	<label for="{{ $id ?? $name }}" class="control-label">{{ $l }}</label>
@endisset
<select
    name="{{ $name }}"
    id="{{ $id ?? $name }}"
    class="form-control @if(!isset($v)) {{'select2'}} @endif"
    @isset($v)
        v-model="{{ $v ?? ''}}"
    @endisset
>
    @unless($blank ?? '')
        <option value=""> All </option>
    @endunless
    @foreach($list ?? [] as $k => $v)
        <option value="{{ $k }}" {{ isset($value) && $key == $value ? 'selected ' : ''}}>{{ $v }}</option>
    @endforeach
</select>