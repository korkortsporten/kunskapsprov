<?php

namespace App\Http\Controllers;

use App\Language;
use App\QuizResult;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ResultController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $quizResults = QuizResult::where('complete', 1)->where('user_id', Auth::user()->id)->orderBy('updated_at', 'desc')->paginate(14);
        return view('result.index')->withResults($quizResults);
    }

    public function show($id)
    {
        if(Auth::user()) {
            $result = QuizResult::where('id', $id)->where('user_id', Auth::user()->id)->first();
        } else {
            $result = QuizResult::where('id', $id)->where('user_id', null)->first();
        }
        if(!isset($result)) { abort(404); }

        $id = $result->quiz->id;
        $language = Language::whereHas('quizzes', function($query) use ($id) {
            $query->where('id', $id);
        })->first();

        return view('result.show')->withResult($result)->withLanguage($language);
    }

    public function destroy($id)
    {
        if(!Auth::user()) {
            abort(404);
        }
        $result = QuizResult::where('user_id', Auth::user()->id)->where('id', $id)->first();
        $result->delete();
        return redirect(route('result.index'));
    }
}
