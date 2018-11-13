<?php

namespace App\Http\Controllers;

use App\Answer;
use App\Language;
use App\Level;
use App\Question;
use App\Quiz;
use App\QuizResult;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class QuizController extends Controller
{
    public function index()
    {
        // dd(Level::with(['quizzes' => function($query) {
        //     $query->where('language_id', 1);
        // }])->get());
        // dd(Quiz::where('visible', 1)->get());
        return view('quiz.index');
    }

    public function getQuizzes( Request $request )
    {
        $startedQuizzes = QuizResult::where('complete', 0)->where('user_id', Auth::user()->id)->select('id', 'quiz_id')->get();

        if($startedQuizzes) {
            $startedQuizzes->load('quiz:id,title,slug');
        }

        $languages = Language::orderBy('updated_at', 'desc')->select('id', 'image', 'language')->with(['quizzes' => function($query) {
            $query->where('visible', 1);
        }, 'quizzes.questionCount' ])->get();

        if(Auth::user()->language) {
            $language = Language::where('code', Auth::user()->language)->first();
            if($language->quizzes->count()) {
                $levels = Level::has('quizzes')->where('active', 1)->with(['quizzes' => function($query) use($language) {
                    $query->where('language_id', $language->id);
                    $query->with(['language.translations']);
                    $query->withCount('questions');
                }])->get();
                $quizzes = Quiz::where('level_id', null)->where('language_id', $language->id)->where('visible', 1)->withCount('questions')->with('language.translations')->get();
            } else {
                $quizzes = [];
            }
        } else {
            $levels = Level::has('quizzes')->where('active', 1)->with(['quizzes' => function($query) {
                $query->with(['language.translations']);
                $query->withCount('questions');
            }])->get();
            
            $quizzes = Quiz::where('visible', 1)->where('level_id', null)->withCount('questions')->with(['language.translations'])->get();
        }
        
        return response(['quizzes' => $quizzes, 'startedQuizzes' => $startedQuizzes, 'levels' => $levels], 200);
    }

    public function start( Request $request )
    {
        $resultId = $request->resultId;
        $slug = $request->slug;

        $language = Language::whereHas('quizzes', function($query) use ($slug) {
            $query->where('slug', $slug);
        })->first();

        $language->load('translations');

        if(Auth::guest()) {
            $quiz = QuizResult::where('id', $resultId)->where('complete', 0)->where('user_id', null)->first();
            if(!$quiz) {
                if(!$quiz->free) {
                    return response('huh', 401);
                }
                return response('huh', 401);
            }
            $quiz->load('answers','quiz.questions.options')->get();
            return response(['resume' => 1, 'result' => $quiz, 'language' => $language, 'quizResultId' => $resultId], 200);
        }

        $quiz = QuizResult::where('id', $resultId)->where('complete', 0)->where('user_id', Auth::user()->id)->first();
        if(!$quiz) {
            return response('huh', 401);
        }
        $quiz->load('answers','quiz.questions.options')->get();
        return response(['resume' => 1, 'result' => $quiz, 'language' => $language, 'quizResultId' => $resultId], 200);
    }

    public function storeMark( Request $request )
    {
        if(Auth::user()) {
            $quizResult = QuizResult::where('id', $request->resultId)->where('user_id', Auth::user()->id)->first();
        } else {
            $quizResult = QuizResult::where('id', $request->resultId)->where('user_id', null)->first();
        }
        
        $quizResult->time = $request->time;
        $quizResult->save();

        $answer = Answer::where('quiz_result_id', $quizResult->id)->where('question_id', $request->questionId)->first();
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
        if(Auth::user()) {
            $quizResult = QuizResult::where('id', $request->resultId)->where('user_id', Auth::user()->id)->first();
        } else {
            $quizResult = QuizResult::where('id', $request->resultId)->where('user_id', null)->first();
        }
        $quizResult->time = $request->time;
        $quizResult->save();

        // Store Answer
        $answer = Answer::where('quiz_result_id', $quizResult->id)->where('question_id', $request->questionId)->first();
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
        //$quizResult = QuizResult::find($request->resultId);
        if(Auth::user()) {
            $quizResult = QuizResult::where('id', $request->resultId)->where('user_id', Auth::user()->id)->first();
        } else {
            $quizResult = QuizResult::where('id', $request->resultId)->where('user_id', null)->first();
        }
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

        // If demo
        if(Auth::guest()) {
            if(!$quiz->free) {
                abort(404);
            }

            if(!$resultId) {
                $quizResult = new QuizResult;
                $quizResult->user_id = null;
                $quizResult->quiz_id = $quiz->id;
                $quizResult->time = $quiz->time;
                $quizResult->save();
                return redirect( route('quiz.show', ['slug' => $slug, 'id' => $quizResult->id]) );
            }

            $quiz = QuizResult::where('id', $resultId)->where('complete', 0)->where('user_id', null)->first();

            if(!$quiz) {
                return redirect(route('quiz.show', $slug));
            }

            return view('quiz.quiz')->withQuiz($quiz->title);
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
