# How to Login as Admin

## Quick Steps




```bash
php setup_admin.php
```

This will create an admin account with:
- **Email**: `admin@shoply.com`
- **Password**: `admin123`

### Step 2: Login as Admin

You have **3 ways** to login as admin:

#### Option 1: Direct Admin Login Page (Recommended)
1. Go to: `http://localhost:8000/admin/login.php`
2. Enter credentials:
   - Email: `admin@shoply.com`
   - Password: `admin123`
3. Click "Login as Admin"

#### Option 2: From Homepage
1. Go to homepage: `http://localhost:8000/index.php`
2. Click "Sign in" dropdown in the navbar
3. Click "Admin Login"
4. Enter credentials and login

#### Option 3: Through Buyer/Seller Login (Works too)
- You can also login through `/loginBuyer/login_buyer.php` or `/login_seller/login_seller.php`
- The system will recognize you as admin and redirect appropriately

### Step 3: Access Admin Panel

After successful login, you'll be redirected to:
- **Admin Dashboard**: `http://localhost:8000/admin/index.php`

## Admin Panel Features

Once logged in, you can:
- **Dashboard**: View statistics and recent activity
- **Products**: Add, edit, and delete products
- **Sellers**: Verify or reject seller accounts
- **Orders**: View and manage customer orders

## Troubleshooting

### "Invalid email or password"
- Make sure you ran `php setup_admin.php` first
- Check that the database is properly set up
- Verify database credentials in `config/database.php`

### "This login is for administrators only"
- You're trying to login with a non-admin account
- Make sure you're using `admin@shoply.com`

### Can't find admin login page
- Direct URL: `http://localhost:8000/admin/login.php`
- Or use the "Admin Login" link from homepage dropdown

### Want to change admin password?
1. Edit `setup_admin.php` and change the password variable
2. Run `php setup_admin.php` again
3. Or update directly in database:
   ```sql
   UPDATE users SET password = '$2y$10$...' WHERE email = 'admin@shoply.com';
   ```
   (Generate new hash with: `php -r "echo password_hash('newpassword', PASSWORD_DEFAULT);"`)

## Security Note

⚠️ **Important**: Change the default admin password after first login for security!

