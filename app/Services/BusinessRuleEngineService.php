<?php

namespace App\Services;

use App\Models\BusinessRule;
use Carbon\Carbon;

class BusinessRuleEngineService
{
    /**
     * Evaluates the lead data against dynamic rules stored in the database.
     */
    public function evaluate(array $leadData): array
    {
        // Fetch all active rules from the database
        $rules = BusinessRule::all();
        $reasons = [];

        // Calculate the derived fields (Age and Loan-to-Value Ratio)
        $age = Carbon::parse($leadData['date_of_birth'])->age;
        $loanToValueRatio = ($leadData['loan_amount_required'] / $leadData['property_value']) * 100;

        // Map the fields from the database strings to the actual application values
        $context = [
            'age' => $age,
            'monthly_income' => $leadData['monthly_income'],
            'credit_score' => $leadData['credit_score'],
            'loan_to_value_ratio' => $loanToValueRatio,
        ];

        // Process each rule dynamically
        foreach ($rules as $rule) {
            $field = $rule->field_to_check;
            
            if (!isset($context[$field])) {
                continue; // Skip if the field isn't mapped
            }

            $actualValue = $context[$field];
            $expectedValue = (float) $rule->value;
            $passed = false;

            // Dynamically evaluate operators
            switch ($rule->operator) {
                case '>=':
                    $passed = $actualValue >= $expectedValue;
                    break;
                case '<=':
                    $passed = $actualValue <= $expectedValue;
                    break;
                case '>':
                    $passed = $actualValue > $expectedValue;
                    break;
                case '<':
                    $passed = $actualValue < $expectedValue;
                    break;
                case '==':
                    $passed = $actualValue == $expectedValue;
                    break;
            }

            // If the rule fails, record a rejection reason
            if (!$passed) {
                $reasons[] = "{$rule->rule_name} criteria not met. (Expected {$rule->operator} {$expectedValue}, got {$actualValue})";
            }
        }

        return [
            'status' => count($reasons) === 0 ? 'Eligible' : 'Not Eligible',
            'reasons' => $reasons
        ];
    }
}