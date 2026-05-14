<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\FoodImageCategory;
use Exception;
use Illuminate\Http\Request;

class FoodImageCategoryController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $categories = FoodImageCategory::get();
        return view('admin.dishes.images_category.index', compact('categories'));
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
        $data = $request->validate([
            'name' => 'required',
            'status' => 'required',

        ]);

        try{
            $data['admin_id'] = auth()->id();
            FoodImageCategory::create($data);
            return redirect()->back()->with('success_msg','Category added successfully!');
        }
        catch(Exception $e){
            return redirect()->back()->with('error_msg','Error: '.$e->getMessage());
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
        dd($request->all());
        $data = $request->validate([
            'name' => 'required',
            'status' => 'required',

        ]);

        try{
            $category =  FoodImageCategory::findorfail($id);
            $category->update($data);
            return redirect()->back()->with('success_msg','Category updated successfully!');
        }
        catch(Exception $e){
            return redirect()->back()->with('error_msg','Error: '.$e->getMessage());
        }
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        try{
            $category =  FoodImageCategory::findorfail($id)->delete();
            return redirect()->back()->with('success_msg','Category deleted successfully!');
        }
        catch(Exception $e){
            return redirect()->back()->with('error_msg','Error: '.$e->getMessage());
        }
    }
}
