<?php

namespace App\Http\Controllers;

use App\Models\Transaction;
use Illuminate\Http\Request;
use Inertia\Inertia;

class TransactionController extends Controller
{
    public function index(Request $request)
    {
        // 1. Get filters from request
        $paymentMethod = $request->input('payment_method');
        $status = $request->input('status');
        $query = Transaction::query();

        if ($paymentMethod) {
            $query->where('payment_method', $paymentMethod);
        }
        if ($status) {
            $query->where('status', $status);
        }
         
        $transactions = $query->orderBy('created_at', 'desc')->get();

        return Inertia::render('Transactions', [
            'transactions' => $transactions,
            'filters' => [
                'payment_method' => $paymentMethod,
                'status' => $status,
            ],
        ]);
    }
}
