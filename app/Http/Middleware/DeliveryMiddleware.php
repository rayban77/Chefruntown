<?php

namespace App\Http\Middleware;

use App\Traits\Methods;
use Closure;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Session;

class DeliveryMiddleware
{
    use Methods;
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
            $user = auth()->user();
            if(!$this->deliveryAgentRule($user)){
                Session::flash('error_msg','Acess Denied!...Delivery Agents only!');
                return redirect()->route('home');
            }
        }
        else{
            return redirect('/login');
        }

        return $next($request);
    }
}
