<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Support\Facades\Session;
use Auth;

class UserMiddleware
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
        if(Auth::check()){
            $user = Auth::User();
            if($user->role != 'USER'){
                Session::flash('error_msg','Acess Denied!...Users only!');
                return redirect('user/home');
            }
        }
        else{
            return redirect('/login');
        }

        return $next($request);
    }
}
