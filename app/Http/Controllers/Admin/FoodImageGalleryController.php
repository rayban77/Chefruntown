<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\FoodImageCategory;
use App\Models\FoodImageGallery;
use Exception;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class FoodImageGalleryController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $images = FoodImageGallery::get();
        $categories = FoodImageCategory::get();
        return view('admin.dishes.images.index', compact('images' , 'categories'));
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
        try{
            $data = $this->validateRequest($request);
            if(!$data['success']){
                return redirect()->back()->withErrors($data['errors'])->withInput($request->all());
            }
            $data = $data['data'];
            $data['admin_id'] = auth()->id();
            FoodImageGallery::create($data);
            return redirect()->back()->with('success_msg','Image added successfully!');
        }
        catch(Exception $e){
            return redirect()->back()->with('error_msg','Error: '.$e->getMessage());
        }
    }

    protected function validateRequest(Request $request){
        if(strtolower($request['source']) == 'upload'){
            $image = 'mimetypes:'.imageMimes();
        }
        else{
            $image = 'string';
        }
        $validator = Validator::make($request->all() , [
            'food_image_category_id' => 'required|exists:food_image_categories,id',
            'image' => 'required|'.$image ?? '',
            'source' => 'required',
            'status' => 'required',
        ]);

        if($validator->fails()){
           return [ 
               'success' => false,
               'errors' => $validator->errors(),
           ];
        }
        $data = $validator->validated();

        if(strtolower($request['source']) == 'upload'){
            $image_image = $request->file('image');
            $data['image'] = putFileInPrivateStorage($image_image , $this->foodCoverImagesPath);

        }

        return [
            'success' => true,
            'data' => $data,
        ];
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
        try{
            $data = $this->validateRequest($request);
            if(!$data['success']){
                return redirect()->back()->withErrors($data['errors'])->withInput($request->all());
            }
            $category =  FoodImageGallery::findorfail($id);
            $data = $data['data'];
            if(strtolower($data['source']) == 'upload'){
                deleteFileFromPrivateStorage($category->getImage());
            }
            $category->update($data);
            return redirect()->back()->with('success_msg','Image updated successfully!');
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
            $category =  FoodImageGallery::findorfail($id)->delete();
            return redirect()->back()->with('success_msg','Image deleted successfully!');
        }
        catch(Exception $e){
            return redirect()->back()->with('error_msg','Error: '.$e->getMessage());
        }
    }
}
