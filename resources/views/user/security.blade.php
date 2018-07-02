@extends('layouts.main')

@section('title', 'Startsida')

@section('content')

<div class="row">
	<div class="col-lg-3">
		@include('user._navigation')
	</div>
	<div class="col-lg-9">
		<div class="row">
			@if(session('success'))
				<div class="col-sm-12">
					<div class="alert alert-success">
						<strong>{{ session('success') }}</strong>
					</div>
				</div>
			@endif
			<div class="col-sm-12">
				<div class="card">
					<div class="card-content">
						<p class="card-title">Byt lösenord</p>
						<form action="{{ route('account.edit.password') }}" method="post">
							{{ csrf_field() }}
							<div class="form-group">
								<label for="">Nytt lösenord</label>
								<input required="" minlength="6" type="password" class="form-control" name="password">
								@if ($errors->has('password'))
                                    <span class="text-danger">
                                        <strong>{{ $errors->first('password') }}</strong>
                                    </span>
                                @endif
							</div>
							<div class="form-group">
								<label for="">Bekräfta lösenord</label>
								<input required="" minlength="6" type="password" class="form-control" name="password_confirmation">
							</div>
							<div class="form-group">
								<label for="">Gammalt lösenord</label>
								<input required="" type="password" class="form-control" name="old_password">
								@if (session('oldPasswordError'))
                                    <span class="text-danger">
                                        <strong>{{ session('oldPasswordError') }}</strong>
                                    </span>
                                @endif
							</div>
							<div class="form-group">
								<button type="submit" class="btn btn-primary">Ändra lösenord</button>
							</div>
						</form>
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