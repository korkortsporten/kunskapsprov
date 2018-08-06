@extends('layouts.main')

@section('title', 'Fel')

@section('content')

<div class="row">
	<div class="alert alert-danger">
		<p>
			Något hände när vi försökte genomföra köpet. Om pengar har dragits från ditt konto utan att du har fått ett konto / aktiveringskod kontakta oss via mail:
			<a href="{{ settings('site.contact-email', 'mailto:korkortsporten@gmail.com') }}">{{ settings('site.contact-email', 'korkortsporten@gmail.com') }}</a>.<br>
		</p>
	</div>
</div>

@stop