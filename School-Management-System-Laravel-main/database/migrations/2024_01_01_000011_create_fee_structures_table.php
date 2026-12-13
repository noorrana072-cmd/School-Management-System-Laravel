<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Fee Structures table - class ke hisaab se fee ka structure
     */
    public function up(): void
    {
        Schema::create('fee_structures', function (Blueprint $table) {
            $table->id();
            $table->foreignId('class_id')
                  ->constrained('classes')->cascadeOnDelete();
            $table->string('fee_type');           // e.g. "Tuition Fee", "Exam Fee"
            $table->decimal('amount', 10, 2);    // Fee ki raqam
            $table->date('due_date');             // Aakhri tarikh
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('fee_structures');
    }
};
