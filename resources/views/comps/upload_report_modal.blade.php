<a href="javascript:void(0)" data-toggle="modal" data-target="#ch-report-{{ $loop->iteration }}">
    <i class="fa fa-upload"></i> Upload Report
</a>

<div class="c-modal modal fade" id="ch-report-{{ $loop->iteration }}" tabindex="-1" role="dialog" aria-labelledby="ch-report-{{ $loop->iteration }}" data-backdrop="static">
    <div class="c-modal__dialog modal-dialog" role="document">
        <div class="c-modal__content">
            
            <div class="c-modal__header">
                <h3 class="c-modal__title">Upload Report</h3>

                <span class="c-modal__close" data-dismiss="modal" aria-label="Close">
                    <i class="fa fa-close"></i>
                </span>

            </div>
            <div class="c-modal__subheader">
                <p>{{ uploadFileMessage() }}</p>
            </div>

            <div class="c-modal__body">
                @if (!$ch->report)
                    <form class="u-mb-medium" method="POST" action="{{ route('echambers.report', $chambers->id) }}" enctype="multipart/form-data"> @csrf
                        <label class="c-field__label">{{ $title }}</label>
                        <div class="c-field d-md-flex">
                            <input id="s-lawyer" type="file" name="reports[]" value="" class="col c-input {{ errorClass('report', $errors) }}" required multiple>
                            <button class="c-btn c-btn--info u-ml-small u-text-bold" type="submit"><i class="fa fa-upload"></i> Upload</button>
                        </div>
                        {!! errorText('report', $errors) !!}
                    </form>
                @else
                    <div class="u-mb-medium">
                        <p class="u-text-bold">
                            <i class="fa fa-file u-mr-small"></i>{{ $title }}
                            <a href="{{ Storage::url($ch->report) }}" class="pull-right u-text-mute u-text-normal" download><i class="fa fa-download"></i> Download</a>
                        </p>
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>