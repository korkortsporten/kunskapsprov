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
		<h2 class="title">Köp tillgång till teoritester</h2>
	</div>
	@foreach($plans as $plan)
		<div class="col-lg-3 col-md-6 text-center">
			<div class="card">
				<div class="card-content">
					<div class="card-title">
						{{ $plan->expiration }} Dagar
					</div>
					<h2>{{ $plan->price }} Kr</h2>
					<p>{{ $plan->description }}</p>
					<a href="{{ route('checkout.index', $plan->slug) }}" class="btn btn-block btn-gradient">KÖP</a>
				</div>
			</div>
		</div>
	@endforeach
</div>
<div class="row">
	<div class="col-12 text-center">
		<hr>
		<h2 class="title">Har du redan en aktiveringskod?</h2>
	</div>
	<div class="col-12 text-center">
		<a href="{{ route('activate') }}" class="btn btn-gradient">Aktivera konto</a>
	</div>
</div>

@stop