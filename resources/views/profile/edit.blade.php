@extends('layouts.app')

@section('content')

<div class="row">
    <div class="col-md-10 offset-md-1">
        @include('layouts.back')
        <h2 class="u-mb-xsmall u-text-center ">Update Profile.</h2>
        <div class="c-card u-mb-large">
            <form class="c-card__body" method="POST" action="{{ route('updateProfile') }}">
                @csrf
                <input type="hidden" name="_method" value="PUT">
                <div class="row">
                    <div class="c-field u-mb-small col-md-3">
                        <label class="c-field__label" for="date_of_birth">Date of Birth * </label> 
                        <input class="c-input" type="date" id="date_of_birth" name="date_of_birth" value="{{ convDate(old('date_of_birth') ?: $user->date_of_birth) }}" required>
                        {!! errorText('date_of_birth', $errors) !!}
                    </div>
                    <div class="c-field u-mb-small col-md-3">
                        <label class="c-field__label" for="gender">Gender *</label> 
                        <select class="c-select {{ errorClass('gender', $errors) }}" id="gender" name="gender" required>
                            <option value="">-- Select Gender --</option>
                            <option value="male" {{ $user->gender === 'male' ? 'selected' : ''}}>Male</option>
                            <option value="female" {{ $user->gender === 'female' ? 'selected' : ''}}>Female</option>
                        </select>
                        {!! errorText('gender', $errors) !!}
                    </div>
                    <div class="c-field u-mb-small col-md-6">
                        <label class="c-field__label" for="chamber_name">Chambers/Legal Dept. Name *</label> 
                        <input class="c-input {{ errorClass('chamber_name', $errors) }}" type="text" id="chamber_name" name="chamber_name" value="{{ old('chamber_name') ?: $user->chamber_name }}" placeholder="Name of Chambers/Legal Dept." required> 
                        {!! errorText('chamber_name', $errors) !!}
                    </div>
                    <div class="c-field u-mb-small col-md-6">
                        <label class="c-field__label" for="chamber_address">Chambers/Legal Dept. Address *</label> 
                        <input class="c-input {{ errorClass('chamber_address', $errors) }}" type="text" id="chamber_address" name="chamber_address" value="{{ old('chamber_address') ?: $user->chamber_address }}" placeholder="Chambers/Legal Dept. Address" required> 
                        {!! errorText('chamber_address', $errors) !!}
                    </div>
                    <div class="c-field u-mb-small col-md-3">
                        <label class="c-field__label" for="academic_q">Academic Qualifications</label> 
                        <input class="c-input" type="text" id="academic_q" name="academic_q" value="{{ old('academic_q') ?: $user->academic_q }}" placeholder="Academic Qualifications"> 
                    </div>
                    <div class="c-field u-mb-small col-md-3">
                        <label class="c-field__label" for="p_region">Primary Region *</label> 
                        <select class="c-select {{ errorClass('p_region', $errors) }}" id="p_region" name="p_region" required>
                            <option value="">-- Select Region --</option>
                            @foreach (ghRegions() as $k => $region)
                                <option value="{{ $k }}" {{ $user->p_region == $k ? 'selected' : ''}}>{{ $region }}</option>
                            @endforeach
                        </select>
                        {!! errorText('p_region', $errors) !!}
                    </div>
                    <div class="col-md-6">
                        <div class="row">
                            <div class="c-field u-mb-small col-md-6">
                                <label class="c-field__label" for="phone">Phone Number 1 *</label> 
                                <input class="c-input {{ errorClass('phone', $errors) }}" type="text" id="phone" name="phone" value="{{ old('phone') ?: $user->phone }}" placeholder="Your Contact Number" required> 
                                {!! errorText('phone', $errors) !!}
                            </div>
                            <div class="c-field u-mb-small col-md-6">
                                <label class="c-field__label" for="phone_sec">Phone Number 2 (If any)</label> 
                                <input class="c-input" type="text" id="phone_sec" name="phone_sec" value="{{ old('phone_sec') ?: $user->phone_sec }}" placeholder="Phone Number 2 (If any)">
                            </div>
                        </div>
                    </div>
                    <div class="c-field u-mb-small col-md-6">
                        <div class="row">
                            <div class="c-field u-mb-small col-md-6">
                                <label class="c-field__label" for="email">Your Email *</label> 
                                <input class="c-input {{ errorClass('email', $errors) }}" type="email" id="email" name="email" value="{{ old('email') ?: $user->email }}" placeholder="example@gmail.com" required> 
                                {!! errorText('email', $errors) !!}
                            </div>
                            <div class="c-field u-mb-small col-md-6">
                                <label class="c-field__label" for="tin">Your TIN Number *</label> 
                                <input class="c-input {{ errorClass('tin', $errors) }}" type="tin" id="tin" name="tin" value="{{ old('tin') ?: $user->tin }}" placeholder="P0000XXXX" required> 
                                {!! errorText('tin', $errors) !!}
                            </div>
                        </div>
                    </div>
                    <div class="c-field u-mb-small col-md-12">
                        <label class="c-field__label" for="practice_areas">Select Practice Areas</label>
                        <select class="c-select c-select--multiple" id="practice_areas" name="practice_areas[]" multiple>
                            <option></option>
                            @foreach(practiceAreas() as $practice_area)
                                @php $i = $loop->iteration; @endphp
                                <option value="{{ $i }}" @if (isset($u_practice_areas) && in_array($i, $u_practice_areas)) selected @endif>{{ $practice_area }} </option>
                            @endforeach
                        </select>
                    </div>
                    {{-- <div class="c-field u-mb-small col-md-12">
                        <label class="c-field__label" for="practice_regions">Select Practice Regions (Primary first) *</label>

                        <select class="c-select c-select--regions {{ errorClass('practice_regions', $errors) }}" id="practice_regions" name="practice_regions[]" multiple required>
                            <option></option>
                            @if (isset($u_practice_regions))
                                @foreach($u_practice_regions as $u)
                                    <option value="{{ $u }}" selected>{{ ghRegions()[$u] }} Region </option>
                                @endforeach
                            @endif
                            @foreach(ghRegions() as $region)
                                @php $i = $loop->iteration; @endphp
                                @if (isset($u_practice_regions) && in_array($i, $u_practice_regions)) @continue
                                @else
                                    <option value="{{ $i }}">{{ $region }} Region</option>
                                @endif
                            @endforeach
                        </select>
                        {!! errorText('practice_regions', $errors) !!}
                    </div> --}}
                </div>
                @include('partials.truestmt')
                <button class="c-btn c-btn--secondary c-btn--fullwidth" type="submit">Update Profile</button>
            </form>
        </div>
    </div>
</div>

@endsection
