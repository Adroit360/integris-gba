<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <!-- App favicon -->
    <link rel="shortcut icon" href="{{ URL::asset('images/favicon.ico') }}">
    <!-- App title -->
    <title>{{ config('app.name', 'GhBar Portal') }}</title>
    <meta name="csrf-token" content="{{ csrf_token() }}">

    @if(in_array('dashboard', $assets ?? []))
        <!--Morris Chart CSS -->
        <link rel="stylesheet" href="{{ URL::asset('plugins/morris/morris.css') }}">
    @endif

    @if(in_array('select2', $assets ?? []))
        <link href="{{ URL::asset('plugins/select2/css/select2.min.css') }}" rel="stylesheet" type="text/css" />
    @endif

    @if(in_array('datatable', $assets ?? []))
        <link href="{{ URL::asset('plugins/datatables/jquery.dataTables.min.css') }}" rel="stylesheet" type="text/css"/>
        <link href="{{ URL::asset('plugins/datatables/buttons.bootstrap.min.css') }}" rel="stylesheet" type="text/css"/>
        <link href="{{ URL::asset('plugins/datatables/fixedHeader.bootstrap.min.css') }}" rel="stylesheet" type="text/css"/>
        <link href="{{ URL::asset('plugins/datatables/responsive.bootstrap.min.css') }}" rel="stylesheet" type="text/css"/>
        <link href="{{ URL::asset('plugins/datatables/scroller.bootstrap.min.css') }}" rel="stylesheet" type="text/css"/>
        <link href="{{ URL::asset('plugins/datatables/dataTables.colVis.css') }}" rel="stylesheet" type="text/css"/>
        <link href="{{ URL::asset('plugins/datatables/dataTables.bootstrap.min.css') }}" rel="stylesheet" type="text/css"/>
        <link href="{{ URL::asset('plugins/datatables/fixedColumns.dataTables.min.css') }}" rel="stylesheet" type="text/css"/>
    @endif

    <!-- App css -->
    <link href="{{ URL::asset('css/bootstrap.min.css') }}" rel="stylesheet" type="text/css" />
    <link href="{{ URL::asset('css/core.css') }}" rel="stylesheet" type="text/css" />
    <link href="{{ URL::asset('css/components.css') }}" rel="stylesheet" type="text/css" />
    <link href="{{ URL::asset('css/icons.css') }}" rel="stylesheet" type="text/css" />
    <link href="{{ URL::asset('css/pages.css') }}" rel="stylesheet" type="text/css" />
    <link href="{{ URL::asset('css/menu.css') }}" rel="stylesheet" type="text/css" />
    <link href="{{ URL::asset('css/responsive.css') }}" rel="stylesheet" type="text/css" />
    <link href="{{ URL::asset('plugins/switchery/switchery.min.css') }}" rel="stylesheet">
    <link href="{{ URL::asset('css/helpers.css') }}" rel="stylesheet" type="text/css" />
    <link href="{{ URL::asset('css/custom.css') }}" rel="stylesheet" type="text/css" />

    <!-- HTML5 Shiv and Respond.js IE8 support of HTML5 elements and media queries -->
    <!-- WARNING: Respond.js doesn't work if you view the page via file:// -->
        <!--[if lt IE 9]>
        <script src="https://oss.maxcdn.com/libs/html5shiv/3.7.0/html5shiv.js"></script>
        <script src="https://oss.maxcdn.com/libs/respond.js/1.3.0/respond.min.js"></script>
    <![endif]-->

    <script src="{{ URL::asset('js/modernizr.min.js') }}"></script>

</head>


<body class="fixed-left">

    <!-- Begin page -->
    <div id="wrapper">

        <!-- Top Bar Start -->
        <div class="topbar">

            <!-- LOGO -->
            <div class="topbar-left">
                <a href="javascript:void(0)" class="logo">
                    <span>
                        Ghana Bar
                    </span>
                </a>
            </div>

            <!-- Button mobile view to collapse sidebar menu -->
            <div class="navbar navbar-default" role="navigation">
                <div class="container">
                    <!-- Right(Notification) -->
                    <ul class="nav navbar-nav navbar-right">

                        <li class="dropdown user-box">
                            <a href="" class="dropdown-toggle waves-effect user-link" data-toggle="dropdown" aria-expanded="true">
                                <img src="{{ URL::asset('images/users/avatar-1.jpg') }}" alt="user-img" class="img-circle user-img">
                            </a>

                            <ul class="dropdown-menu dropdown-menu-right arrow-dropdown-menu arrow-menu-right user-list notify-list">
                                <li>
                                    <h5>Hi, {{ Auth::user()->name }}</h5>
                                </li>
                                <li>
                                    <a href="{{ route('admin.otherSettings') }}" >
                                        <i class="ti-settings m-r-5"></i> Settings
                                    </a>
                                    <a href="{{ route('admin.settings') }}" >
                                        <i class="ti-settings m-r-5"></i> Locator Settings
                                    </a>
                                    <a href="javascript:void(0)" onclick="event.preventDefault();document.getElementById('logout-form').submit();">
                                        <i class="ti-power-off m-r-5"></i> Logout
                                    </a>
                                    <form id="logout-form" action="{{ route('logout') }}" method="POST" style="display: none;">
                                        @csrf
                                    </form>
                                </li>
                            </ul>
                        </li>

                    </ul> <!-- end navbar-right -->

                </div><!-- end container -->
            </div><!-- end navbar -->
        </div>
        <!-- Top Bar End -->
