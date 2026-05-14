<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Validator,Redirect,Response,File;
use Socialite;
use App\Models\User;
class SocialController extends Controller
{
    public function redirect()
    {
        return Socialite::driver('google')->stateless()->redirect();
    }

    public function callback()
    {

        $getInfo = Socialite::driver('google')->stateless()->user();

        $user = $this->createUser($getInfo);

        auth()->login($user);

        return redirect()->to('/home');

    }

    function createUser($getInfo){

        $user = User::where('provider_id', $getInfo->id)->first();

        if (!$user) {
            $user = User::create([
                'fname'     => $getInfo->name,
                'email'    => $getInfo->email,
                'provider' => 'Google',
                'provider_id' => $getInfo->id
            ]);
        }
        return $user;
    }
}
