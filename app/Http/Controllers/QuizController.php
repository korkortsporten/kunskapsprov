<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;
use App\Quiz;
use App\Question;
use App\Language;
use App\QuizResult;
use App\Answer;

class QuizController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        return view('quiz.index');
    }

    public function getQuizzes( Request $request )
    {
        $languages = Language::orderBy('updated_at', 'desc')->with('quizzes.questionCount')->get();
        return response($languages, 200);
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

    public function start( Request $request )
    {
        $quiz = Quiz::where('slug', $request->slug)->with('question.options', 'questionCount')->first();
        $slug = $request->slug;
        $language = Language::whereHas('quizzes', function($query) use ($slug) {
            $query->where('slug', $slug);
        })->get();

        $quizResult = new QuizResult;
        $quizResult->user_id = Auth::user()->id;
        $quizResult->quiz_id = $quiz->id;
        $quizResult->time = $quiz->time;
        $quizResult->save();
        
        return response(['quiz' => $quiz, 'quizResult' => $quizResult->id, 'language' => $language], 200);
    }

    public function store(Request $request)
    {
        // Store value
        $quizResult = QuizResult::find($request->result_id);
        $quizResult->time = $request->time;

        $answer = new Answer;
        $answer->quiz_result_id = $request->result_id;
        $answer->option_id = $request->input;
        $answer->save();
        
        //Find next question
        $nextQuestion = Question::where('id', '>', $request->question_id)
            ->where('quiz_id', $request->quiz_id)
            ->with('options')
            ->first();

        if( !$nextQuestion ) {
            $quizResult->complete = 1;
            $quizResult->save();
            return response('Testet slut', 204);
        }
        $quizResult->save();

        return response($nextQuestion, 200);
    }

    public function done(Request $request)
    {
        $quizResult = QuizResult::find($request->result_id);
        $quizResult->time = $request->time;
        $quizResult->complete = 1;
        $quizResult->save();
        return response('done', 200);
    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show($slug)
    {
        $quiz = Quiz::where('slug', $slug)->first();
        if($quiz) {
            return view('quiz.quiz')->withQuiz($quiz->title);
        }
        abort(404);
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
        //
    }
}
