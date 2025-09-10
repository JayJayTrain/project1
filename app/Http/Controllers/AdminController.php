<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\LoanApplication;
use Illuminate\Support\Facades\DB;

class AdminController extends Controller
{
    /**
     * Show the main Admin Dashboard.
     */
    public function index()
    {
        // Tables
        $users = User::latest()->get();
        $applications = LoanApplication::latest()->get();

        // Bar chart: total credit per day
        $creditPerDay = LoanApplication::select(
            DB::raw('DATE(created_at) as date'),
            DB::raw('SUM(credit_amount) as total')
        )
        ->groupBy('date')
        ->orderBy('date', 'asc')
        ->get();

        // Doughnut chart: counts by status
        $statusCounts = LoanApplication::select('status', DB::raw('COUNT(*) as count'))
            ->groupBy('status')
            ->pluck('count', 'status'); // Collection like ['Approved'=>3, 'Rejected'=>1, ...]

        return view('admin.dashboard', compact(
            'users',
            'applications',
            'creditPerDay',
            'statusCounts'
        ));
    }

    /**
     * Show all users.
     */
    public function users()
    {
        $users = User::latest()->get();
        return view('users.index', compact('users'));
    }

    /**
     * Show all loan applications.
     */
    public function applications()
    {
        $applications = LoanApplication::latest()->get();
        return view('loan_applications.index', compact('applications'));
    }
}



