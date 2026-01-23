<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\SaleItem;
use Illuminate\Http\Request;

class SaleItemController extends Controller
{
    public function index(Request $request)
    {
        return SaleItem::with(['product','sale'])
            ->whereHas('sale', function ($q) use ($request) {
                $q->where('store_id', $request->user()->store_id);
            })
            ->paginate(10);
    }

    public function show(Request $request, SaleItem $saleItem)
    {
        if ($saleItem->sale->store_id !== $request->user()->store_id) {
             return response()->json([
                    'message' => 'Data Not Found'
            ], 403);
        }
        return response()->json($saleItem->load('product','sale'), 201);
       
    }
}
