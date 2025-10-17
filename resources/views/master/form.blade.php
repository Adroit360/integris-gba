<div class="row">
	@php
		if ($fcols = $model['formcols'] ?? []) $columns = $fcols;
	@endphp

    @foreach ( ($edit_columns ?? $columns) as $column)
        @php $req = (in_array($column, $model['notreq'] ?? [])) ? false : true; @endphp
        @if(in_array($column, ['id', 'upfile'])) @continue @endif

        @if(array_has(_rels(), $column))
            @include('f.select', ['label' => _caseConv(_rels()[$column][0]), 'name' => $column, 'list' => _rels()[$column][1], 'req' => $req ])
        @elseif(array_has(_fieldTypes(), $column))
            @if (_fieldTypes()[$column] == 'textarea')
                @include('f.tarea', ['label' => _caseConv($column), 'name' => $column, 'req' => $req ])
            @elseif (_fieldTypes()[$column] == 'money')
                @include('f.money', ['label' => _caseConv($column), 'name' => $column, 'req' => $req ])
            @elseif (_fieldTypes()[$column] == 'hidden')
                @include('f.hidden', ['label' => _caseConv($column), 'name' => $column, 'req' => $req ])
            @else
                @include('f.input', ['label' => _caseConv($column), 'name' => $column, 'type' => _fieldTypes()[$column], 'req' => $req ])
            @endif
        @else
            @include('f.input', ['label' => _caseConv($column), 'name' => $column, 'req' => $req ])
        @endif
    @endforeach

    @if (in_array('upfile', $columns))
        @include('f.upload')
    @endif
</div>