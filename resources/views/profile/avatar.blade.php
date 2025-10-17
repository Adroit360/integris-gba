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
    <link rel="stylesheet" href="{{ URL::asset('css/main.min.css') }}">
    <link rel="stylesheet" href="{{ URL::asset('css/custom.css') }}">
</head>
<body>
    <!--[if lte IE 9]>
        <p class="browserupgrade">You are using an <strong>outdated</strong> browser. Please <a href="http://browsehappy.com/">upgrade your browser</a> to improve your experience and security.</p>
    <![endif]-->

    @include('layouts.header')

    <div class="container">
        <div class="row">
            <div class="col-md-8 offset-md-2">
                @include('layouts.back')
                <h2 class="u-mb-xsmall u-text-center">Update Your Profile Picture.</h2>
                <div class="c-card u-mb-large">
                    <form class="c-card__body u-text-center" method="POST" action="{{ route('updateAvatar') }}" enctype="multipart/form-data">
                        @csrf
                        <input type="hidden" name="_method" value="PUT">

                        <div class="row u-text-center">
                            <div class="col-md-6 current-image">
                                <img src="{{ URL::asset('/uploads/avatars/'.$user->avatar) }}" alt="user-img" class="img-responsive">
                                <p class="u-mt-small">Current Image</p>
                            </div>
                            <div class="col-md-6">
                                <div class="image-editor">
                                    <div class="form-group m-b-0 text-center">
                                        <input type="file" class="cropit-image-input">
                                    </div>
                                    <div class="cropit-preview"></div>
                                    <div class="row u-text-center">
                                        <div class="image-size-label col-md-8">
                                            <p class="u-mt-small">Zoom In/Out</p>
                                            <input type="range" class="cropit-image-zoom-input">
                                        </div>
                                        <div class="image-size-label text-center col-md-4">
                                            <p class="u-mt-small">Rotate</p>{{-- Rotate --}}
                                            <a href="javascript:void(0)" class="rotate-ccw-btn"><i class="fa fa-rotate-left"></i></a>
                                            <a href="javascript:void(0)" class="rotate-cw-btn"><i class="fa fa-rotate-right"></i></a>
                                        </div>
                                    </div>
                                    <input type="hidden" name="avatar" class="hidden-image-data" required/>
                                </div>
                            </div>
                        </div>
                        <a href="{{ route('home') }}" class="c-btn c-btn--secondary">Cancel</a>
                        <button class="c-btn c-btn--success" type="submit">Update Profile Picture</button>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <script src="{{ URL::asset('js/main.min.js') }}"></script>
    <script src="{{ URL::asset('js/main.js') }}"></script>
    <script src="{{ URL::asset('js/jquery.min.js') }}"></script>
    <script src="{{ URL::asset('js/cropit.js') }}"></script>
    <script>
        $(function() {
            $('.image-editor').cropit({
                smallImage: 'allow',
                maxZoom: 1.5,
            });
            // Handle rotation
            $('.rotate-cw-btn').click(function() {
                $('.image-editor').cropit('rotateCW');
            });
            $('.rotate-ccw-btn').click(function() {
                $('.image-editor').cropit('rotateCCW');
            });
            $('form').submit(function() {
                // Move cropped image data to hidden input
                var imageData = $('.image-editor').cropit('export');
                $('.hidden-image-data').val(imageData);
                return true;
            });
        });
    </script>

</body>
</html>