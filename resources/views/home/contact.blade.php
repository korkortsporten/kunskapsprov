@extends('layouts.main')

@section('title', 'Kontakt')

@section('pageTitle', 'Kontakt')

@section('content')

<div class="row">
	<div class="col-lg-12">
		{!! setting('kontakt.content') !!}
	</div>
</div>

@stop