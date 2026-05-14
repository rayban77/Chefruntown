<?php

namespace App\Http\Controllers\Admin;

use App\Helpers\AppConstants;
use App\Http\Controllers\Controller;
use App\Models\Chef;
use Exception;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ChefsController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function verify_chef_info($id)
    {
        $verification = $this->Chef->find($id);
        return view('admin.chefs.unverified.info', compact('verification'));
    }

    public function verify_chef_status(Request $request, $id)
    {
        $data = $request->validate([
            'status' => 'required|string',
            'comment' => 'nullable|string',
        ]);
        DB::beginTransaction();
        try {
            $data['admin_id'] = $this->User->user()->id;
            $verification =  $this->Chef->find($id);
            $this->Chef->update($verification->id, $data);
            if ($data['status'] == $this->activeStatus) {
                $this->User->update($verification->user_id, ['role' => AppConstants::CHEF_USER_TYPE]);
            } else {
                $this->User->update($verification->user_id, ['role' => AppConstants::DEFAULT_USER_TYPE]);
            }

            DB::commit();
            return redirect()->route('admin.unverified_chefs')->with('success_msg', 'Chef status successfully updated!');
        } catch (Exception $e) {
            DB::rollback();
            return redirect()->back()->with('error_msg', 'An error occurred! Error: ' . $e->getMessage());
        }
    }


    public function index(Request $request)
    {
        $filter_status = strtolower($request["status"]);
        $builder = new Chef();

        if ($filter_status == "pending") {
            $builder = $builder->where("status", $this->pendingStatus);
            $chefs = $builder->paginate(100);
            return view('admin.chefs.unverified.index', compact('chefs'));
        }
        $chefs = $builder->paginate(100);
        return view('admin.chefs.index', compact('chefs'));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        //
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
        //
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
        //
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        //
    }
}
