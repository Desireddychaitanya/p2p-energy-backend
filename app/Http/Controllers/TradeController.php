<?php
namespace App\Http\Controllers;

use App\Models\Trade;
use App\Models\Transaction;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class TradeController extends Controller
{
    public function index()
    {
        // Fetch open sell trades that are not from the current user
        $trades = Trade::where('status', 'open')
                       ->where('type', 'sell')
                       ->where('user_id', '!=', Auth::id())
                       ->with('user:id,name')
                       ->latest()
                       ->get();
        return response()->json($trades);
    }

    public function store(Request $request)
    {
        $request->validate([
            'type' => 'required|in:buy,sell',
            'energy_amount' => 'required|numeric|min:0.01',
            'price_per_unit' => 'required|numeric|min:0.01',
        ]);

        $trade = Auth::user()->trades()->create($request->all());

        return response()->json($trade, 201);
    }
    
    public function match(Request $request, Trade $trade)
    {
        // This is a simplified matching logic. A real-world trading engine would be more complex [1].
        $buyer = Auth::user();
        $seller = $trade->user;
        $totalCost = $trade->energy_amount * $trade->price_per_unit;

        if ($trade->status !== 'open' || $trade->type !== 'sell') {
            return response()->json(['message' => 'This trade is not available for matching.'], 400);
        }

        if ($buyer->id === $seller->id) {
            return response()->json(['message' => 'You cannot trade with yourself.'], 400);
        }
        
        if ($buyer->wallet_balance < $totalCost) {
            return response()->json(['message' => 'Insufficient funds.'], 400);
        }

        return DB::transaction(function () use ($buyer, $seller, $trade, $totalCost) {
            // Debit buyer
            $buyer->wallet_balance -= $totalCost;
            $buyer->save();
            Transaction::create([
                'user_id' => $buyer->id,
                'trade_id' => $trade->id,
                'amount' => -$totalCost,
                'type' => 'trade_debit',
            ]);

            // Credit seller
            $seller->wallet_balance += $totalCost;
            $seller->save();
            Transaction::create([
                'user_id' => $seller->id,
                'trade_id' => $trade->id,
                'amount' => $totalCost,
                'type' => 'trade_credit',
            ]);

            // Update trade status
            $trade->status = 'completed';
            $trade->save();
            
            // Here you would also create notifications for both users

            return response()->json(['message' => 'Trade completed successfully.']);
        });
    }
}
