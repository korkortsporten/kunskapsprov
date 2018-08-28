@extends('layouts.main')

@section('title', 'Startsida')

@section('content')
@if(session()->has('warning'))
<div class="row">
	<div class="col-12">
		<div class="alert alert-warning">
			{{ session()->get('warning') }}
		</div>
		<br>
	</div>
</div>
@endif

<div class="row justify-content-center">
	<div class="col-12 text-center">
		<h1 class="title">Köp tillgång till teoritester</h1>
	</div>
</div>

<div class="row justify-content-center">
	<div class="col-12 text-center">
		<div class="buy-section">
			<h3>Välj språk</h3>
		</div>
	</div>
	@foreach($languages as $language)
		<div class="col-lg-3 col-md-4 col-sm-6 col-6">
			<a href="{{ route('buy', ['language' => $language->id]) }}">
				<div class="language {{ request()->get('language') == $language->id ? 'active' : '' }}">
					<div class="image">
						<img src="/storage/{{ $language->image }}" alt="{{ $language->language }}">
					</div>
				</div>
			</a>
		</div>
	@endforeach
</div>

@if(request()->get('language'))
	<div class="row justify-content-center">
		<div class="col-12 text-center">
			<h3>Välj packet</h3>
		</div>
		@forelse($plans as $plan)
			<div class="col-lg-3 col-md-6 text-center">
				<div class="card">
					<div class="card-content">
						<div class="card-title">
							{{ $plan->expiration }} {{ $plan->days_text }}
						</div>
						<h2>{{ $plan->price }} Kr</h2>
						<p>{!! $plan->description !!}</p>
						<a href="{{ route('checkout.index', $plan->slug) }}" class="btn btn-block btn-gradient">KÖP</a>
					</div>
				</div>
			</div>
		@empty
		<h4>Hittade inga packet för det valda språket</h4>
		@endforelse
	</div>
@endif

@stop

@section('hero')

<div class="already-code">
	<div class="container">
		<div class="row">
			<div class="col-12 text-center">
				<h2 class="title">Har du redan en aktiveringskod?</h2>
			</div>
			<div class="col-12 text-center">
				<a href="{{ route('activate') }}" class="btn btn-gradient">Aktivera konto</a>
			</div>
		</div>
	</div>
</div>

@endsection