<!doctype html>
<html lang="en-us">
    <head>
        <meta charset="utf-8">
        <meta http-equiv="x-ua-compatible" content="ie=edge">
        <title>GhBar Portal</title>
        <meta name="viewport" content="width=device-width, initial-scale=1">

        <!-- Google Font -->
        <link href="https://fonts.googleapis.com/css?family=Source+Sans+Pro:400,400i,600" rel="stylesheet">

        <!-- Favicon -->
        <link rel="apple-touch-icon" href="apple-touch-icon.png">
        <link rel="shortcut icon" href="favicon.ico" type="image/x-icon">

        <!-- Stylesheet -->
        <link rel="stylesheet" href="css/main.min.css">
        <style>
            h1 {
                font-size: 50px;
                line-height: 50px;
                font-family: 'Nunito', 'Source Sans Pro', sans-serif;
                font-weight: 300;
            }
            .disclaimer {
                width: 60%;
                margin: 0 auto;
            }
            p {
                margin-bottom: 15px;
                /*font-family: 'Open Sans', sans-serif;*/
                font-weight: normal;
                font-size: 9px;
                text-align: center;
            }
            body {
                background-color: #fff;
                color: #636b6f;
                font-family: 'Nunito', sans-serif;
                font-weight: 200;
                margin: 0;
                height: unset;
                min-height: 300px;
                margin-top: 50px;
            }
            .dead-center {
                padding-top: calc(50vh - (3.125rem + 250px));
            }
        </style>
    </head>
    <body>
        <!--[if lte IE 9]>
            <p class="browserupgrade">You are using an <strong>outdated</strong> browser. Please <a href="http://browsehappy.com/">upgrade your browser</a> to improve your experience and security.</p>
        <![endif]-->

        <!-- 
            1. Start building your own customized pages using this starter page.
            2. Build from scratch, or copy and paste UI code from Dashboard's Documentation.
        -->

        <div class="container u-mv-large">
            <div class="row dead-center">
                <div class="col-sm-12">
                    <div class="u-mv-large u-text-center">
                        <img src="{{ URL::asset('img/logo.png') }}" alt="" class="img-responsive">
                        <h1 class="u-mt-xsmall u-mb-medium">GhBar Portal</h1>
                        @if (Route::has('login'))
                            <div class="links">
                                @auth
                                    <a href="{{ url('/home') }}" class="c-btn c-btn--info u-mh-xsmall">Home</a>
                                @else
                                    <a href="{{ route('login') }}" class="c-btn c-btn--info u-mh-xsmall">Login</a>

                                    @if (Route::has('register'))
                                        <a href="{{ route('register') }}" class="c-btn c-btn--success u-mh-xsmall">Register (New User)</a>
                                    @endif
                                @endauth
                            </div>
                        @endif
                    </div>
                </div>
                <div class="disclaimer">
                    <p>As fully permitted by law, the Ghana Bar Association (GBA) provides this portal and website, together with its contents on "as is" basis.  The GBA disclaims all representations, assumptions or warranties, express or implied, with respect to this portal and website or the information, content, products, output, services, references or linkages included in this portal and website including warranties of merchantability and fitness for any purpose. The GBA makes no representation or warrant of any kind that the information retrievable or accessible via this portal and website is accurate, complete, up-to-date or current. Under no circumstances, as fully permitted by law, shall the GBA or any of its officers, hires, contractors, agents or employees be liable for any loss, injury, pain, cost or damage howsoever incurred or arising suffered as a result of any use of or interaction with this portal and website or its information, content, products, output, services, references or linkages.</p>

                    <p>This portal and website was developed by the Ghana Bar Association <br>
                    Copyright © 2018 – Ghana Bar Association. All rights reserved</p>

                    <p>Your mere visit or use of this portal and website binds you in a browse-wrap contract in our Terms & Conditions which are available by <a href="{{ route('terms')}}">clicking here</a> | You may read our Privacy Policy by <a href="{{ route('privacy')}}">clicking here</a></p>
                </div>
            </div>
                <p style="font-size: 14px"><a href="https://www.dropbox.com/sh/xxwnsrtuz1pv7ir/AAC7w1FyMjnAD4mOxIdVrz8ga?dl=0" target="__blank">Help & Documentation</a></p>
        </div>
        
        
        <script src="js/main.min.js"></script>
    </body>
</html>