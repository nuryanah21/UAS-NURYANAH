<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Transaction;
use App\Models\TransactionDetail;

class ReportController extends Controller
{
    public function index()
    {
        // Menghitung total transaksi
        $totalTransaksi = Transaction::count();

        // Menghitung total pendapatan
        $totalPendapatan = Transaction::sum('total');

        // Menghitung jumlah produk terjual
        $produkTerjual = TransactionDetail::sum('quantity');

        // Mengambil data transaksi
        $transactions = Transaction::latest()->paginate(10);

        return view('admin.reports.index', compact(
            'totalTransaksi',
            'totalPendapatan',
            'produkTerjual',
            'transactions'
        ));
    }
}
