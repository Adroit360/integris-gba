@extends('layouts.locator.app')

@section('content')

@component('locator.page_title')
	@slot('total')
		<h4>{{ $chambers->total() }}  Chambers found </h4>
		({{ request()->filled('region') ? ghRegions()[request()->region]. ' Region' : ''}} {{ request()->filled('p_area') ? '| '.practiceAreas()[request()->p_area] : ''}})
	@endslot
	Showing <strong>Page {{ $chambers->currentPage() }}</strong> of {{ $chambers->lastPage() }}
@endcomponent

@php
	$img = false;
@endphp

<div class="container margin_60_35">
	<div class="row">
		<aside class="col-lg-3" id="sidebar">
			@include('locator.c_filter')
		</aside>
		<!-- /aside -->
		<div class="col-lg-9">
			<div class="row">
				@forelse ($chambers ?? [] as $chamber)
					<div class="col-md-6">
						<div class="box_list wow fadeIn">
							<?php if ($img) { ?>
								<figure>
									<a href="{{ route('locator.profile', $chamber->id ) }}"><img src="http://via.placeholder.com/565x565.jpg" class="img-fluid" alt="">
										<div class="preview"><span>Read more</span></div>
									</a>
								</figure>
							<?php } ?>
							<div class="wrapper">
								<!-- <small>Psicologist</small> -->
								<h3><a href="{{ route('locator.showChambers', $chamber->id ) }}" class="rev_link">{{ $chamber->name }}</a></h3>

								<p><i class="icon-user"></i> {{ getLawyer($chamber->head)->fullName() }}</p>

								<div class="d-flex">
									<div>
										<i class="icon-location"></i> {{ upperSnake($chamber->address) }}
									</div>
									<div class="ml-auto">
										<a href="#">
                                            <i class="icon-building"></i> {{ upperSnake($chamber->type) }}
                                        </a>
									</div>
								</div>
							</div>
						</div>
					</div>
				@empty
				    No Lawyers found using your search parameter
				@endforelse
			</div>

			{{ $chambers->appends(request()->input())->links() }}

		</div>
		<!-- /col -->

	</div>
	<!-- /row -->
</div>

@endsection
