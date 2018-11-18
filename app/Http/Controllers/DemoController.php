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
        $levels = Level::has('quizzes')->where('active', 1)->with(['quizzes' => function($query) {
            $query->where('free', 1);
            $query->with(['language.translations']);
            $query->withCount('questions');
        }])->get();
        // $quizzes = Quiz::where('free', 1)->whete('level_id', null)->where('visible', 1)->withCount('question')->get();
    	$quizzes = Quiz::where('free', 1)->where('visible', 1)->withCount('questions')->get();
    	return view('demo.index')->withLevels($levels)->withQuizzes($quizzes);
    }
}
