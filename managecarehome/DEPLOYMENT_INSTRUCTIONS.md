# CareHome Management - cPanel Deployment Instructions

## Pre-Deployment Checklist

### 1. Database Setup on cPanel
1. Login to your cPanel
2. Go to "MySQL Databases"
3. Create a new database (e.g., `yourdomain_carehome`)
4. Create a database user with a strong password
5. Add the user to the database with ALL PRIVILEGES
6. Note down the database name, username, and password

### 2. Update Configuration
1. Open `config.php`
2. Update the production database settings:
   ```php
   'host' => 'localhost', // Usually localhost on cPanel
   'username' => 'your_actual_cpanel_db_username',
   'password' => 'your_actual_cpanel_db_password', 
   'database' => 'your_actual_cpanel_db_name'
   ```

### 3. Upload Files
1. Upload all project files to your cPanel public_html directory
2. Ensure the following directory structure:
   ```
   public_html/
   ├── config.php
   ├── index.php
   ├── debug.php
   ├── setup_database.sql
   ├── logout.php
   ├── uploads/ (create this directory)
   ├── adminrole/
   └── carehome.role/
   ```

### 4. Set Directory Permissions
Set the following permissions via cPanel File Manager:
- `uploads/` directory: 755 or 777
- `uploads/transactions/` directory: 755 or 777
- All PHP files: 644
- All directories: 755

### 5. Import Database
1. Go to cPanel phpMyAdmin
2. Select your database
3. Import the `setup_database.sql` file
4. Verify all tables are created successfully

### 6. Test the Installation
1. Visit `yourdomain.com/debug.php` to check system status
2. Fix any red ✗ issues shown in the debug report
3. Visit `yourdomain.com/index.php` to test login

## Default Login Credentials

### Admin Login:
- Username: `admin`
- Password: `admin123`
- Role: Admin

### Staff Login (Sample):
- Username: `staff1`
- Password: `staff123`
- Role: Staff

**⚠️ IMPORTANT: Change these default passwords immediately after first login!**

## Common cPanel Issues and Solutions

### Issue 1: 500 Internal Server Error
**Causes:**
- Incorrect file permissions
- Database connection failure
- PHP syntax errors

**Solutions:**
1. Check file permissions (PHP files: 644, directories: 755)
2. Verify database credentials in `config.php`
3. Check error logs in cPanel

### Issue 2: Database Connection Failed
**Solutions:**
1. Verify database name, username, and password in `config.php`
2. Ensure database user has ALL PRIVILEGES
3. Check if database exists in cPanel

### Issue 3: File Upload Issues
**Solutions:**
1. Create `uploads/` and `uploads/transactions/` directories
2. Set directory permissions to 755 or 777
3. Check PHP upload limits in cPanel

### Issue 4: Session Issues
**Solutions:**
1. Ensure PHP sessions are enabled
2. Check session directory permissions
3. Clear browser cache and cookies

## Security Recommendations

### 1. Change Default Passwords
- Change admin password from `admin123`
- Change staff passwords from default values
- Use strong passwords (8+ characters, mixed case, numbers, symbols)

### 2. File Security
- Remove `debug.php` after deployment
- Set restrictive file permissions
- Keep `config.php` secure (never commit passwords to version control)

### 3. Database Security
- Use strong database passwords
- Limit database user privileges if possible
- Regular database backups

## Maintenance

### Regular Tasks:
1. **Backup Database**: Weekly via cPanel phpMyAdmin
2. **Update Passwords**: Monthly for security
3. **Check Logs**: Monitor cPanel error logs
4. **File Cleanup**: Remove old uploaded files periodically

### Monitoring:
- Check disk space usage in cPanel
- Monitor database size
- Review error logs regularly

## Support

If you encounter issues:
1. Run `debug.php` to identify problems
2. Check cPanel error logs
3. Verify all configuration settings
4. Contact your hosting provider for server-specific issues

## File Structure Reference
```
public_html/
├── config.php                 # Database configuration
├── index.php                  # Login page
├── debug.php                  # Debug/troubleshooting (remove after deployment)
├── setup_database.sql         # Database setup script
├── logout.php                 # Logout functionality
├── DEPLOYMENT_INSTRUCTIONS.md # This file
├── uploads/                   # File uploads directory
│   └── transactions/          # Transaction proof files
├── adminrole/                 # Admin dashboard files
│   ├── adash.php             # Admin dashboard
│   ├── residents.php         # Residents management
│   ├── accounts.php          # Accounts management
│   ├── reports.php           # Reports
│   └── *.js, *.css          # Assets
└── carehome.role/            # Staff dashboard files
    ├── sdash.php             # Staff dashboard
    ├── residents.php         # Residents management
    ├── accounts.php          # Accounts management
    ├── reports.php           # Reports
    └── *.js, *.css          # Assets
```