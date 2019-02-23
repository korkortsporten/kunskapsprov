<?php

namespace App\Http\Controllers;

use App\Level;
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
    	$quizzes = Quiz::where('free', 1)->where('visible', 1)->withCount('questions')->get();
    	return view('demo.index')->withQuizzes($quizzes);
    }
}
