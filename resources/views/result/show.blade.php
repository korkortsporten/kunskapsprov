@extends('layouts.main')

@section('title', 'Startsida')

@section('pageTitle', $result->quiz->title)

@section('content')

<div class="row">
	<div class="col-lg-12">
		<div class="card">
			@foreach($result->answers as $i => $answer)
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
			@endforeach
		</div>
	</div>
</div>

@stop