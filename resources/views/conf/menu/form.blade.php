@php
    use Illuminate\Support\Str;
@endphp

<div class="col-md-12 u-mt-medium">
    <h5>Select Daily Meals</h5>
    
    <div class="row">
        @foreach (dayNames() as $day)
            @php $day = strtolower($day) @endphp
            <div class="c-field u-mb-small col-md-6">
                <label class="c-field__label" for="type">{{ ucfirst($day) }} *</label>
                <select class="c-select" id="{{strtolower($day)}}" name="{{ $day }}" required>
                    <option value="">-- Select Menu --</option>
                    @foreach (getMenu() as $i => $food)
                        <option value="{{ $i }}" {{ $i == ($cm ? old($day) : old($day) ?? $menu->$day) ? 'selected' : ''}}>{{ $food }}</option>
                    @endforeach
                </select>
                {!! errorText($day, $errors) !!}
            </div>
        @endforeach
    </div>

    <div class="clear-fix"></div>

    <hr class="u-mt-medium">

    <h5 class="u-mt-medium">Special Diet</h5>

    <div class="row">
        @foreach (specialDiets() as $diet)
            @php $sn_diet = Str::snake($diet) @endphp
            <div class="col-md-3">
                <div class="c-choice c-choice--checkbox">
                    <input class="c-choice__input" name="{{ $sn_diet }}" value="0" type="hidden">
                    <input class="c-choice__input" id="{{$sn_diet}}" name="{{ $sn_diet }}" value="1" type="checkbox" {{ $cm ? old('name') : old('name') ?? $menu->$sn_diet ? 'checked' : ''}}>
                    <label class="c-choice__label" for="{{ $sn_diet }}">{{ $diet }}</label>
                </div>
            </div>
        @endforeach
    </div>

    <h5 class="u-mt-medium">Special Meal Request</h5>

    <div class="c-field">
        <textarea class="c-input" id="special_request" name="special_request" placeholder="Enter your Special Request (if any)...">{{ $cm ? old('name') : old('name') ?? $menu->special_request }}</textarea>
    </div>

    <hr class="u-mt-medium">

    <h5 class="u-mt-medium">Select Tour Option</h5>

    <div class="row">
        <div class="c-field u-mb-small col-md-6">
            <label class="c-field__label" for="type">Tour Options *</label>
            <select class="c-select {{ errorClass('tour', $errors) }}" id="tour" name="tour" required>
                <option value="">-- Select tour --</option>
                @foreach(getTours() as $k => $tour)
                <option value="{{ $k }}" {{ $k == ($cm ? old('tour') : old('tour') ?? $menu->tour) ? 'selected' : ''}}>{{ $tour }}</option>
                @endforeach
            </select>
            {!! errorText('tour', $errors) !!}
        </div>
    </div>
</div>