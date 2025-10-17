<div class="text-center">
	@php
		$show_btns = [];
		if (array_key_exists(request('post'), _adminModels())) {
	    	$show_btns = _adminModels()[request('post')]['show_btns'] ?? [];
        }
        $user_role = request()->user()->role_id;
	@endphp

	@if(in_array('product_orders', $show_btns))
		@if(rolePermit($user_role, 'product_orders'))
			<a href="{{ route('admin.index', 'orders') }}?product_id={{ $uuid ?? $id }}" class="btn btn-default" title="View Orders" data-id="{{ $uuid ?? $id }}"> <i class="ti-shopping-cart-full"></i> </a>
		@endif
	@endif

	@if(in_array('subprods', $show_btns) && rolePermit($user_role, 'subprods'))
		@if (request('post') == 'products' && $product = \App\Product::find($uuid ?? $id))
			@if ($product->post_type == 'conference')
				<a href="{{ route('admin.index', 'hotels') }}?product_id={{ $uuid ?? $id }}" class="btn btn-purple" title="Hotels" data-id="{{ $uuid ?? $id }}"> <i class="fa fa-building-o"></i> </a>
			@endif
		@endif
	@endif

	@if(in_array('cash', $show_btns))
		@php
			$hideCash = false; $myorder = null;
			if (request('post') == 'orders') $myorder = \App\Order::find($uuid ?? $id);
			if ($myorder) {
				$ptype = $myorder->post_type;
				if ($ptype == 'hotel') $hideCash = !isHotelAvailable($myorder->post_id);
				if ($ptype == 'flight') {
					if (!canBookFlight($myorder->post_id)) $hideCash = true;
				}
			}
		@endphp

		@if ($status == 'Paid' || $hideCash)
			<a href="javascript:void(0)" title="Manual Payment" class="btn btn-default disabled"> <i class="ti-wallet text-muted"></i> </a>
		@else
			<a href="javascript:void(0)" title="Manual Payment" class="bootstrap-modal-form btn btn-danger" id="edit-item" data-toggle="modal" data-target="#pay-modal" data-id="{{ $uuid ?? $id }}"> <i class="ti-wallet"></i> </a>
		@endif
	@endif

	@if(in_array('edit', $show_btns))
		@if(rolePermit($user_role, 'edit'))
			@if (request('post') == 'products' && \App\Product::find($uuid ?? $id)->multiple)
				<a href="{{ route('admin.prodedit', ($uuid ?? $id)) }}?product_id={{ $uuid ?? $id }}" class="btn btn-primary" title="Edit Row" data-id="{{ $uuid ?? $id }}"> <i class="fa fa-pencil"></i> </a>
			@elseif (request('post') == 'echambers' && \App\eChambers::find($uuid ?? $id))
				<a href="{{ route('echambers.edit', ($uuid ?? $id)) }}?product_id={{ $uuid ?? $id }}" class="btn btn-primary" title="Edit Row" target="_blank"> <i class="fa fa-pencil"></i> </a>
			@else
				<a href="javascript:void(0)" class="bootstrap-modal-form btn btn-primary" id="edit-item" data-toggle="modal" data-target="#edit-modal" title="Edit Row" data-id="{{ $uuid ?? $id }}"> <i class="fa fa-pencil"></i> </a>
			@endif
		@endif
	@endif

	@if(in_array('role', $show_btns))
		@if(rolePermit($user_role, 'role'))
			<a href="javascript:void(0)" class="bootstrap-modal-form btn btn-orange" id="edit-item" data-toggle="modal" data-target="#user-role" title="Edit Role" data-id="{{ $uuid ?? $id }}"> <i class="mdi mdi-account-key"></i> </a>
		@endif
	@endif

	@if(in_array('change_pass', $show_btns))
		@if(rolePermit($user_role, 'change_pass'))
			<a class="confirm-action btn btn-purple" href="javascript:void(0)" title="Reset Password" onclick="var konf = confirm('Are you sure?'); if (konf) {event.preventDefault(); document.getElementById('passReset-{{ $uuid ?? $id }}').submit();} else return true;"> <i class="mdi mdi-lock-open-outline "></i> </a>
			<form id="passReset-{{ $uuid ?? $id }}" action="{{ route('admin.passReset') }}" method="POST" style="display: none;">
				@csrf
				<input type="hidden" name="user_id" value="{{ $uuid ?? $id }}">
			</form>
		@endif
	@endif

	@if(in_array('deluser', $show_btns))
		@if(rolePermit($user_role, 'deluser'))
			<a class="confirm-action btn btn-danger" href="javascript:void(0)" title="Delete User" onclick="var konf = confirm('Are you sure?'); if (konf) {event.preventDefault(); document.getElementById('deluser-{{ $uuid ?? $id }}').submit();} else return true;"> <i class="fa fa-trash-o"></i> </a>
			<form id="deluser-{{ $uuid ?? $id }}" action="{{ route('admin.deluser') }}" method="POST" style="display: none;">
				@csrf
				<input type="hidden" name="user_id" value="{{ $uuid ?? $id }}">
			</form>
		@endif
	@endif

	@if(in_array('files', $show_btns))
		@if(rolePermit($user_role, 'files'))
			<a href="javascript:void(0)" data-toggle="modal" data-target="#myModal-{{ $uuid ?? $id }}" title="Inspection Report" data-id="{{ $uuid ?? $id }}"> <i class="fa fa-files-o mr-l-10"></i> </a>
            @include('master.f.ech-files')
		@endif
	@endif

	@if(in_array('details', $show_btns))
		@if(rolePermit($user_role, 'details'))
			<a href="javascript:void(0)" data-toggle="modal" data-target="#echDetails-{{ $uuid ?? $id }}" title="Chambers Details" data-id="{{ $uuid ?? $id }}"> <i class="fa fa-eye mr-l-10 text-purple"></i> </a>
            @include('master.f.ech-details')
		@endif
	@endif

	@if(in_array('delpost', $show_btns))
		@if(rolePermit($user_role, 'delpost') && ($paid ?? '') != 'Paid' && ($status ?? '') != 'Paid')
			<a class="confirm-action btn btn-danger" href="javascript:void(0)" title="Delete Record" onclick="var konf = confirm('Are you sure?'); if (konf) {event.preventDefault(); document.getElementById('delpost-{{ $uuid ?? $id }}').submit();} else return true;"> <i class="fa fa-trash-o"></i> </a>
			<form id="delpost-{{ $uuid ?? $id }}" action="{{ route('admin.delpost', request('post')) }}" method="POST" style="display: none;">
				@csrf
				<input type="hidden" name="id" value="{{ $uuid ?? $id }}">
			</form>
		@endif
	@endif

	@if(in_array('cert', $show_btns))
		@if (($status ?? '') == 'Paid')
			<a href="{{ route('license.show', ($uuid ?? $id)) }}" class="btn btn-success" target="_blank" title="View Cert"> <i class="mdi mdi-certificate"></i> </a>
		@else
			<a href="javascript:void(0)" title="Manual Payment" class="btn btn-default disabled"> <i class="mdi mdi-certificate text-muted"></i> </a>
		@endif
	@endif

	@if(in_array('new_cert', $show_btns))
		@php $ptype = strtolower($post_type) @endphp
		@if (($status ?? '') == 'Paid' && in_array($post_type, certOrders()) && $ptype != 'pupilage')
			<a href="{{ route('orders.cert', ($uuid ?? $id)) }}" class="btn btn-success" target="_blank" title="View Cert"> <i class="mdi mdi-certificate"></i> </a>
		@endif
		@if ($ptype == 'pupilage')
			@if ((\App\Pupil::find(\App\Order::find($uuid ?? $id)->post_id)->status ?? 0) == 6)
				<a href="{{ route('orders.cert', ($uuid ?? $id)) }}" class="btn btn-success" target="_blank" title="View Cert"> <i class="mdi mdi-certificate"></i> </a>
			@endif
		@endif
	@endif
</div>
