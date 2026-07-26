<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Lead extends Model
{
    use HasFactory;

    protected $fillable = [
        'full_name',
        'mobile_number',
        'email_id',
        'date_of_birth',
        'city',
        'pincode',
        'loan_type',
        'employment_type',
        'monthly_income',
        'loan_amount_required',
        'property_value',
        'credit_score', 
        'bre_status',
    ];
}