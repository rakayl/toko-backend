<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Cart;
use App\Models\Payment;
use App\Models\Sale;
use App\Models\SaleItem;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Throwable;

class SaleController extends Controller
{
    /**
     * =====================
     * LIST SALE + SEARCH
     * =====================
     */
    public function index(Request $request)
    {
        try {
            $query = Sale::with('payment', 'cashier', 'items.product')
                ->where('store_id', $request->user()->store_id);

            /**
             * =====================
             * FILTER TANGGAL
             * =====================
             */
            if ($request->filled('start_date') && $request->filled('end_date')) {
                $query->whereBetween(
                    DB::raw('DATE(created_at)'),
                    [$request->start_date, $request->end_date]
                );
            } elseif ($request->filled('start_date')) {
                $query->whereDate('created_at', '>=', $request->start_date);
            } elseif ($request->filled('end_date')) {
                $query->whereDate('created_at', '<=', $request->end_date);
            }
            /**
             * =====================
             * SEARCH
             * =====================
             */
            if ($request->filled('search')) {
                $search = $request->search;

                $query->where(function ($q) use ($search) {
                    $q->where('sale_number', 'like', "%{$search}%")
                      ->orWhere('total_amount', 'like', "%{$search}%")
                      ->orWhereHas('payment', function ($p) use ($search) {
                          $p->where('method', 'like', "%{$search}%")
                            ->orWhere('reference', 'like', "%{$search}%");
                      })
                      ->orWhereHas('items.product', function ($p) use ($search) {
                          $p->where('name', 'like', "%{$search}%");
                      })
                      ->orWhereHas('cashier', function ($c) use ($search) {
                          $c->where('name', 'like', "%{$search}%");
                      });
                });
            }

            return response()->json(
                $query->orderByDesc('id')->paginate(10)
            );

        } catch (Throwable $e) {
            return response()->json([
                'message' => 'Gagal mengambil data penjualan',
                'error' => $e->getMessage()
            ], 500);
        }
    }


    /**
     * =====================
     * CHECKOUT
     * =====================
     */
    public function checkout(Request $request)
    {
        $request->validate([
            'method' => 'required|in:cash,transfer,qris,ewallet',
            'paid_amount' => 'required|integer|min:0',
            'reference' => 'nullable|string'
        ]);

        DB::beginTransaction();

        try {
            $user = $request->user();

            // 1️⃣ Ambil cart
            $cart = Cart::with('items')
                ->where('user_id', $user->id)
                ->first();

            if (!$cart || $cart->items->isEmpty()) {
                DB::rollBack();
                return response()->json([
                    'message' => 'Cart kosong'
                ], 422);
            }

            // 2️⃣ Hitung total
            $total = (int) $cart->items->sum('subtotal');

            if ($request->paid_amount < $total) {
                DB::rollBack();
                return response()->json([
                    'message' => 'Uang pembayaran kurang'
                ], 422);
            }

            // 3️⃣ Payment
            $payment = Payment::create([
                'user_id' => $user->id,
                'store_id' => $user->store_id,
                'total_amount' => $total,
                'paid_amount' => $request->paid_amount,
                'change_amount' => $request->paid_amount - $total,
                'method' => $request->method,
                'reference' => $request->reference
            ]);

            if (!$payment) {
                throw new \Exception('Gagal menyimpan payment');
            }

            // 4️⃣ Sale
            $sale = Sale::create([
                'sale_number' => $this->generateSaleNumber($user->store_id),
                'payment_id' => $payment->id,
                'user_id' => $user->id,
                'store_id' => $user->store_id,
                'total_amount' => $total
            ]);

            if (!$sale) {
                throw new \Exception('Gagal menyimpan sale');
            }

            // 5️⃣ Sale items
            foreach ($cart->items as $item) {
                SaleItem::create([
                    'sale_id' => $sale->id,
                    'product_id' => $item->product_id,
                    'qty' => $item->qty,
                    'price' => $item->price,
                    'subtotal' => $item->subtotal
                ]);
            }

            // 6️⃣ Hapus cart
            $cart->items()->delete();
            $cart->delete();

            DB::commit();

            return response()->json([
                'message' => 'Pembayaran berhasil',
                'sale' => $sale->load('payment', 'items.product')
            ], 201);

        } catch (Throwable $e) {
            DB::rollBack();

            return response()->json([
                'message' => 'Checkout gagal',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * =====================
     * GENERATE NOMOR NOTA
     * =====================
     */
    private function generateSaleNumber($storeId)
    {
        $date = now()->format('Ymd');

        $lastSale = Sale::where('store_id', $storeId)
            ->whereDate('created_at', now())
            ->orderByDesc('id')
            ->first();

        $lastNumber = 0;

        if ($lastSale) {
            $lastNumber = (int) substr($lastSale->sale_number, -4);
        }

        $newNumber = str_pad($lastNumber + 1, 4, '0', STR_PAD_LEFT);

        return "INV-{$storeId}-{$date}-{$newNumber}";
    }
}
