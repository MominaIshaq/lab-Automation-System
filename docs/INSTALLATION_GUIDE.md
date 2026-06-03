# Installation Guide
## Lab Automation System

---

## Prerequisites

- Windows 10/11 (or Linux/Mac with LAMP stack)
- XAMPP 8.x (Apache + MySQL + PHP 8+)
- Web browser (Chrome, Firefox, Edge)
- Minimum 2GB RAM, 500MB disk space

---

## Step 1: Install XAMPP

1. Download XAMPP from https://www.apachefriends.org/
2. Run installer and install to `C:\xampp`
3. Open **XAMPP Control Panel**
4. Start **Apache** and **MySQL**

---

## Step 2: Deploy Project Files

1. Copy the `E-project` folder to `C:\xampp\htdocs\`
2. Final path should be: `C:\xampp\htdocs\E-project\`

---

## Step 3: Create Database

### Option A: phpMyAdmin (Recommended)
1. Open http://localhost/phpmyadmin
2. Click **Import** tab
3. Choose file: `C:\xampp\htdocs\E-project\database\lab_automation.sql`
4. Click **Go**
5. Database `lab_automation_db` will be created with sample data

### Option B: MySQL Command Line
```bash
C:\xampp\mysql\bin\mysql.exe -u root -p < C:\xampp\htdocs\E-project\database\lab_automation.sql
```

---

## Step 4: Configure Database Connection

Edit `config/database.php` if your MySQL settings differ:

```php
define('DB_HOST', 'localhost');
define('DB_NAME', 'lab_automation_db');
define('DB_USER', 'root');
define('DB_PASS', '');  // Set password if you configured one
```

---

## Step 5: Configure Base URL

Edit `config/config.php` if your folder name differs:

```php
define('BASE_URL', '/E-project');
```

---

## Step 6: Access Application

1. Open browser: **http://localhost/E-project/**
2. Login with demo account:
   - Username: `admin`
   - Password: `admin123`

---

## Troubleshooting

| Problem | Solution |
|---------|----------|
| Database connection failed | Import SQL file, check MySQL is running |
| Page not found (404) | Verify Apache is running, check folder path |
| Blank page / PHP error | Enable errors in php.ini: display_errors=On |
| CSS not loading | Check BASE_URL in config.php matches folder name |
| Login fails | Re-import database to reset password hashes |

---

## Production Deployment Notes

For production servers:
1. Set strong MySQL password
2. Disable `display_errors` in php.ini
3. Use HTTPS
4. Change all demo account passwords
5. Restrict phpMyAdmin access
