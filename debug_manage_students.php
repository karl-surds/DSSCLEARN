<?php

require_once 'vendor/autoload.php';

// Bootstrap Laravel
$app = require_once 'bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

use App\Models\LmsCourse;
use App\Models\LmsEnrollment;
use App\Models\User;

echo "=== Debug Manage Students Grade Calculation ===\n\n";

// Get the course
$course = LmsCourse::find(24); // Replace with actual course ID
if (!$course) {
    echo "Course not found!\n";
    exit;
}

echo "Course: {$course->title}\n";

// Get enrollments
$enrollments = LmsEnrollment::where('course_id', $course->id)
    ->with('student')
    ->get();

echo "Found " . $enrollments->count() . " enrollments\n\n";

// Get grading setting
$schoolYear = date('Y') . '-' . (date('Y') + 1);
$semester = null;

$gradingSetting = $course->gradingSettings()
    ->where('school_year', $schoolYear)
    ->when($semester, function($query) use ($semester) {
        return $query->where('semester', $semester);
    })
    ->first();

if (!$gradingSetting) {
    echo "No grading setting found for school year: $schoolYear\n";
    exit;
}

echo "Grading Setting: {$gradingSetting->id}\n";
echo "Formula: {$gradingSetting->gradingFormula->name}\n\n";

// Test grade calculation for first student
$enrollment = $enrollments->first();
if (!$enrollment) {
    echo "No enrollments found!\n";
    exit;
}

$student = $enrollment->student;
echo "Testing for student: {$student->name}\n";

$formula = $gradingSetting->gradingFormula;

// Get component breakdown
$componentBreakdown = [];
$quizzes = $course->quizzes()
    ->where('is_grading_quiz', true)
    ->with('attempts')
    ->get();

echo "Found " . $quizzes->count() . " grading quizzes\n";

// Group quizzes by term, component, and assessment type
$groupedQuizzes = [];

foreach ($quizzes as $quiz) {
    $attempt = $quiz->attempts()
        ->where('student_id', $student->id)
        ->where('status', 'completed')
        ->latest()
        ->first();

    if (!$attempt) {
        continue;
    }

    echo "Quiz: {$quiz->title} - Score: {$attempt->score}/{$attempt->max_score}\n";

    // Parse grading_component_path to determine exact placement
    $pathParts = [];
    if ($quiz->grading_component_path) {
        $pathParts = explode(' > ', $quiz->grading_component_path);
    }

    // Extract term, component, and assessment type from path
    $term = '';
    $component = '';
    $assessmentType = '';

    if (count($pathParts) >= 3) {
        $term = $pathParts[0]; // e.g., "midterm"
        $component = $pathParts[1]; // e.g., "laboratory" 
        $assessmentType = $pathParts[2]; // e.g., "exam"
    } else {
        // Fallback to direct grading_term and grading_component
        $term = $quiz->grading_term ?? '';
        $component = $quiz->grading_component ?? '';
        $assessmentType = $quiz->quiz_type ?? '';
    }

    echo "  Term: $term, Component: $component, Type: $assessmentType\n";

    // Create a unique key for grouping
    $key = strtolower($term) . '_' . strtolower($component) . '_' . strtolower($assessmentType);
    
    if (!isset($groupedQuizzes[$key])) {
        $groupedQuizzes[$key] = [
            'term' => $term,
            'component' => $component,
            'type' => $assessmentType,
            'attempts' => [],
            'total_score' => 0,
            'total_max_score' => 0,
            'total_weight' => 0
        ];
    }

    $weight = $quiz->grading_weight ?? 1.0;
    $groupedQuizzes[$key]['attempts'][] = [
        'quiz_id' => $quiz->id,
        'quiz_title' => $quiz->title,
        'score' => $attempt->score,
        'max_score' => $attempt->max_score,
        'weight' => $weight,
        'path' => $quiz->grading_component_path,
    ];
    
    $groupedQuizzes[$key]['total_score'] += ($attempt->score * $weight);
    $groupedQuizzes[$key]['total_max_score'] += ($attempt->max_score * $weight);
    $groupedQuizzes[$key]['total_weight'] += $weight;
}

echo "\nGrouped Quizzes:\n";
foreach ($groupedQuizzes as $key => $group) {
    echo "Key: $key\n";
    echo "  Term: {$group['term']}, Component: {$group['component']}, Type: {$group['type']}\n";
    echo "  Total Score: {$group['total_score']}, Max Score: {$group['total_max_score']}, Weight: {$group['total_weight']}\n";
    
    $accumulatedScore = 0;
    if ($group['total_weight'] > 0 && $group['total_max_score'] > 0) {
        $accumulatedScore = ($group['total_score'] / $group['total_max_score']) * 100;
    }
    
    echo "  Accumulated Score: " . number_format($accumulatedScore, 2) . "%\n\n";
    
    $componentBreakdown[] = [
        'term' => $group['term'],
        'component' => $group['component'],
        'type' => $group['type'],
        'score' => $accumulatedScore,
        'raw_score' => $group['total_score'],
        'max_score' => $group['total_max_score'],
        'weight' => $group['total_weight'],
        'attempts' => $group['attempts'],
        'path' => $group['attempts'][0]['path'] ?? '',
    ];
}

