<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\CartItem;
use App\Models\Product;
use Illuminate\Http\Request;

class CartController extends Controller
{
    // Menampilkan isi keranjang
    public function index(Request $request)
    {
        $request->validate([
            'cart_key' => 'required|string|max:100'
        ]);

        $items = CartItem::with('product')
            ->where('cart_key', $request->cart_key)
            ->get();

        $total = $items->sum(function ($item) {
            return $item->quantity * $item->product->harga;
        });

        return response()->json([
            'success' => true,
            'data' => $items,
            'total' => $total
        ]);
    }

    // Menambahkan produk ke keranjang
    public function store(Request $request)
    {
        $validated = $request->validate([
            'cart_key' => 'required|string|max:100',
            'product_id' => 'required|exists:products,id',
            'quantity' => 'required|integer|min:1'
        ]);

        $product = Product::findOrFail(
            $validated['product_id']
        );

        $cart = CartItem::where('cart_key', $validated['cart_key'])
            ->where('product_id', $product->id)
            ->first();

        $jumlah = ($cart ? $cart->quantity : 0)
            + $validated['quantity'];

        if ($jumlah > $product->stok) {
            return response()->json([
                'success' => false,
                'message' => 'Stok produk tidak mencukupi'
            ], 422);
        }

        if ($cart) {
            $cart->update([
                'quantity' => $jumlah
            ]);
        } else {
            $cart = CartItem::create([
                'cart_key' => $validated['cart_key'],
                'product_id' => $product->id,
                'quantity' => $validated['quantity']
            ]);
        }

        return response()->json([
            'success' => true,
            'message' => 'Produk berhasil ditambahkan',
            'data' => $cart->load('product')
        ], 201);
    }

    // Mengubah jumlah produk
    public function update(Request $request, $id)
    {
        $validated = $request->validate([
            'cart_key' => 'required|string|max:100',
            'quantity' => 'required|integer|min:1'
        ]);

        $cart = CartItem::where('cart_key', $validated['cart_key'])
            ->findOrFail($id);

        if ($validated['quantity'] > $cart->product->stok) {
            return response()->json([
                'success' => false,
                'message' => 'Stok produk tidak mencukupi'
            ], 422);
        }

        $cart->update([
            'quantity' => $validated['quantity']
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Jumlah produk berhasil diubah',
            'data' => $cart->load('product')
        ]);
    }

    // Menghapus produk dari keranjang
    public function destroy(Request $request, $id)
    {
        $validated = $request->validate([
            'cart_key' => 'required|string|max:100'
        ]);

        $cart = CartItem::where('cart_key', $validated['cart_key'])
            ->findOrFail($id);

        $cart->delete();

        return response()->json([
            'success' => true,
            'message' => 'Produk berhasil dihapus'
        ]);
    }
}
