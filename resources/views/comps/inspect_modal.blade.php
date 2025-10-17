<a href="javascript:void(0)" class="u-text-success" data-toggle="modal" data-target="#ch-inspect-{{ $ch->id }}">
    <i class="fa fa-calendar"></i> {{ $title ?? '' }}
</a>

<!-- Modal -->
<div class="c-modal c-modal--small modal fade" id="ch-inspect-{{ $ch->id }}" tabindex="-1" role="dialog" aria-labelledby="ch-inspect-{{ $ch->id }}" data-backdrop="static">
    <div class="c-modal__dialog modal-dialog" role="document">
        <div class="c-modal__content">
            <div class="c-modal__header">
                <h3 class="c-modal__title">Set Inspection Date</h3>

                <span class="c-modal__close" data-dismiss="modal" aria-label="Close">
                    <i class="fa fa-close"></i>
                </span>
            </div>

            <div class="c-modal__body">
                <div class="c-field u-mb-small">
                    <p class="u-mb-small">Inspection Date:</p>
                    <form method="POST" action="{{ route('echambers.inspect', $ch->id) }}"> @csrf
                        <input type="date" class="c-input" value="{{ $ch->inspect_date ?? '' }}" name="inspect_date" placeholder="Enter Inspection Date" required>
                        <div class="u-text-center">
                            <button class="c-btn c-btn--success u-mt-medium" type="submit">Submit Date</button>
                        </div>
                    </form>
                </div>
            </div>
        </div><!-- // .c-modal__content -->
    </div><!-- // .c-modal__dialog -->
</div><!-- // .c-modal -->