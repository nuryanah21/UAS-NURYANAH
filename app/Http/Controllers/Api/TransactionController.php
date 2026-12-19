<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\CartItem;
use App\Models\Product;
use App\Models\Transaction;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Barryvdh\DomPDF\Facade\Pdf;

class TransactionController extends Controller
{
    public function checkout(Request $request)
    {
        $validated = $request->validate([
            'cart_key' => 'required|string|max:100',
            'customer_name' => 'required|string|max:100'
        ]);

        try {
            $transaction = DB::transaction(function () use ($validated) {

                $items = CartItem::where(
                    'cart_key',
                    $validated['cart_key']
                )->with('product')->get();

                if ($items->isEmpty()) {
                    throw new \Exception('Keranjang masih kosong.');
                }

                $total = 0;

                foreach ($items as $item) {

                    $product = Product::where(
                        'id',
                        $item->product_id
                    )->lockForUpdate()->first();

                    if (!$product) {
                        throw new \Exception('Produk tidak ditemukan.');
                    }

                    if ($item->quantity > $product->stok) {
                        throw new \Exception(
                            'Stok ' . $product->nama_produk .
                            ' tidak mencukupi.'
                        );
                    }

                    $total += $product->harga * $item->quantity;
                }

                $transaction = Transaction::create([
                    'transaction_code' => 'TRX-' .
                        now()->format('YmdHis') . '-' .
                        strtoupper(Str::random(4)),
                    'customer_name' => $validated['customer_name'],
                    'total' => $total
                ]);

                foreach ($items as $item) {

                    $product = Product::where(
                        'id',
                        $item->product_id
                    )->lockForUpdate()->first();

                    $subtotal = $product->harga * $item->quantity;

                    $transaction->details()->create([
                        'product_id' => $product->id,
                        'product_name' => $product->nama_produk,
                        'price' => $product->harga,
                        'quantity' => $item->quantity,
                        'subtotal' => $subtotal
                    ]);

                    $product->decrement('stok', $item->quantity);
                }

                CartItem::where(
                    'cart_key',
                    $validated['cart_key']
                )->delete();

                return $transaction;
            });

            return response()->json([
                'success' => true,
                'message' => 'Transaksi berhasil dibuat.',
                'data' => $transaction
            ], 201);

        } catch (\Exception $e) {

            return response()->json([
                'success' => false,
                'message' => $e->getMessage()
            ], 422);
        }
    }


// Menampilkan bukti transaksi
public function show($id)
{
    $transaction = Transaction::with('details')
        ->findOrFail($id);

    return view('transactions.receipt', compact('transaction'));
}

// Download bukti transaksi PDF
public function downloadPdf($id)
{
    $transaction = Transaction::with('details')
        ->findOrFail($id);

    $pdf = Pdf::loadView(
        'transactions.receipt_pdf',
        compact('transaction')
    );

    return $pdf->download(
        'Bukti-Transaksi-' .
        $transaction->transaction_code . '.pdf'
    );
}

}
