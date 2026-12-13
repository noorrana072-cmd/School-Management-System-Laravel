<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Fee Payments table - student ki fee payment record
     */
    public function up(): void
    {
        Schema::create('fee_payments', function (Blueprint $table) {
            $table->id();
            $table->foreignId('student_id')
                  ->constrained('students')->cascadeOnDelete();
            $table->foreignId('fee_structure_id')
                  ->constrained('fee_structures')->cascadeOnDelete();
            $table->decimal('amount_paid', 10, 2);  // Kitni fee di
            $table->date('payment_date');            // Kab di
            $table->string('payment_method')->default('cash'); // cash, bank, online
            $table->string('receipt_no')->unique();  // Unique receipt number
            $table->enum('status', ['paid', 'unpaid', 'partial'])->default('unpaid');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('fee_payments');
    }
};
