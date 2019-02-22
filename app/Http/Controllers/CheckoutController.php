<?php

namespace App\Http\Controllers;

use App\Code;
use App\Mail\Error;
use App\Mail\OrderComplete;
use App\Plan;
use App\Rules\PlanOption;
use App\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;

class CheckoutController extends Controller
{
    public function index($slug)
    {
    	$plan = Plan::where('slug', $slug)->first();
    	return view('checkout.index')->withPlan($plan);
    }

    public function purchase( Request $request )
    {

        // Validate form
        $plan_option = $request->plan_option;
        if($plan_option == 'account') {
            $request->validate([
                'email' => 'unique:users',
            ], [
                'email.unique' => 'E-postadressen används redan av en användare',
            ]);
        }

        $request->validate([
            'email' => 'required|email|confirmed|max:250',
            'stripeToken' => 'required',
            'accept' => 'required|accepted',
            'plan_id' => 'required|exists:plans,id',
            'plan_option' => ['required', new PlanOption]
        ], [
            // Email
            'email.required' => 'E-postadress måste anges',
            'email.email' => 'E-postadressen är inte godkänd',
            'email.confirmed' => 'E-postadresserna är inte samma',
            // Stripe token
            'stripeToken.required' => 'Något gick fel. Testa ange kortinformationen igen',
            // Accept
            'accept.required' => 'Du måste acceptera användarvillkoren för att gå vidare',
            'accept.accepted' => 'Du måste acceptera användarvillkoren för att gå vidare',
            // plan id
            'plan_id.required' => 'Ingen plan har angetts',
            'plan_id.exists' => 'Planen hittades inte. Testa ladda om sidan',
            // plan option
            'plan_option.required' => 'Får inte vara tom'
        ]);

        date_default_timezone_set("Europe/Stockholm");
        \Stripe\Stripe::setApiKey(setting('site.stripe_secret_key'));

        $plan_id = $request->plan_id;
        $email = $request->email;
        $accept = $request->accept;
        $token = $request->stripeToken;

        $plan = Plan::find($plan_id);
        $days = $plan->expiration;
        $timestamp = strtotime("+".$days." Days");
        $end = date('Y-m-d H:i:s', $timestamp);


        try {
            $charge = \Stripe\Charge::create([
                'amount' => \bcmul($plan->price, 100),
                'currency' => 'sek',
                'description' => $days.'-Dagars teoritesttillgång',
                'source' => $token,
                'receipt_email' => $email,
                'metadata' => [
                    'Plannamn' => $plan->name,
                    'Plan id' => $plan->id,
                    'Konto eller aktiveringskod' => $plan_option,
                    'Email' => $email,
                ],
            ]);

            $user = null;
            $code = null;
            if($plan_option == 'account') {
                $user = new User;
                $user->email = $email;
                $generatedPassword = $this->randomPassword(14);
                $user->password = Hash::make($generatedPassword);
                $user->end = $end;
                $user->paygate = 'stripe';
                $user->stripe_payment_id = $charge->id;
                $user->language = $plan->language->code;
                $user->save();

                $user->passwordClear = $generatedPassword;
            } else if($plan_option == 'code') {
                $codeExists = true;
                while($codeExists) {
                    $generatedCode = $this->randomCode(10);
                    $codeExists = Code::where('code', $generatedCode)->exists();
                }

                $code = new Code;
                $code->plan_id = $plan->id;
                $code->expiration = $days;
                $code->paygate = 'stripe';
                $code->stripe_payment_id = $charge->id;
                $code->code = $generatedCode;
                $code->language = $plan->language->code;
                $code->save();
            }
            $order = ['account' => $user, 'code' => $code, 'days' => $days];
            
            // Send email
            Mail::to($email)->send(new OrderComplete($order));

            if($order['account']) {
                $type = 'account';
            } else {
                $type = 'code';
            }

            $request->session()->flash('orderComplete', ['type' => $type, 'email' => $email]);
            return redirect( route('checkout.complete') );

        } catch (\Stripe\Error\RateLimit $e) {
            $request->session()->flash('cardError', 'Det sker många transaktioner just nu. Försök igen om några minuter');
            return back()->withInput();
        } catch (\Stripe\Error\ApiConnection $e) {
            $request->session()->flash('cardError', 'Våran betalningstjänst kan inte genomföra betalningen just nu. Försök igen om några minuter');
            return back()->withInput();
        } catch (\Stripe\Error\Authentication $e) {

            // Send email to admin
            $adminEmail = setting('site.email');
            if(filter_var($adminEmail, FILTER_VALIDATE_EMAIL)) {
                Mail::to($adminEmail)->send(new Error());
            }

            $request->session()->flash('cardError', 'Just nu fungerar inte detta betalsätt. Försök igen lite senare');
            return back()->withInput();
        } catch(\Stripe\Error\Base $e) {
            $request->session()->flash('cardError', $e->getMessage());
            return back()->withInput();
        } catch (\Exception $e) {
            return view('errors.checkout-error');
        }


    }

    private function randomCode($length)
    {
        $alphabet = 'ABCDEFGHIJKLMNOPQRSTUVWXYZ1234567890';
        $pass = array(); //remember to declare $pass as an array
        $alphaLength = strlen($alphabet) - 1; //put the length -1 in cache
        for ($i = 0; $i < $length; $i++) {
            $n = rand(0, $alphaLength);
            $pass[] = $alphabet[$n];
        }
        return implode($pass); //turn the array into a string
    }

    private function randomPassword($length) {
        $alphabet = 'abcdefghijklmnopqrstuvwxyzABCDEFGHIJKLMNOPQRSTUVWXYZ1234567890';
        $pass = array(); //remember to declare $pass as an array
        $alphaLength = strlen($alphabet) - 1; //put the length -1 in cache
        for ($i = 0; $i < $length; $i++) {
            $n = rand(0, $alphaLength);
            $pass[] = $alphabet[$n];
        }
        return implode($pass); //turn the array into a string
    }

    public function complete()
    {
        if(!session()->has('orderComplete')) {
            return redirect('/');
        }
        return view('checkout.complete');
    }
}
