@php
    $add_title = '';
    if (request('post') == 'hotels') {
        if (request('product_id') && $prod = \App\Product::find(request('product_id'))) {
            $add_title .= ' - ' . $prod->name ;
        } else {
            header("Location: /admin/products");
        }
    }
@endphp

@extends('layouts.admin', ['assets' => ['datatable', 'select2'], 'btn' => 'Add to '.$p_title])
@section('title', str_plural($p_title . $add_title))
@section('content')

<div class="row">
    <div class="col-md-12">
        <table class="table table-bordered nowrap" id="mst-datatable">
            <thead>
                <tr>
                    @foreach ($columns as $column)
                        <th>{{ $column == 'id' ? '#' : _caseConv(_rels()[$column][0] ?? $column) }}</th>
                    @endforeach
                    <th>Actions</th>
                </tr>
            </thead>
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

<form class="bootstrap-modal-form" id="edit-form" method="POST" action="#">
    @csrf @php $cm = true; @endphp
    <input type="hidden" name="_method" value="PUT">
    @include('c.modal', [
        'modal_id' => 'pay-modal',
        'title' => 'Payment Details',
        'load' => 'master.f.cash'
    ])
</form>

<form class="bootstrap-modal-form" id="edit-form" method="POST" action="#">
    @csrf @php $cm = true; @endphp
    <input type="hidden" name="_method" value="PUT">
    @include('c.modal', [
        'modal_id' => 'user-role',
        'title' => 'User Roles',
        'load' => 'master.f.roles'
    ])
</form>

@endsection

@section('scripts')
    <script>
        var columns = [
            @foreach($columns as $column)
                @continue($column == 'id')
                { data: '{{ $column }}'},
            @endforeach
        ];
        columns.unshift(
            { data: 'DT_RowIndex', name: 'created_at'},
        )
        columns.push(
            { data: 'btns'},
        );
    </script>
    @include('d.scripts', ['route' => url('datatable/'.request()->path())])
    @include('s.modalEdit', [
        'edit_url' => url('ajax/'.request()->path().'/data?id='),
        'action' => url()->current(),
    ])
@endsection