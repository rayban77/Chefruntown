<?php

namespace App\Http\Controllers;

use App\User;
use App\Models\Chef;
use Illuminate\Http\Request;
use Auth;
use Illuminate\Support\Facades\Session;

class HomeController extends Controller
{
    /**
     * Create a new controller instance.
     *
     * @return void
     */
    public function __construct()
    {
        $this->middleware(['auth', 'verified', 'active_user']);
    }

    /**
     * Show the application dashboard.
     *
     * @return \Illuminate\Contracts\Support\Renderable
     */
    public function index()
    {
        if(userRole('USER')){
            return redirect()->route('user.dashboard');
        }

        if(userRole('ADMIN')){
            return redirect('/admin/dashboard');
        }

        if(userRole('CHEF')){
            return redirect('chef/dashboard');
        }

        if (userRole('DELIVERY')) {
            return redirect('agent/dashboard');
        }

        return redirect()->route('homepage');
    }

    public function logout(){
        Auth::logout();

        alert()->success('You have been logged out.', 'Good bye!');
        return redirect()->route('login');
    }

}
