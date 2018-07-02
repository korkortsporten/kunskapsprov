@extends('layouts.main')

@section('title', 'Startsida')

@section('pageTitle', 'Resultat')

@section('content')

<div class="row">
	@forelse($results as $result)
		<div class="col-lg-6 col-md-6">
			<a href="{{ route('result.show', $result->id) }}">
				<div class="result card card-primary card-clickable">
					<div class="card-content">
						<p class="card-title"><b>{{ $result->quiz->title }}</b></p>
						<div class="row">
							<div class="col-lg-12">
								<p class="card-small-info">
									<b>{{ $result->correctCount() }}</b> {{ $result->quiz->language->correct_text }} {{ $result->quiz->language->of_text }}
									<b>{{ $result->quiz->questions->count() }}</b> {{ $result->quiz->language->question_text_plural }}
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