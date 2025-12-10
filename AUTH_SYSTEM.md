# New Authentication System

## Overview

The login/signup system has been completely reworked with a modern, unified interface.

## New Structure

### Unified Login Page
**Location**: `/auth/login.php`

- Single login page for all user types (Buyer, Seller, Admin)
- Tab-based interface to switch between user types
- Modern gradient design
- Password visibility toggle
- Remember me option

### Unified Registration Page
**Location**: `/auth/register.php`

- Single registration page with tabs for Buyer and Seller
- Clean, modern interface
- Form validation
- Auto-login option for buyers
- Seller verification notice

### Admin Login (Separate)
**Location**: `/admin/login.php`

- Dedicated admin login page
- Kept separate for security
- Can also use unified login with "Admin" tab

## How to Use

### For Users

1. **Login**: Go to `http://localhost:8000/auth/login.php`
   - Select your user type (Buyer/Seller/Admin) using tabs
   - Enter email and password
   - Click login

2. **Register**: Go to `http://localhost:8000/auth/register.php`
   - Select Buyer or Seller tab
   - Fill in the form
   - Submit

### For Developers

#### Navigation Links
- **Homepage**: Shows "Login" and "Sign Up" buttons (when not logged in)
- **After Login**: Shows user name dropdown with role-specific options

#### File Structure
```
auth/
├── login.php      # Unified login page
├── register.php   # Unified registration page
└── .htaccess      # Access control

admin/
└── login.php      # Admin-specific login (optional)
```

## Features

### Login Page
- ✅ Tab-based user type selection
- ✅ Password visibility toggle
- ✅ Remember me checkbox
- ✅ Auto-redirect based on user role
- ✅ Error handling and validation
- ✅ Modern UI with gradient design

### Registration Page
- ✅ Tab-based registration (Buyer/Seller)
- ✅ Form validation
- ✅ Password confirmation
- ✅ Auto-login option for buyers
- ✅ Seller verification notice
- ✅ Success/error messages

## Migration Notes

### Old Files (Still Available)
The old login/register files are still in the project but not linked:
- `/loginBuyer/login_buyer.php`
- `/login_seller/login_seller.php`
- `/signInBuyer/register_buyer.php`
- `/signInSeller/register_seller.php`

These can be removed if not needed, or kept for reference.

### Updated Files
- `index.php` - Updated navigation to use new auth pages
- `admin/index.php` - Added "Switch Account" link

## URLs

### New Auth URLs
- Login: `/auth/login.php`
- Register: `/auth/register.php`
- Admin Login: `/admin/login.php` (or use unified login)

### Old URLs (Deprecated)
- `/loginBuyer/login_buyer.php`
- `/login_seller/login_seller.php`
- `/signInBuyer/register_buyer.php`
- `/signInSeller/register_seller.php`

## Benefits

1. **Cleaner Structure**: All auth pages in one directory
2. **Better UX**: Single login page with tabs instead of multiple pages
3. **Modern Design**: Gradient backgrounds, smooth transitions
4. **Easier Maintenance**: One file to update instead of multiple
5. **Consistent Experience**: Same look and feel across all auth pages

## Customization

### Change Colors
Edit the gradient in the `<style>` section:
```css
background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
```

### Add More User Types
1. Add new tab button in the user-type-tabs div
2. Add form handling in the PHP code
3. Update the switchUserType() JavaScript function

### Modify Validation
Edit the validation logic in the PHP section of each form.

