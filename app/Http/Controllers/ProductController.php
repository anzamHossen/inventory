<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ProductController extends Controller
{
    public function index()
    {
        $products = Product::orderBy('id','desc')->get();
        return view('product.product-list', compact('products'));
    } 
   public function create()
    {
        return view('product.add-product');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name'           => 'required|string|max:255',
            'purchase_price' => 'required|numeric|min:0',
            'sell_price'     => 'required|numeric|min:0',
            'stock'          => 'required|integer|min:0'
        ]);

        DB::beginTransaction();

        try {

            Product::create([
                'name'           => $request->name,
                'purchase_price' => $request->purchase_price,
                'sell_price'     => $request->sell_price,
                'stock' => $request->stock
            ]);

            DB::commit();
            return back()->with('success','Product Added Successfully');

        } catch (\Exception $e) {
            
            DB::rollBack();
            return back()->with('error','Something went wrong!');
        }
    }
}
