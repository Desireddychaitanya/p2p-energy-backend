<?php
namespace App\Http\Controllers;

use App\Models\Transaction;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class WalletController extends Controller
{
    public function getBalance()
    {
        return response()->json(['balance' => Auth::user()->wallet_balance]);
    }

    public function getTransactions()
    {
        $transactions = Auth::user()->transactions()->latest()->paginate(15);
        return response()->json($transactions);
    }

    public function deposit(Request $request)
    {
        $request->validate(['amount' => 'required|numeric|min:1']);
        
        $user = Auth::user();
        $user->wallet_balance += $request->amount;
        $user->save();

        Transaction::create([
            'user_id' => $user->id,
            'amount' => $request->amount,
            'type' => 'deposit',
        ]);

        return response()->json(['message' => 'Deposit successful.', 'new_balance' => $user->wallet_balance]);
    }
}
