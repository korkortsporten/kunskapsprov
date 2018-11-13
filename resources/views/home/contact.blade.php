@extends('layouts.main')

@section('title', 'Kontakt')

@section('pageTitle', 'Kontakt')

@section('content')

<div class="row">
	<div class="col-lg-12">
		<div class="tinymce">
			{!! setting('kontakt.content') !!}
		</div>
		<br>
	</div>
</div>

@if(setting('site.email'))
	@if(!session()->has('success'))
	<form class="row" method="POST" action="{{ route('contact.post') }}">
		{{ csrf_field() }}
		<div class="col-sm-6 form-group">
			<label for="name">Namn</label>
			<input
				class="form-control {{ $errors->has('name') ? 'is-invalid' : '' }}"
				type="text"
				name="name"
				value="{{ old('name') }}"
				required="" >
		</div>
		<div class="col-sm-6 form-group">
			<label for="email">E-postadress</label>
			<input
				class="form-control {{ $errors->has('email') ? 'is-invalid' : '' }}"
				type="email"
				name="email"
				value="{{ old('email') }}"
				required="" >
		</div>
		<div class="col-sm-12 form-group">
			<label for="subject">Ämne</label>
			<input
				class="form-control {{ $errors->has('subject') ? 'is-invalid' : '' }}"
				type="text"
				name="subject"
				value="{{ old('subject') }}"
				required="" >
		</div>
		<div class="col-sm-12 form-group">
			<label for="message">Meddelande</label>
			<textarea
				class="form-control {{ $errors->has('message') ? 'is-invalid' : '' }}"
				name="message"
				cols="30"
				rows="10"
				required="">
				{{ old('message') }}
			</textarea>
		</div>
		<div class="col-sm-12 form-group">
			<button class="btn btn-gradient">SKICKA</button>
		</div>
	</form>

	@else
	<div class="row">
		<div class="col-sm-12">
			<div style="border: none" class="card text-white bg-success">
				<div class="card-body">
					<h5 class="card-title color-white">{{ setting('kontakt.success-title') }}</h5>
					<div class="card-text color-white">{!! setting('kontakt.success-message') !!}</div>
				</div>
			</div>
		</div>
	</div>
	@endif
@endif

@stop