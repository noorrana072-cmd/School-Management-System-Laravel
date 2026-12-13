<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Users table mein role aur status columns add karo
     */
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            // User ka role: admin, teacher, ya parent
            $table->enum('role', ['admin', 'teacher', 'parent'])->default('parent')->after('password');
            // Account active hai ya nahi
            $table->enum('status', ['active', 'inactive'])->default('active')->after('role');
        });
    }

    /**
     * Columns wapas hata do (rollback)
     */
    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn(['role', 'status']);
        });
    }
};
