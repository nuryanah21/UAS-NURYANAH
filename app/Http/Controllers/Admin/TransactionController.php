<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Transaction;

class TransactionController extends Controller
{
    public function index()
    {
        $transactions = Transaction::latest()->paginate(10);

        return view('admin.transactions.index', compact('transactions'));
    }

    public function show($id)
    {
    $transaction = Transaction::with('details')->findOrFail($id);

    return view('transactions.receipt', compact('transaction'));
    }
}