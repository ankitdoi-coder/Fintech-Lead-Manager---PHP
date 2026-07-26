<?php

namespace App\Http\Controllers;

use App\Models\Lead;
use App\Services\CreditScoreService;
use App\Services\BusinessRuleEngineService;
use Illuminate\Http\Request;

class LeadController extends Controller
{
    /**
     * FETCH LEADS: Admin endpoint to view, search, and filter leads
     */
    public function index(Request $request)
    {
        $query = Lead::query();

        // 1. Filter by BRE Status (e.g., ?bre_status=Eligible)
        if ($request->has('bre_status') && $request->bre_status !== '') {
            $query->where('bre_status', $request->bre_status);
        }

        // 2. Search by Name or Mobile Number (e.g., ?search=Ankit)
        if ($request->has('search') && $request->search !== '') {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('full_name', 'like', "%{$search}%")
                  ->orWhere('mobile_number', 'like', "%{$search}%");
            });
        }

        // 3. Return results paginated (10 per page)
        $leads = $query->orderBy('created_at', 'desc')->paginate(10);

        return response()->json([
            'status' => 'success',
            'data' => $leads
        ], 200);
    }

    /**
     * STORE LEAD: Public endpoint for the Customer Form
     */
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

        // 4. Return the full JSON response
        return response()->json([
            'status' => 'success',
            'message' => 'Lead successfully submitted.',
            'lead_id' => $lead->id,
            'credit_score' => $score,
            'bre_status' => $breResult['status'],
            'rejection_reasons' => $breResult['reasons'],
            'data' => $lead
        ], 201);
    }
}