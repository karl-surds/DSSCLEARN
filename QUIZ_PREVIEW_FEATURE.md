# Quiz Preview Feature

## Overview
The Quiz Preview feature allows LMS instructors to see exactly how their quiz will appear to students before publishing it. This helps instructors verify the quiz layout, question formatting, and overall user experience.

## Features

### 1. Student-Like Experience
- Shows the quiz exactly as students will see it
- Displays all question types with proper formatting
- Shows quiz information, instructions, and timer (if applicable)
- Maintains the same visual design as the student interface

### 2. Read-Only Preview
- All form elements are disabled to prevent accidental submissions
- Clear indicators that this is preview mode
- No actual quiz submission or grading occurs

### 3. Comprehensive Question Support
- **Multiple Choice**: Shows all options with radio buttons
- **Single Choice**: Shows all options with radio buttons  
- **True/False**: Shows True/False options
- **Essay**: Shows textarea for long-form answers
- **Short Answer**: Shows text input field
- **Fill in the Blank**: Shows text input field
- **File Upload**: Shows file input (disabled in preview)
- **URL**: Shows URL input field

## How to Use

### For Instructors:
1. Navigate to the Quiz Questions page for any quiz
2. Click the **"Preview Quiz"** button
3. The quiz preview opens in a modal overlay
4. Review the quiz layout and formatting
5. Click "Close Preview" or the X button to close the modal

### Preview Features:
- **Quiz Information**: Shows total questions, points, time limit, and passing score
- **Instructions**: Displays quiz instructions (if provided)
- **Questions**: Shows all questions with proper formatting and disabled form elements
- **Timer Display**: Shows time limit if applicable (marked as "Preview")
- **Navigation**: Easy access back to the quiz questions page

## Technical Implementation

### Files Created/Modified:
- `app/Http/Controllers/Instructor/LmsController.php` - Added `previewQuiz()` method (kept for future use)
- `routes/web.php` - Added preview route (kept for future use)
- `resources/views/instructor/lms/quiz_questions.blade.php` - Added modal and updated JavaScript

### Route:
```
GET /instructor/lms/quizzes/{quiz}/preview
```

### Security:
- Only quiz owners and co-instructors can preview
- Proper access control validation
- No actual quiz data modification in preview mode

## Preview Interface

### Header Section:
- Quiz title with "Preview" badge
- Course and lesson/module information
- Timer display (if time limit is set)

### Quiz Information Card:
- Total questions count
- Total points available
- Time limit (if applicable)
- Passing score percentage

### Instructions Section:
- Displays quiz instructions if provided
- Properly formatted with line breaks

### Questions Section:
- Each question shows:
  - Question number and points
  - Question type badge
  - Question text
  - Answer options/fields (disabled)
- All form elements are disabled to prevent interaction

### Preview Notices:
- Clear indicators that this is preview mode
- Information about read-only nature
- Easy navigation back to quiz management

## Benefits

1. **Quality Assurance**: Verify quiz appearance before publishing
2. **User Experience**: Ensure proper formatting and layout
3. **Error Prevention**: Catch formatting issues early
4. **Student Perspective**: See the quiz from student's viewpoint
5. **Professional Presentation**: Ensure polished quiz appearance

## Browser Compatibility
- Works in all modern browsers
- Modal overlay for seamless integration
- Responsive design for different screen sizes
- Proper styling and formatting maintained
- Large modal size (95% width) for optimal viewing
