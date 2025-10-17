<div class="col-md-{{ $cols ?? 6 }}">
    <div class="form-group {{ $containerClasses ?? '' }}">
        @isset($label)
            <label for="{{ $id ?? $name }}" class="control-label">{{ $label }} {{ (!isset($req) || $req == true) ? '*' : '' }}</label>
        @endisset
        <select
            name="{{ $name }}"
            id="{{ $id ?? $name }}"
            class="form-control @if(!isset($v)) {{'select2'}} @endif"
            {{ (!isset($req) || $req == true) ? 'required' : '' }}
            @isset($v)
                v-model="{{ $v ?? ''}}"
            @endisset
        >
            @unless($blank ?? '')
                <option value=""> --- Select {{ $stitle ?? '' }}--- </option>
            @endunless
            @foreach($list ?? [] as $k => $v)
                <option value="{{ $k }}" {{ isset($value) && $key == $value ? 'selected ' : '' }}>{{ $v }}</option>
            @endforeach
        </select>
    </div>
</div>
