<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Students table create karo
     */
    public function up(): void
    {
        Schema::create('students', function (Blueprint $table) {
            $table->id();
            $table->string('name');                         // Student ka naam
            $table->string('roll_no')->unique();            // Roll number unique hoga
            $table->date('dob');                            // Date of birth
            $table->enum('gender', ['male', 'female', 'other']);
            $table->text('address');                        // Ghar ka address
            $table->foreignId('parent_id')->nullable()
                  ->constrained('users')->nullOnDelete();   // Parent user se link
            $table->foreignId('class_id')
                  ->constrained('classes')->cascadeOnDelete(); // Class se link
            $table->date('admission_date');                 // Admission ki tarikh
            $table->enum('status', ['active', 'inactive'])->default('active');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('students');
    }
};
