<div id="myModal-{{ $uuid ?? $id }}" class="modal fade text-left" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <button type="button" class="close" data-dismiss="modal" aria-hidden="true">×</button>
                <h4 class="modal-title" id="myModalLabel">Chambers Files</h4>
            </div>
            <div class="modal-body">
            	<h4>Inspection Reports:</h4>
            	@php $ch = \App\eChambers::find($uuid ?? $id); @endphp
                @forelse(json_decode($ch->reports ?? '[]', true) as $report)
                    <p class="u-text-bold">
                        <div class="pull-left"><i class="fa fa-file u-mr-small"></i> Report - File {{ $loop->iteration }}</div>
                        <div class="pull-right">
                            <a href="{{ Storage::url($report) }}" class="u-text-mute u-text-normal" download><i class="fa fa-download"></i> Download</a>
                        </div>
                    </p><br/>
                @empty
                    <p class="u-text-bold">No Report Uploaded</p>
                @endforelse
                <h4 class="mr-t-20">Files:</h4>
                @forelse(json_decode($ch->files ?? '[]', true) as $k => $f)
                    <p class="u-text-bold u-mb-small">
                        <i class="fa fa-file u-mr-small"></i> {{ echambersUploads()[$k] }}
                        <a href="{{ Storage::url($f) }}" class="pull-right u-text-mute u-text-normal" download><i class="fa fa-download"></i> Download</a>
                    </p>
                @empty
                	<p class="u-text-bold">No Files Uploaded</p>
                @endforelse
            </div>
        </div>
    </div>
</div>