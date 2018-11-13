<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class Level extends Model
{
    public function quizzes()
    {
    	return $this->hasMany('App\Quiz');
    }
}
