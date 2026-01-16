<?php

namespace App\Http\Controllers;
use Illuminate\Support\Str;

use Illuminate\Http\Request;
use App\Models\Product;

class ProductController extends Controller
{
    public function store(Request $request){
    	
    	$data=new Product;
        $data->product_code=$request->code;
    	$data->name= $request->name;
        $data->category = $request->category;
    	$data->stock = $request->stock;
    	$data->unit_price = $request->unit_price;
        $data->sales_unit_price = $request->sale_price;

        $data->save();
        return redirect()->route('add.product')->with('success', 'Product added successfully!');
    }

    public function allProduct(){
    	$products = Product::all();
    	return view('Admin.all_product',compact('products'));
    }

    public function availableProducts(){
        $products = Product::where('stock','>','0')->get();
        return view('Admin.available_products',compact('products'));
    }

    public function formData($id){
        $product = Product::find($id);
        return view('Admin.add_order',compact('product'));
    }

    public function purchaseData($id){
        $product = Product::find($id);
        return view('Admin.purchase_products',compact('product'));
    }

    public function storePurchase(Request $request){
        Product::where('name',$request->name)->update(['stock' => $request->stock + $request->purchase]);
        return redirect()->route('all.product')->with('success', 'Product purchased successfully!');
    }

    // NEW METHODS FOR EDIT AND DELETE
    
    public function edit($id){
        $product = Product::findOrFail($id);
        return view('Admin.edit_product', compact('product'));
    }

    public function update(Request $request, $id){
        $product = Product::findOrFail($id);
        
        $product->product_code = $request->code;
        $product->name = $request->name;
        $product->category = $request->category;
        $product->stock = $request->stock;
        $product->unit_price = $request->unit_price;
        $product->sales_unit_price = $request->sale_price;

        if($product->save()){
            return redirect()->route('all.product')->with('success', 'Product updated successfully!');
        } else {
            return redirect()->back()->with('error', 'Failed to update product');
        }
    }

    public function delete($id){
        $product = Product::findOrFail($id);
        
        if($product->delete()){
            return redirect()->route('all.product')->with('success', 'Product deleted successfully!');
        } else {
            return redirect()->back()->with('error', 'Failed to delete product');
        }
    }
}