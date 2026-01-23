<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Cart;
use App\Models\CartItem;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Throwable;

class CartController extends Controller
{
    /**
     * GET /cart
     */
    public function index(Request $request)
    {
        try {
            $cart = Cart::with('items.product')
                ->where('user_id', $request->user()->id)
                ->first();

            if (!$cart) {
                return response()->json([
                    'message' => 'Cart kosong',
                    'total' => 0,
                    'items' => []
                ]);
            }

            // hitung total dari subtotal item
            $total = $cart->items->sum('subtotal');

            return response()->json([
                'id' => $cart->id,
                'user_id' => $cart->user_id,
                'store_id' => $cart->store_id,
                'total' => $total,
                'items' => $cart->items
            ]);

        } catch (Throwable $e) {
            return response()->json([
                'message' => 'Gagal mengambil cart',
                'error' => $e->getMessage()
            ], 500);
        }
    }


    public function upsertItem(Request $request)
    {
        $request->validate([
            'product_id' => 'required|integer',
            'qty' => 'required|integer|min:1'
        ]);

        DB::beginTransaction();

        try {
            $user = $request->user();

            // 1. Ambil / buat cart
            $cart = Cart::firstOrCreate([
                'user_id' => $user->id,
                'store_id' => $user->store_id,
            ]);

            // 2. Validasi produk
            $product = Product::where('id', $request->product_id)
                ->where('store_id', $user->store_id)
                ->first();

            if (!$product) {
                DB::rollBack();
                return response()->json([
                    'message' => 'Produk tidak ditemukan'
                ], 422);
            }

            // 3. Cek item cart
            $item = CartItem::where('cart_id', $cart->id)
                ->where('product_id', $product->id)
                ->first();

            if ($item) {
                $item->qty = $request->qty;
                $item->subtotal = $item->qty * $item->price;
                $item->save();
            } else {
                CartItem::create([
                    'cart_id' => $cart->id,
                    'product_id' => $product->id,
                    'qty' => $request->qty,
                    'price' => $product->price,
                    'subtotal' => $product->price * $request->qty,
                ]);
            }

            DB::commit();
            return response()->json([
                'message' => 'Cart berhasil diperbarui'
            ], 200);

        } catch (Throwable $e) {
            DB::rollBack();

            return response()->json([
                'message' => 'Gagal memproses cart',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    public function removeItem($id)
    {
        DB::beginTransaction();
        try {
            $item = CartItem::where('id', $id)->first();
            if (!$item) {
                DB::rollBack();
                return response()->json([
                    'message' => 'Item cart tidak ditemukan'
                ], 422);
            }
            $item->delete();
            DB::commit();
            return response()->json([
                'message' => 'Item berhasil dihapus'
            ]);
        } catch (Throwable $e) {
            DB::rollBack();

            return response()->json([
                'message' => 'Gagal menghapus item',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    public function clear(Request $request)
    {
        DB::beginTransaction();
        try {
            $cart = Cart::where('user_id', $request->user()->id)->first();
            if (!$cart) {
                DB::rollBack();
                return response()->json([
                    'message' => 'Cart tidak ditemukan'
                ], 422);
            }
            $cart->items()->delete();
            $cart->delete();
            DB::commit();
            return response()->json([
                'message' => 'Cart berhasil dikosongkan'
            ]);
        } catch (Throwable $e) {
            DB::rollBack();
            return response()->json([
                'message' => 'Gagal mengosongkan cart',
                'error' => $e->getMessage()
            ], 500);
        }
    }
}
