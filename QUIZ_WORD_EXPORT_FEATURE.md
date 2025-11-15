# Quiz Word Export Feature

## Overview
This feature allows LMS instructors to export quiz questions to Microsoft Word documents (.doc format) for offline use, printing, or sharing with students.

## Features

### 1. Regular Quiz Export
- Exports all quiz questions in a formatted Word document
- Includes quiz title, course information, and instructions
- Shows question types, points, and answer spaces
- Displays correct answers for automatic grading questions
- Includes explanations when available

### 2. Answer Key Export
- Exports quiz with all correct answers highlighted
- Clearly marked as "Answer Key" in the document header
- Shows correct answers for all question types
- Indicates manual grading questions
- Includes explanations and rubrics

## How to Use

### For Instructors:
1. Navigate to the Quiz Questions page for any quiz
2. Click "Export to Word" for regular quiz export
3. Click "Answer Key" for answer key export
4. The Word document will download automatically

### Document Features:
- **Header Section**: Quiz title, course info, generation date
- **Instructions**: Quiz instructions (if provided)
- **Questions**: Numbered questions with:
  - Question type and points
  - Question text
  - Answer options (for multiple choice)
  - Answer spaces (for text questions)
  - Correct answers (in answer key mode)
  - Explanations (when available)

## Technical Implementation

### Files Modified:
- `app/Http/Controllers/Instructor/LmsController.php` - Added export methods
- `routes/web.php` - Added export route
- `resources/views/instructor/lms/quiz_questions.blade.php` - Added export buttons

### Route:
```
GET /instructor/lms/quizzes/{quiz}/export-word
```

### Parameters:
- `answer_key=1` - Include answer key in export

### Security:
- Only quiz owners and co-instructors can export
- Proper access control validation

## Document Format
The exported Word documents use HTML-to-Word conversion with:
- Professional formatting and styling
- Page-break friendly layout
- Clear question numbering
- Highlighted answer sections
- Instructor information in footer

## Browser Compatibility
- Works with all modern browsers
- Downloads as .doc file compatible with Microsoft Word
- Can be opened in Google Docs, LibreOffice, etc.

## Future Enhancements
- PDF export option
- Custom formatting options
- Batch export for multiple quizzes
- Student name fields for printed quizzes
