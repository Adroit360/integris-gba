<div class="row u-mt-small">
    <div class="c-field u-mb-small col-md-6 offset-md-3">
        <label class="c-field__label" for="search">Senior's Bar Number</label>
        <input id="search" type="text" class="c-input {{ errorClass('s_bar_number', $errors) }}" name="s_bar_number" value="{{ $cm ? old('s_bar_number') : old('s_bar_number') ?? $pupil->s_bar_number }}" id="s_bar_number" placeholder="Enter Bar Number (eg. 0000)" required autofocus>
        {!! errorText('s_bar_number', $errors) !!}

        <p class="u-mt-small u-mb-zero v-success u-text-center"></p>
    </div>

    <div class="c-field u-mb-small col-md-6 offset-md-3">
        <label for="chamber_num" class="c-field__label">Chambers / Legal Dept. Number *</label>
        <input  id="chamber_num" type="text" name="chamber_num" value="{{ $cm ? old('chamber_num') : old('chamber_num') ?? $pupil->chamber_num }}" class="c-input {{ errorClass('chamber_num', $errors) }}" placeholder="Chambers or Legal Department Number" required>
        {!! errorText('chamber_num', $errors) !!}

        <p class="u-mt-small u-mb-zero ch-success u-text-center"></p>
    </div>

    <div class="c-field u-mb-medium col-md-6 offset-md-3">
        <label class="c-field__label" for="region">Pupilage Region *</label> 
        <select class="c-select {{ errorClass('region', $errors) }}" id="region" name="region" required>
            <option value="">-- Select Region --</option>
            @foreach(ghRegions() as $k => $region)
            <option value="{{ $k }}" {{ $k == ($cm ? old('region') : old('region') ?? $pupil->region) ? 'selected' : ''}}>{{ $region }} Region</option>
            @endforeach
        </select>
        {!! errorText('region', $errors) !!}
    </div>

    <div class="c-field u-mb-small col-md-6 offset-md-3">
        <label class="c-field__label" for="start_date">Start Date (dd/mm/yyyy) *</label>
        <input type="date" class="c-input {{ errorClass('start_date', $errors) }}" name="start_date" value="{{ $cm ? old('start_date') : old('start_date') ?? $pupil->start_date }}" id="start_date" placeholder="Enter Bar Number (eg. 0000)" required autofocus>
        {!! errorText('start_date', $errors) !!}
    </div>
</div>
@include('partials.truestmt')
<div class="u-text-center">
    <a class="c-btn c-btn--primary u-m-small" href="{{ route('home') }}">Cancel</a>
    <button class="c-btn c-btn--success u-mh-small" type="submit">Submit Application</button>
</div>