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

echo "=== FIXING LESSON-SPECIFIC SCHEDULES ===\n\n";

// Get the course that has completed schedules
$course = LmsCourse::where('title', 'IT 633 - System Analysis and Design')->first();

if (!$course) {
    echo "❌ Course not found\n";
    exit;
}

echo "Processing Course: {$course->title}\n";

// Get attendance schedule for this course
$attendanceSchedule = AttendanceSchedule::where('course_id', $course->id)->first();

if (!$attendanceSchedule) {
    echo "❌ No attendance schedule template found\n";
    exit;
}

echo "Using template: {$attendanceSchedule->name}\n";

// Get all lessons for this course
$lessons = collect();
foreach ($course->modules as $module) {
    foreach ($module->lessons as $lesson) {
        $lessons->push($lesson);
    }
}

echo "Found {$lessons->count()} lessons\n\n";

$totalCreated = 0;

foreach ($lessons as $lesson) {
    echo "Processing Lesson: {$lesson->title}\n";
    
    // Check if lesson-specific schedules already exist
    $existingSchedules = LmsLessonSchedule::where('lesson_id', $lesson->id)->count();
    
    if ($existingSchedules > 0) {
        echo "  ⚠️  {$existingSchedules} schedules already exist, skipping\n";
        continue;
    }
    
    // Generate schedules for this specific lesson
    try {
        $schedules = $attendanceSchedule->generateSchedulesForLesson($lesson->id);
        $totalCreated += count($schedules);
        echo "  ✅ Generated " . count($schedules) . " lesson-specific schedules\n";
        
        // Mark the first schedule as completed (for testing)
        if (count($schedules) > 0) {
            $firstSchedule = $schedules[0];
            $firstSchedule->update(['status' => 'completed']);
            echo "  ✅ Marked first schedule as completed\n";
            
            // Create attendance records for all enrolled students
            $enrollments = \App\Models\LmsEnrollment::where('course_id', $course->id)
                ->where('status', 'active')
                ->get();
            
            foreach ($enrollments as $enrollment) {
                \App\Models\LmsAttendance::create([
                    'lesson_id' => $lesson->id,
                    'schedule_id' => $firstSchedule->id,
                    'student_id' => $enrollment->student_id,
                    'course_id' => $course->id,
                    'enrollment_id' => $enrollment->id,
                    'is_present' => true, // Mark all as present for testing
                    'marked_at' => now(),
                    'marked_by' => 1, // Assuming instructor ID is 1
                    'notes' => 'Auto-generated for testing'
                ]);
            }
            
            echo "  ✅ Created attendance records for " . $enrollments->count() . " students\n";
        }
        
    } catch (Exception $e) {
        echo "  ❌ Error: " . $e->getMessage() . "\n";
    }
    
    echo "\n";
}

echo "=== SUMMARY ===\n";
echo "Total lesson-specific schedules created: {$totalCreated}\n\n";

if ($totalCreated > 0) {
    echo "✅ SUCCESS! Lesson-specific schedules have been created.\n";
    echo "✅ First schedule of each lesson marked as completed.\n";
    echo "✅ All students marked as present for testing.\n\n";
    echo "Students should now be able to access quizzes!\n";
} else {
    echo "❌ No schedules were created. Check the errors above.\n";
}
