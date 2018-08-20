<?php

namespace App\Http\Controllers;

use App\Language;
use App\Plan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class HomeController extends Controller
{
    /**
     * Create a new controller instance.
     *
     * @return void
     */
    public function __construct()
    {
        //$this->middleware('auth');
    }

    /**
     * Show the application dashboard.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        if(Auth::check()) {
            return redirect(route('quiz.index'));
        }
        return redirect(route('buy'));
        
        $plans = Plan::all();
        return view('home.index')->withPlans($plans);
    }

    public function privacyPolicy()
    {
        return view('home.privacy-policy');
    }

    public function buy()
    {
        $languageId = request()->get('language');
        $plans = Plan::where('language_id', $languageId)->get();
        $languages = Language::all();
        return view('home.buy')->withPlans($plans)->withLanguages($languages);
    }
}
