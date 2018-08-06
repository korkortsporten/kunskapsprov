<?php

namespace App\Http\Controllers;

use App\Quiz;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class DemoController extends Controller
{
	public function __construct()
	{
		$this->middleware('guest');
	}

    public function index()
    {
    	$quizzes = Quiz::where('free', 1)->where('visible', 1)->with('questionCount')->get();
    	//dd($quizzes[0]);
    	return view('demo.index')->withQuizzes($quizzes);
    }
}
