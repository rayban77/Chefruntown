<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Region;
use Exception;

class RegionController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $regions = Region::paginate(20);
        return view('admin.regions.index', compact('regions'));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        return view('admin.regions.add');
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        try{
            $data = $request->validate([
                'name' => 'required',
                'continent' => 'required',
                'image' => 'required|image',
                'status' => 'required',
            ]);

            $image_image = $request->file('image');
            $data['image'] = putFileInPrivateStorage($image_image , $this->regionCoverImagesPath);
            Region::create($data);
            return redirect()->route('admin.regions.index')->with('success_msg','Region added successfully!');
        }
        catch(Exception $e){
            return redirect()->back()->with('error_msg','Error: '.$e->getMessage());
        }
    }

    private function validateData(Request $request){
        $data = $request->validate([
            'name' => 'required',
            'continent' => 'required',
            'image' => 'required|image',
            'status' => 'required',
        ]);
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
        $region = Region::findorFail($id);
        return view('admin.regions.edit' , compact('region'));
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
        $region = Region::findOrFail($id);
        $data = $request->validate([
            'name' => 'required',
            'continent' => 'required',
            'image' => 'nullable|image',
            'status' => 'required',
        ]);

        if($image_image = $request->file('image')){
            $data['image'] = putFileInPrivateStorage($image_image , $this->regionCoverImagesPath);
            deleteFileFromPrivateStorage($region->getImage());
        }
        $region->update($data);
        return redirect()->route('admin.regions.index')->with('flash_message_success','Region updated successfully!');
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        $region = Region::findOrFail($id);
        $region->delete();
        return redirect()->route('regions')->with('flash_message_success','Region deleted successfully!');
    }
}
