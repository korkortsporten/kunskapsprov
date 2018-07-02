<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class Answer extends Model
{
    public function option()
    {
    	return $this->belongsTo('App\Option');
    }
}
