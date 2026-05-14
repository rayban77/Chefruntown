<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Support\Facades\Session;
use Auth;

class ChefMiddleware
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
            if(!userRole('CHEF')){
                Session::flash('error_msg','Acess Denied!...Chefs only!');
                return redirect()->route('home');
            }
        }
        else{
            return redirect('/login');
        }

        return $next($request);
    }
}
