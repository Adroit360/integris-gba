@extends('layouts.locator.app')

@section('content')

@component('locator.page_title')
	<a href="javascript:void(0)" onclick="window.history.back()" class="btn_1 mr-r-20">
		<i class="pe-7s-back"></i> Back
	</a>
	Lawyer Profile
@endcomponent

@php
	$img = false;
@endphp

<div class="container margin_60_35">
	<div class="row">
		<div class="col-md-8">
			<div id="section_1">
				<div class="box_general_3">
					<div class="profile text-center">
						<h1>{{ $lawyer->fullName() }}</h1>
						{{-- <p><i class="icon-building"></i> {{$lawyer->chamber_name}} </p> --}}
						@if ($ch = whichChambers($lawyer->bar_number, 'chambers'))
							<p><i class="mdi mdi-scale-balance"></i> {{ $ch->name }}</p>
						@endif
						@if ($ch = whichChambers($lawyer->bar_number, 'legal_dept'))
							<p><i class="fa fa-bank"></i> {{ $ch->name }}</p>
						@endif
						<ul class="contacts">
							<li>
								<h6>Address</h6>
								{{ $lawyer->chamber_address }}
							</li>
						</ul>
					</div>

					<hr>

					<dl class="row mr-lr-20">
						@foreach (locatorSettings() as $setting)

							@continue(!$lawyer->$setting) {{-- Continue if no setting exists --}}

							@guest
								@continue(adminSetting('public.'.$setting, 'locator'))
								@if (disabledSetting($setting))
									@continue(showSetting('public.'.$setting, $lawyer))
								@endif
							@else
								@if (!inGreenList())
									@continue(adminSetting('public.'.$setting, 'locator'))
									@if (disabledSetting($setting))
										@continue(showSetting('public.'.$setting, $lawyer))
									@endif
								@endif
								@if(!isGlc())
									@continue(adminSetting('lawyers.'.$setting, 'locator'))
									@continue(showSetting('lawyers.'.$setting, $lawyer))
								@else
									@continue(adminSetting('glc.'.$setting, 'locator'))
								@endif
							@endguest
							
							@if ($setting == 'practice_areas')
								<dt class="col-sm-3">Practice Areas</dt>
								<dd class="col-sm-9 mr-b-20">
									@forelse ($p_areas ?? [] as $p_area)
										{{ practiceAreas()[$p_area] }},
									@empty &nbsp;
									@endforelse
								</dd>
								@continue
							@elseif($setting == 'practice_regions')
								{{-- <dt class="col-sm-3">Practice Regions</dt>
								<dd class="col-sm-9 mr-b-20">
									@forelse ($p_regions ?? [] as $p_region)
										{{ ghRegions()[$p_region] }},
									@empty &nbsp;
									@endforelse
								</dd> --}}
								@continue
							@elseif($setting == 'location')
								<dt class="col-sm-3">Location</dt>
								<dd class="col-sm-9 mr-b-20">{{ ghRegions()[$lawyer->$setting] ?? 'Not Specified' }} &nbsp;</dd>
								@continue
							@endif

							<dt class="col-sm-3">{{ upperSnake($setting) }}</dt>
							<dd class="col-sm-9 mr-b-20">{{ $lawyer->$setting }} &nbsp;</dd>
						@endforeach
						
					</dl>
				</div>
			</div>
		</div>
		<aside class="col-xl-4 col-lg-4" id="sidebar">
			@if (session('success'))
			    <div class="alert alert-success">{{ session('success') }}</div>
			@endif
			<div class="box_general_3 booking">
				<div class="title">
					<h3>Contact Lawyer</h3>
				</div>
				<div id="message-booking"></div>
				<form class="" method="POST" action="">
                	@csrf
					<div class="row">
						<div class="col-md-6 ">
							<div class="form-group">
								<input type="text" class="form-control" placeholder="Name" name="first_name" id="first_name" required>
							</div>
						</div>
						<div class="col-md-6">
							<div class="form-group">
								<input type="text" class="form-control" placeholder="Last Name" name="last_name" id="last_name" required>
							</div>
						</div>
						<div class="col-lg-12">
							<div class="form-group">
								<input type="email" class="form-control" placeholder="Email Address" name="email" id="email" required>
							</div>
						</div>
						<div class="col-lg-12">
							<div class="form-group">
								<textarea rows="5" id="message" name="message" class="form-control" style="height:80px;" placeholder="Message" required></textarea>
							</div>
						</div>
						<div class="col-lg-12">
							<div class="form-group{{ $errors->has('g-recaptcha-response') ? ' has-error' : '' }}">
								{!! app('captcha')->display() !!}
                                @if ($errors->has('g-recaptcha-response'))
                                    <span class="help-block">
                                    	<br>
                                        <strong class="text-danger">{{ $errors->first('g-recaptcha-response') }}</strong>
                                    </span>
                                @endif
							</div>
						</div>

					</div>
					<div style="position:relative;"><input type="submit" class="btn_1 full-width" value="Contact Lawyer" id="submit"></div>
				</form>
			</div>
		</aside>
	</div>
</div>

@endsection
