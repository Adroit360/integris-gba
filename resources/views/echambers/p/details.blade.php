<div class="row">
    <div class="col-md-6">
        <dl class="u-flex u-pv-small u-border-bottom">
            <dt class="u-width-35">Chambers / LD: </dt>
            <dd>{{$chambers->name}}</dd>
        </dl>
    </div>
    <div class="col-md-6">
        <dl class="u-flex u-pv-small u-border-bottom">
            <dt class="u-width-35">Type: </dt>
            <dd>{{$chambers->type == 'legal_dept' ? 'Legal Department' : 'Chambers'}}</dd>
        </dl>
    </div>
    {{-- @if (!$chambers->renewal) --}}
        <div class="col-md-6">
            <dl class="u-flex u-pv-small u-border-bottom">
                <dt class="u-width-35">Registration No.: </dt>
                <dd>{{$chambers->reg_num}}</dd>
            </dl>
        </div>
        <div class="col-md-6">
            <dl class="u-flex u-pv-small u-border-bottom">
                <dt class="u-width-35">VAT No.: </dt>
                <dd>{{$chambers->vat_num}}</dd>
            </dl>
        </div>
        <div class="col-md-6">
            <dl class="u-flex u-pv-small u-border-bottom">
                <dt class="u-width-35">TIN No.: </dt>
                <dd>{{$chambers->tin_num}}</dd>
            </dl>
        </div>
        <div class="col-md-6">
            <dl class="u-flex u-pv-small u-border-bottom">
                <dt class="u-width-35">SSNIT No.: </dt>
                <dd>{{$chambers->ssnit_num}}</dd>
            </dl>
        </div>
        <div class="col-md-6">
            <dl class="u-flex u-pv-small u-border-bottom">
                <dt class="u-width-35">Postal Address: </dt>
                <dd>{{$chambers->postal_add}}</dd>
            </dl>
        </div>
        <div class="col-md-6">
            <dl class="u-flex u-pv-small u-border-bottom">
                <dt class="u-width-35">Street Name / House No.: </dt>
                <dd>{{$chambers->address}}</dd>
            </dl>
        </div>
        <div class="col-md-6">
            <dl class="u-flex u-pv-small u-border-bottom">
                <dt class="u-width-35">Telephone: </dt>
                <dd>{{$chambers->telephone}}</dd>
            </dl>
        </div>
        <div class="col-md-6">
            <dl class="u-flex u-pv-small u-border-bottom">
                <dt class="u-width-35">Fax: </dt>
                <dd>{{$chambers->fax}}</dd>
            </dl>
        </div>
        <div class="col-md-6">
            <dl class="u-flex u-pv-small u-border-bottom">
                <dt class="u-width-35">Members: </dt>
                <dd>
                    @if (!$heads)
                        -
                    @else
                        @foreach($heads as $k => $h)
                            @php $l = getLawyer($k); @endphp
                            @if ($l)
                                {{ $l->fullName() }} ({{ $l->doc()->year }}), 
                            @endif
                        @endforeach
                    @endif
                </dd>
            </dl>
        </div>
        <div class="col-md-6">
            <dl class="u-flex u-pv-small u-border-bottom">
                <dt class="u-width-35">Admin: </dt>
                <dd>
                    @if ($hd = getLawyer($chambers->head))
                        {{ $hd->fullName() }} ({{ $hd->doc()->year }}),
                    @endif
                    @if($hd = getLawyer($chambers->deputy))
                        {{ $hd->fullName() }} ({{ $hd->doc()->year }}),
                    @endif
                </dd>
            </dl>
        </div>
        <div class="col-md-6">
            <dl class="u-flex u-pv-small u-border-bottom">
                <dt class="u-width-35">Names of Pupils: </dt>
                <dd>
                    @if (!$juniors)
                        -
                    @else
                        @foreach($juniors as $k => $j)
                            @php $l = getLawyer($k); @endphp
                            {{ $l->fullName() }} ({{ $l->doc()->year }}), 
                        @endforeach
                    @endif
                </dd>
            </dl>
        </div>
        <div class="col-md-6">
            <dl class="u-flex u-pv-small u-border-bottom">
                <dt class="u-width-35">Email Address: </dt>
                <dd>{{$chambers->email}}</dd>
            </dl>
        </div>
        <div class="col-md-6">
            <dl class="u-flex u-pv-small u-border-bottom">
                <dt class="u-width-35">No. of Staff: </dt>
                <dd>{{$chambers->staff_num}}</dd>
            </dl>
        </div>
        <div class="col-md-6">
            <dl class="u-flex u-pv-small u-border-bottom">
                <dt class="u-width-35">No. of Clerks: </dt>
                <dd>{{$chambers->clerks_num}}</dd>
            </dl>
        </div>
        <div class="col-md-6">
            <dl class="u-flex u-pv-small u-border-bottom">
                <dt class="u-width-35">Accounts Pers.</dt>
                <dd>{{$chambers->accounts_part}} (Part Time) {{$chambers->accounts_full}} (Full Time)</dd>
            </dl>
        </div>
        <div class="col-md-6">
            <dl class="u-flex u-pv-small u-border-bottom">
                <dt class="u-width-35 u-mr-small">Practice Areas: </dt>
                <dd>
                    @if (!$u_practice_areas)
                        -
                    @else
                        @foreach($u_practice_areas as $p)
                            {{ practiceAreas()[$p]. ', ' }}
                        @endforeach
                    @endif
                </dd>
            </dl>
        </div>
        <div class="col-md-6">
            <dl class="u-flex u-pv-small u-border-bottom">
                <dt class="u-width-35">Equipments you have: </dt>
                <dd>{{$chambers->equipments}}</dd>
            </dl>
        </div>
    {{-- @endif --}}
</div>
