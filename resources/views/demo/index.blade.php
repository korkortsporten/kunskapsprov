@extends('layouts.main')

@section('title', 'Demo')

@section('pageTitle', 'Demo - Teoritester')

@section('content')

<div class="row">
	@forelse($quizzes as $quiz)
	<div class="col-lg-4 col-md-6">
		<a href="{{ route('quiz.show', $quiz->slug) }}">
			<div class="card card-primary card-clickable">
				<div class="card-content">
					<p class="card-title"><b>{{ $quiz->title }}</b></p>
					<div class="row">
						<div class="col-6">
							<p class="card-small-info">{{ $quiz->questionCount->count }} {{ $quiz->language->getString('questions', 'Frågor') }}</p>
						</div>
						<div class="col-6 text-right">
							<p class="card-small-info">{{ ($quiz->time / 60) }} {{ $quiz->language->getString('minutes', 'Minuter') }}</p>
						</div>
					</div>
				</div>
			</div>
		</a>
	</div>
	@empty
	<div class="col-12">
		<h2>Hittade ingen demo.</h2>
	</div>
	@endforelse
</div>

@stop