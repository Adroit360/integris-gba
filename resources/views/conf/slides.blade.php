@php $rand_om = uniqid(); @endphp

<div id="myCarousel-{{$rand_om}}" class="carousel slide" data-ride="carousel">
    <div class="carousel-inner">
        @foreach (array_rand(range(1,8),4) as $img)
            <div class="item {{$loop->iteration == 1 ? 'active' : ''}}">
                <img src="{{ URL::asset('images/properties/'.++$img.'.jpg') }}" alt="Los Angeles">
            </div>
        @endforeach
    </div>

    <!-- Left and right controls -->
    <a class="left carousel-control" href="#myCarousel-{{$rand_om}}" data-slide="prev">
        <span class="glyphicon glyphicon-chevron-left"></span>
        <span class="sr-only">Previous</span>
    </a>
    <a class="right carousel-control" href="#myCarousel-{{$rand_om}}" data-slide="next">
        <span class="glyphicon glyphicon-chevron-right"></span>
        <span class="sr-only">Next</span>
    </a>
</div>