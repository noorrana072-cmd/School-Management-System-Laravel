<?php
require __DIR__ . '/vendor/autoload.php';
$app = require_once __DIR__ . '/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use App\Models\User;
use Illuminate\Support\Facades\Hash;

$email = '2026-002@school.com';
$user = User::where('email', $email)->first();

echo "Checking login for: " . $email . "\n";
if ($user) {
    echo "User found in database.\n";
    echo "Role: " . $user->role . "\n";
    echo "Status: " . $user->status . "\n";
    
    $pass = 'student123';
    if (Hash::check($pass, $user->password)) {
        echo "Password 'student123' is CORRECT (Matches Hash).\n";
    } else {
        echo "!!! ERROR: Password 'student123' does NOT match hash.\n";
    }
} else {
    echo "!!! ERROR: User not found.\n";
}
