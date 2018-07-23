<?php

namespace App;

use Illuminate\Notifications\Notifiable;
use Illuminate\Foundation\Auth\User as Authenticatable;

class User extends \TCG\Voyager\Models\User
{
    use Notifiable;

    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    protected $fillable = [
        'name', 'email', 'password',
    ];

    /**
     * The attributes that should be hidden for arrays.
     *
     * @var array
     */
    protected $hidden = [
        'password', 'remember_token',
    ];

    public function subscription()
    {
        return $this->hasOne('App\Subscription')->orderBy('created_at', 'desc');
    }

    public function subscriptions()
    {
        return $this->hasMany('App\Subscription');
    }

    public function access()
    {
        $expiration = $this->end;
        if(!$expiration) {return true;}

        date_default_timezone_set("Europe/Stockholm");
        $now = date('Y-m-d H:i:s');
        if($expiration > $now) {
            return true;
        }
        return false;
    }
}
