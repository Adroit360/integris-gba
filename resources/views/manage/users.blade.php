@extends('layouts.admin', ['assets' => ['datatable', 'select2'], 'btn' => 'New User'])
@section('title', 'Users')
@section('content')

<div class="row">
    <div class="col-md-12">
        <table class="table table-bordered nowrap" id="ppaTable">
            <thead>
                <tr>
                    <th>#</th>
                    <th>Type</th>
                    <th>Name</th>
                    <th>Region</th>
                    <th>Description</th>
                    <th>Email</th>
                </tr>
            </thead>
        </table>
    </div>
</div>

{{-- <form class="bootstrap-modal-form" method="POST" action="{{ route('tenders.store') }}">
    @csrf @php $cm = true; @endphp
    @include('c.modal', [
        'title' => 'Add New Tender',
        'load' => 'tenders.form'
    ])
</form>

<form class="bootstrap-modal-form" id="edit-form" method="POST" action="#">
    @csrf @php $cm = true; @endphp
    <input type="hidden" name="_method" value="PUT">
    @include('c.modal', [
        'modal_id' => 'edit-modal',
        'title' => 'Edit Tender',
        'load' => 'tenders.form'
    ])
</form> --}}

@endsection

@section('scripts')
    {{-- <script>
        var columns = [
            { data: 'DT_RowIndex', name: 'created_at'},
            { data: 't_name', name: 't_types.name'},
            { data: 'name'},
            { data: 'r_name', name: 'regions.name'},
            { data: 'post_date'},
            { data: 'pack_no'},
            { data: 'c_name', name: 'currencies.name'},
            { data: 'price'},
            { data: 'desc'},
            { data: 'email'},
        ]
    </script>
    @include('d.scripts', ['route' => route('datatable.tenders')])
    @include('s.modalEdit', [
        'edit_url' => url('ajax/getTender/data?id='),
        'action' => route('tenders.update', '')
    ]) --}}
@endsection