@extends('layouts.main')

@section('title', $result->quiz->title)

@section('pageTitle', $result->quiz->title)

@section('content')

<div class="row">
	@if($result->quiz->approved)
		<div class="col-lg-3 col-md-5 card card-center text-center {{ $result->correctCount() >= $result->quiz->approved ? 'card-success' : 'card-danger' }}">
			<div class="card-content">
				@if($result->correctCount() >= $result->quiz->approved)
				<feather-check class="result-icon" stroke-width="1"></feather-check>
				<p class="card-title">{{ $language->getString('approved', 'Godkänd') }}</p>
				@else
				<feather-x class="result-icon" stroke-width="1"></feather-x>
				<p class="card-title">{{ $language->getString('notApproved', 'Inte godkänd') }}</p>
				@endif
			</div>
		</div>
		@if($result->quiz->approved)
			<div class="col-12 text-center">
				<p>
					<b>
						{{ $language->getString('youNeed', 'Du behöver') }} {{ $result->quiz->approved }} {{ $language->getString('correctQuantityForBeingApproved', 'rätt för att bli godkänd') }}
					</b>
				</p>
			</div>
		@endif
	@endif
	<div class="col-12">
		<div class="show">
			<h4 class="progress-text">
				<b>{{ $result->correctCount() }}</b> 
				{{ $language->getString('correct', 'rätt') }} 
				{{ $language->getString('of', 'av') }} 
				<b>{{ $result->quiz->questions->count() }}</b> 
				{{ $language->getString('questions', 'frågor') }}
			</h4>
			<div class="progress">
				<div class="bar" style="width: {{ ( $result->correctCount() / $result->quiz->questions->count() ) * 100 }}%"></div>
				<div class="bar incorrect" style="width: {{ ( $result->incorrectCount() / $result->quiz->questions->count() ) * 100 }}%"></div>
			</div>
		</div>
	</div>
	<div class="col-12">
		<br>
		@if($result->quiz->time)
			<h4>
				<feather-clock class="result-info-icon"></feather-clock> 
				{{ $language->getString('youUsed', 'Du använde') }} {{ ($result->quiz->time / 60) - gmdate("i", $result->time) }} 
				{{ $language->getString('of', 'av') }} 
				{{ ($result->quiz->time / 60) }} 
				{{ $language->getString('minutes', 'minuter') }}
			</h4>
		@endif
		<h4><feather-calendar class="result-info-icon"></feather-calendar> {{ date("d-m-Y", strtotime($result->updated_at)) }}</h4>
		<br>
	</div>
	<div class="col-lg-12">
		<h2>{{ $language->getString('allQuestions', 'Alla frågor') }}</h2>
		<div class="card">
			@foreach($result->quiz->questions as $i => $question)
				@php
				$answerIndex = $question->answer($question->id, $result->answers);
				@endphp
				<div class="card-section {{ isset($answerIndex) && isset($result->answers[$answerIndex]->option) ? ($result->answers[$answerIndex]->option->correct ? 'answer-correct' : 'answer-wrong') : '' }}">
					<div class="card-content card-open-trigger" data-toggle="collapse" href="#collapse{{ $i }}">
						<p class="card-title-small">{{ $language->getString('question', 'Fråga') }} {{ $i + 1 }}</p>
						@if(isset($answerIndex))
						{!! $result->answers[$answerIndex]->marked ? '<feather-flag class="flag"></feather-flag>' : '' !!}
						@endif
					</div>
					<div id="collapse{{ $i }}" class="panel-collapse collapse">
						<div class="card-content">
							<div class="row">
								<div class="col-lg-4">
									<div class="card card-slim image">
										<img oncontextmenu="event.preventDefault()" src="/storage/questions/{{ $question->image ? $question->image : $result->quiz->image }}" alt="">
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
									<h4><b>{{ $language->getString('explanation', 'Förklaring') }}</b></h4>
									<div id="unselectable" class="tinymce explanation" unselectable="on">
										{!! $question->message !!}
									</div>
								</div>
							</div>
						</div>
					</div>
				</div>
			@endforeach
		</div>
	</div>
	@if(Auth::user())
		<div class="col-12">
			<form action="{{ route('result.destroy', $result->id) }}" method="POST">
				@csrf
				<button class="btn btn-danger">{{ $language->getString('removeResult', 'Ta bort resultat') }}</button>
			</form>
		</div>
	@endif
</div>

@stop

@section('javascript')
<script>
	function makeUnselectable(node) {
		if (node.nodeType == 1) {
			node.setAttribute("unselectable", "on");
		}
		var child = node.firstChild;
		while (child) {
			makeUnselectable(child);
			child = child.nextSibling;
		}
	}
	makeUnselectable(document.getElementById("unselectable"));
</script>
@stop