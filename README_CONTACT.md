# Veteranet Contact Form - Setup Guide

## Features Implemented ✅

### 1. reCAPTCHA v3 (Anti-Spam)
- No visible checkbox - better user experience
- Validates automatically on form submission
- Checks score (threshold: 0.5)
- Requires keys from Google

### 2. Email Delivery Methods
- **PHP mail()** (default) - uses server mail relay
- **SendGrid** - for professional email delivery
- **AWS SES** - for enterprise-scale sending

### 3. Form Processing
- AJAX submission (no page reload)
- Field validation
- Sanitization against injection attacks
- Success/error feedback messages

## Setup Instructions

### Get reCAPTCHA Keys (Required):
1. Go to https://www.google.com/recaptcha/admin
2. Create v3 site for veteranet.org domain
3. Get:
   - Site key (for contact-us.php)
   - Secret key (for contact-process.php)

### Configure Contact Form Processor:
Edit `/var/www/html/contact-process.php`:

```php
// Replace with actual reCAPTCHA v3 keys
$RECAPTCHA_SECRET_KEY = "YOUR_RECAPTCHA_SECRET_KEY";

// Choose email method: "mail", "sendgrid", "aws_ses"
$EMAIL_METHOD = "mail"; // or "sendgrid" or "aws_ses"

// If using SendGrid:
$SENDGRID_API_KEY = "your_sendgrid_api_key";

// If using AWS SES:
$AWS_ACCESS_KEY = "your_aws_access_key";
$AWS_SECRET_KEY = "your_aws_secret_key";
```

### Update Contact Form Page:
Edit `/var/www/html/contact-us.php`:

Replace `YOUR_RECAPTCHA_SITE_KEY` with your actual site key:
```html
<script src="https://www.google.com/recaptcha/api.js?render=YOUR_SITE_KEY"></script>
<!-- ... later in script ... -->
grecaptcha.execute('YOUR_SITE_KEY', {action: 'submit'})
```

## Email Delivery Options

### Option 1: Use PHP mail() (Simplest)
- Already configured
- Uses server's sendmail/postfix
- Works immediately (if server mail is set up)

### Option 2: SendGrid (Recommended for production)
1. Get API key from https://sendgrid.com
2. Add to contact-process.php
3. Change `$EMAIL_METHOD = "sendgrid"`
4. Better deliverability & analytics

### Option 3: AWS SES (Enterprise)
1. Set up AWS SES account
2. Verify Veteranet domain
3. Add credentials to contact-process.php
4. Change `$EMAIL_METHOD = "aws_ses"`

## Test the Form

### Manual Test:
1. Visit http://10.0.0.112/contact-us.php
2. Fill out form
3. Click "Send Now"
4. Should see success message

### Automated Test:
```bash
# Test endpoint (without reCAPTCHA)
curl -X POST -d "user_name=Test&user_email=test@test.com&email_subject=Test&email_message=Test+message" http://10.0.0.112/contact-process.php
# Expected: "Error: reCAPTCHA validation failed" (normal without token)
```

## Important Notes

- **Without reCAPTCHA keys**: Form will fail validation
- **Without mail service**: Messages won't be delivered
- **Email delivery reliability**: Use SendGrid or AWS SES for production

## Recipients
- Christopher.Snook@Veteranet.org
- Michael.Clermont@Veteranet.org

Both receive every form submission.
