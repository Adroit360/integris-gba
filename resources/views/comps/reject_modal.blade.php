<a href="javascript:void(0)" class="u-text-danger" data-toggle="modal" data-target="#ch-reject-{{ $ch->id }}">
    <i class="fa fa-thumbs-down"></i> Reject
</a>

<!-- Modal -->
<div class="c-modal modal fade" id="ch-reject-{{ $ch->id }}" tabindex="-1" role="dialog" aria-labelledby="ch-reject-{{ $ch->id }}" data-backdrop="static">
    <div class="c-modal__dialog modal-dialog" role="document">
        <div class="c-modal__content">
            <div class="c-modal__header">
                <h3 class="c-modal__title">Reject Application</h3>

                <span class="c-modal__close" data-dismiss="modal" aria-label="Close">
                    <i class="fa fa-close"></i>
                </span>
            </div>

            <div class="c-modal__body">
                <div class="c-field u-mb-small">
                    <p class="u-mb-small">Rejection Note:</p>
                    <form method="POST" action="{{ route('echambers.reject', $ch->id) }}"> @csrf
                        <textarea class="c-input" id="rejected_note" name="rejected_note" placeholder="Enter Rejection Message... " required></textarea>
                        <input type="hidden" name="id" value="{{ $ch->id }}">
                        <div class="u-text-center">
                            <button class="c-btn c-btn--danger u-mt-medium confirm-action" type="submit">Reject Application</button>
                        </div>
                    </form>
                </div>
            </div>
        </div><!-- // .c-modal__content -->
    </div><!-- // .c-modal__dialog -->
</div><!-- // .c-modal -->