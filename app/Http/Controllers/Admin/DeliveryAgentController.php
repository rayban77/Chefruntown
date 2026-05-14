<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\User;
use App\Models\DeliveryAgent;
use Mail;
use Exception;
use Illuminate\Support\Facades\Hash;
use App\Helpers\AppConstants;
use Illuminate\Support\Facades\DB;

class DeliveryAgentController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */

    public function unverified_agents(){
        $verifications = DeliveryAgent::where('status', '<>'  , $this->activeStatus)->paginate(100);
        return view('admin.delivery_agents.unverified.index',compact('verifications'));
    }

    public function verify_agent_info($id)
    {
        $verification = DeliveryAgent::findorfail($id);
        return view('admin.delivery_agents.unverified.info',compact('verification'));
    }

    public function verify_agent_status(Request $request, $id)
    {
        $data = $request->validate([
            'status'=> 'required|string',
            'comment'=> 'nullable|string',
        ]);
        DB::beginTransaction();
        try{
            $data['admin_id'] = $this->User->user()->id;
            $verification =  DeliveryAgent::findorfail($id);
            $verification->update($data);
            if($data['status'] == $this->activeStatus){
                $this->User->update($verification->user_id , ['role' => AppConstants::DELIVERY_AGENT_USER_TYPE]);
            }
            else{
                $this->User->update($verification->user_id , ['role' => AppConstants::DEFAULT_USER_TYPE]);
            }

            DB::commit();
            return redirect()->back()->with('success_msg','Delivery Agent status successfully updated!');
        }
        catch(Exception $e){
            DB::rollback();
            return redirect()->back()->with('error_msg', 'An error occurred! Error: '.$e->getMessage());
        }
    }

    public function index()
    {
        $agents = User::where('role', 'DELIVERY');
        return view('admin.delivery_agents.index', compact('agents'));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        return view('admin.delivery_agents.add');

    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        $request->validate([
            'fname' => 'required|string',
            'lname' => 'required|string',
            'email' => 'required|unique:users|email|string',
            'phone' => 'required|unique:users',
        ]);

        $password = random_int(1000000,999999999);
        // dd($password);

        DB::beginTransaction();
        try {
            $verification = User::create([
                'fname' => $request['fname'],
                'lname' => $request['lname'],
                'email' => $request['email'],
                'phone' => $request['phone'],
                'role' => "DELIVERY",
                'password' => Hash::make($password),
            ]);

            // Send password to the email of the new Agent
            Mail::send('emails.agent_password', ['verification' => $verification], function ($m) use ($verification){
                $m->from('contact@chefruntown.com', 'Chefruntown');

                $m->to($verification->email, $verification->fname.' '. $verification->lname)->subject('Chefruntown Agent Password Info!');

            });

            DB::commit();

            return redirect()->route('admin.agents.index')->with('flash_message_success','Delivery Agent added successfully');
        } catch(Exception $e) {
            DB::rollback();
            return redirect()->back()->with('error_msg', 'An error occurred! Error: '.$e->getMessage());
        }


    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {
        return view('admin.delivery_agents.edit');
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, $id)
    {
        $user = User::findorfail($id);

        if($request['fname'] == $user->fname){
            $fname = 'required';
        }
        else{
            $fname = 'required|string';
        }

        if($request['lname'] == $user->lname){
            $lname = 'required';
        }
        else{
            $lname = 'required|string';
        }

        if($request['email'] == $user->email){
            $email = 'required';
        }
        else{
            $email = 'required|unique:users|email|string';
        }
        if($request['phone'] == $user->phone){
            $phone = 'required';
        }
        else{
            $phone = 'required|unique:users';
        }

        $request->validate([
            'fname' => $fname,
            'lname' => $lname,
            'email' => $email,
            'phone' => $phone,
            'role' => 'required'
        ]);

        $password = random_int(1000000,999999999);

        $user->fname = $request['fname'];
        $user->lname = $request['lname'];
        $user->email = $request['email'];
        $user->phone = $request['phone'];
        $user->role = "DELIVERY";
        $user->password = Hash::make($password);
        $user->save();

        // Send password to the email of the new Agent

        return redirect()->route('admin.agents.index')->with('flash_message_success','Agent updated successfully');
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        $agent = User::findorfail($id);
        $agent->delete();
        return redirect()->route('admin.agents.index')->with('flash_message_success','Agent deleted successfully');
    }
}
