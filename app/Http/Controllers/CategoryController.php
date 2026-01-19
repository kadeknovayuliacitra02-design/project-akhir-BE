<?php

namespace App\Http\Controllers;

use App\Models\Category;
use Illuminate\Http\Request;

class CategoryController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        // $key = $request->input('key');
        // $sort = $request->input('sort');
        $category = new Category;
        // if($sort && $key){
        //     $category = $category->where('category_name', 'like', "%{$key}%");
        // }
        $result = $category->paginate(10);
        return response()->json(['category'=>$result]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validateData = $request->validate([
            "category_name"=> 'required|string|max:20'
        ]);
        $category = Category::create($request->all());
        return response()->json(['category', $category]);
    }

    /**
     * Display the specified resource.
     */
    public function show(Request $request, string $id)
    {
        $category = Category::find($id);
        if($category){
            return response()->json(['category'=> $category]);

        }else{
            return response()->json(['message'=> 'category tidak ditemukan']);
        }
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $validateData = $request->validate([
            "category_name"=> 'required|string|max:20'
        ]);
        $category = Category::find($id);
        if(!$category){
            return response()->json(['message'=>'category tidak ditemukan']);

        }
        $category->update();
        return response()->json(['message'=>'category berhasil di ubah']);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $category = Category::find($id);
        if(!$category){
            return response()->json(['message'=>'category tidak ditemukan']);
        }
        $category->delete();
        return response()->json(['message'=> 'category berhasil di hapus']);
    
    }
}
