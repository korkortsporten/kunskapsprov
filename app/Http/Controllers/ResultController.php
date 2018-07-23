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
        //$quizResults = QuizResult::where('user_id', Auth::user()->id)->orderBy('updated_at', 'desc')->paginate(14);
        //$quizResults = QuizResult::where('complete', 1)->where('user_id', Auth::user()->id)->orderBy('updated_at', 'desc')->paginate(14);
        $quizResults = QuizResult::where('complete', 1)->where('user_id', Auth::user()->id)->orderBy('updated_at', 'desc')->paginate(14);
        return view('result.index')->withResults($quizResults);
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
