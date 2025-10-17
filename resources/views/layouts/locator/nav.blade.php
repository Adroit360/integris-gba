<div class="main-menu">
	<ul>
		<li><a href="{{ route('locator.index') }}">Home</a></li>
		<li><a href="{{ route('locator.lawyers') }}">Browse Lawyers</a></li>
		<li><a href="{{ route('locator.chambers') }}">Browse Chambers</a></li>
		<li class="submenu">
			<a href="#0" class="show-submenu">Other Links:<i class="icon-down-open-mini"></i></a>
			<ul>
				<li><a href="http://ghanabar.org">GhBar Website</a></li>
				<li><a href="{{ route('home') }}">GhBar Portal</a></li>
			</ul>
		</li>
		@guest
			<li>
				<a href="{{route('login')}}" class="btn_1 mdi-light"><i class="mdi mdi-lock"></i> Login</a>
			</li>
		@endguest
	</ul>
</div>