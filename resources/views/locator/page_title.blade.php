<div id="results">
    <div class="container">
        <div class="row">
            <div class="col-md-6 mr-b-10">
                <h4>{{ $slot }}</h4>
            </div>
            <div class="col-md-6 text-right">
                @if ($total ?? '')
                    {{ $total }}
                @endif
            </div>
        </div>
    </div>
</div>