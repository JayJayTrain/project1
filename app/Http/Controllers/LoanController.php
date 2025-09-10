<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\LoanApplication;
use Illuminate\Support\Facades\Http;

class LoanController extends Controller
{
    public function create()
    {
        return view('loan.apply');
    }

    public function store(Request $request)
    {
        // ✅ Validate incoming request
        $validated = $request->validate([
            // 1. Company & Contact Details
            'legal_name' => 'required|string|max:255',
            'business_type' => 'required|string|max:100',
            'registration_number' => 'nullable|string|max:100',
            'address' => 'required|string|max:255',
            'region' => 'required|string|max:100',
            'contact_person' => 'required|string|max:255',
            'contact_role' => 'nullable|string|max:100',
            'contact_phone' => 'required|string|max:50',
            'contact_email' => 'required|email|max:255',

            // 2. Business Profile
            'years_operation' => 'nullable|integer',
            'staff_count' => 'nullable|integer',
            'ownership_type' => 'nullable|string|max:100',
            'parent_company' => 'nullable|string|max:255',
            'suppliers' => 'nullable|string',

            // 3. Financial Indicators
            'annual_revenue' => 'nullable|numeric',
            'avg_monthly_purchases' => 'nullable|numeric',
            'largest_invoice' => 'nullable|numeric',
            'bank_account' => 'nullable|string|max:100',
            'tax_certificate' => 'nullable|string|max:100',

            // 4. Payment Behavior
            'current_credit_limit' => 'nullable|numeric',
            'requested_credit_limit' => 'required|numeric',
            'avg_payment_period' => 'nullable|integer',
            'past_defaults' => 'nullable|string',
            'trade_references' => 'nullable|string',

            // 5. Credit Request
            'credit_amount' => 'required|numeric',
            'payment_terms' => 'required|string|max:50',
        ]);

        // ✅ Save to DB
        $application = LoanApplication::create($validated);

        // ✅ Redirect with success message
        return redirect()->route('dashboard')
            ->with('success', 'Your loan application has been submitted successfully!');
    }

    public function evaluateLoan($id)
    {
        $app = LoanApplication::findOrFail($id);

        // Send application data to Python API
        $response = Http::post('http://host.docker.internal:5000/evaluate', $app->toArray());

        if ($response->successful()) {
            $app->status = $response->json()['status'];  // update status from Python
            $app->save();
        }

        return redirect()->back()->with('success', 'Loan evaluated successfully!');
    }
}
