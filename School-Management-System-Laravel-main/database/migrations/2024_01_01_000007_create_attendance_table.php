<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Attendance table create karo
     */
    public function up(): void
    {
        Schema::create('attendance', function (Blueprint $table) {
            $table->id();
            $table->foreignId('student_id')
                  ->constrained('students')->cascadeOnDelete();
            $table->foreignId('class_id')
                  ->constrained('classes')->cascadeOnDelete();
            $table->date('date');                           // Attendance ki date
            $table->enum('status', ['present', 'absent', 'leave'])->default('absent');
            $table->foreignId('marked_by')
                  ->constrained('users')->cascadeOnDelete(); // Kisne mark kiya
            $table->timestamps();

            // Ek student ki ek din mein ek baar attendance
            $table->unique(['student_id', 'date']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('attendance');
    }
};
