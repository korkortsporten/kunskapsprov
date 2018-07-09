<?php

Route::get('/', function () {
    return view('welcome');
});

Auth::routes();

Route::get('/', 'HomeController@index')->name('index');

Route::middleware('auth')->prefix('teoritester')->group(function () {
    Route::get('/', 'QuizController@index')->name('quiz.index');
    Route::get('/get', 'QuizController@getQuizzes');
    Route::post('/start-quiz', 'QuizController@start');
    Route::get('/{slug}/{id?}', 'QuizController@show')->name('quiz.show');
    Route::post('/store', 'QuizController@store');
    Route::post('/store-mark', 'QuizController@storeMark');
    Route::post('/done', 'QuizController@done');
});

Route::middleware('auth')->prefix('resultat')->group(function () {
    Route::get('/', 'ResultController@index')->name('result.index');
    Route::get('/{id}', 'ResultController@show')->name('result.show');
});

Route::middleware('auth')->prefix('konto')->group(function () {
    Route::get('/', 'UserController@index')->name('account.index');
    Route::post('/destroy', 'UserController@destroy')->name('account.destroy');
    Route::get('/säkerhet', 'UserController@security')->name('account.security');
    Route::post('/edit/password', 'UserController@editPassword')->name('account.edit.password');
});

Route::get('/home', function() {
	return redirect('/teoritester');
});


Route::group(['prefix' => 'admin'], function () {
    Voyager::routes();
});


Route::get('/integritet', 'HomeController@privacyPolicy')->name('privacy-policy');