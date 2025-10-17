@include('layouts.a.header')
@include('layouts.a.sidebar')

<div class="content-page">
    <div class="content">
        <div class="container">
            <div class="row">
                <div class="col-xs-12">
                    <div class="page-title-box">
                        <h4 class="page-title">@yield('title')</h4>
                        @php $user_role = request()->user()->role_id; @endphp
                        @if (rolePermit($user_role, 'add'))
                            @isset($btn)
                                @if(in_array('add', $show_btns))
                                    <a href="javascript:void(0)" class="btn btn-icon waves-effect waves-light btn-success pull-right bootstrap-modal-form" data-toggle="modal" data-target="#con-close-modal"> {{ $btn }} </a>
                                @endif
                            @endisset

                            @if(in_array('upload', $show_btns ?? []))
                                <form method="POST" class="pull-right" action="{{ route('admin.import', request('post')) }}" enctype="multipart/form-data">
                                    @csrf
                                    <input type="file" name="excel" class="pull-left mr-t-10" required="">
                                    <button type="submit" class="btn btn-icon waves-effect waves-light btn-danger  mr-r-10"><i class="fa fa-upload"></i> Upload</button>
                                </form>
                            @endif
                        @endif

                        @if($down_btn ?? true)
                            <a id="downAllButton" href="{{ '/' .request()->path(). '/excel' }}" class="btn btn-icon waves-effect waves-light btn-purple pull-right mr-r-10"> <i class="fa fa-download"></i> Download All </a>
                            @if (request('post') == 'orders')
                                <input id="dateStart" type="date" value="{{ now()->submonths(3)->firstOfMonth()->format('Y-m-d')}}" class="pull-right form-control mr-r-10" style="width: unset;">
                            @endif
                        @endif

                        <div class="clearfix"></div>
                    </div>
                    @include('admin.alert')
                </div>
            </div>
            @yield('content')
        </div>
    </div>
    <footer class="footer text-right">
        {{date('Y')}} © Ghana Bar Association.
    </footer>
</div>
@include('layouts.a.footer')
