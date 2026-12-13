<?php
require __DIR__ . '/vendor/autoload.php';
$app = require_once __DIR__ . '/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use Illuminate\Support\Facades\Auth;

$login_id = '2026-002'; // Student Roll No
$password = 'student123';

// Mocking the logic from LoginController
if (!filter_var($login_id, FILTER_VALIDATE_EMAIL)) {
    $email = $login_id . '@school.com';
} else {
    $email = $login_id;
}

echo "Attempting login for: " . $email . "\n";

$credentials = ['email' => $email, 'password' => $password];

if (Auth::attempt($credentials)) {
    echo "SUCCESS: Login successful!\n";
    echo "User Role: " . Auth::user()->role . "\n";
} else {
    echo "FAILED: Invalid credentials.\n";
    
    // Debug: Check if user even exists
    $user = \App\Models\User::where('email', $email)->first();
    if (!$user) {
        echo "Reason: User with this email does not exist in 'users' table.\n";
    } else {
        echo "Reason: Password does not match or some other Auth issue.\n";
    }
}
