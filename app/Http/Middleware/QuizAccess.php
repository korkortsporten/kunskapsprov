<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Support\Facades\Auth;

class QuizAccess
{
    /**
     * Handle an incoming request.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \Closure  $next
     * @return mixed
     */
    public function handle($request, Closure $next)
    {
        if(!Auth::user()) {
            return $next($request);
        }

        // Does not have access
        if(!Auth::user()->access()) {
            Auth::user()->delete();
            session()->flash('warning', 'Din period har tagit slut');
            return redirect('/kop');
        }

        return $next($request);
    }
}
