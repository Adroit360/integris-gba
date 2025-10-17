<a href="javascript:void(0)" class="u-text-danger" data-toggle="modal" data-target="#ch-details-{{ $loop->iteration }}">
    <i class="fa fa-eye"></i> Details
</a>

<!-- Modal -->
<div class="c-modal c-modal--huge modal fade" id="ch-details-{{ $loop->iteration }}" tabindex="-1" role="dialog" aria-labelledby="ch-details-{{ $loop->iteration }}" data-backdrop="static">
    <div class="c-modal__dialog modal-dialog" role="document">
        <div class="c-modal__content">
            
            <div class="c-modal__header">
                <h3 class="c-modal__title">Name: {{ $chambers->name }} ({{ $chambers->type == 'legal_dept' ? 'LD' : 'PP' }})</h3>

                <span class="c-modal__close" data-dismiss="modal" aria-label="Close">
                    <i class="fa fa-close"></i>
                </span>
            </div>

            <div class="c-modal__body">
                @include('echambers.p.details')
            </div>
        </div>
    </div>
</div>