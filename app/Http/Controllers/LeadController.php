<?php

namespace App\Http\Controllers;

use App\Models\Lead;
use App\Services\CreditScoreService;
use Illuminate\Http\Request;

class LeadController extends Controller
{
    public function store(Request $request, CreditScoreService $creditScoreService)
    {
        // Validate the incoming JSON payload
        $validatedData = $request->validate([
            'full_name' => 'required|string|max:100',
            'mobile_number' => 'required|string|max:15|unique:leads',
            'email_id' => 'required|email|max:150',
            'date_of_birth' => 'required|date',
            'city' => 'required|string|max:100',
            'pincode' => 'required|string|max:10',
            'loan_type' => 'required|in:Home Loan,LAP',
            'employment_type' => 'required|in:Salaried,Self Employed',
            'monthly_income' => 'required|numeric|min:0',
            'loan_amount_required' => 'required|numeric|min:0',
            'property_value' => 'required|numeric|min:0',
        ]);

        // get the credit Score of the cutsomer 
        $score = $creditScoreService->fetchScore($validatedData['mobile_number']);
        
        // Attach the score to the validated data before saving
        $validatedData['credit_score'] = $score;

        // Save directly to the database
        $lead = Lead::create($validatedData);

        // Return a success JSON response with the score displayed
        return response()->json([
            'status' => 'success',
            'message' => 'Lead successfully submitted.',
            'credit_score' => $score,
            'data' => $lead
        ], 201);
    }
}