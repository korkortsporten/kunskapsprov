@extends('layouts.main')

@section('title', 'Resultat')

@section('pageTitle', 'Resultat')

@section('content')

<div class="row">
	@forelse($results as $result)
		@php
		$language = $result->quiz->language;
		@endphp
		<div class="col-lg-6 col-md-6">
			<a href="{{ route('result.show', $result->id) }}">
				<div class="result card card-primary card-clickable">
					<div class="card-content">
						<p class="card-title"><b>{{ $result->quiz->title }}</b></p>
						<div class="row">
							<div class="col-lg-12">
								<p class="card-small-info">
									<b>{{ $result->correctCount() }}</b> {{ $language->getString('correct', 'rätt') }} {{ $language->getString('of', 'av') }}
									<b>{{ $result->quiz->questions->count() }}</b> {{ $language->getString('questions', 'frågor') }}
								</p>
							</div>
						</div>
					</div>
					<div class="progress">
						<div class="bar" style="width: {{ ( $result->correctCount() / $result->quiz->questions->count() ) * 100 }}%"></div>
						<div class="bar incorrect" style="width: {{ ( $result->incorrectCount() / $result->quiz->questions->count() ) * 100 }}%"></div>
					</div>
				</div>
			</a>
		</div>
	@empty
		<div class="col-12">
			<h3>Hittade inga resultat</h3>
		</div>
	@endforelse
	<div class="col-12">
		{{ $results->links() }}
	</div>
</div>

@stop