<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\UserCredit;

class UserCreditController extends Controller
{
    // Store new user credit data
    public function store(Request $request)
    {
        // Validation
        $validated = $request->validate([
            'name'           => 'required|string|max:255',
            'location'       => 'required|string|max:255',
            'income'         => 'required|numeric|min:0',
            'loan_request'   => 'required|numeric|min:0',
            'payment_period' => 'required|integer|min:1',
        ]);

        // Simple credit score calculation
        $income        = $validated['income'];
        $loan_request  = $validated['loan_request'];
        $payment       = $validated['payment_period'];

        $score = 0;

        if ($income > 50000) {
            $score += 40;
        } elseif ($income > 20000) {
            $score += 30;
        } else {
            $score += 10;
        }

        if ($loan_request < $income * 0.5) {
            $score += 30;
        } else {
            $score += 10;
        }

        if ($payment <= 12) {
            $score += 30;
        } else {
            $score += 15;
        }

        // Save record with credit_score
        $credit = UserCredit::create([
            'name'           => $validated['name'],
            'location'       => $validated['location'],
            'income'         => $income,
            'loan_request'   => $loan_request,
            'payment_period' => $payment,
            'credit_score'   => $score,
        ]);

        return response()->json($credit, 201);
    }

    // View all submitted users
    public function index()
    {
        return response()->json(UserCredit::all());
    }
}
