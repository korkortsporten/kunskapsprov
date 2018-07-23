<ul class="panel-list">
	<div class="card-content">
		<li>
			<a href="{{ route('account.index') }}">
				<feather-user class="panel-icon"></feather-user> | Profil
			</a>
		</li>
		<li>
			<a href="{{ route('account.security') }}">
				<feather-lock class="panel-icon"></feather-lock> | Säkerhet
			</a>
		</li>
		<li>
			<a href="{{ route('logout') }}" onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
				<feather-log-out class="panel-icon"></feather-log-out> | Logga ut
			</a>
			<form id="logout-form" action="{{ route('logout') }}" method="POST" style="display: none;">
				@csrf
			</form>
		</li>
	</div>
</ul>