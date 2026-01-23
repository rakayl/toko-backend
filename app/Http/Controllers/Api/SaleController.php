<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Sale;
use App\Models\SaleItem;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class SaleController extends Controller
{
    public function index(Request $request)
    {
        return Sale::with('items.product')
            ->where('store_id', $request->user()->store_id)
            ->paginate(10);
    }

    public function store(Request $request)
    {
        $request->validate([
            'items' => 'required|array|min:1'
        ]);
         DB::beginTransaction();
        try {
            $sale = Sale::create([
                'store_id' => $request->user()->store_id,
                'user_id'  => $request->user()->id,
                'total'    => 0
            ]);

            $total = 0;

            foreach ($request->items as $item) {
                $product = Product::where('store_id',$request->user()->store_id)
                    ->findOrFail($item['product_id']);

                $subtotal = $product->price * $item['qty'];

                SaleItem::create([
                    'sale_id'    => $sale->id,
                    'product_id' => $product->id,
                    'qty'        => $item['qty'],
                    'price'      => $product->price
                ]);

                $total += $subtotal;
            }
            $sale->update(['total' => $total]);
            DB::commit();
            return response()->json($sale->load('items.product'), 201);
        } catch (Exception $exc) {
            DB::rollBack();
              return response()->json([
                'message' => 'Error Create Sale',
                'errors' => $validator->errors()
            ], 422);
        }
    }
}
