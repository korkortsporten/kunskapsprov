<ul class="panel-list">
	<div class="card-content">
		<li>
			<a href="{{ route('account.index') }}">
				<i class="fas fa-user"></i> | Profil
			</a>
		</li>
		<li>
			<a href="{{ route('account.security') }}">
				<i class="fas fa-lock"></i> | Säkerhet
			</a>
		</li>
		<li>
			<a href="{{ route('logout') }}" onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
				<i class="fas fa-sign-out-alt"></i>
				Logga ut
			</a>
			<form id="logout-form" action="{{ route('logout') }}" method="POST" style="display: none;">
				@csrf
			</form>
		</li>
	</div>
</ul>