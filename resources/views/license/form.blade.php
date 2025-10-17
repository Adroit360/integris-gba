@php
    $old_license = oldLicense();
@endphp
<div class="row">
    <div class="c-field u-mb-small col-md-6">
        <label for="name" class="c-field__label">Name *</label>
        <input type="text" name="name" value="{{ $cm ? $user->fullName() : $license->name }}" class="c-input {{ errorClass('name', $errors) }}" placeholder="Name" required>
        {!! errorText('name', $errors) !!}
    </div>
    
    <div class="c-field u-mb-small col-md-6">
        <label for="email" class="c-field__label">Email *</label>
        <input type="email" name="email" value="{{ $cm ? $user->email : $license->email }}" class="c-input {{ errorClass('email', $errors) }}" placeholder="Email" required>
        {!! errorText('email', $errors) !!}
    </div>

    <div class="c-field u-mb-small col-md-6">
        <label class="c-field__label" for="region">Region *</label> 
        <select class="c-select {{ errorClass('region', $errors) }}" id="region" name="region" required>
            <option value="">-- Select Region --</option>
            @php $r = isset($license->region) ? $license->region : $user->primaryRegion() @endphp
            @foreach(ghRegions() as $region)
                @php $i = $loop->iteration; @endphp
                <option value="{{ $i }}" {{ $i == $r ? 'selected' : ''}}>{{ $region }} Region</option>
            @endforeach
        </select>
        {!! errorText('region', $errors) !!}
    </div>

    <div class="c-field u-mb-small col-md-6">
        <label for="telephone" class="c-field__label">Telephone *</label>
        <input type="text" name="telephone" value="{{ $cm ? $user->phone : $license->telephone }}" class="c-input {{ errorClass('telephone', $errors) }}" placeholder="Telephone" required>
        {!! errorText('telephone', $errors) !!}
    </div>
    
    <div class="c-field u-mb-small col-md-6">
        <label for="prev_solicitor" class="c-field__label">Previous Solicitor's License # *</label>
        <input type="text" name="prev_solicitor" value="{{ isset($license) ? $license->prev_solicitor : $old_license->cert_number ?? '' }}" class="c-input {{ errorClass('prev_solicitor', $errors) }}" placeholder="Previous Solicitor's License #" required>
        {!! errorText('prev_solicitor', $errors) !!}
    </div>
    
    <div class="c-field u-mb-small col-md-6">
        <label for="tax_id" class="c-field__label">Tax Identification # (TIN) *</label>
        <input type="text" name="tax_id" value="{{ isset($license) ? $license->tax_id : $old_license->tax_id ?? '' }}" class="c-input {{ errorClass('tax_id', $errors) }}" placeholder="Eg. P00000XXXXXX" required>
        {!! errorText('tax_id', $errors) !!}
    </div>
    
    <div class="c-field u-mb-small col-md-6">
        <label for="employer_type" class="c-field__label">Chambers/Department *</label>
        <select class="c-select {{ errorClass('employer_type', $errors) }}" id="employer_type" name="employer_type" required>
            <option value="">-- Select --</option>
            <option value="Chambers" @if(isset($license)){{ $license->employer_type === 'Chambers' ? 'selected' : ''}} @else {{ $old_license->employer_type ?? '' === 'Chambers' ? 'selected' : '' }} @endif>Chambers</option>
            <option value="Legal Dept." @if(isset($license)){{ $license->employer_type === 'Legal Dept.' ? 'selected' : ''}} @else {{ $old_license->employer_type ?? '' === 'Legal Dept.' ? 'selected' : '' }} @endif>Legal Department</option>
        </select>
        {!! errorText('employer_type', $errors) !!}
    </div>
    
    <div class="c-field u-mb-small col-md-6">
        <label for="chamber_name" class="c-field__label">Chambers or Legal Dept. Name *</label>
        <input type="text" name="chamber_name" value="{{ $cm ? $user->chamber_name : $license->chamber_name }}" class="c-input {{ errorClass('chamber_name', $errors) }}" placeholder="Chambers or Legal Department Name" required>
        {!! errorText('chamber_name', $errors) !!}
    </div>

    <div class="c-field u-mb-small col-md-6">
        <label for="chamber_address" class="c-field__label">Chambers or Legal Department Address *</label>
        <input type="text" name="chamber_address" value="{{ $cm ? $user->chamber_address : $license->chamber_address }}" class="c-input {{ errorClass('chamber_address', $errors) }}" placeholder="Chambers Details" required>
        {!! errorText('chamber_address', $errors) !!}
    </div>
    
    {{-- <div class="c-field u-mb-small col-md-6">
        <label for="employer_details" class="c-field__label">Employer Details</label>
        <input type="text" name="employer_details" value="{{ isset($license) ? $license->employer_details : '' }}" class="c-input" placeholder="Employer Details">
    </div> --}}

    <div class="c-field u-mb-small col-md-6">
        <label for="chamber_num" class="c-field__label">Chambers / Legal Department #</label>
        <input type="text" name="chamber_num" value="{{ $cm ? $old_license->chamber_num ?? $user->chamber_num : $license->chamber_num }}" class="c-input {{ errorClass('chamber_num', $errors) }}" placeholder="Eg. LD 0000000 / 18 or PP 0000000 / 18" required="">
        {!! errorText('chamber_num', $errors) !!}
    </div>
    
    {{-- <div class="col-md-6"> --}}
        {{-- <div class="row"> --}}
            <div class="c-field u-mb-small col-md-6">
                <label for="chamber_status" class="c-field__label">Chambers Status *</label>
                <select class="c-select {{ errorClass('chamber_status', $errors) }}" id="chamber_status" name="chamber_status" required>
                    <option value="">-- Select Status --</option>
                    <option value="active" @if(isset($license)){{ $license->chamber_status === 'active' ? 'selected' : ''}}@endif>Active</option>
                    <option value="inactive" @if(isset($license)){{ $license->chamber_status === 'inactive' ? 'selected' : ''}}@endif>Inactive</option>
                </select>
                {!! errorText('chamber_status', $errors) !!}
            </div>
            
            <div class="c-field u-mb-small col-md-6">
                <label for="misconduct" class="c-field__label">Found Guilty of Misconduct? *</label>
                <select class="c-select {{ errorClass('misconduct', $errors) }}" id="misconduct" name="misconduct" required>
                    <option value="">-- Select --</option>
                    <option value="Yes" @if(isset($license)){{ $license->misconduct === 'Yes' ? 'selected' : ''}}@endif>Yes</option>
                    <option value="No" @if(isset($license)){{ $license->misconduct === 'No' ? 'selected' : ''}}@endif>No</option>
                </select>
                {!! errorText('misconduct', $errors) !!}
            </div>
        {{-- </div> --}}
    {{-- </div> --}}
</div>
@include('partials.truestmt')
<div class="u-text-center">
    <a class="c-btn c-btn--primary u-m-small" href="{{ route('home') }}">Cancel</a>
    <button class="c-btn c-btn--success u-mh-small" type="submit">Submit Application</button>
</div>
