@extends('layouts.app')
@section('content')
<div class="row">
    <div class="col-sm-12">
        <div class="u-mv-large u-text-center">
            <h2 class="u-mb-xsmall">Hi, {{ $user->fullName() ?: $user->username }}! Welcome to the GhBar Portal.</h2>
            <p class="u-text-mute u-h6">On this platform, you could manage your profile, apply for and renew your license, etc. <a href="{{ route('editProfile') }}">Click to update profile</a></p>
            <p class="u-text-mute u-h6">Kindly Contact the GBA on <a href="mailto:info@ghanabar.org">info@ghanabar.org</a> or call <a href="tel:+233 30 291 2977">+233 30 291 2977</a> should you encounter any challenges using this platform. Thank you.</p>

            @if (inGoodStanding())
                <a class="c-btn c-btn--info u-mt-small" href="{{ route('clei') }}">GBA CLEI</a>
            @endif

            @if(isSeniorLawyer() && hasPupils())
                <a class="c-btn c-btn--success u-mt-small" href="{{ route('pupilage.index') }}">Pupilage Requests</a>
            @endif
            @if(isPupilApprover())
                <a class="c-btn c-btn--success u-mt-small u-mh-small" href="{{ route('pupilage.glc') }}">Pupilage Approvals (GLC)</a>
            @endif
            @if(isChambersApprover())
                <a class="c-btn c-btn--info u-mt-small" href="{{ route('echambers.glc') }}">Chambers Approvals (GLC)</a>
            @endif
                <a class="c-btn c-btn--fancy u-mt-small u-mh-small" href="{{ route('receipts.index') }}">Receipts</a>
            <a class="c-btn c-btn--warning u-mt-small" href="{{ route('orders.index') }}">Orders / Receipts & Certs</a>
            <a class="c-btn c-btn--success u-mt-small u-mh-small" href="{{ route('echambers.renew') }}">Update Chambers Info</a>
            <a class="c-btn c-btn--danger u-mt-small" href="{{ route('locator.index') }}">Lawyer Locator</a>
            {{-- @if(confReg2021($user->bar_number)) --}}
                <div class="u-text-center u-mt-medium">
                    <a href="{{ route('conference.outline') }}" class="c-btn c-btn--primary">2021/2022 Annual Conference - Virtual</a>
                </div>
            {{-- @endif --}}
        </div>

    </div>
</div>

