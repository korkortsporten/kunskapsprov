@extends('layouts.main')

@section('title', 'Startsida')

@section('content')
{{-- <div class="row">
	<div class="col-12">
		<h1 class="title">Körkortsporten</h1>
	</div>
</div> --}}
<div class="row">
	<div class="col-12 text-center">
		<h2 class="title">Köp tillgång till teoritester</h2>
	</div>
	@foreach($plans as $plan)
		<div class="col-lg-3 text-center">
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

@stop