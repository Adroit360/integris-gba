@extends('layouts.app')

@section('content')

<div class="row">
    <div class="col-lg-10 c-card--responsive offset-lg-1">
        @include('layouts.back')
        <h2 class="u-mb-small u-text-center"> Resources - {{ $product->name }}</h2>
        <div class="c-card u-p-medium u-text-small u-mb-small res-files">
            @forelse($confiles as $confile)
                <p class="u-text-bold u-mb-small">
                    <span><i class="fa fa-file u-mr-small"></i> {{ $confile['name']}}</span>
                    <a href="{{ $dbox->getTemporaryLink($confile['path_display']) }}" download><i class="fa fa-download"></i> Download</a>

                    {{-- <a class="" href="javascript:void(0)"
                        onclick="document.getElementById('dbdown-{{ $loop->iteration }}').submit();"><i class="fa fa-download"></i> Download
                    </a>
                    <form id="dbdown-{{ $loop->iteration }}" action="{{ route('products.dboxdown', ['file' => $confile['path_display'], 'name' => $confile['name']]) }}" method="POST" style="display: none;">
                        @csrf
                    </form> --}}
                </p>
            @empty
                <p class="u-text-bold u-mb-small">Sorry. No files have been uploaded yet. Check back soon.</p>
            @endforelse
        </div>
    </div>
</div>

@endsection

