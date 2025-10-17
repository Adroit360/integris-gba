<div class="row">
    <div class="c-field u-mb-small col-md-6">
        <label for="name" class="c-field__label">Name of Law Chambers *</label>
        <input type="text" name="name" value="{{ $cm ? old('name') : old('name') ?? $chambers->name }}" class="c-input {{ errorClass('name', $errors) }}" placeholder="Name of Law Chambers" required>
        {!! errorText('name', $errors) !!}
    </div>
    <div class="c-field u-mb-small col-md-6">
        <label for="reg_num" class="c-field__label">Registration # (Act 151, 152, 179) *</label>
        <input type="text" name="reg_num" value="{{ $cm ? old('reg_num') : old('reg_num') ?? $chambers->reg_num }}" class="c-input {{ errorClass('reg_num', $errors) }}" placeholder="Registration # (Act 151, 152, 179)" required>
        {!! errorText('reg_num', $errors) !!}
    </div>
    <div class="col-md-6">
        <div class="row">
            <div class="c-field u-mb-small col-md-6">
                <label for="vat_num" class="c-field__label">VAT Reg. # *</label>
                <input type="text" name="vat_num" value="{{ $cm ? old('vat_num') : old('vat_num') ?? $chambers->vat_num }}" class="c-input {{ errorClass('vat_num', $errors) }}" placeholder="VAT Reg. #" required>
                {!! errorText('vat_num', $errors) !!}
            </div>
            <div class="c-field u-mb-small col-md-6">
                <label for="ssnit_num" class="c-field__label">SSNIT Reg. # *</label>
                <input type="text" name="ssnit_num" value="{{ $cm ? old('ssnit_num') : old('ssnit_num') ?? $chambers->ssnit_num }}" class="c-input {{ errorClass('ssnit_num', $errors) }}" placeholder="ssnit_num" required>
                {!! errorText('ssnit_num', $errors) !!}
            </div>
        </div>
    </div>
    <div class="c-field u-mb-small col-md-6">
        <label for="postal_add" class="c-field__label">Postal Address *</label>
        <input type="text" name="postal_add" value="{{ $cm ? old('postal_add') : old('postal_add') ?? $chambers->postal_add }}" class="c-input {{ errorClass('postal_add', $errors) }}" placeholder="Postal Address" required>
        {!! errorText('postal_add', $errors) !!}
    </div>
    <div class="c-field u-mb-small col-md-6">
        <label for="address" class="c-field__label">Street Name/House # *</label>
        <input type="text" name="address" value="{{ $cm ? old('address') : old('address') ?? $chambers->address }}" class="c-input {{ errorClass('address', $errors) }}" placeholder="Street Name/House #" required>
        {!! errorText('address', $errors) !!}
    </div>
    <div class="col-md-6">
        <div class="row">
            <div class="c-field u-mb-small col-md-6">
                <label for="telephone" class="c-field__label">Telephone *</label>
                <input type="text" name="telephone" value="{{ $cm ? old('telephone') : old('telephone') ?? $chambers->telephone }}" class="c-input {{ errorClass('telephone', $errors) }}" placeholder="Telephone" required>
                {!! errorText('telephone', $errors) !!}
            </div>
            <div class="c-field u-mb-small col-md-6">
                <label for="fax" class="c-field__label">Fax *</label>
                <input type="text" name="fax" value="{{ $cm ? old('fax') : old('fax') ?? $chambers->fax }}" class="c-input {{ errorClass('fax', $errors) }}" placeholder="Fax" required>
                {!! errorText('fax', $errors) !!}
            </div>
        </div>
    </div>
    <div class="c-field u-mb-small col-md-6">
        <label for="email" class="c-field__label">Email *</label>
        <input type="email" name="email" value="{{ $cm ? old('email') : old('email') ?? $chambers->email }}" class="c-input {{ errorClass('email', $errors) }}" placeholder="Email" required>
        {!! errorText('email', $errors) !!}
    </div>
    <div class="c-field u-mb-small col-md-6">
        <label for="heads" class="c-field__label">Bar #s of Head(s) of Chambers (separate with comma) *</label>
        <input type="text" name="heads" value="{{ $cm ? old('heads') : old('heads') ?? $chambers->heads }}" class="c-input {{ errorClass('heads', $errors) }}" placeholder="Eg. 00X, 00XX, 0X, etc" required>
        {!! errorText('heads', $errors) !!}
    </div>
    <div class="col-md-6">
        <div class="row">
            <div class="c-field u-mb-small col-md-6">
                <label for="staff_num" class="c-field__label"># of Staff *</label>
                <input type="number" name="staff_num" value="{{ $cm ? old('staff_num') : old('staff_num') ?? $chambers->staff_num }}" class="c-input {{ errorClass('staff_num', $errors) }}" placeholder="0" required>
                {!! errorText('staff_num', $errors) !!}
            </div>
            <div class="c-field u-mb-small col-md-6">
                <label for="clerks_num" class="c-field__label"># of Clerks *</label>
                <input type="number" name="clerks_num" value="{{ $cm ? old('clerks_num') : old('clerks_num') ?? $chambers->clerks_num }}" class="c-input {{ errorClass('clerks_num', $errors) }}" placeholder="0" required>
                {!! errorText('clerks_num', $errors) !!}
            </div>
        </div>
    </div>
    <div class="col-md-6">
        <div class="row">
            <div class="c-field u-mb-small col-md-6">
                <label for="accounts_full" class="c-field__label">Full Time Accounts Pers. # *</label>
                <input type="number" name="accounts_full" value="{{ $cm ? old('accounts_full') : old('accounts_full') ?? $chambers->accounts_full }}" class="c-input {{ errorClass('accounts_full', $errors) }}" placeholder="0" required>
                {!! errorText('accounts_full', $errors) !!}
            </div>
            <div class="c-field u-mb-small col-md-6">
                <label for="accounts_part" class="c-field__label">Part Time Accounts Pers. # *</label>
                <input type="number" name="accounts_part" value="{{ $cm ? old('accounts_part') : old('accounts_part') ?? $chambers->accounts_part }}" class="c-input {{ errorClass('accounts_part', $errors) }}" placeholder="0" required>
                {!! errorText('accounts_part', $errors) !!}
            </div>
        </div>
    </div>
    <div class="c-field u-mb-small col-md-6">
        <label class="c-field__label" for="practice_areas">Select Practice Areas</label>
        <select class="c-select c-select--multiple" id="practice_areas" name="practice_areas[]" multiple>
            <option></option>
            @foreach(practiceAreas() as $practice_area)
                @php $i = $loop->iteration; @endphp
                <option value="{{ $i }}" @if (isset($u_practice_areas) && in_array($i, $u_practice_areas)) selected @endif>{{ $practice_area }} </option>
            @endforeach
        </select>
    </div>
    <div class="c-field u-mb-small col-md-6">
        <label for="equipments" class="c-field__label">Office Equipments</label>
        <input type="text" name="equipments" value="{{ $cm ? old('equipments') : old('equipments') ?? $chambers->equipments }}" class="c-input" placeholder="Office Equipments" required>
    </div>
</div>
@include('partials.truestmt')
<div class="u-text-center">
    <a class="c-btn c-btn--primary u-m-small" href="{{ route('home') }}">Cancel</a>
    <button class="c-btn c-btn--success u-mh-small" type="submit">Submit Application</button>
</div>