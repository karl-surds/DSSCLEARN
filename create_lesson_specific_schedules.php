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

echo "=== CREATING LESSON-SPECIFIC SCHEDULES ===\n\n";

// Get all courses with lessons
$courses = LmsCourse::with(['modules.lessons'])->get();

foreach ($courses as $course) {
    echo "Processing Course: {$course->title}\n";
    
    // Get attendance schedule for this course
    $attendanceSchedule = AttendanceSchedule::where('course_id', $course->id)->first();
    
    if (!$attendanceSchedule) {
        echo "  ⚠️  No attendance schedule template found\n";
        continue;
    }
    
    echo "  Using template: {$attendanceSchedule->name}\n";
    
    // Get all lessons for this course
    $lessons = collect();
    foreach ($course->modules as $module) {
        foreach ($module->lessons as $lesson) {
            $lessons->push($lesson);
        }
    }
    
    echo "  Found {$lessons->count()} lessons\n";
    
    foreach ($lessons as $lesson) {
        echo "    Processing Lesson: {$lesson->title}\n";
        
        // Check if lesson-specific schedules already exist
        $existingSchedules = LmsLessonSchedule::where('lesson_id', $lesson->id)->count();
        
        if ($existingSchedules > 0) {
            echo "      ⚠️  {$existingSchedules} schedules already exist, skipping\n";
            continue;
        }
        
        // Generate schedules for this specific lesson
        try {
            $schedules = $attendanceSchedule->generateSchedulesForLesson($lesson->id);
            echo "      ✅ Generated " . count($schedules) . " lesson-specific schedules\n";
            
            // Mark the first schedule as completed (for testing)
            if (count($schedules) > 0) {
                $firstSchedule = $schedules[0];
                $firstSchedule->update(['status' => 'completed']);
                echo "      ✅ Marked first schedule as completed\n";
            }
            
        } catch (Exception $e) {
            echo "      ❌ Error: " . $e->getMessage() . "\n";
        }
    }
    
    echo "\n";
}

echo "=== SUMMARY ===\n";
echo "✅ Lesson-specific schedules have been created!\n";
echo "\nNext steps:\n";
echo "1. Go to your course attendance page\n";
echo "2. Mark students as 'present' for the completed schedules\n";
echo "3. Students will then be able to access quizzes\n";
echo "\nNote: The first schedule of each lesson has been marked as 'completed' for testing.\n";
