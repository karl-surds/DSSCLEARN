# Quiz Import Feature

## Overview
The Quiz Import feature allows instructors to bulk import quiz questions from CSV files or Word documents, saving time and reducing manual data entry.

## Features

### ✅ **CSV Import**
- **Format**: Standard CSV with headers
- **Required Columns**: question_text, question_type, correct_answer, points
- **Optional Columns**: options, explanation
- **Supported Question Types**: single_choice, multiple_choice, true_false, essay, short_answer, fill_blank

### ✅ **Word Document Import**
- **Format**: Numbered questions with A), B), C), D) options
- **Auto-detection**: Automatically detects question types
- **Pattern Recognition**: Parses common question formats

### ✅ **Validation & Error Handling**
- **File Validation**: Checks file type and size (10MB max)
- **Data Validation**: Validates question data before import
- **Error Reporting**: Detailed error messages for failed imports
- **Progress Feedback**: Real-time import status updates

## How to Use

### 1. **Access Import Feature**
- Go to any quiz's Questions page
- Click the "Import Questions" button
- Select import type (CSV or Word)

### 2. **CSV Import**
1. **Prepare CSV File** with these columns:
   ```
   question_text,question_type,options,correct_answer,points,explanation
   ```

2. **Example CSV Format**:
   ```csv
   "What is the capital of France?","single_choice","Paris|London|Berlin|Madrid","A",1,"Paris is the capital of France."
   "True or False: The sun rises in the east.","true_false","","true",1,"The sun always rises in the east."
   ```

3. **Upload and Import**:
   - Select "CSV File" as import type
   - Choose your CSV file
   - Click "Import Questions"

### 3. **Word Document Import**
1. **Prepare Word Document** with this format:
   ```
   1. What is the capital of France?
   A) Paris
   B) London
   C) Berlin
   D) Madrid

   2. True or False: The sun rises in the east.
   Answer: True
   ```

2. **Upload and Import**:
   - Select "Word Document" as import type
   - Choose your .docx file
   - Click "Import Questions"

## CSV Format Details

### **Required Columns**
- **question_text**: The question text
- **question_type**: Type of question (single_choice, multiple_choice, true_false, essay, short_answer, fill_blank)
- **correct_answer**: Correct answer (A, B, C, D for multiple choice; true/false for true_false; text for others)
- **points**: Points for the question (numeric)

### **Optional Columns**
- **options**: Multiple choice options separated by pipe (|)
- **explanation**: Explanation for the correct answer

### **Question Types**
- **single_choice**: One correct answer (A, B, C, or D)
- **multiple_choice**: Multiple correct answers (A,C,D)
- **true_false**: True or False answer
- **essay**: Open-ended text response
- **short_answer**: Short text response
- **fill_blank**: Fill in the blank

### **Options Format**
- **Multiple Choice**: Separate options with pipe (|)
  - Example: `"Paris|London|Berlin|Madrid"`
- **True/False**: Leave empty
- **Essay/Short Answer**: Leave empty

### **Correct Answer Format**
- **Multiple Choice**: Letter(s) (A, B, C, D or A,C,D for multiple)
- **True/False**: "true" or "false"
- **Essay/Short Answer**: Leave empty or provide sample answer

## Word Document Format

### **Multiple Choice Questions**
```
1. What is the capital of France?
A) Paris
B) London
C) Berlin
D) Madrid
```

### **True/False Questions**
```
2. True or False: The sun rises in the east.
Answer: True
```

### **Essay Questions**
```
3. Explain the concept of object-oriented programming.
```

## Error Handling

### **File Errors**
- Invalid file type
- File too large (>10MB)
- Corrupted file

### **Data Errors**
- Missing required columns
- Invalid question type
- Missing question text
- Invalid correct answer format

### **Import Errors**
- Database connection issues
- Duplicate questions
- Invalid data format

## Technical Implementation

### **Backend (Laravel)**
- **Controller**: `LmsController@importQuizQuestions`
- **Route**: `POST /instructor/lms/quizzes/{quiz}/import`
- **Validation**: File type, size, and data validation
- **Parsing**: CSV and Word document parsing
- **Database**: Bulk question creation

### **Frontend (JavaScript)**
- **Modal Interface**: Import questions modal
- **File Upload**: Drag-and-drop file selection
- **Progress Feedback**: Real-time import status
- **Error Display**: Detailed error messages

### **File Processing**
- **CSV**: PHP `fgetcsv()` function
- **Word**: Basic text extraction (expandable to PhpOffice/PhpWord)
- **Validation**: Row-by-row data validation
- **Error Collection**: Comprehensive error reporting

## Sample Files

### **Sample CSV File**
A sample CSV file (`sample_quiz_questions.csv`) is provided with examples of different question types.

### **Sample Word Document**
Create a Word document with numbered questions and options as shown in the format examples above.

## Benefits

### **For Instructors**
- **Time Saving**: Bulk import instead of manual entry
- **Flexibility**: Support for multiple file formats
- **Error Prevention**: Validation prevents invalid data
- **Efficiency**: Import hundreds of questions at once

### **For Students**
- **Consistent Format**: Standardized question structure
- **Better Experience**: Properly formatted questions
- **Quality Assurance**: Validated question data

## Future Enhancements

### **Planned Features**
- **Excel Support**: Import from .xlsx files
- **Image Support**: Import questions with images
- **Advanced Parsing**: Better Word document parsing
- **Template Download**: Download CSV templates
- **Bulk Edit**: Edit imported questions before saving

### **Advanced Features**
- **Question Bank**: Import to shared question bank
- **Category Support**: Import with question categories
- **Difficulty Levels**: Import with difficulty ratings
- **Learning Objectives**: Import with learning objectives

## Troubleshooting

### **Common Issues**
1. **CSV Import Fails**: Check column headers and data format
2. **Word Import Fails**: Ensure proper question formatting
3. **File Too Large**: Reduce file size or split into smaller files
4. **Invalid Characters**: Check for special characters in data

### **Support**
- Check error messages for specific issues
- Verify file format matches examples
- Ensure all required columns are present
- Contact support for advanced parsing needs

## Security

### **File Validation**
- File type validation (CSV, TXT, DOCX only)
- File size limits (10MB maximum)
- Content validation before processing
- Sanitization of imported data

### **Access Control**
- Instructor-only access
- Course ownership verification
- Quiz ownership verification
- CSRF protection

This import feature significantly improves the efficiency of quiz creation and management in the LMS system.
