<?php

/**
 * Test script to demonstrate missed quiz calculation with zero scores
 * 
 * This script shows how the grading calculation now includes missed and invalid
 * quizzes as zero scores instead of excluding them entirely.
 */

require_once 'vendor/autoload.php';

// Example scenario:
// - 3 quizzes in the "quiz" component
// - Quiz 1: Student completed (80% score)
// - Quiz 2: Student missed (no attempt or invalid attempt)
// - Quiz 3: Student completed (90% score)

echo "=== Missed Quiz Calculation Test ===\n\n";

// OLD CALCULATION (before changes):
echo "OLD CALCULATION (missed quizzes excluded):\n";
echo "- Quiz 1: 80/100 = 80%\n";
echo "- Quiz 2: MISSED (excluded)\n";
echo "- Quiz 3: 90/100 = 90%\n";
echo "- Total Score: 80 + 90 = 170\n";
echo "- Total Max Score: 100 + 100 = 200\n";
echo "- Final Score: (170/200) × 100 = 85%\n\n";

// NEW CALCULATION (after changes):
echo "NEW CALCULATION (missed quizzes as zero):\n";
echo "- Quiz 1: 80/100 = 80%\n";
echo "- Quiz 2: 0/100 = 0% (missed/invalid)\n";
echo "- Quiz 3: 90/100 = 90%\n";
echo "- Total Score: 80 + 0 + 90 = 170\n";
echo "- Total Max Score: 100 + 100 + 100 = 300\n";
echo "- Final Score: (170/300) × 100 = 56.67%\n\n";

echo "IMPACT:\n";
echo "- Missed quizzes now count as zero scores\n";
echo "- This ensures all quizzes are included in the calculation\n";
echo "- Students are penalized for missing quizzes\n";
echo "- More accurate representation of overall performance\n\n";

echo "CHANGES MADE:\n";
echo "1. Modified GradingCalculationService::getExamScore()\n";
echo "2. Modified GradingCalculationService::getQuizScore()\n";
echo "3. Updated Student/LmsController::getComponentGrade()\n";
echo "4. Updated Instructor/GradingController::calculateComponentGrade()\n";
echo "5. Updated component breakdown methods in both controllers\n\n";

echo "The system now:\n";
echo "- Checks for any attempt (not just completed ones)\n";
echo "- Uses quiz's total_points for max score when attempt is missing/invalid\n";
echo "- Assigns zero score for missed/invalid attempts\n";
echo "- Includes all quizzes in the final calculation\n";

?>
