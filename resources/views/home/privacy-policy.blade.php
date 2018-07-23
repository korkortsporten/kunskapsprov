@extends('layouts.main')

@section('title', 'Villkor')

@section('pageTitle', 'Villkor')

@section('content')

<div class="row">
	<div class="col-lg-12">
		 {!! setting('site.villkor') !!}
	</div>
</div>

@stop