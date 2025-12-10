# How to Access Your Website

## Current Location
Your project is at: `/Users/omarahammed/Desktop/Ecommerce`

## Option 1: Using XAMPP (Recommended if you have XAMPP)

### Step 1: Copy Project to XAMPP
```bash
# Copy the entire project to XAMPP htdocs
cp -r /Users/omarahammed/Desktop/Ecommerce /Applications/XAMPP/htdocs/
```

### Step 2: Access the Site
Open in browser:
```
http://localhost/Ecommerce/index.php
```

### Step 3: Make Sure XAMPP is Running
- Open XAMPP Control Panel
- Start **Apache** and **MySQL**
- Both should show green "Running" status

## Option 2: Using PHP Built-in Server (Easiest)

### Step 1: Navigate to Project
```bash
cd /Users/omarahammed/Desktop/Ecommerce
```

### Step 2: Start PHP Server
```bash
/Applications/XAMPP/xamppfiles/bin/php -S localhost:8000
```

### Step 3: Access the Site
Open in browser:
```
http://localhost:8000/index.php
```

## Option 3: Using MAMP

### Step 1: Copy Project
```bash
cp -r /Users/omarahammed/Desktop/Ecommerce /Applications/MAMP/htdocs/
```

### Step 2: Access the Site
```
http://localhost:8888/Ecommerce/index.php
```

## Troubleshooting

### "Page not found" or "404 Error"
- Make sure Apache is running in XAMPP
- Check the URL is correct: `http://localhost/Ecommerce/index.php`
- Verify files are in the right location

### "Database connection error"
- Make sure MySQL is running in XAMPP
- Run the database setup first
- Check database credentials in `config/database.php`

### "PHP not working"
- Make sure you're accessing `.php` files, not `.html`
- Check Apache is running
- Verify PHP is enabled in XAMPP

## Quick Test

1. **Check if Apache is running:**
   - Open XAMPP Control Panel
   - Apache should be green/running

2. **Test PHP:**
   - Create a file: `test.php` with `<?php phpinfo(); ?>`
   - Access: `http://localhost/Ecommerce/test.php`
   - Should show PHP information

3. **Check file location:**
   - Files should be in: `/Applications/XAMPP/htdocs/Ecommerce/`
   - Or use PHP built-in server from Desktop location

## Recommended Setup

**For Development (Easiest):**
```bash
cd /Users/omarahammed/Desktop/Ecommerce
/Applications/XAMPP/xamppfiles/bin/php -S localhost:8000
```
Then access: `http://localhost:8000/index.php`

**For Production-like Setup:**
Copy to XAMPP htdocs and use: `http://localhost/Ecommerce/index.php`

