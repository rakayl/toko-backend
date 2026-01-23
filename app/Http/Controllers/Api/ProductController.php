<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;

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
        $validator = Validator::make($request->all(), [
            'name'  => 'required',
            'price' => 'required|numeric'
        ]);

        if ($validator->fails()) {
            return response()->json([
                'message' => 'Validation error',
                'errors' => $validator->errors()
            ], 422);
        }
        DB::beginTransaction();
        try {
            $product = Product::create([
                'store_id' => $request->user()->store_id,
                'name'     => $request->name,
                'price'    => $request->price
            ]);
            DB::commit();
            return response()->json($product, 201);
        } catch (Exception $exc) {
            DB::rollBack();
            return response()->json([
                    'message' => 'Error',
                    'errors' => $exc->getMessage() 
            ], 500);
        }
    }

    public function show($product)
    {
        $product = Product::where('id',$product)->first();
        if($product){
            return response()->json($product);
        }
        return response()->json(['message'=>'Product not found']);
    }

    public function update(Request $request, $product)
    {
        $product = Product::where('id',$product)->first();
        if (!$product) {
            return response()->json([
                'message' => 'Product Not Found',
            ], 404);
        }
        if ($product->store_id !== $request->user()->store_id) {
            return response()->json([
                'message' => 'Error',
            ], 422);
        }
        
        $validator = Validator::make($request->all(), [
            'name'  => 'required',
            'price' => 'required|numeric'
        ]);

        if ($validator->fails()) {
            return response()->json([
                'message' => 'Validation error',
                'errors' => $validator->errors()
            ], 422);
        }
        DB::beginTransaction();
        try {
            $product->update($request->only('name','price'));
            DB::commit();
            return response()->json($product, 201);
        } catch (Exception $exc) {
            DB::rollBack();
            return response()->json([
                    'message' => 'Error',
                    'errors' => $exc->getMessage() 
            ], 500);
        }
    }

    public function destroy(Request $request,$product)
    {
        $product = Product::where('id',$product)->first();
        if (!$product) {
            return response()->json([
                'message' => 'Product Not Found',
            ], 404);
        }
        if ($product->store_id !== $request->user()->store_id) {
            return response()->json([
                'message' => 'Store False'
            ], 422);
        }
        $product->delete();
        if($product){
            return response()->json(['message'=>'Product deleted']);
        }
        return response()->json(['message'=>'Delete product failed']);
    }
}
