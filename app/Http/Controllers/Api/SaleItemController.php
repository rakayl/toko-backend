<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\SaleItem;
use Illuminate\Http\Request;

class SaleItemController extends Controller
{
    public function index(Request $request)
    {
        // Validasi input query string
        $request->validate([
            'start_date' => 'nullable|date',
            'end_date'   => 'nullable|date|after_or_equal:start_date',
            'search'     => 'nullable|string',
        ]);

        try {
            $query = SaleItem::with(['product', 'sale.cashier', 'sale.payment'])
                ->whereHas('sale', function ($q) use ($request) {
                    $q->where('store_id', $request->user()->store_id);
                });

            // Filter berdasarkan tanggal sale
            if ($request->filled('start_date') && $request->filled('end_date')) {
                $query->whereHas('sale', function ($q) use ($request) {
                    $q->whereBetween('created_at', [
                        $request->start_date . ' 00:00:00',
                        $request->end_date . ' 23:59:59'
                    ]);
                });
            } elseif ($request->filled('start_date')) {
                $query->whereHas('sale', function ($q) use ($request) {
                    $q->where('created_at', '>=', $request->start_date . ' 00:00:00');
                });
            } elseif ($request->filled('end_date')) {
                $query->whereHas('sale', function ($q) use ($request) {
                    $q->where('created_at', '<=', $request->end_date . ' 23:59:59');
                });
            }

            // Search di sale item, product, cashier, payment
            if ($request->filled('search')) {
                $search = $request->search;

                $query->where(function ($q) use ($search) {
                    $q->where('qty', 'like', "%{$search}%")
                      ->orWhere('price', 'like', "%{$search}%")
                      ->orWhere('subtotal', 'like', "%{$search}%")
                      ->orWhereHas('product', function ($p) use ($search) {
                          $p->where('name', 'like', "%{$search}%");
                      })
                      ->orWhereHas('sale.cashier', function ($c) use ($search) {
                          $c->where('name', 'like', "%{$search}%");
                      })
                      ->orWhereHas('sale.payment', function ($p) use ($search) {
                          $p->where('method', 'like', "%{$search}%")
                            ->orWhere('reference', 'like', "%{$search}%");
                      })
                      ->orWhereHas('sale', function ($s) use ($search) {
                          $s->where('sale_number', 'like', "%{$search}%")
                            ->orWhere('total_amount', 'like', "%{$search}%");
                      });
                });
            }

            // Order by terbaru
            $saleItems = $query->orderByDesc('id')->paginate(10);

            // Total keseluruhan dari filter
            $totalAmount = $query->sum('subtotal');

            return response()->json([
                'total_amount' => $totalAmount,
                'data' => $saleItems
            ], 200);

        } catch (Throwable $e) {
            return response()->json([
                'message' => 'Gagal mengambil data sale item',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    public function show(Request $request, $id)
    {
        try {
            $saleItem = SaleItem::with(['product', 'sale.cashier', 'sale.payment'])
                ->where('id', $id)
                ->whereHas('sale', function ($q) use ($request) {
                    $q->where('store_id', $request->user()->store_id);
                })
                ->first();

            if (!$saleItem) {
                return response()->json([
                    'message' => 'Data tidak ditemukan'
                ], 404);
            }

            return response()->json($saleItem, 200);

        } catch (Throwable $e) {
            return response()->json([
                'message' => 'Gagal mengambil data sale item',
                'error' => $e->getMessage()
            ], 500);
        }
    }
}
