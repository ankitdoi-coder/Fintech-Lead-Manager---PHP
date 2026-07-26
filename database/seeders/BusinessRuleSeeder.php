<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\BusinessRule;

class BusinessRuleSeeder extends Seeder
{
    public function run(): void
    {
        
        BusinessRule::truncate();

        $rules = [
            [
                'rule_name' => 'Minimum Age',
                'field_to_check' => 'age', 
                'operator' => '>=',
                'value' => '21',
            ],
            [
                'rule_name' => 'Maximum Age',
                'field_to_check' => 'age',
                'operator' => '<=',
                'value' => '60',
            ],
            [
                'rule_name' => 'Minimum Monthly Income',
                'field_to_check' => 'monthly_income',
                'operator' => '>=',
                'value' => '30000',
            ],
            [
                'rule_name' => 'Minimum Credit Score',
                'field_to_check' => 'credit_score',
                'operator' => '>=',
                'value' => '700',
            ],
            [
                'rule_name' => 'Maximum Loan Amount (80% of Property)',
                'field_to_check' => 'loan_to_value_ratio', 
                'operator' => '<=',
                'value' => '80', 
            ]
        ];

        foreach ($rules as $rule) {
            BusinessRule::create($rule);
        }
    }
}