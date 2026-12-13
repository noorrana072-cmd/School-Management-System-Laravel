<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Exam Schedule table - kaunsa subject kab aur kahan hoga
     */
    public function up(): void
    {
        Schema::create('exam_schedule', function (Blueprint $table) {
            $table->id();
            $table->foreignId('exam_id')
                  ->constrained('exams')->cascadeOnDelete();
            $table->foreignId('subject_id')
                  ->constrained('subjects')->cascadeOnDelete();
            $table->date('date');                   // Exam ki date
            $table->time('start_time');             // Shuru hone ka waqt
            $table->time('end_time');               // Khatam hone ka waqt
            $table->string('room')->nullable();     // Room/Hall number
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('exam_schedule');
    }
};
