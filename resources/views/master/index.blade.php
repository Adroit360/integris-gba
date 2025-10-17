@extends('layouts.admin', ['assets' => ['datatable', 'select2'], 'btn' => 'New '.$p_title])
@section('title', str_plural($p_title))
@section('content')

<div class="row">
    <div class="col-md-12">
        <table class="table table-bordered nowrap" id="ppaTable">
            <thead>
                <tr>
                    @foreach ($columns as $column)
                        <th>{{ _rels()[$column][0] ?? $column }}</th>
                    @endforeach
                </tr>
            </thead>
            <tbody>
                @foreach ($posts as $post)
                    <tr>
                        @foreach ($columns as $column)
                            @if(array_has(_rels(), $column))
                                @php $column = _rels()[$column][0]; @endphp
                                <td>{{ $post->$column->name ?? '' }}</td>
                            @elseif($column == 'name')
                                <td><a href="javascript:void(0)" class="bootstrap-modal-form" id="edit-item" data-toggle="modal" data-target="#edit-modal" data-id="{{ $post->id }}"> {{ $post->name ?? '' }} </a></td>
                            @else
                                <td>{{ $post->$column }}</td>
                            @endif
                        @endforeach
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>

<form class="bootstrap-modal-form" method="POST">
    @csrf @php $cm = true; @endphp
    @include('c.modal', [
        'title' => 'Add New '.$p_title,
        'load' => 'master.form'
    ])
</form>

<form class="bootstrap-modal-form" id="edit-form" method="POST" action="#">
    @csrf @php $cm = true; @endphp
    <input type="hidden" name="_method" value="PUT">
    @include('c.modal', [
        'modal_id' => 'edit-modal',
        'title' => 'Edit '.$p_title,
        'load' => 'master.form'
    ])
</form>

@endsection

@section('scripts')
    @include('d.simple_scripts')
    @include('s.modalEdit', [
        'edit_url' => url('ajax/'.request()->path().'/data?id='),
        'action' => url()->current(),
    ])
@endsection