# Online Deployment Guide - Lending System

## Mga Common Issues sa Online Deployment

### 1. Database Connection Error

**Problem:** Dili maka-connect sa database kung online na.

**Solution:**
1. I-update ang `config/database.php` file:
   - I-change ang `$host` gikan sa `localhost` ngadto sa actual database host gikan sa imong hosting provider
   - I-update ang `$dbname`, `$username`, ug `$password` base sa imong hosting provider credentials

**Example:**
```php
// For cPanel/Shared Hosting
$host = 'localhost'; // or 'mysql.yourdomain.com'
$dbname = 'username_lending';
$username = 'username_dbuser';
$password = 'your_secure_password';
```

### 2. Error Reporting Issues

**Problem:** Dili makita ang actual error kung mag-error.

**Solution:**
- Ang code karon naka-improve na sa error handling
- I-check ang error logs sa imong hosting provider
- I-enable ang error logging sa `api/auth.php` (naa na sa code)

### 3. CORS Issues

**Problem:** Cross-Origin Resource Sharing errors.

**Solution:**
- Ang CORS headers naa na sa `api/auth.php`
- Kung naa gihapon issues, i-check ang `.htaccess` file o server configuration

### 4. File Permissions

**Problem:** Dili maka-write ang PHP files.

**Solution:**
- I-set ang file permissions sa `755` para sa folders
- I-set ang file permissions sa `644` para sa files
- I-ensure nga ang `config/database.php` naa sa correct permissions

## Step-by-Step Deployment Checklist

### 1. Database Setup
- [ ] I-create ang database sa hosting provider
- [ ] I-create ang database user ug i-set ang password
- [ ] I-import ang database structure gikan sa `database/` folder
- [ ] I-verify nga naa ang tanan nga tables (admin_users, admin_sessions, loans, etc.)

### 2. Configuration Files
- [ ] I-update ang `config/database.php` sa correct database credentials
- [ ] I-verify nga ang file permissions correct
- [ ] I-test ang database connection

### 3. File Upload
- [ ] I-upload ang tanan nga files sa server
- [ ] I-ensure nga ang folder structure maintained
- [ ] I-check ang file permissions

### 4. Testing
- [ ] I-test ang login functionality
- [ ] I-check ang browser console para sa errors
- [ ] I-check ang server error logs
- [ ] I-test ang database queries

## Common Error Messages ug Solutions

### "Database connection failed"
- **Solution:** I-check ang database credentials sa `config/database.php`
- I-verify nga ang database server running
- I-check ang database host name (dili always `localhost` sa online)

### "Cannot connect to server"
- **Solution:** I-check ang internet connection
- I-verify nga ang server online
- I-check ang API endpoint path (relative paths might not work)

### "Invalid response from server"
- **Solution:** I-check ang PHP error logs
- I-verify nga walay unexpected output before JSON
- I-check ang `api/auth.php` file permissions

### "Invalid username or password"
- **Solution:** I-verify nga naa ang user sa database
- I-check nga ang password naka-hash correctly
- I-verify nga ang `is_active = 1` sa database

## Debugging Tips

1. **I-enable ang error logging:**
   - I-check ang `error_log` sa hosting provider
   - I-check ang browser console (F12)

2. **I-test ang API directly:**
   - I-try ang API endpoint sa browser o Postman
   - I-check ang response format

3. **I-verify ang database:**
   - I-check nga naa ang `admin_users` table
   - I-verify nga naa ang test user
   - I-check nga ang password naka-hash correctly

## Contact Information

Kung naa gihapon issues, i-check ang:
- Server error logs
- Browser console errors
- Network tab sa browser developer tools
- Database connection status

