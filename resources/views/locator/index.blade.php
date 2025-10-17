@extends('layouts.locator.app')

@section('content')

<div class="hero_home version_1">
	<div class="content">
		<h3>Find a Lawyer!</h3>
		<p>The GH Bar Association Lawyer Locator is the easiest way to find a lawyer in Ghana.</p>
		<form method="get" action="{{ route('locator.lawyers') }}">
			<div id="custom-search-input">
				<div class="input-group">
					<input type="text" name="q" class=" search-query" placeholder="Enter Lawyer's first or last name">
					<input type="submit" class="btn_search" value="Search">
				</div>
			</div>
		</form>
	</div>
</div>
<!-- /Hero -->

<div class="container margin_120_95">
	<div class="main_title">
		<h5 class="text-left">Discover Lawyers by Practice Area</h5>
	</div>
	<div class="add_bottom_45">
		<div class="add_bottom_30 listcols">
			<ul class="bullets">
				@for ($i = 1; $i < count(practiceAreas()) + 1; $i++)
					<li class="text-truncate"><a href="{{ route('locator.lawyers', ['p_area' => $i]) }}" title="{{ practiceAreas()[$i] }}">{{ practiceAreas()[$i] }}</a></li>
				@endfor
			</ul>
		</div>
		{{-- <a href="#" class="link2"><strong>See All Practice Areas ></strong></a> --}}
	</div>
<br>
<br>
	<div class="main_title">
		<h5 class="text-left">Discover Lawyers by Region</h5>
	</div>
	<div class="add_bottom_45">
		<div class="add_bottom_30 listcols">
			<ul class="bullets">
				@for ($i = 1; $i < count(ghRegions()) + 1; $i++)
					<li><a href="{{ route('locator.lawyers', ['region' => $i]) }}" title="{{ ghRegions()[$i] }}"> {{ ghRegions()[$i] }}</a></li>
				@endfor
			</ul>
		</div>
	</div>
</div>

@endsection