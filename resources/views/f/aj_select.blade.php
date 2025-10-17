{{-- Ajax Select... Allows for remote fetch --}}
<div class="col-md-{{ $cols ?? 6 }}">
    <div class="form-group {{ $containerClasses ?? '' }}">
		@isset($label)
        	<label for="{{ $id ?? $name }}" class="control-label">{{ $label }} {{ (!isset($req) || $req == true) ? '*' : '' }}</label>
        @endisset
        <select
            name="{{ $name }}"
            id="{{ $id ?? $name }}"
            class="form-control ajaxSelect"
            {{ $req ?? 'required' }}
            data-ajax--url="/admin/select/{{ $id ?? $name }}"
            {{ (!isset($req) || $req == true) ? 'required' : '' }}
        >
        </select>
    </div>
</div>
