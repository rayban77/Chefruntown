<?php

namespace App\Http\Controllers\User\Web;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\FoodReview;
use App\Models\OrderItem;
use App\Transformers\OrderItemTransformer;
use Illuminate\Http\Request;
use Carbon\Carbon;
use Auth;
use App\User;
use Illuminate\Support\Facades\Hash;
use Image;

class UserController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $user = auth('web')->user();
        $my_addresses = $user->addresses;
        $wallet_balance = getWalletBalance();
        $orderItemsTrans = new OrderItemTransformer();
        $ordered_dishes = json_decode(json_encode($orderItemsTrans->userDishes($user)));
        $order_history = Order::where('user_id' , $user->id)->orderBy('id' , 'desc')->paginate(4);
        $reviews = FoodReview::where('user_id', $user->id)->orderBy('id', 'desc')->paginate(4);

        return view('user.home',compact('user'  , 'my_addresses' , 'wallet_balance' , 'ordered_dishes', 'order_history', 'reviews'));
    }

    public function settings()
    {
        $user = auth('web')->user();
        return view('user.setting',compact('user'));
    }

    public function updateProfile(Request $request){
        if($request->hasFile('avatar')){
            $avatar = $request->file('avatar');
            $filename = time() . '.' . $avatar->getClientOriginalExtension();
            Image::make($avatar)->resize(300,300)->save( public_path('/Avatar_images/' . $filename) );
            $avatarPath = '/Avatar_images/'.$filename;

            $user = auth('web')->user();
            $user->fname = $request['fname'];
            $user->lname = $request['lname'];
            $user->email = $request['email'];
            // $user->address = $request['address'];
            $user->phone = $request['phone'];
            $user->avatar = $avatarPath;
            $user->save();

            $affected_row = $user->save();

            if (!empty($affected_row)) {
                alert()->success('Profile updated successfully!', 'Success');
                return redirect()->back();
            } else {
                alert()->error('Operation failed !', 'Error');
                return redirect()->back();
            }

        }else{
            $user = auth('web')->user();
            $user->fname = $request['fname'];
            $user->lname = $request['lname'];
            $user->email = $request['email'];
            // $user->address = $request['address'];
            $user->phone = $request['phone'];
            // $user->avatar = $avatarPath;
            $user->save();

            $affected_row = $user->save();

            if (!empty($affected_row)) {
                alert()->success('Profile updated successfully!', 'Success');
                return redirect()->back();
            } else {
                alert()->error('Operation failed !', 'Error');
                return redirect()->back();
            }
        }

    }

    public function deactivateAccount(Request $request){
        $user = auth('web')->user();
        if (!(Hash::check($request->get('password'), auth('web')->user()->password))) {
            // The passwords matches
            alert()->error('Incorrect Password Provided. Please try again!', 'Error');
            return redirect()->back();
        }

        $validatedData = $request->validate([
            'password' => 'required',
        ]);

        $user->blocked_at = Carbon::now()->toDateTimeString();
        $user->save();
        Auth::logout();
        alert()->success('Account Deactivated successfully!', 'Success');
        return redirect()->route('login');


    }

    public function updateUserPassword(Request $request){
        if (!(Hash::check($request->get('current-password'), auth('web')->user()->password))) {
            // The passwords matches
            alert()->error('Your current password does not match with the password you provided. Please try again.');
            return redirect()->back();
        }

        if(strcmp($request->get('current-password'), $request->get('new-password')) == 0){
            //Current password and new password are same
            alert()->error('New password cannot be same as your current password. Please choose a different password.');
            return redirect()->back();
        }

        if(strcmp($request->get('new-password'), $request->get('new-password_confirmation')) != 0){
            //new password and confirm password are  not the same
            alert()->error('New password and confirm password are not the same. Please try again');
            return redirect()->back();
        }

        $validatedData = $request->validate([
            'current-password' => 'required',
            'new-password' => 'required|string|min:6|confirmed',
        ]);

        //Change Password
        $user = auth('web')->user();
        $user->password = bcrypt($request->get('new-password'));
        $user->save();

        alert()->success('Password changed successfully !');
        return redirect()->back();
    }



}
