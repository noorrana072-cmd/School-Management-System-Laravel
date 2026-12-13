<?php
require __DIR__.'/vendor/autoload.php';
$app = require_once __DIR__.'/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use App\Models\ClassRoom;
use App\Models\Student;
use App\Models\User;

$class = ClassRoom::first();
if (!$class) {
    echo "ERROR: No classes found in database!";
    exit;
}

$lastSeq = Student::where('class_id', $class->id)->max('roll_no_sequence') ?? 0;
$nextSeq = $lastSeq + 1;

$cleanName = preg_replace('/[^0-9]/', '', $class->class_name);
$roll = sprintf("%s%s-%03d", $cleanName, $class->section, $nextSeq);

$user = User::create([
    'name'     => 'Test Student',
    'email'    => $roll . '@school.com',
    'password' => bcrypt('student123'),
    'role'     => 'student',
    'status'   => 'active'
]);

Student::create([
    'user_id'          => $user->id,
    'name'             => 'Test Student',
    'roll_no'          => $roll,
    'roll_no_sequence' => $nextSeq,
    'class_id'         => $class->id,
    'dob'              => '2010-01-01',
    'gender'           => 'male',
    'address'          => 'Test Address',
    'admission_date'   => date('Y-m-d'),
    'status'           => 'active'
]);

echo "SUCCESS! NEW ROLL NO: " . $roll;
