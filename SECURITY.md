# Drishti Aqua - Security Best Practices

## Overview
This document outlines security measures implemented and recommendations for maintaining security.

## Current Security Measures ✓

### 1. SQL Injection Prevention
- **Status**: ✓ Implemented
- **Method**: Prepared Statements with parameterized queries
- **Example**:
```php
// ✓ SECURE
$stmt = $conn->prepare("SELECT * FROM users WHERE email = ?");
$stmt->bind_param("s", $email);
$stmt->execute();

// ✗ VULNERABLE (avoided)
$result = $conn->query("SELECT * FROM users WHERE email = '$email'");
```

### 2. Password Security
- **Hashing**: bcrypt with PASSWORD_DEFAULT
- **Never**: Storing plain-text passwords
- **Implementation**:
```php
$hashed_password = password_hash($password, PASSWORD_DEFAULT);
if (password_verify($input_password, $hashed_password)) {
    // Password matches
}
```

### 3. Session Management
- **HTTPS Ready**: Application can work with HTTPS
- **Session Timeout**: Configurable in .env
- **Implementation**:
```php
session_start();
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}
```

### 4. Input Validation & Sanitization
- **Email Validation**: Using filter_var()
- **HTML Escaping**: Using htmlspecialchars()
- **Helper Function Available**: sanitize_input()

### 5. CORS & Headers
- **X-Frame-Options**: Can be set in header.php
- **X-Content-Type-Options**: Can be set in header.php
- **X-XSS-Protection**: Can be set in header.php

## Recommendations

### Immediate (High Priority)

1. **Implement CSRF Tokens**
```php
// Generate token
if (empty($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}

// Validate in forms
<input type="hidden" name="csrf_token" value="<?php echo $_SESSION['csrf_token']; ?>">

// Validate in controllers
if ($_POST['csrf_token'] !== $_SESSION['csrf_token']) {
    die("CSRF token validation failed");
}
```

2. **Environment Variables for Credentials**
- Move SMTP credentials to .env file
- Never commit .env file
- Use getenv() to access credentials

3. **Rate Limiting for Login**
```php
// Track failed login attempts
$_SESSION['login_attempts'] = ($_SESSION['login_attempts'] ?? 0) + 1;

if ($_SESSION['login_attempts'] > 5) {
    // Lockout for 15 minutes
    $_SESSION['lockout_time'] = time();
}
```

### Medium Priority

4. **Two-Factor Authentication (2FA)**
- Implement TOTP using Google Authenticator
- Or SMS-based 2FA using Twilio

5. **API Rate Limiting**
- Limit requests per IP
- Implement exponential backoff

6. **Database Encryption**
- Encrypt sensitive data at rest
- Use TLS for database connections

7. **Audit Logging**
- Log all user actions
- Monitor failed login attempts
- Track admin activities

### Long-term (Infrastructure)

8. **HTTPS/SSL**
```bash
# Generate self-signed certificate (development)
openssl req -x509 -newkey rsa:4096 -keyout key.pem -out cert.pem -days 365

# Configure in Apache/Nginx
# Force HTTPS redirect
```

9. **Security Headers**
```php
header("X-Frame-Options: SAMEORIGIN");
header("X-Content-Type-Options: nosniff");
header("X-XSS-Protection: 1; mode=block");
header("Strict-Transport-Security: max-age=31536000; includeSubDomains");
header("Content-Security-Policy: default-src 'self'");
```

10. **Database Backups**
- Schedule daily backups
- Store encrypted backups offsite
- Test restore procedures

## Sensitive Data Handling

### Do's ✓
- Hash passwords with bcrypt
- Use prepared statements
- Escape output in HTML
- Validate all inputs
- Store credentials in .env
- Use HTTPS in production
- Log security events

### Don'ts ✗
- Never store plain-text passwords
- Never use dynamic SQL queries
- Never trust user input
- Never expose error messages to users
- Never commit .env with real credentials
- Never send passwords in URLs
- Never expose stack traces in production

## Environment Configuration

### Development (.env)
```
ENVIRONMENT=development
DB_HOST=localhost
DB_USER=root
DB_PASSWORD=
SMTP_USERNAME=test@gmail.com
SMTP_PASSWORD=test_app_password
DEBUG=true
```

### Production (.env)
```
ENVIRONMENT=production
DB_HOST=prod-db-server
DB_USER=prod_user
DB_PASSWORD=strong_password_here
SMTP_USERNAME=prod@company.com
SMTP_PASSWORD=prod_app_password
DEBUG=false
HTTPS=true
```

## Testing Security

### Manual Testing
1. Try SQL injection in login field
2. Try XSS payload in forms
3. Test session timeout
4. Try accessing pages without login
5. Try modifying order IDs in URL

### Automated Testing
```bash
# Use OWASP ZAP for security scanning
# Use Burp Suite for penetration testing
# Run regular dependency checks
```

## Compliance Checklist

- [ ] GDPR: Data protection and privacy
- [ ] PCI DSS: If handling payment data
- [ ] HIPAA: If handling health data
- [ ] SOC 2: For enterprise customers

## Emergency Response

### If Credentials Are Compromised
1. Rotate credentials immediately
2. Review access logs
3. Force password reset for all users
4. Enable 2FA
5. Audit database for unauthorized changes

### If Database Is Breached
1. Take system offline if necessary
2. Notify users immediately
3. Restore from clean backup
4. Implement additional security measures
5. Review security logs

## Additional Resources

- OWASP Top 10: https://owasp.org/www-project-top-ten/
- PHP Security Guide: https://www.php.net/manual/en/security.php
- CWE/SANS Top 25: https://cwe.mitre.org/top25/
- PortSwigger Web Security Academy: https://portswigger.net/web-security

## Version History

- **v1.0** (June 2026): Initial security review
  - SQL Injection Prevention
  - Password Hashing
  - Session Management
  - Input Validation

---

**Last Updated:** June 2026
**Maintained By:** Development Team
**Status**: Ready for Production Review