<div class="row">
    <div class="col-sm-12 col-lg-4">
        <div class="c-card u-text-small u-p-medium u-mb-medium">
            <div class="c-avatar c-avatar--large u-mb-small u-text-center">
                <img class="c-avatar__img" src="{{ URL::asset('/uploads/avatars/'.$user->avatar) }}" alt="Adam's Face">
            </div>
                <div class="u-text-center">
                    <a href="{{route('uploadAvatar')}}" class="u-text-center">Change Picture</a>
                </div>
            <h6 class="u-text-bold u-mt-small">Your Profile</h6>
            <dl class="u-flex u-pv-small u-border-bottom">
                <dt class="u-width-35">Name</dt>
                <dd>{{ $user->fullName() ?: 'Not Specified' }}</dd>
            </dl>
            <dl class="u-flex u-pv-small u-border-bottom">
                <dt class="u-width-35">Bar Number</dt>
                <dd>{{ $user->bar_number ?: 'Not Specified' }}</dd>
            </dl>
            <dl class="u-flex u-pv-small u-border-bottom">
                <dt class="u-width-35">Enrolment:</dt>
                <dd>{{ theDate($user->whitelist->date_of_call) ?: 'Not Specified' }}</dd>
            </dl>
            @if ($ch = whichChambers($user->bar_number, 'chambers'))
                <dl class="u-flex u-pv-small u-border-bottom">
                    <dt class="u-width-35">Chambers</dt>
                    <dd>{{ $ch->name }}</dd>
                </dl>
            @endif
            @if ($ch = whichChambers($user->bar_number, 'legal_dept'))
                <dl class="u-flex u-pv-small u-border-bottom">
                    <dt class="u-width-35">Legal Dept</dt>
                    <dd>{{ $ch->name }}</dd>
                </dl>
            @endif
            <dl class="u-flex u-pv-small u-border-bottom">
                <dt class="u-width-35">Status</dt>
                <dd>{{ inGoodStanding() ? '' : 'Not in' }} Good Standing</dd>
            </dl>
            {{-- <dl class="u-flex u-pv-small u-border-bottom">
                <dt class="u-width-35">CLE Hours</dt>
                <dd>{{ $user->cle->hours ?? 0 }} hours</dd>
            </dl> --}}

            <div class="u-flex u-mt-small u-justify-center">
                <a class="c-btn c-btn--primary u-mr-xsmall" href="{{ route('editProfile') }}">Edit Profile</a>
            </div>
        </div>
    </div>
    <div class="col-lg-8">
        <div class="row">
            <div class="col-sm-12 col-lg-6">
                <div class="c-card u-p-medium u-text-center u-mb-medium" data-mh="landing-cards">
                    <img class="u-mb-small" src="{{ URL::asset('img/icons/office-20.png') }}" alt="Pay Dues Icon">
                    <h4 class="u-text-bold">Conferences</h4>
                    <h4 class="u-h6 u-mb-small">
                       Register and book hotel for the <br>Annual Bar Conference
                    </h4>
                    <a class="c-btn c-btn--primary" href="{{ route('conference.splash') }}">Register</a>
                </div>
            </div>

            <div class="col-sm-12 col-lg-6">
                <div class="c-card u-p-medium u-text-center u-mb-medium" data-mh="landing-cards">

                    <img class="u-mb-small" src="{{ URL::asset('img/icons/law-5.png') }}" alt="Chambers License">

                    <h4 class="u-text-bold">Biometric Card</h4>
                    <h4 class="u-h6 u-mb-small">
                        Sign up and Pay for Biometric Card.
                    </h4>
                    @if ($biometric && ($biometric->status ?? null))
                        <a class="c-btn c-btn--primary" href="{{ route('receipts.index') }}"> View Receipt </a>
                    @else
                        <a class="c-btn c-btn--primary" href="{{ route('biometrics.index') }}">Get Biometric</a>
                    @endif
                    {{-- <a class="c-btn c-btn--primary is-disabled" href="javascript:void(0)">Come Back Soon</a> --}}
                </div>
            </div>

            <div class="col-sm-12 col-lg-6">
                <div class="c-card u-p-medium u-text-center u-mb-medium" data-mh="landing-cards">

                    <img class="u-mb-small" src="{{ URL::asset('img/icons/law-11.png') }}" alt="Apply for License Icon">

                    <h4 class="u-text-bold">License Renewal</h4>
                    <h4 class="u-h6 u-mb-small">
                        Please renew and make payment for your Solicitor's License here.
                    </h4>
                    <a class="c-btn c-btn--primary" href="{{ route('license.index') }}"> Apply for License </a>
                    {{-- @if ($licenses->isEmpty())
                        @if (inGreenList() && !inBlackList())
                            @if(!isPupil())
                                <a class="c-btn c-btn--primary" href="{{ route('license.index') }}"> Apply for License </a>
                            @else
                                <h4 class="u-h6 u-mb-small u-text-danger">
                                    You can only apply for Solicitor's License after completion of Pupillage.
                                </h4>
                                <a class="c-btn c-btn--primary is-disabled" href="#"> Apply for License </a>
                            @endif
                        @else
                            <h4 class="u-h6 u-mb-small u-text-danger">
                                You are not able to renew your license. Contact the General Legal Council.
                            </h4>
                        @endif
                    @endif --}}
                    {{-- @foreach ($licenses as $license)
                        <h4 class="u-h6 u-mb-small">
                            {{$license->status ? 'Your License has been successfully renewed.' : 'You have successfully Applied for License! Please make payment.' }}
                        </h4>
                        <a class="c-btn c-btn--primary" href="{{ route('license.show', $license->id) }}">{{$license->status ? 'View Certificate' : 'Make Payment' }} </a>
                    @endforeach --}}
                </div>
            </div>

            <div class="col-sm-12 col-lg-6">
                <div class="c-card u-p-medium u-text-center u-mb-medium" data-mh="landing-cards">
                    <img class="u-mb-small" src="{{ URL::asset('img/icons/law-12.png') }}" alt="Pay Dues Icon">

                    <h4 class="u-text-bold">Dues Payment</h4>
                    <h4 class="u-h6 u-mb-small">
                        Yet to pay your dues? <br>You can pay your dues right here.
                    </h4>
                    <a class="c-btn c-btn--primary" href="{{ route('dues.index') }}"> Pay Dues </a>
                </div>
            </div>

            <div class="col-sm-12 col-lg-6">
                <div class="c-card u-p-medium u-text-center u-mb-medium" data-mh="landing-cards">

                    <img class="u-mb-small" src="{{ URL::asset('img/icons/law-16.png') }}" alt="Pupillage Icon">

                    <h4 class="u-text-bold">Pupillage License</h4>
                    <h4 class="u-h6 u-mb-small">
                        Application for Pupillage License. <br> &nbsp;
                    </h4>
                    @if(is_null($pupil))
                        <a class="c-btn c-btn--primary" href="{{ route('applyPupilage')}}">Apply</a>
                    @else
                        <a class="c-btn c-btn--primary" href="{{ route('pupilage.show', $pupil->id)}}">View Status</a>
                    @endif
                </div>
            </div>

            <div class="col-sm-12 col-lg-6">
                <div class="c-card u-p-medium u-text-center u-mb-medium" data-mh="landing-cards">

                    <img class="u-mb-small" src="{{ URL::asset('img/icons/law-7.png') }}" alt="Chambers License">

                    <h4 class="u-text-bold">Chambers License</h4>
                    <h4 class="u-h6 u-mb-small">
                        Application and renewal of Chambers License
                    </h4>
                    <a class="c-btn c-btn--primary" href="{{ route('echambers.index') }}">Apply / Renew</a>
                </div>
            </div>

            <div class="col-sm-12 col-lg-6">
                <div class="c-card u-p-medium u-text-center u-mb-medium" data-mh="landing-cards">

                    <img class="u-mb-small" src="{{ URL::asset('img/icons/office-18.png') }}" alt="Chambers License">

                    <h4 class="u-text-bold">Resources</h4>
                    <h4 class="u-h6 u-mb-small">
                        Documents and other files available for download.
                    </h4>
                    <a class="c-btn c-btn--primary" href="{{ route('resources') }}">View Resources</a>
                </div>
            </div>

            <div class="col-sm-12 col-lg-6">
                <div class="c-card u-p-medium u-text-center u-mb-medium" data-mh="landing-cards">

                    <img class="u-mb-small" src="{{ URL::asset('img/icons/shop.png') }}" alt="Chambers License">

                    <h4 class="u-text-bold">Shop</h4>
                    <h4 class="u-h6 u-mb-small">
                        Place an order for your GhBar Products and Merchandise
                    </h4>
                    <a class="c-btn c-btn--primary" href="{{ route('shop.index') }}">Shop Now</a>
                </div>
            </div>
        </div>
        {{-- @include('partials.downloads') --}}
    </div>
</div>


@endsection
