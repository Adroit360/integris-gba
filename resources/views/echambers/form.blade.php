@php if(!isset($editable)) $editable = true; @endphp
@php if($user->role_id >= 2) $editable = true; @endphp
<div class="row">
    <div class="c-field u-mb-small col-md-6">
        <label for="name" class="c-field__label">Name of Chambers / Legal Dept. *</label>
        <input type="text" name="name" value="{{ $cm ? old('name') : old('name') ?? $chambers->name }}" class="c-input {{ errorClass('name', $errors) }}" placeholder="Name of Law Chambers" required @if(!$editable) disabled @endif>
        {!! errorText('name', $errors) !!}
        @if(!$editable)
            <input type="hidden" name="name" value="{{ $chambers->name }}">
        @endif
    </div>
    <div class="col-md-6">
        <div class="row">
            <div class="c-field u-mb-small col-md-6">
                <label class="c-field__label" for="type">Type *</label> 
                <select class="c-select {{ errorClass('type', $errors) }}" id="type" name="type" required @if(!$editable) disabled @endif>
                    <option value="">-- Select Type --</option>
                    <option value="chambers" {{ 'chambers' == ($cm ? old('type') : old('type') ?? $chambers->type) ? 'selected' : ''}}>Chambers</option>
                    <option value="legal_dept" {{ 'legal_dept' == ($cm ? old('type') : old('type') ?? $chambers->type) ? 'selected' : ''}}>Legal Dept.</option>
                </select>
                {!! errorText('type', $errors) !!}
                @if(!$editable)
                    <input type="hidden" name="type" value="{{ $chambers->type }}">
                @endif
            </div>
            <div class="c-field u-mb-small col-md-6">
                <label class="c-field__label" for="search">Bar No. of Head (1) of Chambers</label>
                <input id="search" type="text" class="c-input {{ errorClass('head', $errors) }}" name="head" value="{{ $cm ? old('head') : old('head') ?? $chambers->head }}" placeholder="Enter Bar Number (eg. 0000)" required @if(!$editable) disabled @endif autofocus>
                {!! errorText('head', $errors) !!}
                @if(!$editable)
                    <input type="hidden" name="head" value="{{ $chambers->head }}">
                @endif
            
                <p class="u-mt-small u-mb-zero v-success u-text-center"></p>
            </div>
        </div>
    </div>
    <div class="col-md-6">
        <div class="row">
            <div class="c-field u-mb-small col-md-6">
                <label class="c-field__label" for="search">Bar Number of Head 2</label>
                <input id="search-d" type="text" class="c-input {{ errorClass('deputy', $errors) }}" name="deputy" value="{{ $cm ? old('deputy') : old('deputy') ?? $chambers->deputy }}" placeholder="Enter Bar Number (eg. 0000)" @if(!$editable) disabled @endif>
                {!! errorText('deputy', $errors) !!}
                @if(!$editable)
                    <input type="hidden" name="deputy" value="{{ $chambers->deputy }}">
                @endif
            
                <p class="u-mt-small u-mb-zero vd-success u-text-center"></p>
            </div>
            <div class="c-field u-mb-small col-md-6">
                <label for="email" class="c-field__label">Email *</label>
                <input type="email" name="email" value="{{ $cm ? old('email') : old('email') ?? $chambers->email }}" class="c-input {{ errorClass('email', $errors) }}" placeholder="Email" required>
                {!! errorText('email', $errors) !!}
            </div>
        </div>
    </div>
    <div class="col-md-6">
        <div class="row">
            <div class="c-field u-mb-small col-md-6">
                <label for="reg_num" class="c-field__label">Reg. No. (Act 151, 152, 179) *</label>
                <input type="text" name="reg_num" value="{{ $cm ? old('reg_num') : old('reg_num') ?? $chambers->reg_num }}" class="c-input {{ errorClass('reg_num', $errors) }}" placeholder="Registration Number (Act 151, 152, 179)" required>
                {!! errorText('reg_num', $errors) !!}
            </div>
            <div class="c-field u-mb-small col-md-6">
                <label for="tin_num" class="c-field__label">TIN Number *</label>
                <input type="text" name="tin_num" value="{{ $cm ? old('tin_num') : old('tin_num') ?? $chambers->tin_num }}" class="c-input {{ errorClass('tin_num', $errors) }}" placeholder="Tax Identification Number PXXXXXX" required>
                {!! errorText('tin_num', $errors) !!}
            </div>
        </div>
    </div>
    <div class="col-md-6">
        <div class="row">
            <div class="c-field u-mb-small col-md-6">
                <label for="vat_num" class="c-field__label">VAT Reg. Number *</label>
                <input type="text" name="vat_num" value="{{ $cm ? old('vat_num') : old('vat_num') ?? $chambers->vat_num }}" class="c-input {{ errorClass('vat_num', $errors) }}" placeholder="VAT Reg. Number" required>
                {!! errorText('vat_num', $errors) !!}
            </div>
            <div class="c-field u-mb-small col-md-6">
                <label for="ssnit_num" class="c-field__label">SSNIT Reg. Number *</label>
                <input type="text" name="ssnit_num" value="{{ $cm ? old('ssnit_num') : old('ssnit_num') ?? $chambers->ssnit_num }}" class="c-input {{ errorClass('ssnit_num', $errors) }}" placeholder="SSNIT Reg. Number" required>
                {!! errorText('ssnit_num', $errors) !!}
            </div>
        </div>
    </div>
    <div class="col-md-6">
        <div class="row">
            <div class="c-field u-mb-small col-md-6">
                <label for="postal_add" class="c-field__label">Postal Address *</label>
                <input type="text" name="postal_add" value="{{ $cm ? old('postal_add') : old('postal_add') ?? $chambers->postal_add }}" class="c-input {{ errorClass('postal_add', $errors) }}" placeholder="Postal Address" required>
                {!! errorText('postal_add', $errors) !!}
            </div>
            <div class="c-field u-mb-small col-md-6">
                <label for="address" class="c-field__label">Street Name/House Number *</label>
                <input type="text" name="address" value="{{ $cm ? old('address') : old('address') ?? $chambers->address }}" class="c-input {{ errorClass('address', $errors) }}" placeholder="Street Name/House Number" required>
                {!! errorText('address', $errors) !!}
            </div>
        </div>
    </div>
    <div class="col-md-6">
        <div class="row">
            <div class="c-field u-mb-small col-md-6">
                <label for="telephone" class="c-field__label">Telephone *</label>
                <input type="text" name="telephone" value="{{ $cm ? old('telephone') : old('telephone') ?? $chambers->telephone }}" class="c-input {{ errorClass('telephone', $errors) }}" placeholder="Telephone" required>
                {!! errorText('telephone', $errors) !!}
            </div>
            <div class="c-field u-mb-small col-md-6">
                <label for="fax" class="c-field__label">Fax</label>
                <input type="text" name="fax" value="{{ $cm ? old('fax') : old('fax') ?? $chambers->fax }}" class="c-input {{ errorClass('fax', $errors) }}" placeholder="Fax">
                {!! errorText('fax', $errors) !!}
            </div>
        </div>
    </div>
    
    <div class="col-md-6">
        <div class="row">
            <div class="c-field u-mb-small col-md-6">
                <label for="staff_num" class="c-field__label">Number of Staff *</label>
                <input type="number" name="staff_num" value="{{ $cm ? old('staff_num') : old('staff_num') ?? $chambers->staff_num }}" class="c-input {{ errorClass('staff_num', $errors) }}" placeholder="0" required>
                {!! errorText('staff_num', $errors) !!}
            </div>
            <div class="c-field u-mb-small col-md-6">
                <label for="clerks_num" class="c-field__label">Clerks of Clerks *</label>
                <input type="number" name="clerks_num" value="{{ $cm ? old('clerks_num') : old('clerks_num') ?? $chambers->clerks_num }}" class="c-input {{ errorClass('clerks_num', $errors) }}" placeholder="0" required>
                {!! errorText('clerks_num', $errors) !!}
            </div>
        </div>
    </div>
    <div class="col-md-6">
        <div class="row">
            <div class="c-field u-mb-small col-md-6">
                <label for="accounts_full" class="c-field__label">Full Time Accounts Pers. No. *</label>
                <input type="number" name="accounts_full" value="{{ $cm ? old('accounts_full') : old('accounts_full') ?? $chambers->accounts_full }}" class="c-input {{ errorClass('accounts_full', $errors) }}" placeholder="0" required>
                {!! errorText('accounts_full', $errors) !!}
            </div>
            <div class="c-field u-mb-small col-md-6">
                <label for="accounts_part" class="c-field__label">Part Time Accounts Pers. No. *</label>
                <input type="number" name="accounts_part" value="{{ $cm ? old('accounts_part') : old('accounts_part') ?? $chambers->accounts_part }}" class="c-input {{ errorClass('accounts_part', $errors) }}" placeholder="0" required>
                {!! errorText('accounts_part', $errors) !!}
            </div>
        </div>
    </div>
    <div class="col-md-6">
        <div class="row">
            <div class="c-field u-mb-small col-md-6">
                <label for="equipments" class="c-field__label">Office Equipments *</label>
                <input type="text" name="equipments" value="{{ $cm ? old('equipments') : old('equipments') ?? $chambers->equipments }}" class="c-input" placeholder="Office Equipments" required>
            </div>
            <div class="c-field u-mb-small col-md-6">
                <label for="ghpost" class="c-field__label">Ghana Post GPS</label>
                <input type="text" name="ghpost" value="{{ $cm ? old('ghpost') : old('ghpost') ?? $chambers->ghpost }}" class="c-input" placeholder="Ghana Post GPS">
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
</div>
@include('partials.truestmt')
<div class="u-text-center">
    <a class="c-btn c-btn--primary u-m-small" href="{{ route('home') }}">Cancel</a>
    <button class="c-btn c-btn--success u-mh-small" type="submit">Next (Add Lawyers)</button>
</div>