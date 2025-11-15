<?php

require_once 'vendor/autoload.php';

use App\Models\LmsLessonSchedule;
use App\Models\LmsAttendance;
use App\Models\LmsQuiz;
use App\Models\LmsEnrollment;
use App\Models\User;

// Bootstrap Laravel
$app = require_once 'bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

echo "=== SCHEDULE & ATTENDANCE STATUS CHECK ===\n\n";

// Check all schedules
$schedules = LmsLessonSchedule::with(['lesson.module.course', 'attendances.student'])->get();

echo "Total Schedules Found: " . $schedules->count() . "\n\n";

if ($schedules->count() > 0) {
    foreach ($schedules as $schedule) {
        echo "--- SCHEDULE: {$schedule->title} (ID: {$schedule->id}) ---\n";
        
        if ($schedule->lesson) {
            echo "Lesson: {$schedule->lesson->title}\n";
            echo "Course: {$schedule->lesson->module->course->title}\n";
        } else {
            echo "Lesson: NULL (General course schedule)\n";
            echo "Course: {$schedule->course->title}\n";
        }
        
        echo "Date: {$schedule->scheduled_at->format('Y-m-d H:i')}\n";
        echo "Status: {$schedule->status}\n";
        
        // Check attendance records for this schedule
        $attendances = LmsAttendance::where('schedule_id', $schedule->id)->get();
        echo "Attendance Records: " . $attendances->count() . "\n";
        
        if ($attendances->count() > 0) {
            $present = $attendances->where('is_present', true)->count();
            $absent = $attendances->where('is_present', false)->count();
            echo "  - Present: {$present}\n";
            echo "  - Absent: {$absent}\n";
        }
        
        // Check if this schedule affects quiz access
        if ($schedule->lesson_id) {
            $quizzes = LmsQuiz::where('lesson_id', $schedule->lesson_id)->get();
            if ($quizzes->count() > 0) {
                echo "Related Quizzes: " . $quizzes->count() . "\n";
                foreach ($quizzes as $quiz) {
                    echo "  - {$quiz->title} (Published: " . ($quiz->is_published ? 'Yes' : 'No') . ")\n";
                }
            }
        } else {
            echo "Related Quizzes: N/A (General course schedule)\n";
        }
        
        echo "\n";
    }
} else {
    echo "❌ NO SCHEDULES FOUND!\n";
    echo "This means your schedule templates haven't generated actual lesson schedules.\n";
    echo "You need to apply the templates to specific lessons.\n\n";
}

// Check for any attendance records without schedules
$attendanceWithoutSchedules = LmsAttendance::whereNull('schedule_id')->count();
if ($attendanceWithoutSchedules > 0) {
    echo "⚠️  Found {$attendanceWithoutSchedules} attendance records without schedules (legacy records)\n\n";
}

// Check completed schedules specifically
$completedSchedules = LmsLessonSchedule::where('status', 'completed')->get();
echo "Completed Schedules: " . $completedSchedules->count() . "\n";

if ($completedSchedules->count() > 0) {
    echo "\n=== COMPLETED SCHEDULES ANALYSIS ===\n";
    
    foreach ($completedSchedules as $schedule) {
        echo "--- {$schedule->title} ---\n";
        echo "Date: {$schedule->scheduled_at->format('Y-m-d H:i')}\n";
        
        // Get attendance for this schedule
        $attendances = LmsAttendance::where('schedule_id', $schedule->id)->get();
        $presentStudents = $attendances->where('is_present', true);
        
        echo "Students marked present: " . $presentStudents->count() . "\n";
        
        if ($presentStudents->count() > 0) {
            echo "Students who can access quizzes:\n";
            foreach ($presentStudents as $attendance) {
                echo "  ✓ {$attendance->student->name} (ID: {$attendance->student_id})\n";
            }
        }
        
        // Check if there are quizzes for this lesson
        $quizzes = LmsQuiz::where('lesson_id', $schedule->lesson_id)->where('is_published', true)->get();
        if ($quizzes->count() > 0) {
            echo "Published quizzes for this lesson: " . $quizzes->count() . "\n";
            foreach ($quizzes as $quiz) {
                echo "  - {$quiz->title}\n";
            }
        }
        
        echo "\n";
    }
} else {
    echo "❌ NO COMPLETED SCHEDULES FOUND!\n";
    echo "You need to mark schedules as 'completed' after each class.\n\n";
}

echo "=== DIAGNOSTIC COMPLETE ===\n";
echo "\nCommon issues:\n";
echo "1. Schedules not linked to lessons - Use the schedule generator\n";
echo "2. Schedules not marked as completed - Mark them after class\n";
echo "3. Students not marked as present - Take attendance for completed schedules\n";
echo "4. Quizzes not published - Publish quizzes in quiz settings\n";
