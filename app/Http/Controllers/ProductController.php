<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    public function index()
    {   
        $products = Product::all();
        return view('product.index',['products'=> $products]);
       
    }
    public function create()
    {
        return view('product.create');
    }
    public function edit(Product $product)
    {
        // dd($product);
        return view('product.edit',['product'=> $product]);
    }

    public function update(Request $request, Product $product)
    {
        $data= $request->validate([
            'name'=> 'required',
            'qty'=> 'required|numeric',
            'price'=> 'required|decimal:0,6',
            'description'=> 'nullable',

            
        ]);
        $product->update($data);
        return redirect()->route('product.index')->with('success', 'Product updated successfully');
        // dd(request()->all());
    }
    public function store(Request $request)
    {
        $data= $request->validate([
            'name'=> 'required',
            'qty'=> 'required|numeric',
            'price'=> 'required|decimal:0,6',
            'description'=> 'nullable',

            
        ]);
        $newProduct=Product::create($data);
        return redirect()->route('product.index');
        // dd(request()->all());
    }
}
