@if (session('status'))
    <div class="c-alert c-alert--success alert fade show">
        <i class="c-alert__icon fa fa-check-circle"></i> {{ session('status') }}
        <button class="c-close" data-dismiss="alert" type="button">&times;</button>
    </div>
@endif
@if (session('error'))
    <div class="c-alert c-alert--danger alert fade show">
        <i class="c-alert__icon fa fa-times-circle"></i> {{ session('error') }}
        <button class="c-close" data-dismiss="alert" type="button">&times;</button>
    </div>
@endif
@if (session('info'))
    <div class="c-alert c-alert--info alert fade show">
        <i class="c-alert__icon fa fa-times-circle"></i> {{ session('info') }}
        <button class="c-close" data-dismiss="alert" type="button">&times;</button>
    </div>
@endif
@if (session('success'))
    <div class="c-alert c-alert--success alert fade show">
        <i class="c-alert__icon fa fa-check-circle"></i> {{ session('success') }}
        <button class="c-close" data-dismiss="alert" type="button">&times;</button>
    </div>
@endif
@if (session('warning'))
    <div class="c-alert c-alert--warning alert fade show alert fade show">
        <i class="c-alert__icon fa fa-exclamation-circle"></i> {{ session('warning') }}
        <button class="c-close" data-dismiss="alert" type="button">&times;</button>
    </div>
@endif
@if (session('resent'))
    <div class="alert alert-success" role="alert">
        {{ __('A fresh verification link has been sent to your email address.') }}
    </div>
@endif