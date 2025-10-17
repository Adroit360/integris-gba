<a  class="c-btn c-btn--success" href="javascript:void(0)" data-toggle="modal" data-target="#ch-fees-{{ $loop->iteration }}"> Approve </a>

<div class="c-modal modal fade" id="ch-fees-{{ $loop->iteration }}" tabindex="-1" role="dialog" aria-labelledby="ch-fees-{{ $loop->iteration }}" data-backdrop="static">
    <div class="c-modal__dialog modal-dialog" role="document">
        <div class="c-modal__content">
            
            <div class="c-modal__header">
                <h3 class="c-modal__title">Approve Chambers Registration</h3>

                <span class="c-modal__close" data-dismiss="modal" aria-label="Close">
                    <i class="fa fa-close"></i>
                </span>

            </div>
            <div class="c-modal__subheader">
                <p>Check the box below if there are additional charges otherwise, click on approve.</p>
            </div>

            <div class="c-modal__body">
                <div class="c-field u-mb-small">
                    <div class="c-choice c-choice--checkbox">
                        <input class="c-choice__input" id="add-fees" name="checkboxes" type="checkbox">
                        <label class="c-choice__label" for="add-fees">Include Additional Charges</label>
                    </div>
                    <form method="POST" action="{{ route('echambers.glcapprove', $ch->id) }}"> @csrf
                        <div id="fees-box">
                            <div class="c-field u-mb-xsmall">
                                <label class="c-field__label" for="select12">Amount</label>
                                <input class="c-input" onchange="setTwoNumberDecimal" name="add_amount" type="number" min="0" step="0.01" placeholder="0.00" required>
                            </div>
                            <div class="c-field u-mb-xsmall">
                                <label class="c-field__label" for="details">Details</label>
                                <textarea class="c-input" name="add_amount_details" placeholder="Enter Reason for Addtional Charges... " required></textarea>
                            </div>
                        </div>

                        <div class="u-text-center">
                            <button class="c-btn c-btn--success confirm-action u-mt-small" type="submit">Approve Application</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>