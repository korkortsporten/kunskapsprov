<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class Quiz extends Model
{
    protected $table = 'quiz';

    public function questions()
    {
    	return $this->hasMany('App\Question');
    }

    public function questionCount()
	{
    	return $this->hasOne('App\Question')
		    ->selectRaw('quiz_id, count(*) as count')
		    ->groupBy('quiz_id');
	}

    public function question()
    {
        return $this->hasOne('App\Question');
    }

    public function language() {
    	return $this->belongsTo('App\Language');
    }
}
