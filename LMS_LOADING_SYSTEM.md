# dssclearn LMS Loading System with Toastify

This document explains how to use the comprehensive loading system implemented for the Instructor and Student LMS sides using Toastify.

## Overview

The loading system provides:
- **Toast-based loading indicators** using Toastify
- **Automatic loading states** for AJAX requests
- **Form submission loading** with disabled states
- **Page navigation loading** indicators
- **LMS-specific loading types** (courses, lessons, quizzes, analytics, grading)

## Features

### 1. Global Loading Management
- `window.LmsLoading` - Main loading utility
- `window.LmsLoadingManager` - LMS-specific loading types
- `window.LmsFormHandlers` - Form-specific loading handlers
- `window.LmsAjaxHandlers` - AJAX-specific loading handlers

### 2. Loading Types

#### Basic Loading
```javascript
// Show loading toast
const loadingId = window.LmsLoading.show('Loading...');

// Hide loading toast
window.LmsLoading.hide(loadingId);

// Hide all loading toasts
window.LmsLoading.hideAll();
```

#### Success/Error/Info/Warning Toasts
```javascript
// Success message
window.LmsLoading.success('Operation completed successfully!');

// Error message
window.LmsLoading.error('Something went wrong!');

// Info message
window.LmsLoading.info('Here is some information');

// Warning message
window.LmsLoading.warning('Please check your input');
```

#### LMS-Specific Loading
```javascript
// Course loading
const courseLoadingId = window.LmsLoadingManager.courseLoading.show('Loading course...');

// Lesson loading
const lessonLoadingId = window.LmsLoadingManager.lessonLoading.show('Loading lesson...');

// Quiz loading
const quizLoadingId = window.LmsLoadingManager.quizLoading.show('Loading quiz...');
const quizSubmittingId = window.LmsLoadingManager.quizLoading.submitting('Submitting quiz...');

// Analytics loading
const analyticsLoadingId = window.LmsLoadingManager.analyticsLoading.show('Loading analytics...');

// Grading loading
const gradingLoadingId = window.LmsLoadingManager.gradingLoading.show('Loading grades...');
const calculatingId = window.LmsLoadingManager.gradingLoading.calculating('Calculating grades...');
```

## Usage Examples

### 1. Form Submission Loading

#### HTML Attributes
```html
<!-- Basic form loading -->
<form data-loading="true" data-loading-message="Submitting form...">
    <!-- form content -->
</form>

<!-- LMS-specific form loading -->
<form data-lms-form="course" data-loading-message="Creating course...">
    <!-- course form content -->
</form>

<form data-lms-form="lesson" data-loading-message="Saving lesson...">
    <!-- lesson form content -->
</form>

<form data-lms-form="quiz" data-loading-message="Saving quiz...">
    <!-- quiz form content -->
</form>

<form data-lms-form="quiz-submission" data-loading-message="Submitting quiz...">
    <!-- quiz submission form content -->
</form>
```

#### JavaScript Form Handling
```javascript
// Manual form handling
const form = document.getElementById('myForm');
const handler = window.LmsFormHandlers.courseForm(form);

// Submit form via AJAX
fetch('/api/courses', {
    method: 'POST',
    body: formData
})
.then(response => response.json())
.then(data => {
    handler.complete(true, 'Course created successfully!');
})
.catch(error => {
    handler.complete(false, 'Failed to create course');
});
```

### 2. Link Navigation Loading

#### HTML Attributes
```html
<!-- Basic link loading -->
<a href="/courses" data-loading="true" data-loading-message="Loading courses...">
    View Courses
</a>

<!-- LMS-specific link loading -->
<a href="/courses/1" data-lms-load="course" data-course-id="1">
    View Course
</a>

<a href="/lessons/1" data-lms-load="lesson" data-lesson-id="1">
    View Lesson
</a>

<a href="/quizzes/1" data-lms-load="quiz" data-quiz-id="1">
    Take Quiz
</a>

<a href="/analytics" data-lms-load="analytics">
    View Analytics
</a>

<a href="/grades" data-lms-load="grades">
    View Grades
</a>
```

### 3. Button Loading

#### HTML Attributes
```html
<!-- Basic button loading -->
<button data-loading="true" data-loading-message="Processing...">
    Submit
</button>

<!-- LMS-specific button loading -->
<button onclick="loadCourseAnalytics(1)" data-loading="true" data-loading-message="Loading analytics...">
    View Analytics
</button>
```

