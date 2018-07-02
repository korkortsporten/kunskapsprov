<?php

namespace App\Http\Controllers;


use App\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class UserController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        return view('user.index')->withUser(Auth::user());
    }

    public function security()
    {
        return view('user.security')->withUser(Auth::user());
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        //
    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {
        //
    }

    public function editPassword(Request $request)
    {
        
        $this->validate($request, [
            'password' => 'required|confirmed|min:6',
        ], [
            'password.required' => 'Lösenord måste anges',
            'password.confirmed' => 'Lösenorden matchar inte varandra',
            'password.min' => 'Lösenordet måste vara minst :min tecken',
        ]);
        if( !Hash::check($request->old_password, Auth::user()->password) ) {
            return redirect(route('account.security'))->withInput()->with('oldPasswordError', 'Fel lösenord');
        }
        
        $user = User::find(Auth::user()->id);
        $user->password = Hash::make($request->password);
        $user->save();

        return redirect(route('account.security'))->with('success', 'Lösenord ändrat!');;
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy(Request $request)
    {
        if( Hash::check($request->password, Auth::user()->password) && $request->email == Auth::user()->email ) {
            Auth::user()->delete();
            return redirect('/');
        } else {
            $error = 'Fel kontouppgifter';
            return redirect(route('account.index'))->with('error', $error);
        }
        
    }
}
