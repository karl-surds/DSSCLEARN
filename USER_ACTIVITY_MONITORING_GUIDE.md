# User Activity Monitoring Guide

## Overview

The User Activity Monitoring system provides comprehensive insights into user activity across the LMS. It allows administrators to track and analyze user engagement, course participation, and overall system usage.

## Features

### 1. User Activity Summary
- **Role-based filtering**: View activity by user role (Instructor, Student, Admin)
- **Institution filtering**: Filter by College, Department, and Major
- **Search functionality**: Search users by name, email, student ID, or employee ID
- **Comprehensive statistics**: View detailed activity metrics for each user

### 2. Activity Metrics

#### For Instructors:
- Total courses taught (main instructor + co-instructor)
- Total modules created
- Total lessons created
- Total quizzes created
- Total students across all courses
- Active vs completed students
- Average student progress
- Recent activity tracking

#### For Students:
- Total enrollments
- Active vs completed enrollments
- Average progress across courses
- Recent activity tracking

### 3. Overall System Statistics
- Total users by role
- Total courses, modules, lessons, quizzes
- Total enrollments and completion rates
- System-wide engagement metrics

### 4. Data Export
- Export filtered data to CSV format
- Includes all user activity metrics
- Timestamped exports for record keeping

## How to Access

1. **Login as Admin**: Ensure you have admin privileges
2. **Navigate to LMS**: Go to the main LMS dashboard
3. **Access Monitoring**: Click on "User Activity Monitoring" in the navigation
4. **Apply Filters**: Use the filter options to narrow down results
5. **Export Data**: Use the "Export CSV" button to download data

## URL Structure

- **Main Dashboard**: `/admin/lms/user-activity-monitoring`
- **Export Function**: `/admin/lms/export-user-activity`

## Filter Options

### Role Filter
- **All Roles**: Shows all users regardless of role
- **Instructors**: Shows only users with instructor role
- **Students**: Shows only users with student role
- **Admins**: Shows only users with admin role

### Institution Filter
- **College**: Filter by specific college
- **Department**: Filter by specific department
- **Search**: Search by name, email, or ID

## Data Interpretation

### Activity Indicators
- **High Activity**: Users with many courses, students, or recent activity
- **Low Activity**: Users with minimal engagement
- **Progress Tracking**: Monitor student completion rates
- **Engagement Levels**: Track instructor course creation and student interaction

### Key Metrics to Monitor
1. **Instructor Productivity**: Courses created, students taught
2. **Student Engagement**: Enrollments, progress, completion rates
3. **System Usage**: Overall activity levels across the platform
4. **Institutional Performance**: Activity by college/department

## Use Cases

### 1. Performance Monitoring
- Identify top-performing instructors
- Track student engagement levels
- Monitor course completion rates

### 2. Resource Planning
- Understand system usage patterns
- Plan for capacity needs
- Identify underutilized resources

### 3. User Support
- Identify users needing assistance
- Track user activity patterns
- Monitor system adoption

### 4. Reporting
- Generate activity reports
- Export data for analysis
- Create institutional dashboards

## Technical Details

### Database Queries
- Optimized queries with eager loading
- Cached results for better performance
- Pagination for large datasets

### Performance Considerations
- Results are paginated (20 users per page)
- Filters are applied at the database level
- Export function handles large datasets efficiently

### Security
- Admin-only access
- Role-based permissions
- Secure data export

## Troubleshooting

### Common Issues
1. **No data showing**: Check if users exist in the system
2. **Filters not working**: Ensure proper role assignments
3. **Export issues**: Check file permissions and disk space

### Performance Tips
1. Use specific filters to reduce data load
2. Export data during off-peak hours
3. Clear browser cache if experiencing slow loading

## Future Enhancements

Potential improvements for future versions:
- Real-time activity tracking
- Advanced analytics and charts
- Automated reporting
- Activity alerts and notifications
- Integration with external analytics tools

## Support

For technical support or feature requests, contact the development team or refer to the main LMS documentation.
