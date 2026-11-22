<?php

namespace App\Http\Controllers;

use App\Models\Transaction;
use Illuminate\Http\Request;

class TransactionOnlineController extends Controller
{
    public function index()
    {
        $transactions = Transaction::all();
        return view('admin.transactions.trxOnline', compact('transactions'));
    }
}
