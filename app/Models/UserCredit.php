<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class UserCredit extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'location',
        'income',
        'loan_request',
        'payment_period',
        'credit_score',
    ];
}
