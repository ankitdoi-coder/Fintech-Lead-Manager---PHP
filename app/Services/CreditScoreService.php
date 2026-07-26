<?php

namespace App\Services;

use Illuminate\Support\Facades\Log;

class CreditScoreService
{
    public function fetchScore(string $mobileNumber): ?int
    {
        try {
            // credit bureau API are paid so we are mocking it using rand
            return rand(550, 850);
        } catch (\Exception $e) {
            Log::error('Credit API Error: ' . $e->getMessage());
            return null;
        }
    }
}