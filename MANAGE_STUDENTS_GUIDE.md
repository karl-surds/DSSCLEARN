# Manage Students Feature Guide

## Overview
The Manage Students page provides instructors with a centralized way to view and manage students across all their courses. This feature includes course filtering, student management actions, and detailed student information.

## Features

### 1. Course Filtering
- **Course Dropdown**: Select any course from the dropdown to filter students
- **Auto-submit**: The form automatically submits when a course is selected
- **Reset Option**: Clear the filter and return to the default view

### 2. Course Information Display
When a course is selected, the page shows:
- Course title and details
- Student statistics (Total, Active, Completed, Dropped)
- Course hierarchy (College > Department > Major)
- Academic information (School Year, Semester, Section)

### 3. Student Management
For each student, instructors can:
- **View Details**: See comprehensive student information
- **View Progress**: Check detailed progress reports
- **Manage Status**: Drop or re-enroll students
- **Export Data**: Download student lists as CSV

### 4. Student Information Display
The student table shows:
- Student name with avatar
- Email address
- Student ID
- Enrollment date
- Progress percentage with visual bar
- Current status (Active/Completed/Dropped)
- Grade (if available)
- Last activity timestamp

## How to Access

### Navigation
1. Go to the Instructor LMS Dashboard
2. Click on "Manage Students" in the main navigation
3. Or use the Quick Actions dropdown and select "Manage Students"

### URL
Direct access: `/instructor/lms/students`

## Usage Instructions

### Step 1: Select a Course
1. Use the course dropdown to select the course you want to manage
2. The page will automatically load students for that course
3. If no course is selected, you'll see a prompt to choose one

### Step 2: View Student Information
1. Browse through the student list
2. Use the search and filter options if available
3. Click on action buttons for individual students

### Step 3: Manage Students
1. **View Details**: Click the eye icon to see detailed student information
2. **View Progress**: Click the graph icon to see student progress
3. **Drop Student**: Click the person-x icon to drop an active student
4. **Re-enroll**: Click the person-check icon to re-enroll a dropped student

### Step 4: Export Data
1. Click the "Export List" button to download student data as CSV
2. The export includes all student information and progress data

## Student Actions

### View Student Details
- Opens a modal with comprehensive student information
- Shows enrollment details, contact information, and course-specific data

### View Student Progress
- Displays detailed progress analytics
- Shows completed lessons, quiz attempts, and performance metrics
- Includes visual progress indicators

### Update Student Status
- **Drop Student**: Changes status from "Active" to "Dropped"
- **Re-enroll Student**: Changes status from "Dropped" to "Active"
- Confirmation dialog prevents accidental changes

## Invite Students
When a course is selected, instructors can:
1. Click "Invite Students" button
2. Copy the class code to share with students
3. View enrollment instructions
4. Check available spots (if course has enrollment limits)

## Technical Details

### Routes
- `GET /instructor/lms/students` - Main manage students page
- `GET /instructor/lms/students/details` - Student details modal
- `GET /instructor/lms/students/progress` - Student progress modal
- `POST /instructor/lms/students/update-status` - Update enrollment status
- `GET /instructor/lms/students/export` - Export student list

### Permissions
- Only instructors can access this feature
- Instructors can only see students from their own courses
- All actions are restricted to the instructor's courses

### Data Security
- All queries are filtered by instructor ID
- Student data is protected by proper authorization checks
- Export functionality respects course ownership

## Troubleshooting

### No Students Showing
1. Check if the course has any enrollments
2. Verify the course is active
3. Ensure students have completed the enrollment process

### Cannot Access Page
1. Verify you have instructor role
2. Check if you have any courses created
3. Ensure proper authentication

### Export Not Working
1. Make sure a course is selected
2. Check browser download settings
3. Verify course has students to export

## Future Enhancements
- Bulk student management actions
- Advanced filtering and search
- Student communication tools
- Performance analytics
- Attendance tracking
- Grade management integration
