@extends('layouts.admin', ['down_btn' => false])
@section('title', $product->name)
@section('content')

<div class="row">
    <div class="col-md-6 col-md-offset-3">
        <div class="">
            <form method="POST" action="{{ route('admin.prodsave', $product->id ) }}">
                @csrf
                
                @if ($product->meta)
                    @if ($product->post_type == 'dues')
                        @foreach ($product->meta as $k => $v)
                            @continue($k == 'cert_img')
                            @foreach ($v as $q => $r)
                                @if (duesProdText()[$k][$q] ?? [])
                                    @include('f.money', [
                                        'label' => duesProdText()[$k][$q],
                                        'name' => 'meta['.$k.']['.$q.']',
                                        'value' => $r
                                    ])
                                @endif
                            @endforeach
                        @endforeach
                    @endif

                    @if ($product->post_type == 'chambers')
                        @foreach ($product->meta as $k => $v)
                            @continue($k == 'cert_img')
                            @include('f.money', [
                                'label' => ucfirst($k),
                                'name' => 'meta['.$k.']',
                                'value' => $v
                            ])
                        @endforeach
                    @endif

                    @if ($product->post_type == 'conference')
                        @foreach ($product->meta['fees'] as $k => $v)
                            @continue($k == 'cert_img')
                            @include('f.money', [
                                'label' => str_replace("_", " ", ucfirst($k)),
                                'name' => "meta[fees][$k]",
                                'value' => $v
                            ])
                        @endforeach
                        @include('f.input', [
                            'label' => 'Dropbox Resources Folder',
                            'name'  => "meta[resources]",
                            'value' => $product->meta['resources'] ?? '',
                            'req' => false,
                            'cols'  => 12
                        ])
                        @include('f.input', [
                            'label' => 'Hotel List',
                            'name'  => "meta[hotels]",
                            'value' => $product->meta['hotels'] ?? '',
                            'req' => false,
                            'cols'  => 12
                        ])
                    @endif
                @endif

                <hr class="mr-t-0">
                <div class="u-text-center u-mt-small text-center">
                    <button type="submit" class="btn btn-success waves-effect w-md waves-light m-b-5">Submit</button>
                </div>
            </form>
        </div>
    </div>
</div>

@endsection
