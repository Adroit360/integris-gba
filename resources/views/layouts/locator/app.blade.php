<!DOCTYPE html>
<html lang="en">

<head>
	<meta charset="utf-8">
	<meta http-equiv="X-UA-Compatible" content="IE=edge">
	<meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
	<meta name="description" content="Find easily a Lawyer in Ghana">
	<meta name="author" content="Ansonika">
	<title>Lawyer Locator - A Directory of Lawyers in Ghana</title>

	<!-- Favicons-->
	<link rel="shortcut icon" href="img/favicon.ico" type="image/x-icon">
	<link rel="apple-touch-icon" type="image/x-icon" href="img/apple-touch-icon-57x57-precomposed.png">
	<link rel="apple-touch-icon" type="image/x-icon" sizes="72x72" href="img/apple-touch-icon-72x72-precomposed.png">
	<link rel="apple-touch-icon" type="image/x-icon" sizes="114x114" href="img/apple-touch-icon-114x114-precomposed.png">
	<link rel="apple-touch-icon" type="image/x-icon" sizes="144x144" href="img/apple-touch-icon-144x144-precomposed.png">
    
    <!-- GOOGLE WEB FONT -->
    <link href="https://fonts.googleapis.com/css?family=Poppins:300,400,500,600,700,800" rel="stylesheet">
    
	<!-- BASE CSS -->
	<link href="{{ URL::asset('llocator/css/bootstrap.min.css') }}" rel="stylesheet">
	<link href="{{ URL::asset('llocator/css/style.css') }}" rel="stylesheet">
	<link href="{{ URL::asset('llocator/css/menu.css') }}" rel="stylesheet">
	<link href="{{ URL::asset('llocator/css/vendors.css') }}" rel="stylesheet">
	<link href="{{ URL::asset('llocator/css/icon_fonts/css/all_icons_min.css') }}" rel="stylesheet">
	<link href="{{ URL::asset('css/icons.css') }}" rel="stylesheet">

	<link href="{{ URL::asset('llocator/css/date_picker.css') }}" rel="stylesheet">
    
	<!-- YOUR CUSTOM CSS -->
	<link href="{{ URL::asset('css/helpers.css') }}" rel="stylesheet">
	<link href="{{ URL::asset('llocator/css/custom.css') }}" rel="stylesheet">

	{!! NoCaptcha::renderJs() !!}

	<!-- Global site tag (gtag.js) - Google Analytics -->
	@if (Request::getHost() == 'gbaportal.org')
		<script async src="https://www.googletagmanager.com/gtag/js?id=UA-182039101-3"></script>
		<script>
			window.dataLayer = window.dataLayer || [];
			function gtag(){dataLayer.push(arguments);}
			gtag('js', new Date());

			gtag('config', 'UA-182039101-3');
		</script>
	@endif
</head>

<body>

	<div class="layer"></div>
	<!-- Mobile menu overlay mask -->

	<div id="preloader">
		<div data-loader="circle-side"></div>
	</div>
	<!-- End Preload -->
    
	<header class="header_sticky">
		<div class="container">
			<div class="row">
				<div class="col-lg-3 col-6">
					<div id="logo_home">
						<h1><a href="{{ route('locator.index') }}" title="Lawyer Locator">Lawyer Locator</a></h1>
					</div>
				</div>
				<nav class="col-lg-9 col-6">
					<a class="cmn-toggle-switch cmn-toggle-switch__htx open_close" href="#0"><span>Menu mobile</span></a>
					<!-- <ul id="top_access">
						<li><a href="login.html"><i class="pe-7s-user"></i></a></li>
						<li><a href="register-doctor.html"><i class="pe-7s-add-user"></i></a></li>
					</ul> -->
					@include('layouts.locator.nav')
					<!-- /main-menu -->
				</nav>
			</div>
		</div>
		<!-- /container -->
	</header>
	<!-- /header -->



	<main>
		@yield('content')
	</main>


	
	<footer>
		<div class="container margin_60_35">
			<div class="row">
				<div class="col-md-8">
					<ul id="additional_links">
						<li><a href="{{ route('terms') }}">Terms and conditions</a></li>
						<li><a href="{{ route('privacy') }}">Privacy</a></li>
					</ul>
				</div>
				<div class="col-md-4">
					<div id="copy">© {{ date('Y') }} - Ghana Bar Association</div>
				</div>
			</div>
			<div class="row" style="margin-top: 20px">
				<div class="col-md-12">
					<p><strong>Disclaimer</strong>: Lawyer Locator is an online tool you may use to find a lawyer in the Ghana Bar Association. You may use Lawyer Locator for this stated reason only, and none other. GBA provides this search tool for free, and gives no warranty, express or implied, on, about or beyond the results displayed, if your search is successful.</p>
				</div>
			</div>
		</div>
	</footer>
	<!--/footer-->

	<div id="toTop"></div>
	<!-- Back to top button -->

	<!-- COMMON SCRIPTS -->
	<script src="{{ URL::asset('llocator/js/jquery-2.2.4.min.js') }}"></script>
	<script src="{{ URL::asset('llocator/js/common_scripts.min.js') }}"></script>
	<script src="{{ URL::asset('llocator/js/functions.js') }}"></script>
	<script src="{{ URL::asset('llocator/js/custom.js') }}"></script>

</body>

</html>