### 4. AJAX Request Loading

#### Automatic Loading (via Axios Interceptors)
```javascript
// All AJAX requests automatically show loading unless disabled
window.axios.get('/api/courses'); // Shows loading automatically

// Disable loading for specific request
window.axios.get('/api/courses', { showLoading: false });

// Custom loading message
window.axios.get('/api/courses', { loadingMessage: 'Loading course data...' });
```

#### Manual AJAX Loading
```javascript
// Using LMS AJAX handlers
window.LmsAjaxHandlers.loadCourse(courseId, function(data) {
    // Handle course data
    console.log(data);
});

window.LmsAjaxHandlers.loadLesson(lessonId, function(data) {
    // Handle lesson data
    console.log(data);
});

window.LmsAjaxHandlers.loadQuiz(quizId, function(data) {
    // Handle quiz data
    console.log(data);
});

window.LmsAjaxHandlers.loadAnalytics(courseId, function(data) {
    // Handle analytics data
    console.log(data);
});

window.LmsAjaxHandlers.loadGrades(courseId, function(data) {
    // Handle grades data
    console.log(data);
});
```

### 5. Page Loading

```javascript
// Show page loading
const pageLoadingId = window.showPageLoading('Loading page...');

// Hide page loading when content is ready
window.LmsLoading.hide(pageLoadingId);
```

## Implementation in Views

### Instructor LMS Views

#### Dashboard (`resources/views/instructor/lms/dashboard.blade.php`)
```html
<!-- Navigation links with loading -->
<a href="{{ route('instructor.lms.courses') }}" 
   data-loading="true" 
   data-loading-message="Loading courses...">
    <i class="bi bi-collection me-2"></i>My Courses
</a>

<!-- Course action buttons -->
<a href="{{ route('instructor.lms.courses.detail', $course) }}" 
   class="btn btn-outline-primary btn-sm" 
   data-loading="true" 
   data-loading-message="Loading course details...">
    View Details
</a>
```

#### Course Detail (`resources/views/instructor/lms/course_detail.blade.php`)
```html
<!-- Course management buttons -->
<a href="{{ route('instructor.lms.lessons', $course) }}" 
   class="btn btn-success" 
   data-loading="true" 
   data-loading-message="Loading lessons...">
    <i class="bi bi-play-circle me-2"></i>Manage Lessons
</a>

<button onclick="loadCourseAnalytics({{ $course->id }})" 
        class="btn btn-primary" 
        data-loading="true" 
        data-loading-message="Loading analytics...">
    <i class="bi bi-graph-up me-2"></i>Course Analytics
</button>
```

#### Course Creation (`resources/views/instructor/lms/courses.blade.php`)
```html
<!-- Course creation form -->
<form id="createCourseForm" data-lms-form="course">
    <!-- form fields -->
    <button type="submit" 
            class="btn btn-primary" 
            data-loading="true" 
            data-loading-message="Creating course...">
        <i class="bi bi-save me-2"></i>Create Course
    </button>
</form>
```

### Student LMS Views

#### Dashboard (`resources/views/student/lms/dashboard.blade.php`)
```html
<!-- Student navigation -->
<a href="{{ route('student.lms.enroll') }}" 
   class="btn btn-primary" 
   data-loading="true" 
   data-loading-message="Loading enrollment...">
    <i class="bi bi-person-plus me-2"></i>Enroll in Course
</a>

<a href="{{ route('student.lms.progress') }}" 
   class="btn btn-outline-info" 
   data-loading="true" 
   data-loading-message="Loading progress...">
    <i class="bi bi-graph-up me-2"></i>Progress
</a>
```

#### Course Detail (`resources/views/student/lms/course_detail.blade.php`)
```html
<!-- Course action buttons -->
<button class="btn btn-outline-info" 
        id="viewProgressBtn" 
        data-loading="true" 
        data-loading-message="Loading progress...">
    <i class="bi bi-graph-up me-2"></i>View Progress
</button>

<a href="{{ route('student.lms.courses.assessments', $course) }}" 
   class="btn btn-outline-warning" 
   data-loading="true" 
   data-loading-message="Loading assessments...">
    <i class="bi bi-clipboard-check me-2"></i>Course Assessments
</a>
```

