@php
    use Illuminate\Support\Str;
@endphp

<div class="col-md-12 u-mt-medium">
    @if ($product->meta['options']['food'] ?? false )
        <h5>Select Daily Meals</h5>
        <div class="row">
            @foreach (dayNames() as $day)
                @php
                    $day = strtolower($day);
                    $food_option = $menu->meta['food'][$day] ?? 0
                @endphp
                <div class="c-field u-mb-small col-md-6">
                    <label class="c-field__label" for="type">{{ ucfirst($day) }} *</label>
                    <select class="c-select" id="{{strtolower($day)}}" name="food[{{ $day }}]" required>
                        <option value="">-- Select Menu --</option>
                        @foreach (getMenu() as $i => $food)
                            <option value="{{ $i }}" {{ $i == $food_option ? 'selected' : ''}}>{{ $food }}</option>
                        @endforeach
                    </select>
                    {!! errorText($day, $errors) !!}
                </div>
            @endforeach
        </div>

        <div class="clear-fix"></div>

        <hr class="u-mv-medium">
    @endif

    @if($product->meta['options']['diet'] ?? false )
        <div class="u-mb-medium">
            <h5>Special Diet</h5>
            <div class="row">
                @foreach (specialDiets() as $diet)
                    @php
                        $sn_diet = Str::snake($diet);
                        $diet_option = $menu->meta['diet'][$sn_diet] ?? 0;
                    @endphp
                    <div class="col-md-3">
                        <div class="c-choice c-choice--checkbox">
                            <input class="c-choice__input" name="diet[{{ $sn_diet }}]" value="0" type="hidden">
                            <input class="c-choice__input" id="{{$sn_diet}}" name="diet[{{ $sn_diet }}]" value="1" type="checkbox" {{ $diet_option ? 'checked' : ''}}>
                            <label class="c-choice__label" for="{{ $sn_diet }}">{{ $diet }}</label>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    @endif

    @if($product->meta['options']['special'] ?? false )
        <h5>Special Meal Request</h5>

        <div class="c-field">
            <textarea class="c-input" id="special" name="special" placeholder="Enter your Special Request (if any)...">{{ $menu->meta['special'] ?? '' }}</textarea>
        </div>

        <hr class="u-mv-medium">
    @endif

    @if($product->meta['options']['transport'] ?? false )
        <h5>Proposed means of transportation</h5>

        <div class="row">
            <div class="c-field u-mb-small col-md-12">
                @php
                    $transport_option = $menu->meta['transport'] ?? '';
                @endphp
                <label class="c-field__label" for="type">Transport Options *</label>
                <select class="c-select" id="transport" name="transport" required>
                    <option value="">-- Select transport option --</option>
                    @foreach(getTransports() as $k => $transport)
                        <option value="{{ $transport }}" {{ $transport == $transport_option ? 'selected' : ''}}>{{ $transport }}</option>
                    @endforeach
                </select>
                {!! errorText('tour', $errors) !!}
            </div>
        </div>
        <hr class="u-mv-medium">
    @endif

    @if($product->meta['options']['tour'] ?? false )
        <h5>Select Tour Option</h5>

        <div class="row">
            <div class="c-field u-mb-small col-md-12">
                @php
                    $tour_option = $menu->meta['tour'] ?? 0;
                @endphp
                <label class="c-field__label" for="type">Tour Options *</label>
                <select class="c-select {{ errorClass('tour', $errors) }}" id="tour" name="tour" required>
                    <option value="">-- Select tour --</option>
                    @foreach(getTours() as $k => $tour)
                    <option value="{{ $k }}" {{ $k == $tour_option ? 'selected' : ''}}>{{ $tour }}</option>
                    @endforeach
                </select>
                {!! errorText('tour', $errors) !!}
            </div>
        </div>
        <hr class="u-mv-medium">
    @endif

    @if($product->meta['options']['delivery'] ?? false )

        <div id="app">
            <h5>Conference Materials Delivery</h5>

            @if($product->meta['options']['pickup'] ?? false )
                @php $deloption = $menu->meta['deloption'] ?? '' @endphp

                <div class="u-mb-medium">
                    <label title="In Person" class="mr-r-10">
                        <input type="radio" name="deloption" v-model="deloption" value="conference" {{ $deloption == 'conference' ? 'checked' : ''}} required> Pick up at Conference Venue
                    </label>
                    <br/>
                    <label title="In Person" class="mr-r-10">
                        <input type="radio" name="deloption" v-model="deloption" value="address" {{ $deloption == 'address' ? 'checked' : ''}} required> Send to Address
                    </label>
                    <br/>
                </div>

                <input v-if="deloption =='conference'" type="hidden" name="delivery" value="conference">
            @endif

            @php $conf_type = $product->meta['type'] ?? ''; @endphp

            <div class="row">
                <div class="c-field u-mb-small col-md-12" v-if="deloption == 'address'">
                    <textarea rows="1" class="c-input" id="delivery" name="delivery" placeholder="Enter Delivery Address and Phone Number..." v-model="delivery" required></textarea>
                </div>

                @if ($conf_type == 'virtual')
                    <div class="c-field u-mb-small col-md-12">
                        <textarea rows="1" class="c-input" id="delivery" name="delivery" placeholder="Enter Delivery Address and Phone Number..." v-model="delivery" required></textarea>
                    </div>
                @endif
            </div>
        </div>
    @endif
</div>


@section('scripts')
    <script src="https://cdn.jsdelivr.net/npm/vue@2"></script>
    <script>
        var app = new Vue({
            el: '#app',
            data: {
                product_id: '',
                deloption: "{{ $deloption ?? '' }}",
                delivery: "{{ $menu->meta['delivery'] ?? '' }}",
                tour: ''
            }
        })
    </script>
@endsection
