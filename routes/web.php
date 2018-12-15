<?php

Auth::routes();

Route::get('/register', function() {
    abort(404);
});

Route::get('/', 'HomeController@index')->name('index');

Route::prefix('demo/teoritester')->group(function () {
    Route::get('/', 'DemoController@index')->name('demo.index');
});

Route::middleware(['auth', 'QuizAccess'])->prefix('teoritester')->group(function () {
    Route::get('/', 'QuizController@index')->name('quiz.index');
    Route::get('/get', 'QuizController@getQuizzes');
});

Route::middleware('QuizAccess')->prefix('teoritester')->group(function () {
    Route::post('/start-quiz', 'QuizController@start');
    Route::get('/{slug}/{id?}', 'QuizController@show')->name('quiz.show');
    Route::post('/store', 'QuizController@store');
    Route::post('/store-mark', 'QuizController@storeMark');
    Route::post('/done', 'QuizController@done');
});


// Results
Route::middleware(['auth', 'QuizAccess'])->prefix('resultat')->group(function () {
    Route::get('/', 'ResultController@index')->name('result.index');
    Route::post('/{id}/destroy', 'ResultController@destroy')->name('result.destroy');
});

Route::middleware('QuizAccess')->prefix('resultat')->group(function () {
    Route::get('/{id}', 'ResultController@show')->name('result.show');
});

// Checkout
Route::middleware('QuizAccess')->prefix('checkout')->group(function () {
    Route::get('/tack', 'CheckoutController@complete')->name('checkout.complete');
    Route::get('/{slug}', 'CheckoutController@index')->name('checkout.index');
    Route::post('/purchase', 'CheckoutController@purchase')->name('checkout.purchase');
});

Route::get('/aktivera', 'Auth\RegisterController@activate')->name('activate');
Route::post('/aktivera', 'Auth\RegisterController@activateSubmit')->name('activate.submit');
Route::get('/kop', 'HomeController@buy')->name('buy');
Route::get('/kontakt', 'HomeController@contact')->name('contact');
Route::post('/kontakt', 'HomeController@contactPost')->name('contact.post');

Route::middleware(['auth', 'QuizAccess'])->prefix('konto')->group(function () {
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


Route::get('/villkor', 'HomeController@privacyPolicy')->name('legal');

// teoritester Admin
Route::post('/admin/teoritester/image/destroy', 'voyager\QuizController@destroyQuestionImage')->name('destroy.quiz.question.image');
Route::post('/admin/teoritester/quiz/image/destroy', 'voyager\QuizController@destroyQuizImage')->name('destroy.quiz.image');
Route::post('/admin/teoritester/quiz/validateslug', 'voyager\QuizController@validateSlug')->name('destroy.validate.slug');

// Backup
Route::get('/admin/backup', 'voyager\BackupController@backup')->name('backup');