echo "Component Breakdown:\n";
foreach ($componentBreakdown as $component) {
    echo "  {$component['term']} > {$component['component']} > {$component['type']}: {$component['score']}%\n";
}

// Calculate term grades
$termGrades = [
    'midterm' => 0,
    'final_term' => 0
];

$formulaStructure = $formula->formula_structure;
$components = $formulaStructure['components'] ?? [];

echo "\nFormula Structure:\n";
print_r($components);

foreach (['midterm', 'final_term'] as $term) {
    if (!isset($components[$term])) {
        continue;
    }
    
    $termStructure = $components[$term];
    $termWeight = $termStructure['weight'] ?? 0.5;
    
    // Calculate lecture component
    $lectureScore = 0;
    if (isset($termStructure['sub_components']['lecture'])) {
        $lectureStructure = $termStructure['sub_components']['lecture'];
        $lectureWeight = $lectureStructure['weight'] ?? 0.6;
        
        $lectureTotal = 0;
        $lectureWeightTotal = 0;
        
        if (isset($lectureStructure['nested_sub_components'])) {
            foreach ($lectureStructure['nested_sub_components'] as $assessmentType => $assessmentData) {
                $assessmentWeight = $assessmentData['weight'] ?? 1;
                
                // Find score for this assessment type
                $score = 0;
                foreach ($componentBreakdown as $component) {
                    if (strtolower($component['term']) === strtolower($term) &&
                        strtolower($component['component']) === 'lecture' &&
                        strtolower($component['type']) === strtolower($assessmentType)) {
                        $score = $component['score'];
                        break;
                    }
                }
                
                echo "  {$term} > lecture > {$assessmentType}: {$score}% (weight: {$assessmentWeight})\n";
                
                $lectureTotal += ($score * $assessmentWeight);
                $lectureWeightTotal += $assessmentWeight;
            }
        }
        
        if ($lectureWeightTotal > 0) {
            $lectureScore = ($lectureTotal / $lectureWeightTotal) * $lectureWeight;
        }
    }
    
    // Calculate laboratory component
    $labScore = 0;
    if (isset($termStructure['sub_components']['laboratory'])) {
        $labStructure = $termStructure['sub_components']['laboratory'];
        $labWeight = $labStructure['weight'] ?? 0.4;
        
        $labTotal = 0;
        $labWeightTotal = 0;
        
        if (isset($labStructure['nested_sub_components'])) {
            foreach ($labStructure['nested_sub_components'] as $assessmentType => $assessmentData) {
                $assessmentWeight = $assessmentData['weight'] ?? 1;
                
                // Find score for this assessment type
                $score = 0;
                foreach ($componentBreakdown as $component) {
                    if (strtolower($component['term']) === strtolower($term) &&
                        strtolower($component['component']) === 'laboratory' &&
                        strtolower($component['type']) === strtolower($assessmentType)) {
                        $score = $component['score'];
                        break;
                    }
                }
                
                echo "  {$term} > laboratory > {$assessmentType}: {$score}% (weight: {$assessmentWeight})\n";
                
                $labTotal += ($score * $assessmentWeight);
                $labWeightTotal += $assessmentWeight;
            }
        }
        
        if ($labWeightTotal > 0) {
            $labScore = ($labTotal / $labWeightTotal) * $labWeight;
        }
    }
    
    // Calculate term grade
    $termGrades[$term] = $lectureScore + $labScore;
    echo "  {$term} Grade: " . number_format($termGrades[$term], 2) . "%\n";
}

// Calculate overall grade
$midtermWeight = $components['midterm']['weight'] ?? 0.5;
$finalTermWeight = $components['final_term']['weight'] ?? 0.5;

$midtermGrade = $termGrades['midterm'] ?? 0;
$finalTermGrade = $termGrades['final_term'] ?? 0;

$overallGrade = ($midtermGrade * $midtermWeight) + ($finalTermGrade * $finalTermWeight);

echo "\nFinal Calculation:\n";
echo "Midterm Grade: " . number_format($midtermGrade, 2) . "% (weight: {$midtermWeight})\n";
echo "Final Term Grade: " . number_format($finalTermGrade, 2) . "% (weight: {$finalTermWeight})\n";
echo "Overall Grade: " . number_format($overallGrade, 2) . "%\n";

echo "\n=== End Debug ===\n";
