@php $prefix = $m_var['prefix']['name'] ?? ''; @endphp
@foreach ($m_var as $k => $v)
	@continue(!isset(_adminModels()[$k]))
	@continue($k == 'prefix')
	@continue(isset($v['display']) && $v['display'] == false)
	<li><a href="{{ route('admin.index', $prefix.$k) }}" class="waves-effect"> {{ $v['trans'] ?? ucfirst($k) }} </a></li>
@endforeach
