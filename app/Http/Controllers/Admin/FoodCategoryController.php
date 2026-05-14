<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\FoodCategory;
use Exception;

class FoodCategoryController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $categories = FoodCategory::get();
        return view('admin.foodCategories.index', compact('categories'));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        $regions = getAllRegions(null , true);
        $region_dropdown = "<option  disabled selected>Select</option>";
        foreach($regions as $region){
            $region_dropdown .= "<option value='".$region->id."'>".$region->name."</option>";
        }
        return view('admin.foodCategories.add', compact('region_dropdown'));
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
            'region_id' => 'required',
            'name' => 'required',
            'description' => 'required',
            'image' => 'required|image',
            'lowest_price' => 'required',
            'highest_price' => 'required',
            'status' => 'required',

        ]);

        try{
            $image = $request->file('image');
            $data['image'] = putFileInPrivateStorage($image, $this->foodCategoryCoverImagesPath);

            FoodCategory::create($data);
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
        $categoryDetails = FoodCategory::findorFail($id);
        return view('admin.foodCategories.edit' , compact('categoryDetails'));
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
        $category = FoodCategory::findOrFail($id);
        $category->name = $request->input('name');
        $category->save();
        return redirect('admin/food/categories')->with('success_msg','Category updated successfully!');
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        $category = FoodCategory::findOrFail($id);
        $category->delete();
        return redirect('admin/food/categories')->with('success_msg','Region deleted successfully!');
    }
}
