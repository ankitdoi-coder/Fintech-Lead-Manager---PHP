<?php

namespace App\Http\Controllers;

use App\Models\Lead;
use App\Services\CreditScoreService;
use App\Services\BusinessRuleEngineService; 
use Illuminate\Http\Request;

class LeadController extends Controller
{
    public function store(
        Request $request, 
        CreditScoreService $creditScoreService,
        BusinessRuleEngineService $breService 
    ) {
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

        // 1. Fetch the mock credit score
        $score = $creditScoreService->fetchScore($validatedData['mobile_number']);
        $validatedData['credit_score'] = $score;

        // 2. Execute the Business Rule Engine
        $breResult = $breService->evaluate($validatedData);
        $validatedData['bre_status'] = $breResult['status'];

        // 3. Store the lead
        $lead = Lead::create($validatedData);

        // 4. Return the full JSON response, matching Module 7 requirements
        return response()->json([
            'status' => 'success',
            'message' => 'Lead successfully submitted.',
            'lead_id' => $lead->id,
            'credit_score' => $score,
            'bre_status' => $breResult['status'],
            'rejection_reasons' => $breResult['reasons'], // Includes dynamic reasons if failed
            'data' => $lead
        ], 201);
    }
}