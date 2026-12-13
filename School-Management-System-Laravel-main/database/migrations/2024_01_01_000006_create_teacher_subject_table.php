<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Teacher-Subject pivot table (Many-to-Many relationship)
     */
    public function up(): void
    {
        Schema::create('teacher_subject', function (Blueprint $table) {
            $table->id();
            $table->foreignId('teacher_id')
                  ->constrained('teachers')->cascadeOnDelete();
            $table->foreignId('subject_id')
                  ->constrained('subjects')->cascadeOnDelete();
            $table->foreignId('class_id')
                  ->constrained('classes')->cascadeOnDelete();
            $table->timestamps();

            // Ek teacher ek subject ek class mein sirf ek baar assign ho
            $table->unique(['teacher_id', 'subject_id', 'class_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('teacher_subject');
    }
};
