<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Teachers table create karo
     */
    public function up(): void
    {
        Schema::create('teachers', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')
                  ->constrained('users')->cascadeOnDelete(); // User account se link
            $table->string('employee_code')->unique();       // Unique employee ID
            $table->string('qualification');                 // e.g. "M.Ed", "B.Sc"
            $table->date('joining_date');                    // Joining ki tarikh
            $table->string('phone', 15);                    // Phone number
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('teachers');
    }
};
