<div class="col-lg-12 col-sm-12 col-12 main-section">
    <div class="dropdown">
        <a class="c-notification u-mr-small u-text-mute" href="{{ url('shop/cart') }}">
            <span class="fs16">View Cart</span>
            <span class="c-notification__icon">
                <i class="fa fa-shopping-cart"></i>
            </span>
            <span class="c-notification__number">{{ count((array) session('cart')) }}</span>
        </a>
    </div>
</div>