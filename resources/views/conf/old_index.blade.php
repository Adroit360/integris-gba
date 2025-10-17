@extends('layouts.app')

@section('content')

<div class="row">
    <div class="col-md-12">
        {{-- @include('layouts.back') --}}
        <h2 class="u-mb-medium u-text-center ">{{ $conf->title }} — Registration.</h2>
    </div>
</div>
<div class="row no-gutters bg-white d-flex event-details">
    <div class="col-md-8">
        <img src="{{ URL::asset('images/conference.jpg') }}" alt="" class="img-fluid">
    </div>
    <div class="col-md-4 c-card--responsive">
            {{-- <p class="fs20">DEC <br>23</p> --}}
        @php $paid_conf = $current_conf->getPaid($user)->first(); @endphp
        @if ($paid_conf)
            @php $user_order = $paid_conf->userOrder($user->bar_number); @endphp
            <div class="pd-20 eb-details">
                <div>
                    <h3 class="lh1-3">Attendance Preference:</h3>
                    <p>{{ $paid_conf->name }}</p>
                    <p class="mr-t-10"><strong>Status:</strong></p>
                    <p>Paid</p>
                    @if ($user_order->sub_type)
                        <p class="mr-t-10"><strong>Tour Choice:</strong></p>
                        <p>{{ gbaTours()[$user_order->sub_type] }}</p>
                    @endif
                </div>
                <div>
                    <a class="c-btn c-btn--primary u-ml-small" href="{{ route('orders.show', $user_order->id ) }}">View Receipt</a>
                    @if($paid_conf->meta['hotels'] ?? '')
                        <a href="{{ $paid_conf->meta['hotels'] }}" class="c-btn c-btn--default  u-ml-small" download><i class="fa fa-download"></i> Hotels List</a>
                    @endif
                </div>
            </div>
        @else
            <form method="POST" id="app" class="pd-20 eb-details" action="{{ route('orders.store', ['post_type' => 'conference']) }}">
                @csrf

                <div>
                    <h3 class="lh1-3">Attendance Preference:</h3>

                    <div class="mr-t-10">
                        @foreach($current_conf as $curr_conf)
                        @php
                            $conf_order = $curr_conf->userOrder($user->bar_number);
                            @endphp
                        <label title="In Person" class="mr-r-10">
                            <input type="radio" v-model="product_id" name="product_id" value="{{ $curr_conf->id }}" required> {{ $curr_conf->meta['label'] ?? $curr_conf->name }} @if(!$user->confExempt())
                            — {{ moneyFormat(confAmount(null, $curr_conf)) }} Ghc @endif
                        </label><br>

                        @endforeach
                        {{-- @{{ product_id }} --}}
                    </div>
                    <div class="u-text-mute mr-t-20">
                        <strong v-if="product_id">Conference Materials Delivery:</strong> <br/>
                        <div v-if="product_id == '8f63a6ea-a532-44e4-bfdd-4ac4b2e85b17'">
                            <label title="In Person" class="mr-r-10">
                                <input type="radio" v-model="deloption" name="_ignore" value="conference" required> Pick up at Conference Venue
                            </label>
                            <br/>
                            <label title="In Person" class="mr-r-10">
                                <input type="radio" v-model="deloption" name="_ignore" value="address" required> Send to Address
                            </label>
                            <br/>
                        </div>

                        <div class="c-field mr-t-10 m-b-10" v-if="deloption == 'address' || product_id == 'd0efab6e-dbe1-49dd-99e4-9e626c4f84e4'">
                            <textarea rows="1" class="c-input" id="delivery" name="delivery"
                            placeholder="Enter Delivery Address and Phone Number..." v-model="delivery" required>{{ $menu->meta['special'] ?? '' }}</textarea>
                        </div>

                        <input v-if="deloption =='conference' && product_id == '8f63a6ea-a532-44e4-bfdd-4ac4b2e85b17'" type="hidden" name="delivery" value="conference">

                        <div v-if="product_id === '8f63a6ea-a532-44e4-bfdd-4ac4b2e85b17'" class=" u-mv-small">
                            <select class="form-control" name="sub_type" required v-model="tour">
                                <option value="">-- Select Tour Choice --</option>
                                @foreach ((gbaTours() ?? []) as $tour => $tour_name)
                                    <option value="{{ $tour }}"> {{ $tour_name }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                </div>

                <button v-if="delivery || deloption == 'conference'" class="c-btn c-btn--success mr-t-20">Register @if(!$user->confExempt()) and Pay @endif</button>
                <a v-else class="c-btn is-disabled" href="javascript:void(0)"> Register @if(!$user->confExempt()) and Pay @endif </a>
            </form>
        @endif

    </div>

    <div class="clear-fix"></div>

    <hr class="mh-30 brd">

    <div class="col-md-8">
        <div class="eb-text">
            <h3>Description</h3>
            <p>{!! nl2br(e($conf->desc)) !!}.</p>
        </div>
    </div>
    <div class="col-md-4">
        <div class="pd-20 eb-info">
            <dl>
                <dt>Date And Time</dt>
                <dd>
                    <strong>Start Date</strong>: <br>
                    {{ \Carbon\Carbon::parse($conf->start_date)->format('l, jS F, Y') }}
                    <br><br>
                    <strong>End Date</strong>: <br>
                    {{ \Carbon\Carbon::parse($conf->end_date)->format('l, jS F, Y') }} <br>
                </dd>

                <dt>Venue</dt>
                <dd>
                   {!! nl2br(e($conf->location)) !!}
                    {{-- <br>
                    <br>
                    <iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3975.3442781931976!2d-1.7573294853845667!3d4.881882996455348!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0xfe77752cbf73ff1%3A0x4b61b15440c64d60!2sBest+Western+Plus+Atlantic+Hotel!5e0!3m2!1sen!2sgh!4v1561613191220!5m2!1sen!2sgh" width="100%" height="200" frameborder="0" style="border:0" allowfullscreen></iframe> --}}
                </dd>
            </dl>
        </div>
    </div>

</div>
@endsection
@section('scripts')
    <script src="https://cdn.jsdelivr.net/npm/vue@2"></script>
    <script>
        var app = new Vue({
            el: '#app',
            data: {
                product_id: '',
                deloption: '',
                delivery: '',
                tour: ''
            }
        })
    </script>
@endsection
