<div class="row">
    @include('f.hidden', ['name' => 'approved_by', 'value' => 1, 'inputClasses' => 'nochange'])
    @include('f.input', ['label' => 'Payment Info', 'placeholder' => 'Enter date of receipt, receipt #, cheque #, etc', 'name' => 'notes', 'cols' => 12])
</div>