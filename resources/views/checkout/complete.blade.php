@extends('layouts.main')

@section('title', 'Tack')

@section('content')

<div class="row">
	<div class="col-12">
		<h1 class="title-small">Tack för ditt köp!</h1>
		@php
		$data = session()->get('orderComplete');
		@endphp
		@if($data['type'] == 'account')
			<p>Ett mail har skickats till <b>{{ $data['email'] }}</b> med dina inloggningsuppgifter. <br> Ibland kan det ta några minuter innan mailet kommer fram.</p>
		@else
			<p>Ett mail har skickats till <b>{{ $data['email'] }}</b> med din aktiveringskod. <br> Ibland kan det ta några minuter innan mailet kommer fram.</p>
		@endif
	</div>
</div>

@stop