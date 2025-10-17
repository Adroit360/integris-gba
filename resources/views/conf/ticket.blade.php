<!doctype html>
<html lang="en-us">
<head>
    <meta charset="utf-8">
    <meta http-equiv="x-ua-compatible" content="ie=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <!-- Google Font -->
    <link href="https://fonts.googleapis.com/css?family=Source+Sans+Pro:400,400i,600" rel="stylesheet">

    <!-- Stylesheet -->
    <!-- CSRF Token -->
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ config('app.name', 'GhBar Portal') }}</title>
    <link rel="stylesheet" href="{{ URL::asset('css/carousel.min.css') }}">
    <link rel="stylesheet" href="{{ URL::asset('css/main.min.css') }}">
    <link rel="stylesheet" href="{{ URL::asset('css/helpers.css') }}">
    <link rel="stylesheet" href="{{ URL::asset('css/custom.css') }}">

    <style>
        .c-invoice {
            box-shadow: none;
        }
        body {
            background: white;
        }
    </style>
</head>
<body>
    <!--[if lte IE 9]>
        <p class="browserupgrade">You are using an <strong>outdated</strong> browser. Please <a href="http://browsehappy.com/">upgrade your browser</a> to improve your experience and security.</p>
    <![endif]-->

    <div class="container-fluid">
        <div class="row">
            <div class="col-md-12">
                <div class="c-invoice">
                    <div class="c-invoice__header">
                        <div class="c-invoice__brand">
                            <img class="c-invoice__brand-img" src="{{ URL::asset('img/logo.png') }}" alt="GBA Logo"> 
                        </div>
                    </div>

                    <div class="u-mb-large align-c">
                        <h2>{{ $conf->title }}</h2>
                        <p class="">
                            <strong>Start Date</strong>: {{ \Carbon\Carbon::parse($conf->start_date)->format('l, jS F, Y') }}
                        </p>
                        <p>
                            <strong>End Date</strong>: {{ \Carbon\Carbon::parse($conf->end_date)->format('l, jS F, Y') }}
                        </p>
                        <p>
                            <strong>Location</strong>: {!! nl2br(e($conf->location)) !!}
                        </p>
                    </div>

                    <div class="c-invoice__body">
                        <div class="c-invoice__table">
                            <table class="c-table">
                                <tbody>
                                    <tr class="c-table__row">
                                        <td class="c-table__cell">Name: </td>
                                        <td class="c-table__cell">{{ $user->fullName() ?: 'Not Specified' }}</td>
                                    </tr>
                                    <tr class="c-table__row">
                                        <td class="c-table__cell">Bar #: </td>
                                        <td class="c-table__cell">{{ $user->bar_number ?: 'Not Specified' }}</td>
                                    </tr>
                                    <tr class="c-table__row">
                                        <td class="c-table__cell">Chambers: </td>
                                        <td class="c-table__cell">{{ $user->chamber_name ?: 'Not Specified' }}</td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>

                    <div class="align-c u-mt-small">
                        @php
                            $details = "Name: " . $user->fullName() ?: 'Not Specified';
                            $details .= "\nBar #: " . $user->bar_number ?: 'Not Specified';
                            $details .= "\nChambers: " . $user->chamber_name ?: 'Not Specified';
                            $details .= "\nUrl: " . route('conf_pay', $user->conf_pays->where('conference_id', $conf->id)->first()->id);
                        @endphp

                        <img src="data:image/png;base64, {{ base64_encode(QrCode::format('png')->size(250)->generate(nl2br($details))) }} ">
                        {{-- {!! QrCode::size(250)->generate(nl2br($details))!!} --}}
                    </div>

                </div>
            </div>
        </div>
    </div>

    <!-- Main javascsript -->
    <script src="{{ URL::asset('js/main.min.js') }}"></script>
    <script src="{{ URL::asset('js/main.js') }}"></script>
    <script src="{{ URL::asset('js/custom.js') }}"></script>
    <script src="{{ URL::asset('js/jquery.min.js') }}"></script>
    <script src="{{ URL::asset('js/bootstrap.min.js') }}"></script>

    @yield('scripts')
</body>
</html>