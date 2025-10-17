<a href="javascript:void(0)" data-toggle="modal" data-target="#ch-files-{{ $loop->iteration }}">
    <i class="fa fa-files-o"></i> Files
</a>

<!-- Modal -->
<div class="c-modal modal fade" id="ch-files-{{ $loop->iteration }}" tabindex="-1" role="dialog" aria-labelledby="ch-files-{{ $loop->iteration }}" data-backdrop="static">
    <div class="c-modal__dialog modal-dialog" role="document">
        <div class="c-modal__content">
            
            <div class="c-modal__header">
                <h3 class="c-modal__title">Uploaded Files</h3>

                <span class="c-modal__close" data-dismiss="modal" aria-label="Close">
                    <i class="fa fa-close"></i>
                </span>
            </div>

            <div class="c-modal__body">
                <p class="u-mb-small">Chambers Files:</p>
                @if ($files)
                    @foreach($files as $k => $f)
                        <p class="u-text-bold u-mb-small">
                            <i class="fa fa-file u-mr-small"></i> {{ echambersUploads()[$k] }}
                            <a href="{{ Storage::url($f) }}" class="pull-right u-text-mute u-text-normal" download><i class="fa fa-download"></i> Download</a>
                        </p>
                    @endforeach
                @else
                    <p class="u-text-bold">No Files Attached</p>
                @endif
                <div class="u-mv-medium">
                    <p class="u-mb-small">Report:</p>
                    @forelse(json_decode($ch->reports ?? '[]') as $report)
                        <p class="u-text-bold">
                            <div class="pull-left"><i class="fa fa-file u-mr-small"></i>Report - File{{ $loop->iteration }}</div>
                            <div class="pull-right">
                                <a href="{{ Storage::url($report) }}" class="u-text-mute u-text-normal" download><i class="fa fa-download"></i> Download</a>
                                @if ($ch->stage != 4)
                                    <a class="u-text-danger u-ml-small" href="javascript:void(0)"
                                        onclick="event.preventDefault();
                                        document.getElementById('up-del-{{ $loop->iteration }}').submit();">
                                        <i class="fa fa-times"></i> 
                                    </a>
                                    <form id="up-del-{{ $loop->iteration }}" action="{{ route('echambers.delreport', $ch->id) }}" method="POST" style="display: none;">
                                        @csrf
                                        <input type="hidden" name="report" value="{{$report}}">
                                    </form>
                                @endif
                            </div>
                        </p><br/>
                    @empty
                        <p class="u-text-bold">No Report Uploaded</p>
                    @endforelse
                </div>
            </div>
        </div><!-- // .c-modal__content -->
    </div><!-- // .c-modal__dialog -->
</div><!-- // .c-modal -->