<form action="" method="GET">

	<div class="filter_wrap">
		<h3>Find by Name</h3>
		<div id="custom-search-input">
			<div class="input-group">
				<input type="text" name="q" class="form-control" placeholder="Enter first or last name" value="{{ request()->q }}">
				<button class="btn"><i class="icon-search"></i> </button>
			</div>
		</div>
	</div>

	<div class="filter_wrap">
		<h3>Location</h3>
		<select class="form-control qfilter" name="region">
			<option value="">All Regions</option>
			@for ($i = 1; $i < count(ghRegions()) + 1; $i++)
				<option value="{{ $i }}" {{ request()->region == $i ? 'selected' : ''}}> {{ ghRegions()[$i] }}</label>
			@endfor
		</select>
	</div>

	<div class="filter_wrap">
		<h3>Practice Area</h3>
		<select class="form-control qfilter" name="p_area">
			<option value="">All Practice Areas</option>
			@for ($i = 1; $i < count(practiceAreas()) + 1; $i++)
				<option value="{{ $i }}" {{ request()->p_area == $i ? 'selected' : ''}}> {{ practiceAreas()[$i] }}</label>
			@endfor
		</select>
	</div>

	<div class="filter_wrap">
		<h3>Gender</h3>
		<select class="form-control qfilter" name="gender">
			<option value="">All Gender</option>
			<option value="male" {{ request()->gender == 'male' ? 'selected' : ''}}> Male</label>
			<option value="female" {{ request()->gender == 'female' ? 'selected' : ''}}> Female</label>
		</select>
	</div>

	<div class="filter_wrap">
		@php
			$min_year = \App\User::with('whitelist')
				->gStanding()->get()->pluck('whitelist.date_of_call')->min();
			$_min = date('Y', strtotime($min_year));
		@endphp
		<h3>Year of Call</h3>
		<select class="form-control qfilter" name="year">
			<option value="">All Years</option>
			@foreach (range(date('Y'), $_min) as $year)
				<option value="{{ $year }}" {{ request()->year == $year ? 'selected' : ''}}>{{ $year }}</label>
			@endforeach
		</select>
	</div>

	<div class="flex-se mr-t-10">
		<label title="Lawyers of the selected year"><input type="radio" class="qfilter" name="y" value="" {{ request()->y == '' ? 'checked' : ''}}> Equals</label>
		<label title="Lawyers of the selected year and older"><input type="radio" class="qfilter" name="y" value="older" {{ request()->y == 'older' ? 'checked' : ''}}> Older</label>
		<label title="Lawyers of the selected year and younger"><input type="radio" class="qfilter" name="y" value="younger" {{ request()->y == 'younger' ? 'checked' : ''}}> Younger</label> 
	</div>

	<div class="filter_wrap">
		<h3>Chambers / Legal Dept.</h3>
		<div id="custom-search-input">
			<div class="input-group">
				<input type="text" name="qch" class="form-control" placeholder="Enter Chambers / Legal Dept. Name" value="{{ request()->qch }}">
				<button class="btn"><i class="icon-search"></i> </button>
			</div>
		</div>
	</div>
	
	<a href="{{ route('locator.lawyers') }}" class="btn_1 full-width mr-t-30">Clear Filters</a>

</form>
