# Registration Form Update: College, Program, Major Fields

## Overview
Updated the student and instructor registration forms to include College, Program (Department), and Major selection fields with dynamic loading functionality.

## Changes Made

### 1. Database Structure
- Added `college_id`, `department_id`, and `major_id` foreign key fields to the `users` table
- These fields reference the existing `colleges`, `departments`, and `majors` tables

### 2. User Model Updates (`app/Models/User.php`)
- Added new fields to the `$fillable` array: `college_id`, `department_id`, `major_id`
- Added relationships to College, Department, and Major models:
  - `college()` - belongs to College
  - `department()` - belongs to Department  
  - `major()` - belongs to Major

### 3. Registration Controller Updates (`app/Http/Controllers/RegistrationController.php`)
- Updated `showRegistrationForm()` to pass colleges data to the view
- Modified validation rules for both student and instructor registration:
  - `college_id` - required, must exist in colleges table
  - `department_id` - required, must exist in departments table
  - `major_id` - optional, must exist in majors table if provided
- Updated user creation to store the new field values
- Added custom validation messages with "Program" instead of "Department"
- Added AJAX methods for dynamic loading:
  - `getDepartments()` - loads departments for selected college
  - `getMajors()` - loads majors for selected department

### 4. Registration Form Updates (`resources/views/auth/register.blade.php`)
- Replaced static department dropdown with dynamic College/Program/Major hierarchy
- Added three-column layout for the hierarchy selection
- Changed "Department" label to "Program" as requested
- Added dynamic loading via AJAX for both student and instructor forms
- Maintained form validation and error handling

### 5. Routes Added (`routes/web.php`)
- Added AJAX routes for dynamic loading:
  - `GET /api/registration/colleges/{college}/departments`
  - `GET /api/registration/departments/{department}/majors`

### 6. JavaScript Functionality
- Added dynamic loading of departments when college is selected
- Added dynamic loading of majors when department is selected
- Proper error handling and user feedback
- Form validation integration

## Key Features

### Dynamic Loading
- When a user selects a College, the Program dropdown automatically populates with relevant programs
- When a user selects a Program, the Major dropdown automatically populates with relevant majors
- If no majors are available for a program, the field is cleared

### User Experience
- Clear labeling with "Program" instead of "Department"
- Required field indicators (*)
- Proper error messages for validation failures
- Smooth AJAX loading without page refresh

### Data Integrity
- Foreign key constraints ensure data consistency
- Validation rules prevent invalid selections
- Proper error handling for AJAX requests

## Database Fields
The users table now includes:
- `college_id` (foreign key to colleges table)
- `department_id` (foreign key to departments table) 
- `major_id` (foreign key to majors table)

## Usage
1. Users select their College from the dropdown
2. Program dropdown automatically populates with programs from that college
3. Users select their Program
4. Major dropdown automatically populates with majors from that program (if any)
5. Users can select a Major or leave it as "N/A"

## Notes
- The database still uses "departments" table name, but the UI displays "Program"
- Major selection is optional and can be set to "N/A"
- All existing functionality (password validation, form submission, etc.) remains intact