#### Quiz (`resources/views/student/lms/quiz.blade.php`)
```html
<!-- Quiz submission form -->
<form id="quizForm" 
      action="{{ route('student.lms.quizzes.submit', $quiz) }}" 
      method="POST" 
      enctype="multipart/form-data" 
      data-lms-form="quiz-submission">
    <!-- quiz questions -->
    
    <button type="button" 
            class="btn btn-secondary" 
            id="save-draft" 
            data-loading="true" 
            data-loading-message="Saving draft...">
        <i class="bi bi-save me-2"></i>Save Draft
    </button>
    
    <button type="button" 
            class="btn btn-success" 
            id="review-submit" 
            data-loading="true" 
            data-loading-message="Preparing submission...">
        <i class="bi bi-check-circle me-2"></i>Submit Quiz
    </button>
</form>

<!-- Confirmation modal -->
<button type="button" 
        class="btn btn-success" 
        id="confirm-submit" 
        data-loading="true" 
        data-loading-message="Submitting quiz...">
    <i class="bi bi-check-circle me-2"></i>Confirm & Submit
</button>
```

## Controller Integration

### Adding Loading Headers

In your controllers, you can add loading state headers for AJAX requests:

```php
public function dashboard()
{
    // ... your logic ...
    
    $response = view('instructor.lms.dashboard', compact('data'));
    
    // Add loading state headers for AJAX requests
    if (request()->ajax()) {
        $response->header('X-Loading-State', 'completed');
    }
    
    return $response;
}
```

### AJAX Response Handling

```php
public function storeCourse(Request $request)
{
    // ... validation and creation logic ...
    
    if ($request->ajax()) {
        return response()->json([
            'success' => true,
            'message' => 'Course created successfully',
            'course' => $course
        ]);
    }
    
    return redirect()->route('instructor.lms.courses')
        ->with('success', 'Course created successfully');
}
```

## Customization

### Custom Loading Styles

You can customize the loading toast styles by modifying the options:

```javascript
const customLoadingId = window.LmsLoading.show('Custom loading...', {
    gravity: "top",
    position: "center",
    style: {
        background: "linear-gradient(135deg, #your-color 0%, #your-color 100%)",
        borderRadius: "12px",
        padding: "20px 30px",
        fontSize: "18px",
        fontWeight: "700",
        boxShadow: "0 8px 25px rgba(0,0,0,0.3)",
        zIndex: "9999"
    }
});
```

### Custom Form Handlers

```javascript
// Create custom form handler
window.CustomFormHandler = function(formElement) {
    const loadingId = window.LmsLoading.show('Processing...');
    
    // Disable form
    const formElements = formElement.querySelectorAll('input, button, select, textarea');
    formElements.forEach(element => {
        element.disabled = true;
    });
    
    return {
        loadingId: loadingId,
        formElements: formElements,
        complete: function(success = true, message = null) {
            window.LmsLoading.hide(loadingId);
            
            // Re-enable form
            this.formElements.forEach(element => {
                element.disabled = false;
            });
            
            if (success && message) {
                window.LmsLoading.success(message);
            }
        }
    };
};
```

## Best Practices

1. **Use appropriate loading messages** - Be specific about what's happening
2. **Disable form elements during submission** - Prevent double submissions
3. **Show success/error messages** - Provide feedback to users
4. **Use LMS-specific loading types** - Different colors for different actions
5. **Handle errors gracefully** - Always show error messages for failed operations
6. **Clean up loading states** - Ensure loading indicators are hidden after operations complete

## Troubleshooting

### Common Issues

1. **Loading indicator not showing**
   - Check if Toastify is properly loaded
   - Verify the data attributes are correct
   - Check browser console for JavaScript errors

2. **Loading indicator not hiding**
   - Ensure the loading ID is properly stored and passed to hide function
   - Check if the operation completed successfully
   - Verify error handling is in place

3. **Form not disabling during submission**
   - Check if the form has the correct data attributes
   - Verify the form handler is properly initialized
   - Ensure the form elements are being selected correctly

### Debug Mode

Enable debug mode to see loading operations in console:

```javascript
// Add this to your JavaScript for debugging
window.LmsLoading.debug = true;
```

This will log all loading operations to the browser console for easier debugging.
