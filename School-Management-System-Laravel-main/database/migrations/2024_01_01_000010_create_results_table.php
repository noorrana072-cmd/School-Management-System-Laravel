<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Results table - student ka exam mein result
     */
    public function up(): void
    {
        Schema::create('results', function (Blueprint $table) {
            $table->id();
            $table->foreignId('student_id')
                  ->constrained('students')->cascadeOnDelete();
            $table->foreignId('exam_id')
                  ->constrained('exams')->cascadeOnDelete();
            $table->foreignId('subject_id')
                  ->constrained('subjects')->cascadeOnDelete();
            $table->decimal('marks_obtained', 5, 2);  // Hasil marks
            $table->decimal('total_marks', 5, 2);     // Total marks
            $table->string('grade', 5)->nullable();   // A+, A, B, etc. (auto-calculated)
            $table->timestamps();

            // Ek student ek exam mein ek subject mein sirf ek result
            $table->unique(['student_id', 'exam_id', 'subject_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('results');
    }
};
