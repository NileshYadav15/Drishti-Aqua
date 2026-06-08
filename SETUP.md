# Drishti Aqua - Setup & Installation Guide

## Quick Start (5 minutes)

### Step 1: Prerequisites
- PHP 7.4 or higher
- MySQL/MariaDB 5.7+
- Apache/Nginx with mod_rewrite
- Composer (for managing dependencies)

### Step 2: Database Setup

```bash
# Open your MySQL client and run:
mysql -u root -p

# Then execute:
CREATE DATABASE water_supply CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE water_supply;

# Import schema (replace path with your actual path)
SOURCE /path/to/Water\ Supply/backend/config/database_setup.sql;
```

Verify tables created:
```bash
SHOW TABLES;
```

Expected tables:
- users
- orders
- feedbacks
- admin_sessions

### Step 3: Configure Application

1. Navigate to `backend/config/`
2. Create `.env` file from `.env.example`:
   ```bash
   cp .env.example .env
   ```
3. Edit `.env` with your settings:
   - Database credentials
   - SMTP credentials (Gmail App Password)
   - Application URL

### Step 4: Setup SMTP (Gmail)

1. Go to https://myaccount.google.com/
2. Enable 2-Step Verification
3. Go to https://myaccount.google.com/apppasswords
4. Select "Mail" and "Windows Computer"
5. Generate password and copy it
6. Update your `.env` or controller files with the password

### Step 5: Access Application

```
http://localhost/Water%20Supply
```

## Project Structure Overview

```
backend/
├── config/
│   ├── database.php          ← Database connection
│   ├── database_setup.sql    ← Database schema
│   └── .env.example          ← Configuration template
├── controllers/
│   ├── login_process.php
│   ├── register_process.php
│   ├── verify_otp_process.php
│   ├── logout_process.php
│   ├── forgot_password_process.php
│   ├── reset_password_process.php
│   ├── resend_otp_process.php
│   ├── profile_controller.php
│   └── home_controller.php
└── libs/
    └── PHPMailer/            ← Email library

frontend/
├── includes/
│   ├── header.php
│   └── footer.php
├── user/
│   ├── login.php
│   ├── register.php
│   ├── verify_otp.php
│   ├── forgot_password.php
│   ├── reset_password.php
│   └── profile.php
└── index.php
```

## Key Features Implemented

✅ **User Authentication**
- Registration with email verification
- OTP-based email verification
- Secure password hashing (bcrypt)
- Login/Logout functionality
- Password reset with OTP

✅ **User Management**
- Profile page with order history
- Address management
- Jar holding tracking
- Order status display

✅ **Security**
- SQL Injection prevention (prepared statements)
- Password hashing
- Session management
- OTP verification
- CSRF protection ready

✅ **Notifications**
- Email notifications via PHPMailer
- OTP delivery
- Password reset links
- Order confirmations

## File Issues Fixed ✓

1. **Filename Typo**: `verify_otp_process,php` → `verify_otp_process.php`
2. **SQL Injection**: Fixed in `profile_controller.php` (lines 35, 46)
3. **Missing Database Schema**: Created `database_setup.sql`
4. **Hardcoded Credentials**: Created `.env.example` template
5. **Poor Error Handling**: Improved error messages in `database.php`

## Testing the Application

### Test User Registration
1. Go to Register page
2. Enter: Name, Phone, Email, Password
3. Check email for OTP
4. Enter OTP to complete registration
5. Should redirect to Profile page

### Test Login
1. Go to Login page
2. Enter email and password
3. Should redirect to Profile page with user data

### Test Password Reset
1. Go to Login page
2. Click "Forgot Password?"
3. Enter email
4. Check email for OTP
5. Enter OTP and new password
6. Login with new password

### Test Orders Display
- On Profile page, see "Recent Orders" section
- Should display mock data if no orders exist

## Troubleshooting

### Issue: "Database Connection Failed"
**Solution:**
```bash
# Verify MySQL is running
# Check credentials in backend/config/database.php
# Create database if it doesn't exist
mysql -u root -p -e "CREATE DATABASE water_supply;"
```

### Issue: "OTP not sending"
**Solution:**
1. Verify SMTP settings in `.env`
2. Check Gmail App Password is correct
3. Ensure 2-Step Verification is enabled on Gmail
4. Check firewall/proxy settings

### Issue: "Session not working"
**Solution:**
```bash
# Check PHP session storage permissions
sudo chown -R www-data:www-data /var/lib/php/sessions
# Or for XAMPP
chown -R nobody /path/to/xampp/tmp/
```

### Issue: "Email headers issues"
**Solution:**
- PHPMailer is already included
- All SMTP configuration is in controller files
- Update with your actual email credentials

## Performance Optimization

1. **Database Indexes**: Already added on frequently queried columns
   - users.email
   - orders.user_id, status, delivery_date
   - feedbacks.user_id, rating

2. **Query Optimization**: Using prepared statements

3. **Caching**: Can be implemented for feedbacks

## Security Checklist

- ✅ Use prepared statements (not vulnerable to SQL injection)
- ✅ Hash passwords with bcrypt
- ✅ Use session management
- ✅ Validate all inputs
- ✅ Create `.gitignore` for sensitive files
- ⚠️ TODO: Implement CSRF tokens
- ⚠️ TODO: Add rate limiting for login attempts
- ⚠️ TODO: Implement 2FA

## Next Steps for Full Deployment

1. **Admin Dashboard**
   - Order management
   - User management
   - Analytics

2. **Payment Integration**
   - Razorpay or Stripe
   - Payment status tracking

3. **SMS Notifications**
   - Twilio integration
   - Delivery tracking updates

4. **API Development**
   - RESTful API for mobile apps
   - GraphQL support

5. **Database Optimization**
   - Implement caching layer
   - Database replication for scaling

## Support & Contact

For issues or questions, contact the development team or check the README.md file.

---

**Last Updated:** June 2026
**Version:** 1.0
**Environment:** Development
