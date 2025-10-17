{{-- Works for: text, password, date, color, date,  --}}
<div class="col-md-{{ $cols ?? 6 }}">
    <div class="form-group {{ $containerClasses ?? '' }}">
        @isset($label)
            <label for="{{ $id ?? $name }}" class="control-label">{{ $label }} {{ (!isset($req) || $req == true) ? '*' : '' }}</label>
        @endisset
        <input
            type="{{ $type ?? 'text' }}"
            name="{{ $name }}"
            id="{{ $id ?? $name }}"
            class="form-control {{ $inputClasses ?? '' }}"
            placeholder="{{ $placeholder ?? (isset($label) ? 'Enter '.$label : '') }}"
            value="{{ old($name, $value ?? '') }}"
            {{ $others ?? '' }}
            {{ (!isset($req) || $req == true) ? 'required' : '' }}
        >
    </div>
</div>
