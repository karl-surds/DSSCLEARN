# Email Configuration Guide

## Issue Fixed
The lesson email sending was causing errors because the mail driver was configured to use the `'log'` driver by default, which only logs emails to files instead of actually sending them.

## Changes Made

### 1. Updated Mail Configuration (`config/mail.php`)
- Changed default mail driver from `'log'` to `'smtp'`
- Updated SMTP default settings to use Gmail SMTP (smtp.gmail.com:587 with TLS encryption)
- Added proper encryption setting

### 2. Improved Error Handling (`app/Http/Controllers/Instructor/LmsController.php`)
- Added validation for email configuration
- Added email address validation for students
- Enhanced error logging with detailed information
- Better error messages for users

### 3. Enhanced Frontend Error Handling (`resources/views/instructor/lms/lessons.blade.php`)
- Improved JavaScript error handling to show detailed error messages
- Better user feedback for email sending failures

## Email Configuration Options

### Option 1: Gmail SMTP (Recommended for Development)
Add these environment variables to your `.env` file:
```env
MAIL_MAILER=smtp
MAIL_HOST=smtp.gmail.com
MAIL_PORT=587
MAIL_USERNAME=your-email@gmail.com
MAIL_PASSWORD=your-app-password
MAIL_ENCRYPTION=tls
MAIL_FROM_ADDRESS=your-email@gmail.com
MAIL_FROM_NAME="Your App Name"
```

**Note**: For Gmail, you need to:
1. Enable 2-factor authentication
2. Generate an "App Password" (not your regular password)
3. Use the app password in `MAIL_PASSWORD`

### Option 2: Other SMTP Providers
```env
MAIL_MAILER=smtp
MAIL_HOST=your-smtp-host.com
MAIL_PORT=587
MAIL_USERNAME=your-username
MAIL_PASSWORD=your-password
MAIL_ENCRYPTION=tls
MAIL_FROM_ADDRESS=noreply@yourdomain.com
MAIL_FROM_NAME="Your App Name"
```

### Option 3: Mailgun (Production)
```env
MAIL_MAILER=mailgun
MAILGUN_DOMAIN=your-domain.mailgun.org
MAILGUN_SECRET=your-mailgun-secret
```

### Option 4: Log Driver (Development Only)
If you want to log emails instead of sending them (for testing):
```env
MAIL_MAILER=log
```

## Testing Email Functionality

1. **Configure your email settings** in the `.env` file
2. **Clear configuration cache**: `php artisan config:clear`
3. **Test email sending** through the lesson email feature
4. **Check logs** in `storage/logs/laravel.log` for any errors

## Troubleshooting

### Common Issues:
1. **"Email system is configured for logging only"**
   - Solution: Configure SMTP settings in `.env` file

2. **"Connection could not be established"**
   - Check SMTP host, port, and credentials
   - Ensure firewall allows outbound SMTP connections

3. **"Authentication failed"**
   - Verify username and password
   - For Gmail, use app password instead of regular password

4. **"Invalid email address"**
   - Check student email addresses in the database
   - Ensure emails are properly formatted

### Debug Steps:
1. Check `storage/logs/laravel.log` for detailed error messages
2. Test SMTP connection using a simple mail test
3. Verify environment variables are loaded correctly
4. Check if the mail service is properly configured

## Email Templates

The following email templates are available:
- `resources/views/emails/lesson-added.blade.php` - Lesson notification emails
- `resources/views/emails/quiz-created.blade.php` - Quiz creation notifications
- `resources/views/emails/quiz-assigned.blade.php` - Quiz assignment notifications

All templates are responsive and include proper styling for email clients.
