# Database Setup Guide

## Quick Fix for "Unknown database 'shoply_db'" Error

### Option 1: Using PHP Script (Easiest)

1. **Run the setup script:**
   ```bash
   php setup_database.php
   ```

2. **If you have a MySQL password**, edit `setup_database.php` first:
   ```php
   $pass = 'your_password_here'; // Change this line
   ```

3. **Then run:**
   ```bash
   php setup_database.php
   ```

### Option 2: Using phpMyAdmin (GUI)

1. Open phpMyAdmin: `http://localhost/phpmyadmin` (or port 8888 for MAMP)
2. Click "New" to create a database
3. Name it: `shoply_db`
4. Select "utf8mb4_unicode_ci" as collation
5. Click "Create"
6. Go to "Import" tab
7. Select `database.sql` file
8. Click "Go"

### Option 3: Using MySQL Command Line

1. **If MySQL is in your PATH:**
   ```bash
   mysql -u root -p < database.sql
   ```

2. **If using MAMP:**
   ```bash
   /Applications/MAMP/Library/bin/mysql -u root -p < database.sql
   ```

3. **If using XAMPP:**
   ```bash
   /Applications/XAMPP/xamppfiles/bin/mysql -u root -p < database.sql
   ```

### Option 4: Manual Setup

1. Connect to MySQL:
   ```bash
   mysql -u root -p
   ```

2. Create database:
   ```sql
   CREATE DATABASE shoply_db CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
   USE shoply_db;
   ```

3. Import SQL file:
   ```sql
   source /Users/omarahammed/Desktop/Ecommerce/database.sql;
   ```

## After Database Setup

1. **Update database password** (if needed) in `config/database.php`:
   ```php
   define('DB_PASS', 'your_password'); // If you set a password
   ```

2. **Create admin account:**
   ```bash
   php setup_admin.php
   ```

3. **Test the site:**
   - Go to: `http://localhost:8000/index.php`
   - Should work without database errors!

## Troubleshooting

### "Access denied for user 'root'"
- You have a MySQL password
- Update `config/database.php` with your password
- Or update `setup_database.php` with your password

### "Can't connect to MySQL server"
- MySQL is not running
- Start MySQL service:
  - MAMP: Click "Start Servers"
  - XAMPP: Start MySQL from control panel
  - Homebrew: `brew services start mysql`

### "Command not found: mysql"
- MySQL is not in your PATH
- Use the PHP script instead: `php setup_database.php`
- Or use phpMyAdmin

