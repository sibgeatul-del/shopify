# Quick Start Guide - Shoply E-commerce

## For macOS Users

### Step 1: Install PHP and MySQL

**Option A: Using Homebrew (Recommended)**
```bash
# Install Homebrew if you don't have it
/bin/bash -c "$(curl -fsSL https://raw.githubusercontent.com/Homebrew/install/HEAD/install.sh)"

# Install PHP
brew install php

# Install MySQL
brew install mysql

# Start MySQL service
brew services start mysql
```

**Option B: Using MAMP (Easiest - GUI)**
1. Download MAMP from: https://www.mamp.info/en/downloads/
2. Install and open MAMP
3. Click "Start Servers"
4. Copy your project to: `/Applications/MAMP/htdocs/Ecommerce`
5. Access at: `http://localhost:8888/Ecommerce`

**Option C: Using XAMPP**
1. Download XAMPP from: https://www.apachefriends.org/
2. Install XAMPP
3. Start Apache and MySQL from XAMPP Control Panel
4. Copy project to: `/Applications/XAMPP/htdocs/Ecommerce`
5. Access at: `http://localhost/Ecommerce`

### Step 2: Set Up Database

**If using Homebrew MySQL:**
```bash
# Set MySQL root password (first time only)
mysql_secure_installation

# Import database
mysql -u root -p < database.sql
# Enter your MySQL password when prompted
```

**If using MAMP/XAMPP:**
1. Open phpMyAdmin: `http://localhost/phpmyadmin` (or port 8888 for MAMP)
2. Click "New" to create database
3. Name it: `shoply_db`
4. Go to "Import" tab
5. Select `database.sql` file
6. Click "Go"

### Step 3: Configure Database Connection

Edit `config/database.php`:
```php
define('DB_HOST', 'localhost');
define('DB_USER', 'root');
define('DB_PASS', 'your_mysql_password');  // Change this!
define('DB_NAME', 'shoply_db');
```

### Step 4: Create Admin Account

**If using command line:**
```bash
cd /Users/omarahammed/Desktop/Ecommerce
php setup_admin.php
```

**If using MAMP/XAMPP:**
- Open terminal
- Navigate to project: `cd /Applications/MAMP/htdocs/Ecommerce`
- Run: `/Applications/MAMP/bin/php/php8.x.x/bin/php setup_admin.php`
- (Replace php8.x.x with your PHP version)

### Step 5: Run the Application

**Option A: PHP Built-in Server (if PHP is installed)**
```bash
cd /Users/omarahammed/Desktop/Ecommerce
php -S localhost:8000
```
Then open: http://localhost:8000

**Option B: Using MAMP**
1. Copy project to: `/Applications/MAMP/htdocs/Ecommerce`
2. Open MAMP, click "Start Servers"
3. Go to: http://localhost:8888/Ecommerce

**Option C: Using XAMPP**
1. Copy project to: `/Applications/XAMPP/htdocs/Ecommerce`
2. Start Apache and MySQL from XAMPP
3. Go to: http://localhost/Ecommerce

## Quick Test Checklist

1. ✅ Database imported successfully
2. ✅ Database credentials updated in `config/database.php`
3. ✅ Admin account created (run `setup_admin.php`)
4. ✅ Web server running (PHP built-in server, MAMP, or XAMPP)
5. ✅ Can access homepage: http://localhost:8000 (or your port)
6. ✅ Can login as admin: admin@shoply.com / admin123

## Default Login Credentials

**Admin:**
- Email: admin@shoply.com
- Password: admin123

**Note:** Change password after first login!

## Access Points

- **Homepage**: http://localhost:8000/index.php
- **Admin Panel**: http://localhost:8000/admin/index.php
- **Buyer Login**: http://localhost:8000/loginBuyer/login_buyer.php
- **Seller Login**: http://localhost:8000/login_seller/login_seller.php

## Common Issues

### "PHP not found"
- Install PHP using Homebrew: `brew install php`
- Or use MAMP/XAMPP which includes PHP

### "Database connection failed"
- Check MySQL is running: `brew services list` (for Homebrew)
- Verify credentials in `config/database.php`
- Make sure database exists: `mysql -u root -p -e "SHOW DATABASES;"`

### "Access denied for user"
- Check MySQL password in `config/database.php`
- Reset MySQL password if needed

### Port already in use
- Change port: `php -S localhost:8080` (instead of 8000)
- Or stop other services using port 8000

## Next Steps After Setup

1. Login as admin
2. Add some products in Admin Panel → Products
3. Register as a buyer
4. Test shopping cart and checkout
5. Register as a seller (needs admin verification)

## Need More Help?

See `README.md` for detailed troubleshooting guide.

