<?php

namespace App\Http\Controllers\Auth;

use App\Code;
use App\Http\Controllers\Controller;
use App\Rules\CodeValid;
use App\User;
use Illuminate\Foundation\Auth\RegistersUsers;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;

class RegisterController extends Controller
{
    /*
    |--------------------------------------------------------------------------
    | Register Controller
    |--------------------------------------------------------------------------
    |
    | This controller handles the registration of new users as well as their
    | validation and creation. By default this controller uses a trait to
    | provide this functionality without requiring any additional code.
    |
    */

    use RegistersUsers;

    /**
     * Where to redirect users after registration.
     *
     * @var string
     */
    protected $redirectTo = '/teoritester';

    /**
     * Create a new controller instance.
     *
     * @return void
     */
    public function __construct()
    {
        //abort(404);
        $this->middleware('guest');
    }

    public function register()
    {
        abort(404);
    }

    public function activate()
    {
        return view('auth.activate');
    }

    public function activateSubmit(Request $request)
    {
        $this->validator($request->all())->validate();
        
        // Get code info
        $code = Code::where('code', $request->code)->where('active', 1)->first();

        // Get end date
        date_default_timezone_set("Europe/Stockholm");
        $days = $code->expiration;
        $timestamp = strtotime("+".$days." Days");
        $end = date('Y-m-d H:i:s', $timestamp);

        // Create User
        $user = new User;
        $user->email = $request->email;
        $user->password = Hash::make($request->password);
        $user->end = $end;
        $user->paygate = $code->paygate;
        $user->stripe_payment_id = $code->stripe_payment_id;
        $user->language = $code->language;
        $user->save();

        $code->active = 0;
        $code->save();

        $this->guard()->login($user);

        return $this->registered($request, $user)
                        ?: redirect($this->redirectPath());
    }

    /**
     * Get a validator for an incoming registration request.
     *
     * @param  array  $data
     * @return \Illuminate\Contracts\Validation\Validator
     */
    protected function validator(array $data)
    {
        return Validator::make($data, [
            'code' => ['bail', 'required', new CodeValid],
            'email' => 'required|string|email|max:255|unique:users',
            'password' => 'required|string|min:6|confirmed',
        ], [
            // Code
            'code.required' => 'Du måste ange en aktiveringskod',
            'code.exists' => 'Kunde inte hitta den angivna aktiveringskoden',
            // Email
            'email.required' => 'E-postadress måste anges',
            'email.string' => 'E-postadressen är inte godkänd',
            'email.email' => 'E-postadressen är inte godkänd',
            'email.max' => 'E-postadressen får inte vara längre än :max tecken',
            'email.unique' => 'Det finns redan en användare med denna E-postadress',
            // Password
            'password.required' => 'Lösenord måste anges',
            'password.string' => 'Lösenordet är inte godkänt',
            'password.min' => 'Lösenordet måste vara längre än :min tecken',
            'password.confirmed' => 'Lösenorden är inte samma',
        ]);
    }

    /**
     * Create a new user instance after a valid registration.
     *
     * @param  array  $data
     * @return \App\User
     */
    protected function create(array $data)
    {
        // return User::create([
        //     'name' => '',//$data['name'],
        //     'email' => $data['email'],
        //     'password' => Hash::make($data['password']),
        // ]);
    }
}
