<div id="echDetails-{{ $uuid ?? $id }}" class="modal fade text-left" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <button type="button" class="close" data-dismiss="modal" aria-hidden="true">×</button>
                <h4 class="modal-title" id="myModalLabel">Chambers Details</h4>
            </div>
            <div class="modal-body">
            	@php
                    $chambers = \App\eChambers::find($uuid ?? $id);
                    $heads = c_members($chambers);
                    $juniors = c_juniors($chambers);
                    $u_practice_areas = json_decode($chambers->practice_areas)->practice_areas ?? [];
                @endphp

                @include('echambers.p.details')
            </div>
        </div>
    </div>
</div>