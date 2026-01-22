<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Product;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    public function index(Request $request)
    {
        return Product::where('store_id', $request->user()->store_id)
            ->when($request->search, function ($q) use ($request) {
                $q->where('name','like',"%{$request->search}%");
            })
            ->paginate(10);
    }

    public function store(Request $request)
    {
        $request->validate([
            'name'  => 'required',
            'price' => 'required|numeric'
        ]);

        return Product::create([
            'store_id' => $request->user()->store_id,
            'name'     => $request->name,
            'price'    => $request->price
        ]);
    }

    public function show(Product $product)
    {
        return $product;
    }

    public function update(Request $request, Product $product)
    {
        if ($product->store_id !== $request->user()->store_id) {
            abort(403);
        }
        $product->update($request->only('name','price'));
        return $product;
    }

    public function destroy(Product $product)
    {
        if ($product->store_id !== $request->user()->store_id) {
            abort(403);
        }
        $product->delete();
        return response()->json(['message'=>'Product deleted']);
    }
}
