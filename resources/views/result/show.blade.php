@extends('layouts.main')

@section('title', 'Startsida')

@section('pageTitle', $result->quiz->title)

@section('content')

<div class="row">
	@if($result->quiz->approved)
	<div class="col-lg-3 text-center">
		<div class="card">
			<div class="card-content">
				@if($result->correctCount() >= $result->quiz->approved)
					<p class="card-title">Godkänd</p>
					<feather-check></feather-check>
				@else
					<p class="card-title">Icke godkänd</p>
					<feather-x></feather-x>
				@endif
			</div>
		</div>
	</div>
	@endif
	<div class="col-lg-12">
		<h3><b>Antal rätt: </b>{{ $result->correctCount() }} av {{ $result->quiz->questions->count() }}</h3>
		@if($result->quiz->approved)
		<h3><b>Antal rätt för att bli godkänd: </b>{{ $result->quiz->approved }}</h3>
		@endif
		@if($result->quiz->time)
		<h3><b>Tid: </b>Du använde {{ ($result->quiz->time / 60) - gmdate("i", $result->time) }} av {{ ($result->quiz->time / 60) }} minuter</h3>
		@endif
		<h3><b>Datum: </b>{{ date("d-m-Y", strtotime($result->updated_at)) }}</h3>
		<br>
	</div>
	<div class="col-lg-12">
		<div class="card">
			{{-- @foreach($result->answers as $i => $answer)
				@if($answer->option_id)
				<div class="card-section {{ $answer->option->correct ? 'answer-correct' : 'answer-wrong' }}">
					<div class="card-content card-open-trigger" data-toggle="collapse" href="#collapse{{ $i }}">
						<p class="card-title-small">{{ $language->question_text }} {{ $i + 1 }}</p>
					</div>
					<div id="collapse{{ $i }}" class="panel-collapse collapse">
						<div class="card-content">
							<div class="row">
								<div class="col-lg-4">
									<div class="card card-slim image">
										<img src="/images/quiz/{{ $answer->option->question->image }}" alt="">
									</div>
								</div>
								<div class="col-lg-8">
									<h3 class="question-text">{{ $answer->option->question->question }}</h3>
									<div class="card card-slim">
										@foreach($answer->option->question->options as $option)
											<div class="card-question">
												@if( $option->correct )
													<p class="question result-question result-right" unselectable="on">{{ $option->option }}</p>
												@elseif( $answer->option->id == $option->id )
													<p class="question result-question result-wrong" unselectable="on">{{ $option->option }}</p>
												@else
													<p class="question result-question" unselectable="on">
														{{ $option->option }}
													</p>
												@endif
											</div>
										@endforeach
									</div>
									<h4><b>{{ $language->explanation_text }}</b></h4>
									<p class="explanation" unselectable="on">{{ $answer->option->question->message }}</p>
								</div>
							</div>
						</div>
					</div>
				</div>
				@endif
			@endforeach --}}
			@foreach($result->quiz->questions as $i => $question)
				@php
				$answerIndex = $question->answer($question->id, $result->answers);
				@endphp
				<div class="card-section {{ isset($answerIndex) && isset($result->answers[$answerIndex]->option) ? ($result->answers[$answerIndex]->option->correct ? 'answer-correct' : 'answer-wrong') : '' }}">
					<div class="card-content card-open-trigger" data-toggle="collapse" href="#collapse{{ $i }}">
						<p class="card-title-small">{{ $language->question_text }} {{ $i + 1 }}</p>
						@if(isset($answerIndex))
						{!! $result->answers[$answerIndex]->marked ? '<feather-flag class="flag"></feather-flag>' : '' !!}
						@endif
					</div>
					<div id="collapse{{ $i }}" class="panel-collapse collapse">
						<div class="card-content">
							<div class="row">
								<div class="col-lg-4">
									<div class="card card-slim image">
										<img src="/images/quiz/{{ $question->image }}" alt="">
									</div>
								</div>
								<div class="col-lg-8">
									<h3 class="question-text">{{ $question->question }}</h3>
									<div class="card card-slim">
										@foreach($question->options as $option)
											<div class="card-question">
												@if($option->correct)
													<p class="question result-question result-right" unselectable="on">{{ $option->option }}</p>
												@elseif( isset($answerIndex) && isset($result->answers[$answerIndex]->option) ? $result->answers[$answerIndex]->option->id == $option->id : false )
													<p class="question result-question result-wrong" unselectable="on">{{ $option->option }}</p>
												@else
													<p class="question result-question" unselectable="on">{{ $option->option }}</p>
												@endif
											</div>
										@endforeach
									</div>
									<h4><b>{{ $language->explanation_text }}</b></h4>
									<p class="explanation" unselectable="on">{{ $question->message }}</p>
								</div>
							</div>
						</div>
					</div>
				</div>
			@endforeach
		</div>
	</div>
</div>

@stop