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
        $questions = Quiz::where('slug', 'test1')->with('questions.options', 'questionCount')->first();
        //dd($questions);
        return view('quiz.index');
    }

    public function getQuizzes( Request $request )
    {
        $languages = Language::orderBy('updated_at', 'desc')->with('quizzes.questionCount')->get();
        return response($languages, 200);
    }

    public function start( Request $request )
    {
        $slug = $request->slug;
        $language = Language::whereHas('quizzes', function($query) use ($slug) {
            $query->where('slug', $slug);
        })->first();

        $quiz = Quiz::where('slug', $slug)->with('questions.options')->first();

        // $quizResult = new QuizResult;
        // $quizResult->user_id = Auth::user()->id;
        // $quizResult->quiz_id = $quiz->id;
        // $quizResult->time = $quiz->time;
        // $quizResult->save();

        return response(['quiz' => $quiz, 'language' => $language/*, 'quizResultId' => $quizResult->id*/], 200);
        

        // Old
        $quiz = Quiz::where('slug', $request->slug)->with('question.options', 'questionCount')->first();
        $slug = $request->slug;
        

        // $quizResult = new QuizResult;
        // $quizResult->user_id = Auth::user()->id;
        // $quizResult->quiz_id = $quiz->id;
        // $quizResult->time = $quiz->time;
        // $quizResult->save();
        
        return response(['quiz' => $quiz, 'quizResult' => $quizResult->id, 'language' => $language], 200);
    }

    public function store(Request $request)
    {
        // Store Quiz Result
        $quizResult = QuizResult::find($request->resultId);
        $quizResult->time = $request->time;
        $quizResult->save();

        // Store Answer
        $answer = new Answer;
        $answer->quiz_result_id = $request->resultId;
        $answer->question_id = $reuqest->questionId;
        $answer->option_id = $request->optionId;
        $answer->save();
        
        //Find next question
        // $nextQuestion = Question::where('id', '>', $request->question_id)
        //     ->where('quiz_id', $request->quiz_id)
        //     ->with('options')
        //     ->first();

        // if( !$nextQuestion ) {
        //     $quizResult->complete = 1;
        //     $quizResult->save();
        //     return response('Testet slut', 204);
        // }
        // $quizResult->save();

        return response('Stored', 200);
    }

    public function done(Request $request)
    {
        $quizResult = QuizResult::find($request->resultId);
        $quizResult->time = $request->time;
        $quizResult->complete = 1;
        $quizResult->save();
        return response('done', 200);
    }

    public function show($slug)
    {
        $quiz = Quiz::where('slug', $slug)->first();
        if($quiz) {
            return view('quiz.quiz')->withQuiz($quiz->title);
        }
        abort(404);
    }
}
