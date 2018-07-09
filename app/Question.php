<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class Question extends Model
{
    public function options()
    {
    	return $this->hasMany('App\Option');
    }

    public function answer($id, $array)
    {
    	foreach($array as $i => $answer) {
    		if ($id == $answer->question_id) {
    			return $i;
    		}
    	}
    }

    public function quiz()
    {
    	return $this->belongsTo('App\Quiz');
    }
}
