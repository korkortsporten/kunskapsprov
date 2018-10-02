<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class Language extends Model
{
    public function quizzes()
    {
    	return $this->hasMany('App\Quiz');
    }

    public function translations()
    {
    	return $this->hasMany('App\Translation', 'foreign_key', 'id');
    }

    public function getString($string, $fallback)
    {
    	$column = $this->translations()->where('column_name', $string)->first();
    	return $column && strlen($column->value) ? $column->value : $fallback;
    }
}
