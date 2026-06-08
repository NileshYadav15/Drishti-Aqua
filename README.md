# Drishti Aqua - Water Supply Management System

A PHP-based web application for managing water supply delivery services with user registration, OTP verification, order tracking, and customer feedback.

## Project Structure

```
Water Supply/
├── backend/
│   ├── config/
│   │   ├── database.php          # Database connection
│   │   ├── .env.example          # Environment configuration template
│   │   └── database_setup.sql    # Database schema
│   ├── controllers/
│   │   ├── home_controller.php
│   │   ├── login_process.php
│   │   ├── register_process.php
│   │   ├── verify_otp_process.php
│   │   ├── logout_process.php
│   │   ├── forgot_password_process.php
│   │   ├── reset_password_process.php
│   │   ├── resend_otp_process.php
│   │   └── profile_controller.php
│   └── libs/
│       └── PHPMailer/            # Email library
├── frontend/
│   ├── includes/
│   │   ├── header.php
│   │   └── footer.php
│   ├── user/
│   │   ├── login.php
│   │   ├── register.php
│   │   ├── verify_otp.php
│   │   ├── forgot_password.php
│   │   ├── reset_password.php
│   │   └── profile.php
│   └── index.php
└── README.md
```

## Features

- ✅ User Registration with OTP Verification
- ✅ Secure Login/Logout
- ✅ Password Reset via OTP
- ✅ User Profile Management
- ✅ Order Tracking
- ✅ Customer Feedback & Ratings
- ✅ Email Notifications (PHPMailer)
- ✅ Responsive Design (Tailwind CSS)

## Requirements

- PHP 7.4+
- MySQL/MariaDB 5.7+
- Apache with mod_rewrite (optional)
- Composer (for PHPMailer dependencies)

## Installation

### 1. Database Setup

```bash
# Import the database schema
mysql -u root -p water_supply < backend/config/database_setup.sql
```

Or manually run the SQL queries from `backend/config/database_setup.sql` in your MySQL client.

### 2. Configure Environment

```bash
# Copy the example environment file
cp backend/config/.env.example backend/config/.env

# Edit .env with your actual settings
# - Database credentials
# - SMTP credentials (Gmail App Password)
# - Application URL
```

### 3. Set Permissions

```bash
# On Linux/Mac
chmod 755 backend/ frontend/
chmod 644 backend/config/.env
chmod 755 backend/config/
```

## Configuration

### Database Connection

Edit `backend/config/database.php` with your database credentials:

```php
$host = "127.0.0.1";
$username = "root";
$password = "";
$database = "water_supply";
```

### Email Setup (Gmail)

1. Enable 2-Factor Authentication on your Google account
2. Generate an App Password: https://myaccount.google.com/apppasswords
3. Update credentials in your controller files or better yet, use environment variables

## Usage

1. Start your local server (XAMPP, WAMP, or built-in PHP server)
2. Navigate to `http://localhost/Water%20Supply`
3. Create a new account or login
4. Verify OTP sent to your email
5. Access your profile and manage orders

## Security Features

- ✅ Prepared Statements (SQL Injection Prevention)
- ✅ Password Hashing with bcrypt
- ✅ Session Management
- ✅ OTP-based Verification
- ✅ HTTPS Ready

## API Endpoints

| Method | Endpoint | Description |
|--------|----------|-------------|
| POST | `/backend/controllers/login_process.php` | User login |
| POST | `/backend/controllers/register_process.php` | User registration |
| POST | `/backend/controllers/verify_otp_process.php` | Verify OTP |
| GET | `/backend/controllers/logout_process.php` | User logout |
| POST | `/backend/controllers/forgot_password_process.php` | Initiate password reset |
| POST | `/backend/controllers/reset_password_process.php` | Reset password |
| POST | `/backend/controllers/resend_otp_process.php` | Resend OTP |

## Troubleshooting

### Database Connection Failed
- Check MySQL is running
- Verify credentials in `database.php`
- Ensure database `water_supply` exists

### OTP Not Sending
- Verify SMTP credentials are correct
- Check "Less secure app access" settings (Gmail)
- Enable App-specific passwords for Gmail

### Session Issues
- Ensure `session_start()` is called at the top of files
- Check PHP session storage permissions

## File Issues Fixed

✅ Renamed `verify_otp_process,php` → `verify_otp_process.php` (typo in filename)
✅ Fixed SQL Injection vulnerability in `profile_controller.php`
✅ Created database schema script
✅ Added environment configuration template
✅ Added .gitignore for security

## Future Improvements

- [ ] Admin Dashboard
- [ ] Payment Integration
- [ ] Real-time Order Tracking
- [ ] SMS Notifications
- [ ] API for Mobile App
- [ ] Advanced Analytics
- [ ] Multi-language Support

## License

This project is provided as-is for educational and commercial use.

## Support

For issues or questions, please review the code comments or create an issue in the repository.

---

**Last Updated:** June 2026
**Version:** 1.0
