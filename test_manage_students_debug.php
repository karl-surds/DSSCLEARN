<?php

require_once 'vendor/autoload.php';

use App\Models\User;
use App\Models\LmsCourse;
use App\Models\LmsEnrollment;
use App\Models\CourseGradingSetting;
use App\Models\GradingFormula;

// Bootstrap Laravel
$app = require_once 'bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

echo "=== Testing manageStudents Grade Calculation ===\n\n";

// Get the instructor (assuming it's the first instructor)
$instructor = User::where('role', 'instructor')->first();
if (!$instructor) {
    echo "No instructor found!\n";
    exit;
}

echo "Instructor: {$instructor->name}\n";

// Get the course (assuming it's course ID 24)
$course = LmsCourse::find(24);
if (!$course) {
    echo "Course 24 not found!\n";
    exit;
}

echo "Course: {$course->title}\n";

// Get enrollments for this course
$enrollments = LmsEnrollment::where('course_id', 24)
    ->with(['student'])
    ->get();

echo "Enrollments count: " . $enrollments->count() . "\n\n";

foreach ($enrollments as $enrollment) {
    $student = $enrollment->student;
    echo "Student: {$student->name}\n";
    
    // Get grading setting for this course
    $schoolYear = date('Y') . '-' . (date('Y') + 1);
    $semester = null;
    
    $gradingSetting = $course->gradingSettings()
        ->where('school_year', $schoolYear)
        ->when($semester, function($query) use ($semester) {
            return $query->where('semester', $semester);
        })
        ->first();
    
    if ($gradingSetting) {
        echo "  Grading Setting found: {$gradingSetting->id}\n";
        
        if ($gradingSetting->gradingFormula) {
            $formula = $gradingSetting->gradingFormula;
            echo "  Formula found: {$formula->name}\n";
            echo "  Formula type: {$formula->formula_type}\n";
            
            // Test the component breakdown
            $controller = new \App\Http\Controllers\Instructor\LmsController();
            $componentBreakdown = $controller->getComponentBreakdown($student, $course, $schoolYear, $semester, $formula);
            
            echo "  Component Breakdown:\n";
            print_r($componentBreakdown);
            
            // Test term grades calculation
            $termGrades = $controller->calculateTermGradesFromBreakdown($componentBreakdown, $formula);
            
            echo "  Term Grades:\n";
            print_r($termGrades);
            
            // Calculate overall grade
            $rawFormulaStructure = $formula->formula_structure;
            $components = $rawFormulaStructure['components'] ?? [];
            
            $midtermWeight = $components['midterm']['weight'] ?? 0.5;
            $finalTermWeight = $components['final_term']['weight'] ?? 0.5;
            
            $midtermGrade = $termGrades['midterm'] ?? 0;
            $finalTermGrade = $termGrades['final_term'] ?? 0;
            
            $overallGrade = ($midtermGrade * $midtermWeight) + ($finalTermGrade * $finalTermWeight);
            
            echo "  Overall Grade: {$overallGrade}%\n";
            
        } else {
            echo "  No grading formula found!\n";
        }
    } else {
        echo "  No grading setting found for school year: {$schoolYear}\n";
    }
    
    echo "\n";
}

echo "=== Test Complete ===\n";
