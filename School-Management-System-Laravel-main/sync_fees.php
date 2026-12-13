<?php
require __DIR__.'/bootstrap/app.php';
$app = require_once __DIR__.'/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use App\Models\FeeStructure;

$structures = FeeStructure::with('classRoom')->get();
foreach($structures as $fs) {
    $name = $fs->classRoom->class_name;
    if(preg_match('/[1-3]/', $name)) {
        $fs->update(['amount' => 2000]);
    } elseif(preg_match('/[4-6]/', $name)) {
        $fs->update(['amount' => 2500]);
    }
}
echo "Fee Structures Synced Successfully!";
