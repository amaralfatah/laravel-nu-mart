<?php

namespace App\Http\Controllers\Keuangan;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class TransactionController extends Controller
{
    public function create()
    {
        return view('keuangan.transactions.create');
    }

    public function store(Request $request)
    {
        // todo : store data
    }

    // laporan transaksi penjualan
    public function salesTransactionReport()
    {
        return view('keuangan.transactions.sales-transaction-report');
    }

    // laporan transaksi pemasukan
    public function incomeTransactionReport()
    {
        return view('keuangan.transactions.income-transaction-report');
    }

    public function expenseTransactionReport()
    {
        return view('keuangan.transactions.expense-transaction-report');
    }
}
