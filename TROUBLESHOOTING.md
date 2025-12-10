# Troubleshooting Guide

## Problem: Can't See Webpage at http://localhost/Ecommerce/index.php

### Step 1: Check Apache is Running
1. Open **XAMPP Control Panel**
2. Check if **Apache** shows green "Running"
3. If not, click **Start** next to Apache
4. Wait for it to turn green

### Step 2: Test Basic PHP
Try accessing these URLs in your browser:

1. **Simple Test:**
   ```
   http://localhost/Ecommerce/simple_test.php
   ```
   Should show: "Hello World! PHP is working!"

2. **Debug Page:**
   ```
   http://localhost/Ecommerce/debug.php
   ```
   This will show detailed information about what's working

3. **Check Setup:**
   ```
   http://localhost/Ecommerce/check_setup.php
   ```
   Shows database and file status

### Step 3: Common Issues

#### Issue: "404 Not Found"
**Solution:**
- Make sure files are in: `/Applications/XAMPP/htdocs/Ecommerce/`
- Check URL is exactly: `http://localhost/Ecommerce/index.php`
- Try: `http://127.0.0.1/Ecommerce/index.php`

#### Issue: "403 Forbidden"
**Solution:**
- Check file permissions
- Make sure Apache has read access

#### Issue: Blank Page / Nothing Shows
**Solution:**
- Check for PHP errors (enable error display)
- Try `debug.php` to see what's wrong
- Check browser console (F12) for errors

#### Issue: "Database connection error"
**Solution:**
- This is OK! The page should still load
- Set up database using `setup_database.php`
- Or use `setup_database_web.php` in browser

### Step 4: Verify File Location

Run this in terminal:
```bash
ls -la /Applications/XAMPP/htdocs/Ecommerce/index.php
```

Should show the file exists.

### Step 5: Check Apache Logs

If still not working, check Apache error log:
```bash
tail -20 /Applications/XAMPP/xamppfiles/logs/error_log
```

### Step 6: Alternative - Use PHP Built-in Server

If XAMPP isn't working, use PHP built-in server:

```bash
cd /Applications/XAMPP/htdocs/Ecommerce
/Applications/XAMPP/xamppfiles/bin/php -S localhost:8000
```

Then access: `http://localhost:8000/index.php`

## Quick Diagnostic Checklist

- [ ] Apache is running (green in XAMPP)
- [ ] MySQL is running (green in XAMPP)  
- [ ] Files are in `/Applications/XAMPP/htdocs/Ecommerce/`
- [ ] Can access `http://localhost/Ecommerce/simple_test.php`
- [ ] Can access `http://localhost/Ecommerce/debug.php`
- [ ] URL is exactly `http://localhost/Ecommerce/index.php`

## Still Not Working?

1. **Try debug.php first** - it will tell you exactly what's wrong
2. **Check XAMPP Control Panel** - Apache must be running
3. **Try different URL formats:**
   - `http://localhost/Ecommerce/index.php`
   - `http://127.0.0.1/Ecommerce/index.php`
   - `http://localhost:80/Ecommerce/index.php`

4. **Check browser:**
   - Try different browser
   - Clear cache (Ctrl+F5 or Cmd+Shift+R)
   - Check browser console (F12) for errors

5. **Check if port 80 is in use:**
   ```bash
   lsof -i :80
   ```

