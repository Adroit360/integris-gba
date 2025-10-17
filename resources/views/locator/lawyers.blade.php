@extends('layouts.locator.app')

@section('content')

@component('locator.page_title')
	@slot('total')
		<h4>{{ $lawyers->total() }}  Lawyers found </h4>
		{{-- ({{ request()->filled('region') ? ghRegions()[request()->region]. ' Region' : ''}} {{ request()->filled('p_area') ? '| '.practiceAreas()[request()->p_area] : ''}}) --}}
	@endslot
	Showing <strong>Page {{ $lawyers->currentPage() }}</strong> of {{ $lawyers->lastPage() }}
@endcomponent

@php
	$img = false;
@endphp

{{-- <div class="container">
	<div class="row">
		<div class="col-lg-12">
			<img src="http://placehold.it/1400x300" alt="" class="img-fluid">
		</div>
	</div>
</div> --}}
<div class="container margin_60_35">
	<div class="row">
		<aside class="col-lg-3" id="sidebar">
			@include('locator.filter')
		</aside>
		<!-- /aside -->
		<div class="col-lg-9">
			{{-- <h4>Mr Emmanuel Baffour-Yeboah</h4> --}}
			<div class="row">
				@forelse ($lawyers ?? [] as $lawyer)
					<div class="col-md-6">
						<div class="box_list wow fadeIn">
							<?php if ($img) { ?>
								<figure>
									<a href="{{ route('locator.profile', $lawyer->id ) }}"><img src="http://via.placeholder.com/565x565.jpg" class="img-fluid" alt="">
										<div class="preview"><span>Read more</span></div>
									</a>
								</figure>
							<?php } ?>
							<div class="wrapper">
								<!-- <small>Psicologist</small> -->
								<h3><a href="{{ route('locator.profile', $lawyer->id ) }}" class="rev_link">{{ $lawyer->fullName() }}</a></h3>

								{{-- <p><i class="icon-building"></i> {{ !empty($lawyer->chamber_name) ? $lawyer->chamber_name : 'Not Specified'}} </p> --}}
								@if (inGoodStanding($lawyer->bar_number))
									@if ($ch = whichChambers($lawyer->bar_number, 'chambers'))
										<p>
											<i class="mdi mdi-scale-balance"></i>
											<a href="{{ route('locator.showChambers', $ch->id) }}">{{ $ch->name }}</a>
										</p>
									@endif
									@if ($ch = whichChambers($lawyer->bar_number, 'legal_dept'))
										<p>
											<i class="fa fa-bank"></i>
											<a href="{{ route('locator.showChambers', $ch->id) }}">{{ $ch->name }}</a>
										</p>
									@endif
								@endif

								<div class="d-flex">
									<div>
										<a href="{{ route('locator.lawyers', ['region' => $lawyer->primaryRegion()]) }}"><i class="icon-location"></i> {{ $lawyer->primaryRegion() ?? null ? ghRegions()[$lawyer->primaryRegion()] : 'Not Specified' }}</a>
									</div>
									<div class="ml-auto">
										<a href="{{ route('locator.lawyers', ['year' => $lawyer->yoc()])}}">
											<i class="icon-calendar"></i> {{ $lawyer->yoc() }}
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

			{{ $lawyers->appends(request()->input())->links() }}

		</div>
		<!-- /col -->

	</div>
	<!-- /row -->
</div>

@endsection
