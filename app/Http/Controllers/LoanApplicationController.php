<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\LoanApplication;

class LoanApplicationController extends Controller
{
    // Show all loan applications
    public function index()
    {
        $applications = LoanApplication::all();
        return view('loan_applications.index', compact('applications'));
    }
}