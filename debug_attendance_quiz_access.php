<?php

require_once 'vendor/autoload.php';

use Illuminate\Support\Facades\DB;
use App\Models\LmsQuiz;
use App\Models\LmsLesson;
use App\Models\LmsLessonSchedule;
use App\Models\LmsAttendance;
use App\Models\LmsEnrollment;
use App\Models\User;

// Bootstrap Laravel
$app = require_once 'bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

echo "=== ATTENDANCE & QUIZ ACCESS DIAGNOSTIC TOOL ===\n\n";

// Get all quizzes with lesson_id (lesson-based quizzes)
$quizzes = LmsQuiz::whereNotNull('lesson_id')->with(['lesson.module.course'])->get();

echo "Found " . $quizzes->count() . " lesson-based quizzes\n\n";

foreach ($quizzes as $quiz) {
    echo "--- QUIZ: {$quiz->title} (ID: {$quiz->id}) ---\n";
    echo "Lesson: {$quiz->lesson->title} (ID: {$quiz->lesson->id})\n";
    echo "Course: {$quiz->lesson->module->course->title} (ID: {$quiz->lesson->module->course->id})\n";
    echo "Published: " . ($quiz->is_published ? 'Yes' : 'No') . "\n\n";
    
    $lesson = $quiz->lesson;
    $course = $lesson->module->course;
    
    // Check schedules for this lesson
    $schedules = LmsLessonSchedule::where('lesson_id', $lesson->id)
        ->where('course_id', $course->id)
        ->orderBy('scheduled_at', 'desc')
        ->get();
    
    echo "Schedules for this lesson: " . $schedules->count() . "\n";
    
    if ($schedules->count() > 0) {
        foreach ($schedules as $schedule) {
            echo "  - Schedule ID: {$schedule->id}, Date: {$schedule->scheduled_at->format('Y-m-d H:i')}, Status: {$schedule->status}\n";
        }
        
        // Get the latest completed schedule
        $latestSchedule = $schedules->where('status', 'completed')->first();
        
        if ($latestSchedule) {
            echo "\nLatest completed schedule: ID {$latestSchedule->id} ({$latestSchedule->scheduled_at->format('Y-m-d H:i')})\n";
            
            // Check attendance for this schedule
            $attendances = LmsAttendance::where('lesson_id', $lesson->id)
                ->where('schedule_id', $latestSchedule->id)
                ->where('course_id', $course->id)
                ->with(['student'])
                ->get();
            
            echo "Attendance records for this schedule: " . $attendances->count() . "\n";
            
            $presentCount = $attendances->where('is_present', true)->count();
            $absentCount = $attendances->where('is_present', false)->count();
            
            echo "  - Present: {$presentCount}\n";
            echo "  - Absent: {$absentCount}\n";
            
            // Check enrolled students
            $enrollments = LmsEnrollment::where('course_id', $course->id)
                ->where('status', 'active')
                ->with(['student'])
                ->get();
            
            echo "Enrolled students: " . $enrollments->count() . "\n";
            
            // Check which students can access the quiz
            $canAccessQuiz = [];
            $cannotAccessQuiz = [];
            
            foreach ($enrollments as $enrollment) {
                $attendance = $attendances->where('student_id', $enrollment->student_id)->first();
                
                if ($attendance && $attendance->is_present) {
                    $canAccessQuiz[] = $enrollment->student->name . " (ID: {$enrollment->student_id})";
                } else {
                    $cannotAccessQuiz[] = $enrollment->student->name . " (ID: {$enrollment->student_id}) - " . 
                        ($attendance ? ($attendance->is_present ? 'Present' : 'Absent') : 'No attendance record');
                }
            }
            
            echo "\nStudents who CAN access quiz: " . count($canAccessQuiz) . "\n";
            foreach ($canAccessQuiz as $student) {
                echo "  ✓ {$student}\n";
            }
            
            echo "\nStudents who CANNOT access quiz: " . count($cannotAccessQuiz) . "\n";
            foreach ($cannotAccessQuiz as $student) {
                echo "  ✗ {$student}\n";
            }
            
        } else {
            echo "\n❌ NO COMPLETED SCHEDULES FOUND!\n";
            echo "This is likely the problem. You need to mark a schedule as 'completed'.\n";
        }
    } else {
        echo "\n❌ NO SCHEDULES FOUND!\n";
        echo "This is the problem. You need to create schedules for this lesson.\n";
    }
    
    echo "\n" . str_repeat("=", 80) . "\n\n";
}

echo "\n=== DIAGNOSTIC COMPLETE ===\n";
echo "Common issues and solutions:\n";
echo "1. No schedules: Create schedules for your lessons\n";
echo "2. Schedules not completed: Mark schedules as 'completed' after class\n";
echo "3. No attendance records: Mark student attendance for completed schedules\n";
echo "4. Students marked absent: Change attendance status to 'present'\n";
echo "5. Quiz not published: Publish the quiz in quiz settings\n";
