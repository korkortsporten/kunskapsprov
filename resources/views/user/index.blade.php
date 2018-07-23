@extends('layouts.main')

@section('title', 'Konto')

@section('content')

<div class="row">
	<div class="col-lg-3 col-md-4">
		@include('user._navigation')
		
	</div>
	<div class="d-md-none col-sm-12">
		<hr>
	</div>
	<div class="col-lg-9 col-md-8">
		<div class="row">
			<div class="col-sm-12">
				<div class="card">
					<div class="card-content">
						<p class="card-title">Kontoinformation</p>
						<ul class="info-table">
							<li>
								<p><b>Email</b> {{ $user->email }}</p>
							</li>
							<li>
								<p><b>Skapad</b> {{ $user->created_at }}</p>
							</li>
						</ul>
					</div>
				</div>
			</div>
			<div class="col-sm-12">
				<div class="card">
					<div class="card-content">
						<p class="card-title">Utgångsdatum</p>
						<p>{{ date("d-m-Y", strtotime($user->end)) }}</p>
					</div>
				</div>
			</div>
			<div class="col-sm-12">
				<div class="card danger-area">
					<div class="card-content">
						<h3 class="">Radera konto</h3>
						<p>Ditt konto och all data kopplat till det kommer omedelbart försvinna.</p>
						<button class="btn btn-danger" data-toggle="modal" data-target="#deleteModal">RADERA KONTO</button>
					</div>
				</div>
			</div>
		</div>
	</div>
</div>
<div class="modal fade" id="deleteModal" tabindex="-1" role="dialog" aria-labelledby="deleteModalLabel" aria-hidden="true">
	<div class="modal-dialog .modal-dialog-centered" role="document">
		<div class="modal-content">
			<form action="{{ route('account.destroy') }}" method="post">
				{{ csrf_field() }}
				<div class="modal-header">
					<h5 class="modal-title" id="deleteModalLabel"><b>Är du säker på att du vill ta bort ditt konto?</b></h5>
					<button type="button" class="close" data-dismiss="modal" aria-label="Close">
						<span aria-hidden="true">&times;</span>
					</button>
				</div>
				<div class="modal-body">
					<p>Ditt konto och all data kopplat till det kommer omedelbart försvinna.</p>
					@if(session('error'))
						<div class="form-group">
							<div class="alert alert-danger">
								{{ session('error')	}}
							</div>
						</div>
					@endif
					<div class="form-group">
						<label for="email" class="col-form-label">Email</label>
						<input type="text" name="email" class="form-control" id="email">
					</div>
					<div class="form-group">
						<label for="password" class="col-form-label">Lösenord</label>
						<input type="password" name="password" class="form-control" id="password">
					</div>
					<div class="form-group">
						<label for="recipient-name" class="col-form-label">Bekfräfta genom att skriva <b>ta bort mitt konto</b> nedan</label>
						<input v-on:input="confirmDelete($event)" autocomplete="off" type="text" class="form-control" id="confirm">
					</div>
				</div>
				<div class="modal-footer text-left">
					<button id="delteUser" type="submit" disabled class="btn btn-danger">Ta bort mitt konto</button>
				</div>
			</form>
		</div>
	</div>
</div>

@stop

@section('javascript')
	@if(session('error'))
	<script>
		$(document).ready(function(){
			$('#deleteModal').modal('show');
		});
	</script>
	@endif
@stop