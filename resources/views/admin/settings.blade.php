@extends('layouts.admin', ['down_btn' => false])
@section('title', 'Lawyer Locator Settings')
@section('content')

<div class="row admin-loc">
    <div class="col-md-6 col-md-offset-3">
        <div class="card-box">
            <form method="POST" action="{{ route('admin.upSettings') }}">
                {{ csrf_field() }}
                <div class="row">
                    <table class="table m-0">
                        <thead>
                            <tr>
                                <th>&nbsp;</th>
                                @foreach (locCat() as $cat)
                                    <th class="text-center">{{ upperSnake($cat) }}</th>
                                @endforeach
                            </tr>
                        </thead>
                        <tbody>
                            @foreach (locatorSettings() as $setting)
                                <tr>
                                    <td>{{ upperSnake($setting) }}</td>
                                    @foreach (locCat() as $cat)
                                        <td class="text-center">
                                            <div class="form-group switchery-demo">
                                                <input type="checkbox" data-plugin="switchery" name="{{ $cat.'['.$setting.']' }}]" value="true" data-color="#64b0f2" data-size="small" {{ !adminSetting($cat.'.'.$setting, 'locator') ? 'checked' : '' }}/>
                                            </div>
                                        </td>
                                    @endforeach
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                    
                </div>
                <hr class="mr-t-0">
                <div class="u-text-center u-mt-small text-center">
                    <button type="submit" class="btn btn-success waves-effect w-md waves-light m-b-5">Update Settings</button>
                </div>
            </form>
        </div>
    </div>
</div>

@endsection