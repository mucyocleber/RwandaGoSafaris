# Mail Setup Instructions

## Option 1: Gmail SMTP (Recommended)

### Step 1: Install PHPMailer
```bash
composer require phpmailer/phpmailer
```

### Step 2: Enable Gmail App Password
1. Go to Google Account settings
2. Enable 2-Factor Authentication
3. Generate App Password for "Mail"
4. Use this password in code

### Step 3: Update signup.php
Replace the mail() function with PHPMailer

## Option 2: XAMPP Built-in Mail

### Step 1: Configure php.ini
```ini
[mail function]
SMTP = smtp.gmail.com
smtp_port = 587
sendmail_from = your-email@gmail.com
```

### Step 2: Install sendmail for Windows
1. Download sendmail for Windows
2. Configure sendmail.ini
3. Restart Apache

## Option 3: Local Testing (Development)

### Use MailHog or similar tool
1. Install MailHog
2. Configure SMTP to localhost:1025
3. View emails in web interface

## Quick Setup for Testing

For immediate testing, you can:
1. Use a free SMTP service like Mailtrap
2. Or temporarily disable email verification
3. Or use file logging instead of email