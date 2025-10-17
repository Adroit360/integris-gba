@extends('layouts.admin', ['down_btn' => false])
@section('title', 'Site Wide Settings')
@section('content')

<div class="row admin-loc">
    <div class="col-md-6 col-md-offset-3">
        <div class="card-box">
            <form method="POST" class="form-horizontal" action="{{ route('admin.upOtherSettings') }}">
                {{ csrf_field() }}
                <div class="row mr-b-20">
                    <div class="form-group">
                        <label class="col-md-5 control-label">Transaction Charges (%)</label>
                        <div class="col-md-7">
                            <input type="number" class="form-control" name="transactions[charges]" value="{{ getAdminSetting('transactions', 'charges') }}" step=".01">
                        </div>
                    </div>
                </div>
                <hr>
                <div class="u-text-center u-mt-small text-center">
                    <button type="submit" class="btn btn-success waves-effect w-md waves-light m-b-5">Update Settings</button>
                </div>
            </form>
        </div>
    </div>
</div>

@endsection