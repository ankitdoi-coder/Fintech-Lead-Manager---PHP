<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('leads', function (Blueprint $table) {
            $table->id();
            $table->string('full_name', 100);
            $table->string('mobile_number', 15)->unique(); 
            $table->string('email_id', 150);
            $table->date('date_of_birth');
            $table->string('city', 100);
            $table->string('pincode', 10);
            $table->enum('loan_type', ['Home Loan', 'LAP']);
            $table->enum('employment_type', ['Salaried', 'Self Employed']);
            $table->decimal('monthly_income', 12, 2);
            $table->decimal('loan_amount_required', 12, 2);
            $table->decimal('property_value', 12, 2);
            $table->integer('credit_score')->nullable(); 
            $table->string('bre_status', 20)->default('Pending');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('leads');
    }
};