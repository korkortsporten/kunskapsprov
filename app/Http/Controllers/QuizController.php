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
        return view('quiz.index');
    }

    public function getQuizzes( Request $request )
    {
        $startedQuizzes = QuizResult::where('complete', 0)->where('user_id', Auth::user()->id)->select('id', 'quiz_id')->get();

        if($startedQuizzes) {
            $startedQuizzes->load('quiz:id,title,slug');
        }

        $languages = Language::orderBy('updated_at', 'desc')->select('id', 'image', 'language')->with('quizzes.questionCount')->get();
        return response(['languages' => $languages, 'startedQuizzes' => $startedQuizzes], 200);
    }

    public function start( Request $request )
    {
        $resultId = $request->resultId;
        $slug = $request->slug;

        $language = Language::whereHas('quizzes', function($query) use ($slug) {
            $query->where('slug', $slug);
        })->first();


        if($resultId) {
            $quiz = QuizResult::where('id', $resultId)->where('complete', 0)->where('user_id', Auth::user()->id)->first();
            if(!$quiz) {
                return response('huh', 401);
            }
            $quiz->load('answers','quiz.questions.options')->get();
            return response(['resume' => 1, 'result' => $quiz, 'language' => $language, 'quizResultId' => $resultId], 200);
        }

        $quiz = Quiz::where('slug', $slug)->with('questions.options')->first();

        $quizResult = new QuizResult;
        $quizResult->user_id = Auth::user()->id;
        $quizResult->quiz_id = $quiz->id;
        $quizResult->time = $quiz->time;
        $quizResult->save();

        return response(['quiz' => $quiz, 'language' => $language, 'quizResultId' => $quizResult->id], 200);
    }

    public function storeMark( Request $request )
    {
        $answer = Answer::where('quiz_result_id', $request->resultId)->where('question_id', $request->questionId)->first();
        if($answer) {
            $answer->marked = $request->value;
            $answer->save();
        } else {
            $answer = new Answer;
            $answer->quiz_result_id = $request->resultId;
            $answer->question_id = $request->questionId;
            $answer->option_id = null;
            $answer->marked = $request->value;
            $answer->save();
        }
        return response('saved', 200);
    }

    public function store(Request $request)
    {
        // Store Quiz Result
        $quizResult = QuizResult::find($request->resultId);
        $quizResult->time = $request->time;
        $quizResult->save();

        // Store Answer
        $answer = Answer::where('quiz_result_id', $request->resultId)->where('question_id', $request->questionId)->first();
        if($answer) {
            $answer->option_id = $request->optionId;
            $answer->save();
        } else {
            $answer = new Answer;
            $answer->quiz_result_id = $request->resultId;
            $answer->question_id = $request->questionId;
            $answer->option_id = $request->optionId;
            $answer->save();
        }
        return response('Stored', 200);
    }

    public function done(Request $request)
    {
        $quizResult = QuizResult::find($request->resultId);
        $quizResult->time = $request->time;
        $quizResult->complete = 1;
        $quizResult->save();
        return response($request->time, 200);
    }

    public function show($slug, $resultId = null)
    {
        $quiz = Quiz::where('slug', $slug)->first();

        if(!$quiz) {
            abort(404);
        }

        if(!$resultId) {

            $oldQuizResults = QuizResult::where('quiz_id', $quiz->id)->where('complete', 0)->where('user_id', Auth::user()->id);
            if($oldQuizResults) {
                $oldQuizResults->delete();
            }

            $quizResult = new QuizResult;
            $quizResult->user_id = Auth::user()->id;
            $quizResult->quiz_id = $quiz->id;
            $quizResult->time = $quiz->time;
            $quizResult->save();
            return redirect( route('quiz.show', ['slug' => $slug, 'id' => $quizResult->id]) );
        }

        if($resultId) {
            $quiz = QuizResult::where('id', $resultId)->where('complete', 0)->where('user_id', Auth::user()->id)->first();
            if(!$quiz) {
                return redirect(route('quiz.show', $slug));
            }
        }

        return view('quiz.quiz')->withQuiz($quiz->title);
    }
}
