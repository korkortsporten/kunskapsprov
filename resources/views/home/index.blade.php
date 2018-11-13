@extends('layouts.main')

@section('title', 'Startsida')

@section('hero')

<div class="hero" style="background-image: url('{{ Voyager::image($home->image) }}')">
	<div class="container">
		<div class="content">
			<h1 class="title">{{ $home->title }}</h1>
			<p class="tinymce desc">
				{!! $home->desc !!}
			</p>
			<a href="{{ route('buy') }}" class="btn btn-gradient" style="margin-right: 15px;">{{ $home->primaryButton }}</a>
			<a href="{{ route('demo.index') }}" class="btn btn-alt">{{ $home->secondButton }}</a>
		</div>
	</div>
</div>
@endsection

@section('content')

<div class="row">
	<div class="col-lg-12">
		<div class="tinymce">
			{!! $home->text !!}
		</div>
	</div>
</div>

@stop