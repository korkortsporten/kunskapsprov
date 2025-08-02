@extends('layouts.main')

@section('title', 'Tests')

@section('content')

<div class="row">
	<div class="col-12 text-center">
		<h2 class="title">Tests</h2>
	</div>
</div>

<div class="row">
	<div class="col-12">
		<div id="question" class="questions">
			<p class="click">test</p>
			<div class="question" style="margin-bottom: 30px;">
				<div class="form-group">
					<label for="">Question</label>
					<input id="a" class="form-control" type="text" name="question">
				</div>
				<div class="form-group">
					<label for="">Message</label>
					<textarea class="form-control" name="message" rows="10"></textarea>
				</div>
				<hr>
				<div class="options">
					<div class="option">
						<div class="form-group">
							<label for="">Option</label>
							<input class="form-control" type="text" name="option">
							<input name="correct" type="checkbox">
						</div>
					</div>
				</div>
			</div>
			<hr>
			<div class="question" style="margin-bottom: 30px;">
				<div class="form-group">
					<label for="">Question</label>
					<input class="form-control" type="text" name="question">
				</div>
				<div class="form-group">
					<label for="">Message</label>
					<textarea class="form-control" name="message" rows="10"></textarea>
				</div>
				<hr>
				<div class="options">
					<div class="option">
						<div class="form-group">
							<label for="">Option</label>
							<input class="form-control" type="text" name="option">
							<input name="correct" type="checkbox">
						</div>
					</div>
				</div>
			</div>
		</div>
	</div>
</div>

@stop

@section('javascript')
<script>
	console.log($('.questions'));
	<video width="640" height="360" controls>
  <source src="{{ asset('videos/ditt-klipp.mp4') }}" type="video/mp4">
  Din webbläsare stödjer inte videouppspelning.
</video>

	$('#app').on('click', 'p', function() {
		console.log('change');
	});
	console.log($('.click'));
	$('.click').click( function() {
		console.log('change');
	})
</script>
@stop