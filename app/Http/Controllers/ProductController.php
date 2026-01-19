<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $orderBy = $request->input('orderBy');
        $key = $request->input('key');
        $sort = $request->input('sort');
        $product = new Product;
        if($key){
            $product =$product->where('name', 'like', "%{$key}%");
        }
       if($sort){
            $product = $product->orderBy($orderBy, $sort);
       }
        $result = $product->with(['category'])->paginate(20);
        return response()->json(['product'=>$result]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validateData = $request->validate([
            'name' => 'required|string|max:20',
            'price'=> 'required|integer|',
            'qty'=> 'required|integer'
        ], [
            'name.required' => 'name harus di isi',
            'name.string' => 'name harus bertipe string',
            'name.max' => 'name harus max 20 karakter',
            'price.required' => 'price harus di isi',
            'price.integer'=> 'price harus bertipe integer',
            'qty.required'=> 'qty harus di isi',
            'qty.integer' => 'qty harus bertipe integer'
        ]);
        $product = Product::create($request->all());
        return response()->json(['product'=> $product]);
    }

    /**
     * Display the specified resource.
     */
    public function show(Request $request, string $id)
    {
        $product = Product::find($id);
        if($product){
            return response()->json(['product'=> $product]);
        }else{
            return response()->json(['message'=> 'product tidak ditemukan']);
        }
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $validateData = $request->validate([
            'name'=> 'required|string',
            'price'=> 'required|integer',
            'qty'=> 'required|integer',
            'category_id' => 'required'
        ], [
            'name.required' => 'name harus di isi',
            'name.string' => 'name harus bertipe string',
            'price.required' => 'price harus di isi',
            'price.integer'=> 'price harus bertipe integer',
            'qty.required'=> 'qty harus di isi',
            'qty.integer' => 'qty harus bertipe integer',
            'category_id.required' => 'category id harus di isi'
        ]);
        $product = Product::find($id);
        if(!$product){
            return response()->json(['message'=> 'product tidak ditemukan']);
        }
        $product->update($validateData);

    return response()->json([
        'message' => 'product berhasil di update',
        'data' => $product
    ], 200);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $product = Product::find($id);
        if(!$product){
            return response()->json(['message'=> 'tidak ada product yg di temukan']);
        }
        $product->delete();
        return response()->json(['message'=> 'product berhasil di hapus']);
    }
}
