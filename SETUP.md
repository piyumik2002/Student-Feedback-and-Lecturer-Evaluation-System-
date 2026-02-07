# Setup Guide - Student Feedback & Lecturer Evaluation System

## Quick Start Guide

### Step 1: Install XAMPP
1. Download and install XAMPP from https://www.apachefriends.org/
2. Install it to the default location (usually `C:\xampp`)

### Step 2: Place Project Files
1. Copy the entire `AD_Web` folder to `C:\xampp\htdocs\`
2. The final path should be: `C:\xampp\htdocs\AD_Web\`

### Step 3: Start XAMPP Services
1. Open XAMPP Control Panel
2. Start **Apache** service
3. Start **MySQL** service

### Step 4: Create Database
1. Open your web browser
2. Go to: `http://localhost/phpmyadmin`
3. Click on "New" in the left sidebar to create a new database
4. Database name: `feedback_system`
5. Collation: `utf8mb4_general_ci`
6. Click "Create"

### Step 5: Import Database Schema
**Option A: Using phpMyAdmin**
1. Select the `feedback_system` database
2. Click on "Import" tab
3. Click "Choose File" and select `database/schema.sql`
4. Click "Go" at the bottom

**Option B: Using SQL Tab**
1. Select the `feedback_system` database
2. Click on "SQL" tab
3. Copy and paste the entire content from `database/schema.sql`
4. Click "Go"

### Step 6: Verify Database Configuration
1. Open `config/database.php`
2. Verify the database settings:
   ```php
   define('DB_HOST', 'localhost');
   define('DB_USER', 'root');
   define('DB_PASS', '');
   define('DB_NAME', 'feedback_system');
   ```
3. If your MySQL has a password, update `DB_PASS`

### Step 7: Access the Application
1. Open your web browser
2. Navigate to: `http://localhost/AD_Web`
3. You should see the login page

### Step 8: Test Login
Use the default credentials:

**Admin:**
- Username: `admin`
- Password: `admin123`

**Lecturer:**
- Username: `lecturer1`
- Password: `lecturer123`

**Student:**
- Username: `student1`
- Password: `student123`

## Troubleshooting

### Issue: "Connection failed" error
**Solution:**
- Make sure MySQL service is running in XAMPP
- Check database credentials in `config/database.php`
- Verify database name is `feedback_system`

### Issue: "Access denied" error
**Solution:**
- Check if MySQL password is set
- Update `DB_PASS` in `config/database.php` if needed

### Issue: Page not found (404)
**Solution:**
- Verify project is in `C:\xampp\htdocs\AD_Web\`
- Check Apache service is running
- Try: `http://localhost/AD_Web/index.php`

### Issue: Database import fails
**Solution:**
- Make sure database `feedback_system` exists
- Check SQL syntax in `database/schema.sql`
- Try importing table by table if needed

### Issue: Session errors
**Solution:**
- Make sure `session_start()` is called before any output
- Check PHP session configuration in `php.ini`
- Clear browser cookies and try again

## File Structure Verification

After setup, your project structure should look like:

```
C:\xampp\htdocs\AD_Web\
├── admin/
├── assets/
├── config/
├── database/
├── includes/
├── lecturer/
├── student/
├── index.php
├── logout.php
└── README.md
```

## Next Steps

1. **Change Default Passwords**: For security, change all default passwords
2. **Add Real Data**: Add actual students, lecturers, and courses
3. **Customize**: Modify styling, add features as needed
4. **Backup**: Regularly backup your database

## Support

If you encounter any issues:
1. Check XAMPP error logs: `C:\xampp\apache\logs\error.log`
2. Check PHP error logs: `C:\xampp\php\logs\php_error_log`
3. Enable error display temporarily in `config/database.php` for debugging

## Security Notes

⚠️ **Important for Production:**
- Change all default passwords
- Use strong passwords
- Enable HTTPS
- Regularly update PHP and MySQL
- Implement additional security measures
- Remove demo/test data
