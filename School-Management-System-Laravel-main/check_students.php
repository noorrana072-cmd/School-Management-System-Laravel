<?php
require __DIR__ . '/vendor/autoload.php';
$app = require_once __DIR__ . '/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use App\Models\Student;
use App\Models\User;

echo "--- Student Account Check ---\n";
$students = Student::with('user')->latest()->take(5)->get();

if ($students->isEmpty()) {
    echo "No students found in database.\n";
}

foreach ($students as $s) {
    echo "Name: " . $s->name . "\n";
    echo "Roll No: " . $s->roll_no . "\n";
    echo "Linked User ID: " . ($s->user_id ?? 'NULL') . "\n";
    if ($s->user) {
        echo "User Email: " . $s->user->email . "\n";
        echo "User Role: " . $s->user->role . "\n";
    } else {
        echo "!!! WARNING: No User account linked to this student.\n";
    }
    echo "---------------------------\n";
}
