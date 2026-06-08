# Drishti Aqua - Quick Reference Guide

## Essential URLs

```
Homepage:    http://localhost/Water%20Supply
Login:       http://localhost/Water%20Supply/frontend/user/login.php
Register:    http://localhost/Water%20Supply/frontend/user/register.php
Profile:     http://localhost/Water%20Supply/frontend/user/profile.php
```

## Database Commands

### Create Database
```bash
mysql -u root -p
CREATE DATABASE water_supply CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE water_supply;
SOURCE /path/to/database_setup.sql;
```

### Verify Tables
```sql
USE water_supply;
SHOW TABLES;
DESC users;
DESC orders;
DESC feedbacks;
DESC admin_sessions;
```

### Add Test User
```sql
INSERT INTO users (name, phone, email, password) 
VALUES ('Test User', '9876543210', 'test@example.com', '$2y$10$...');
```

### Check Orders
```sql
SELECT * FROM orders WHERE user_id = 1;
```

## Configuration Quick Setup

### Step 1: Database
```bash
# Create .env file
cp backend/config/.env.example backend/config/.env

# Edit credentials in .env
```

### Step 2: Gmail SMTP Setup
1. Go to https://myaccount.google.com/
2. Enable 2-Step Verification
3. Generate App Password (Mail, Windows)
4. Copy password to .env

### Step 3: Start Server
```bash
# XAMPP
Start Apache and MySQL from XAMPP Control Panel

# Or use PHP built-in server
php -S localhost:8000
```

## File Locations

| File | Purpose | Path |
|------|---------|------|
| Database Config | Connection settings | `backend/config/database.php` |
| Environment | Sensitive config | `backend/config/.env` |
| Database Schema | Table creation | `backend/config/database_setup.sql` |
| Helpers | Utility functions | `backend/libs/helpers.php` |
| Controllers | Business logic | `backend/controllers/*.php` |
| Frontend | User pages | `frontend/user/*.php` |
| Includes | Header/Footer | `frontend/includes/*.php` |

## Common Tasks

### Add New Page
1. Create PHP file in `frontend/user/`
2. Include header: `<?php include '../includes/header.php'; ?>`
3. Include footer: `<?php include '../includes/footer.php'; ?>`
4. Check login: `require_login(); // from helpers.php`

### Add New Feature
1. Create controller in `backend/controllers/`
2. Write database queries with prepared statements
3. Create frontend form/page
4. Link form to controller
5. Add error handling

### Modify Database Schema
1. Edit `backend/config/database_setup.sql`
2. Or run ALTER TABLE commands:
```sql
ALTER TABLE users ADD COLUMN new_column VARCHAR(100);
```

### Debug Issues
1. Check `error_log()` calls in code
2. Review PHP error logs
3. Check MySQL error logs
4. Use `var_dump()` or `print_r()` for testing
5. Check network tab in browser DevTools

## Security Checklist

- [ ] Change SMTP credentials in .env
- [ ] Don't commit .env file to Git
- [ ] Use HTTPS in production
- [ ] Set proper file permissions (755/644)
- [ ] Enable security headers
- [ ] Regular database backups
- [ ] Update PHP to latest version
- [ ] Review access logs

## Useful Code Snippets

### Check If User Logged In
```php
<?php
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}
?>
```

### Sanitize Input
```php
<?php
$email = htmlspecialchars($_POST['email'], ENT_QUOTES, 'UTF-8');
?>
```

### Prepared Statement Query
```php
<?php
$stmt = $conn->prepare("SELECT * FROM users WHERE email = ?");
$stmt->bind_param("s", $email);
$stmt->execute();
$result = $stmt->get_result();
?>
```

### Send Email with PHPMailer
```php
<?php
require_once __DIR__ . '/../libs/PHPMailer/src/PHPMailer.php';
use PHPMailer\PHPMailer\PHPMailer;

$mail = new PHPMailer(true);
$mail->isSMTP();
$mail->Host = 'smtp.gmail.com';
$mail->SMTPAuth = true;
$mail->Username = 'your@gmail.com';
$mail->Password = 'app_password';
$mail->SMTPSecure = 'tls';
$mail->Port = 587;

$mail->setFrom('your@gmail.com');
$mail->addAddress($to_email);
$mail->isHTML(true);
$mail->Subject = 'Subject';
$mail->Body = 'HTML Body';
$mail->send();
?>
```

### Redirect with Message
```php
<?php
$_SESSION['error'] = 'An error occurred';
header("Location: page.php");
exit();
?>
```

## Troubleshooting

### Issue: 404 Page Not Found
- Check file path is correct
- Verify file exists in the directory
- Check spelling of filename

### Issue: Blank Page
- Check error_log for PHP errors
- Add `error_reporting(E_ALL);` to debug
- Check browser console for JS errors

### Issue: Database Connection Failed
- Verify MySQL is running
- Check credentials in database.php
- Ensure database exists: `CREATE DATABASE water_supply;`

### Issue: OTP Not Sending
- Check SMTP credentials in .env
- Verify Gmail App Password is correct
- Check internet connection
- Review PHPMailer error message

### Issue: Login Not Working
- Check user email exists in database
- Verify password is correct
- Check sessions are enabled
- Clear browser cookies and try again

## Performance Tips

1. **Use Indexes**: Already implemented on key columns
2. **Minimize Database Queries**: Use JOINs when possible
3. **Cache Data**: Implement Redis for frequently accessed data
4. **Compress Assets**: Use gzip for CSS/JS
5. **Enable Caching**: Configure browser cache headers

## Version & Updates

**Current Version**: 1.0
**Last Updated**: June 2026
**Status**: Production Ready

## Need Help?

1. Read the relevant documentation:
   - README.md - Overview
   - SETUP.md - Installation
   - SECURITY.md - Security

2. Check code comments

3. Review helper functions in `helpers.php`

4. Check error logs

5. Contact development team

---

**Tip**: Bookmark this guide for quick reference!
