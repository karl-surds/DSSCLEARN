<?php

require_once 'vendor/autoload.php';

use App\Models\LmsLesson;
use App\Models\LmsLessonSchedule;
use App\Models\LmsCourse;
use App\Models\AttendanceSchedule;
use Carbon\Carbon;

// Bootstrap Laravel
$app = require_once 'bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

echo "=== LESSON SCHEDULE GENERATOR ===\n\n";

// Get all courses
$courses = LmsCourse::with(['instructor'])->get();

echo "Available Courses:\n";
foreach ($courses as $course) {
    echo "- {$course->title} (ID: {$course->id}) - Instructor: {$course->instructor->name}\n";
}

echo "\n";

// Get all attendance schedule templates
$attendanceSchedules = AttendanceSchedule::with(['course'])->get();

echo "Available Attendance Schedule Templates:\n";
foreach ($attendanceSchedules as $schedule) {
    echo "- {$schedule->name} (ID: {$schedule->id}) - Course: {$schedule->course->title}\n";
    echo "  Days: " . implode(', ', $schedule->days_of_week) . "\n";
    echo "  Time: {$schedule->start_time} - {$schedule->end_time}\n";
    echo "  Period: {$schedule->start_date} to {$schedule->end_date}\n\n";
}

if ($attendanceSchedules->count() === 0) {
    echo "❌ No attendance schedule templates found!\n";
    echo "You need to create attendance schedule templates first.\n";
    echo "Go to: Instructor Dashboard > Attendance > Schedule Templates\n";
    exit;
}

echo "\n=== GENERATING SCHEDULES ===\n\n";

$totalSchedulesCreated = 0;

foreach ($courses as $course) {
    echo "Processing Course: {$course->title}\n";
    
    // Find attendance schedule for this course
    $attendanceSchedule = $attendanceSchedules->where('course_id', $course->id)->first();
    
    if (!$attendanceSchedule) {
        echo "  ⚠️  No attendance schedule template found for this course\n";
        continue;
    }
    
    echo "  Using template: {$attendanceSchedule->name}\n";
    
    // Get all lessons for this course
    $lessons = LmsLesson::whereHas('module', function($query) use ($course) {
        $query->where('course_id', $course->id);
    })->get();
    
    echo "  Found {$lessons->count()} lessons\n";
    
    foreach ($lessons as $lesson) {
        echo "    Processing Lesson: {$lesson->title}\n";
        
        // Check if schedules already exist for this lesson
        $existingSchedules = LmsLessonSchedule::where('lesson_id', $lesson->id)->count();
        
        if ($existingSchedules > 0) {
            echo "      ⚠️  {$existingSchedules} schedules already exist, skipping\n";
            continue;
        }
        
        // Generate schedules for this lesson
        try {
            $schedules = $attendanceSchedule->generateSchedulesForLesson($lesson->id);
            $totalSchedulesCreated += count($schedules);
            echo "      ✅ Generated " . count($schedules) . " schedules\n";
        } catch (Exception $e) {
            echo "      ❌ Error: " . $e->getMessage() . "\n";
        }
    }
    
    echo "\n";
}

echo "=== SUMMARY ===\n";
echo "Total schedules created: {$totalSchedulesCreated}\n\n";

if ($totalSchedulesCreated > 0) {
    echo "✅ SUCCESS! Schedules have been generated.\n";
    echo "\nNext steps:\n";
    echo "1. Go to your course attendance page\n";
    echo "2. Mark schedules as 'completed' after each class\n";
    echo "3. Mark students as 'present' for completed schedules\n";
    echo "4. Students will then be able to access quizzes\n";
} else {
    echo "❌ No schedules were created. Check the errors above.\n";
}
