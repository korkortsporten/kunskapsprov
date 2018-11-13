@extends('layouts.main')

@section('title', $plan->name)

@section('content')

@if(setting('site.checkout'))
<div class="row justify-content-lg-center">
	<div class="col-lg-6">
		<form id="payment-form" action="{{ route('checkout.purchase') }}" method="post" class="row justify-content-center">
			@csrf
			<input name="plan_id" type="hidden" value="{{ $plan->id }}">
			<div class="col-lg-6 col-md-6 col-sm-6 text-center">
				<div class="card card-border">
					<img height="150px" src="/storage/{{ $plan->language->image }}" alt="{{ $plan->language->language }}">
				</div>
			</div>
			<div class="col-lg-12 text-center checkout-section">
				<div class="card card-border">
					<div class="card-content">
						<h3>{{ $plan->expiration }} {{ $plan->days_text }}</h3>
						<h4 class="price">{{ $plan->price }} Kr</h4>
						<hr>
						<div class="tinymce">{!! $plan->description !!}</div>
					</div>
				</div>
				@if ($errors->has('plan_id'))
					<span class="text-danger">
						<strong>{{ $errors->first('plan_id') }}</strong>
					</span>
				@endif
			</div>
			<div class="col-lg-12 text-center checkout-section">
				<h3 class="title-small">{{ $plan->account_or_code_text }}</h3>
				<div class="row">
					@if ($errors->has('plan_option'))
						<div class="col-12">
							<span class="text-danger">
								<strong>{{ $errors->first('plan_option') }}</strong>
							</span>
						</div>
					@endif
					<div class="col-lg-6 col-md-6 col-sm-6">
						<input class="plan-option-input"
							   id="account"
							   name="plan_option"
							   value="account"
							   type="radio"
							   checked="checked"
							   {{ old('plan_option') != 'code' ? 'checked="checked"' : '' }}>
						<label for="account" class="card plan-option-label">
							<div class="card-content">
								<h3 class="plan-option">{{ $plan->account_text }}</h3>
							</div>
						</label>
						<p>
							{!! $plan->code_description_text !!}
						</p>
						<br><br>
					</div>
					<div class="col-lg-6 col-md-6 col-sm-6">
						<input class="plan-option-input"
							   id="code"
							   name="plan_option"
							   value="code"
							   type="radio"
							   {{ old('plan_option') == 'code' ? 'checked="checked"' : '' }}>
						<label for="code" class="card plan-option-label">
							<div class="card-content">
								<h3 class="plan-option">{{ $plan->code_text }}</h3>
							</div>
						</label>
						<p>
							{!! $plan->account_description_text !!}
						</p>
					</div>
				</div>
			</div>
			<div class="col-lg-12 text-center checkout-section">
		        <h3 class="title-small">{{ $plan->payment_text }}</h3>
		        <div class="card">
		            <div class="card-content text-left">
		                <div class="form-group">
		                    <label for="">{{ $plan->email_text }}</label>
		                    <input required class="form-control" type="email" name="email" value="{{ old('email') }}">
		                    @if ($errors->has('email'))
			                    <span class="text-danger">
			                    	<strong>{{ $errors->first('email') }}</strong>
			                    </span>
		                    @endif
		                </div>
		                <div class="form-group">
		                    <label for="">{{ $plan->confirm_email_text }}</label>
		                    <input autocomplete="off" required class="form-control" type="email" name="email_confirmation">
		                </div>
		                <payment stripe-key="{{ setting('site.stripe_public_key') }}" label="{{ $plan->card_number_text }}"></payment>
		                @if ( session()->has('cardError') )
							<span class="text-danger">
								<strong>{{ session()->get('cardError') }}</strong>
							</span>
						@endif
		                @if ($errors->has('stripeToken'))
							<span class="text-danger">
								<strong>{{ $errors->first('stripeToken') }}</strong>
							</span>
						@endif
						<div class="form-group">
				            <input required id="accept" name="accept" type="checkbox">
				            <label for="accept">{!! $plan->accept_terms_text !!}</label>
				            @if ($errors->has('accept'))
								<span class="text-danger">
									<strong>{{ $errors->first('accept') }}</strong>
								</span>
							@endif
				        </div>
		                <input id="complete-order" class="btn btn-block btn-gradient" type="submit" value="{{ $plan->payment_button_text }}">
		            </div>
		        </div>
		    </div>
		</form>
	</div>
</div>
@else
<div class="row justify-content-lg-center">
	<div class="col-lg-6">
		<h3>Just nu kan man inte köpa tillgång till teoritester</h3>
	</div>
</div>
@endif

@stop

@section('javascript')
<script src="https://js.stripe.com/v3/"></script>

@stop