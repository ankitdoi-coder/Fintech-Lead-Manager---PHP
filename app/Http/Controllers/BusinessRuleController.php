<?php

namespace App\Http\Controllers;

use App\Models\BusinessRule;
use Illuminate\Http\Request;

class BusinessRuleController extends Controller
{
    // Fetch all rules for the admin view
    public function index()
    {
        return response()->json([
            'status' => 'success',
            'data' => BusinessRule::all()
        ], 200);
    }

    // Store a new rule
    public function store(Request $request)
    {
        $validated = $request->validate([
            'rule_name' => 'required|string|max:255',
            'field_to_check' => 'required|string|max:100',
            'operator' => 'required|in:>=,<=,>,<,==',
            'value' => 'required|numeric',
        ]);

        $rule = BusinessRule::create($validated);

        return response()->json([
            'status' => 'success',
            'message' => 'Business rule created successfully',
            'data' => $rule
        ], 201);
    }

    // Update an existing rule
    public function update(Request $request, $id)
    {
        $rule = BusinessRule::findOrFail($id);

        $validated = $request->validate([
            'rule_name' => 'required|string|max:255',
            'field_to_check' => 'required|string|max:100',
            'operator' => 'required|in:>=,<=,>,<,==',
            'value' => 'required|numeric',
        ]);

        $rule->update($validated);

        return response()->json([
            'status' => 'success',
            'message' => 'Business rule updated successfully',
            'data' => $rule
        ], 200);
    }

    // Delete a rule
    public function destroy($id)
    {
        $rule = BusinessRule::findOrFail($id);
        $rule->delete();

        return response()->json([
            'status' => 'success',
            'message' => 'Business rule deleted successfully'
        ], 200);
    }
}