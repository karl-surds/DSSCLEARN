<?php

require_once 'vendor/autoload.php';

use App\Models\LmsQuiz;
use App\Models\LmsLesson;
use App\Models\LmsLessonSchedule;
use App\Models\LmsAttendance;
use App\Models\LmsEnrollment;
use App\Models\User;

// Bootstrap Laravel
$app = require_once 'bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

echo "=== QUIZ ACCESS DEBUG FOR SPECIFIC LESSONS ===\n\n";

// Get the lessons from your completed schedules
$completedSchedules = LmsLessonSchedule::where('status', 'completed')
    ->whereNotNull('lesson_id')
    ->with(['lesson.module.course'])
    ->get();

echo "Found " . $completedSchedules->count() . " completed lesson-specific schedules\n\n";

foreach ($completedSchedules as $schedule) {
    echo "--- SCHEDULE: {$schedule->title} ---\n";
    echo "Lesson: {$schedule->lesson->title} (ID: {$schedule->lesson->id})\n";
    echo "Course: {$schedule->lesson->module->course->title} (ID: {$schedule->lesson->module->course->id})\n";
    echo "Date: {$schedule->scheduled_at->format('Y-m-d H:i')}\n\n";
    
    $lesson = $schedule->lesson;
    $course = $schedule->lesson->module->course;
    
    // Check quizzes for this lesson
    $quizzes = LmsQuiz::where('lesson_id', $lesson->id)->get();
    echo "Quizzes for this lesson: " . $quizzes->count() . "\n";
    
    foreach ($quizzes as $quiz) {
        echo "  - {$quiz->title} (ID: {$quiz->id}) - Published: " . ($quiz->is_published ? 'Yes' : 'No') . "\n";
        
        if ($quiz->is_published) {
            // Test quiz access for a few students
            $enrollments = LmsEnrollment::where('course_id', $course->id)
                ->where('status', 'active')
                ->with(['student'])
                ->limit(3)
                ->get();
            
            echo "    Testing quiz access for " . $enrollments->count() . " students:\n";
            
            foreach ($enrollments as $enrollment) {
                $student = $enrollment->student;
                
                // Check attendance for this student
                $attendance = LmsAttendance::where('lesson_id', $lesson->id)
                    ->where('schedule_id', $schedule->id)
                    ->where('student_id', $student->id)
                    ->where('course_id', $course->id)
                    ->first();
                
                if ($attendance && $attendance->is_present) {
                    echo "      ✅ {$student->name} - CAN ACCESS (Present)\n";
                } else {
                    echo "      ❌ {$student->name} - CANNOT ACCESS (" . 
                        ($attendance ? ($attendance->is_present ? 'Present' : 'Absent') : 'No attendance record') . ")\n";
                }
            }
        }
    }
    
    echo "\n";
}

// Let's also check if there are any quiz access issues by testing the actual quiz access logic
echo "=== TESTING QUIZ ACCESS LOGIC ===\n\n";

$testQuizzes = LmsQuiz::where('is_published', true)
    ->whereNotNull('lesson_id')
    ->with(['lesson.module.course'])
    ->limit(3)
    ->get();

foreach ($testQuizzes as $quiz) {
    echo "Testing Quiz: {$quiz->title}\n";
    echo "Lesson: {$quiz->lesson->title}\n";
    echo "Course: {$quiz->lesson->module->course->title}\n";
    
    $course = $quiz->lesson->module->course;
    
    // Get a test student
    $testStudent = LmsEnrollment::where('course_id', $course->id)
        ->where('status', 'active')
        ->with(['student'])
        ->first();
    
    if ($testStudent) {
        echo "Testing with student: {$testStudent->student->name}\n";
        
        // Simulate the quiz access check
        $schedules = LmsLessonSchedule::where('lesson_id', $quiz->lesson_id)
            ->where('course_id', $course->id)
            ->where('status', 'completed')
            ->orderBy('scheduled_at', 'desc')
            ->get();
        
        echo "Completed schedules for this lesson: " . $schedules->count() . "\n";
        
        if ($schedules->count() > 0) {
            $latestSchedule = $schedules->first();
            echo "Latest completed schedule: {$latestSchedule->title} ({$latestSchedule->scheduled_at->format('Y-m-d H:i')})\n";
            
            $attendance = LmsAttendance::where('lesson_id', $quiz->lesson_id)
                ->where('schedule_id', $latestSchedule->id)
                ->where('student_id', $testStudent->student_id)
                ->where('course_id', $course->id)
                ->first();
            
            if ($attendance && $attendance->is_present) {
                echo "✅ Student CAN access this quiz\n";
            } else {
                echo "❌ Student CANNOT access this quiz\n";
                echo "   Attendance record: " . ($attendance ? ($attendance->is_present ? 'Present' : 'Absent') : 'Not found') . "\n";
            }
        } else {
            echo "❌ No completed schedules found for this lesson\n";
        }
    } else {
        echo "❌ No enrolled students found for this course\n";
    }
    
    echo "\n";
}

echo "=== DIAGNOSTIC COMPLETE ===\n";
