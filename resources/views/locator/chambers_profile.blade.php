@extends('layouts.locator.app')

@section('content')

@component('locator.page_title')
	Chambers Profile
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
						<h1>{{ $chambers->name }} ({{ upperSnake($chambers->type) }})</h1>
                        <p>
                            <i class="icon-user"></i> {{ getLawyer($chambers->head)->fullName() }} &nbsp; &nbsp; |  &nbsp; &nbsp; <i class="icon-certificate"></i> {{ $chambers->cert_number }}
                        </p>
						<ul class="contacts">
							<li>
								<h6>Address</h6>
								{{ $chambers->chamber_address }}
							</li>
						</ul>
					</div>

					<hr>

					<dl class="row mr-lr-20">
                        <dt class="col-sm-3">Members</dt>
                        <dd class="col-sm-9 mr-b-20">
							{{-- {{ getLawyer($chambers->head)->fullName() }} --}}
                            @forelse ($members as $j)
                            	@continue(!inGoodStanding($j))
                                {{ getLawyer($j)->fullName() }} <br>
                            @empty
                            @endforelse
                        </dd>
                        <dt class="col-sm-3">Pupils</dt>
                        <dd class="col-sm-9 mr-b-20">
                            @forelse ($juniors as $j)
                            	@continue(!inGoodStanding($j))
                                {{ getLawyer($j)->fullName() }} <br>
                            @empty
                                -
                            @endforelse
                        </dd>
					</dl>
				</div>
			</div>
		</div>
		{{-- <aside class="col-xl-4 col-lg-4" id="sidebar">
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
					</div>
					<div style="position:relative;"><input type="submit" class="btn_1 full-width" value="Contact Lawyer" id="submit"></div>
				</form>
			</div>
		</aside> --}}
	</div>
</div>

@endsection