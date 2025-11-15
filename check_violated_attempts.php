<?php

require_once 'vendor/autoload.php';

use App\Models\LmsQuizAttempt;
use App\Models\LmsQuiz;
use App\Models\User;

// Bootstrap Laravel
$app = require_once 'bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

echo "=== CHECKING FOR VIOLATED QUIZ ATTEMPTS ===\n\n";

// Check for attempts with violations
$violatedAttempts = LmsQuizAttempt::where('violation_count', '>', 0)
    ->orWhere('status', 'invalid')
    ->with(['quiz', 'student'])
    ->get();

echo "Found " . $violatedAttempts->count() . " violated quiz attempts\n\n";

if ($violatedAttempts->count() > 0) {
    foreach ($violatedAttempts as $attempt) {
        echo "--- VIOLATED ATTEMPT ---\n";
        echo "Student: {$attempt->student->name}\n";
        echo "Quiz: {$attempt->quiz->title}\n";
        echo "Status: {$attempt->status}\n";
        echo "Violation Count: {$attempt->violation_count}\n";
        echo "Is Unlocked: " . ($attempt->is_unlocked ? 'Yes' : 'No') . "\n";
        echo "Score: {$attempt->percentage_score}%\n";
        echo "Attempt ID: {$attempt->id}\n\n";
    }
} else {
    echo "❌ No violated quiz attempts found!\n";
    echo "\nThis means:\n";
    echo "1. No students have violated quiz rules yet\n";
    echo "2. All quiz attempts are clean (no violations)\n";
    echo "3. The unlock feature only appears for violated attempts\n\n";
    
    echo "To test the unlock feature, you can:\n";
    echo "1. Create a test violation by manually updating a quiz attempt\n";
    echo "2. Or wait for a student to actually violate quiz rules\n\n";
    
    echo "Would you like me to create a test violation for demonstration?\n";
}

// Check all quiz attempts to see their status
echo "=== ALL QUIZ ATTEMPTS STATUS ===\n\n";

$allAttempts = LmsQuizAttempt::with(['quiz', 'student'])->get();

echo "Total quiz attempts: " . $allAttempts->count() . "\n\n";

$statusCounts = $allAttempts->groupBy('status');
foreach ($statusCounts as $status => $attempts) {
    echo "Status '{$status}': " . $attempts->count() . " attempts\n";
}

$violationCounts = $allAttempts->where('violation_count', '>', 0)->count();
echo "Attempts with violations: {$violationCounts}\n";

$unlockedCounts = $allAttempts->where('is_unlocked', true)->count();
echo "Unlocked attempts: {$unlockedCounts}\n\n";

if ($allAttempts->count() > 0) {
    echo "Sample attempts:\n";
    foreach ($allAttempts->take(5) as $attempt) {
        echo "- {$attempt->student->name} | {$attempt->quiz->title} | Status: {$attempt->status} | Violations: {$attempt->violation_count} | Unlocked: " . ($attempt->is_unlocked ? 'Yes' : 'No') . "\n";
    }
}
