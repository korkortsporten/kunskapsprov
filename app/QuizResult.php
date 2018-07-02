<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class QuizResult extends Model
{
    public function answers()
    {
    	return $this->hasMany('App\Answer');
    }

    public function quiz()
    {
    	return $this->belongsTo('App\Quiz');
    }

    public function correctCount()
    {
    	$count = 0;
    	foreach ($this->answers as $answer) {
            if( $answer->option_id ) {
                if( $answer->option->correct ) { $count++; }
            }
    	}
    	return $count;
    }

    public function incorrectCount()
    {
    	$count = 0;
    	foreach ($this->answers as $answer) {
            if( $answer->option_id ) {
    		  if( !$answer->option->correct ) { $count++; }
            }
    	}
    	return $count;
    }
}
