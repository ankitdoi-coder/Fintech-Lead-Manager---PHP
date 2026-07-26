<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('business_rules', function (Blueprint $table) {
            $table->id();
            $table->string('rule_name'); //  Minimum Credit Score
            $table->string('field_to_check'); // credit_score
            $table->string('operator'); // >=, <=
            $table->string('value'); //  700, 30000
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('business_rules');
    }
};