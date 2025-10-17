<div class="left side-menu">
    <div class="sidebar-inner slimscrollleft">
        <div id="sidebar-menu">
            <ul>
                <li class="menu-title">Navigation</li>
                <li class="has_sub">
                    <a href="javascript:void(0);" class="waves-effect"><i class="fa fa-legal"></i> <span> Lawyers List </span> <span class="menu-arrow"></span></a>
                    <ul class="list-unstyled">
                        @include('layouts.a.links', ['m_var' => _lawyerLinks()])
                    </ul>
                </li>
                <li class="has_sub">
                    <a href="javascript:void(0);" class="waves-effect"><i class="mdi mdi-account-multiple"></i> <span> User Management </span> <span class="menu-arrow"></span></a>
                    <ul class="list-unstyled">
                        @include('layouts.a.links', ['m_var' => _userLinks()])
                    </ul>
                </li>
                <li class="has_sub">
                    <a href="javascript:void(0);" class="waves-effect"><i class="mdi mdi-bank"></i> <span> Chambers </span> <span class="menu-arrow"></span></a>
                    <ul class="list-unstyled">
                        @include('layouts.a.links', ['m_var' => _chamberLinks()])
                    </ul>
                </li>
                <li class="has_sub">
                    <a href="javascript:void(0);" class="waves-effect"><i class="mdi mdi-wallet"></i> <span> Conference </span> <span class="menu-arrow"></span></a>
                    <ul class="list-unstyled">
                        @include('layouts.a.links', ['m_var' => _confLinks()])
                    </ul>
                </li>
                </li>
                <li class="has_sub">
                    <a href="javascript:void(0);" class="waves-effect"><i class="mdi mdi-wallet"></i> <span> Payments </span> <span class="menu-arrow"></span></a>
                    <ul class="list-unstyled">
                        @include('layouts.a.links', ['m_var' => _payLinks()])
                    </ul>
                </li>
                @if(request()->user()->role_id == 3)
                    <li class="has_sub">
                        <a href="javascript:void(0);" class="waves-effect"><i class="mdi mdi-account-key"></i></i> <span> Admin Mgt. </span> <span class="menu-arrow"></span></a>
                        <ul class="list-unstyled">
                            @include('layouts.a.links', ['m_var' => _adminLinks()])
                        </ul>
                    </li>
                @endif
                <li class="has_sub">
                    <a href="javascript:void(0);" class="waves-effect"><i class="fa fa-download"></i> <span> Exports </span> <span class="menu-arrow"></span></a>
                    <ul class="list-unstyled">
                        @include('layouts.a.links', ['m_var' => _exportsLinks()])
                    </ul>
                </li>
            </ul>
        </div>
        <div class="clearfix"></div>

        <div class="help-box">
            <h5 class="text-muted m-t-0">For Help ?</h5>
            <p class=""><span class="text-custom">Email:</span> <br/> info@gbaghana.org</p>
            <p class="m-b-0"><span class="text-custom">Call:</span> <br/> (+233) 24 871 1523</p>
        </div>
    </div>
</div>
