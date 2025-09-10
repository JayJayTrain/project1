<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class LoanApplication extends Model
{
    use HasFactory;

    protected $fillable = [
        // 1. Company & Contact Details
        'legal_name',
        'business_type',
        'registration_number',
        'address',
        'region',
        'contact_person',
        'contact_role',
        'contact_phone',
        'contact_email',

        // 2. Business Profile
        'years_operation',
        'staff_count',
        'ownership_type',
        'parent_company',
        'suppliers',

        // 3. Financial Indicators
        'annual_revenue',
        'avg_monthly_purchases',
        'largest_invoice',
        'bank_account',
        'tax_certificate',

        // 4. Payment Behavior
        'current_credit_limit',
        'requested_credit_limit',
        'avg_payment_period',
        'past_defaults',
        'trade_references',

        // 5. Credit Request
        'credit_amount',
        'payment_terms',
    ];
}

