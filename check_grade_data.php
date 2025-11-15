<?php

require_once 'vendor/autoload.php';

$app = require_once 'bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

use App\Models\GradeEquivalentRange;

echo "Current grade_point values:\n";
$ranges = GradeEquivalentRange::select('grade_point')->get();
foreach ($ranges as $range) {
    echo $range->grade_point . "\n";
}
