@extends('voyager::master')

@section('content')
	<div style="margin-top: 50px;" class="page-content container-fluid">
		<div class="panel">
			<div class="panel-heading">
				<div class="panel-body">
					<h2>
						<i class="voyager-data"></i> Säkerhetskopiering
					</h2>    
				</div>
			</div>
			<div class="panel-body">
				<a href="{{ route('backup') }}" class="btn btn-primary">Spara säkerhetskopia</a>
			</div>
		</div>
	</div>
@stop

@section('javascript')

@stop
