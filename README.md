# Shoply E-commerce Platform

A full-featured e-commerce platform built with PHP and MySQL.

## Features

- **User Authentication**: Separate login/registration for buyers and sellers
- **Product Management**: Admin can add, edit, and delete products
- **Shopping Cart**: Session-based cart functionality
- **Order Management**: Complete order processing system
- **Admin Panel**: Full admin dashboard with:
  - Product CRUD operations
  - Seller verification
  - Order management
  - Dashboard with statistics

## Installation

### 1. Database Setup

1. Make sure MySQL/MariaDB is running
2. Import the database schema:
   ```bash
   mysql -u root -p < database.sql
   ```
   Or use phpMyAdmin to import `database.sql`

3. Update database credentials in `config/database.php`:
   ```php
   define('DB_HOST', 'localhost');
   define('DB_USER', 'root');
   define('DB_PASS', '');
   define('DB_NAME', 'shoply_db');
   ```

### 2. Web Server Setup

1. Place the project in your web server directory (e.g., `htdocs`, `www`, or use PHP built-in server)
2. Make sure PHP 7.4+ is installed with MySQLi extension
3. If using PHP built-in server:
   ```bash
   php -S localhost:8000
   ```
4. Access the site at `http://localhost:8000`

### 3. Setup Admin Account

After importing the database, run the setup script to create/update the admin account:

```bash
php setup_admin.php
```

Or manually create the admin account. The default credentials are:
- **Email**: admin@shoply.com
- **Password**: admin123

**Important**: Change the admin password after first login for security!

To change the admin password, edit `setup_admin.php` and run it again, or update directly in the database.

## Project Structure

```
Ecommerce/
├── admin/              # Admin panel
│   ├── index.php      # Admin dashboard
│   ├── products.php   # Product list
│   ├── product_edit.php # Add/Edit products
│   ├── sellers.php    # Seller management
│   └── orders.php     # Order management
├── config/            # Configuration files
│   ├── database.php   # Database connection
│   ├── auth.php       # Authentication functions
│   └── cart.php       # Cart management
├── assets/            # Static assets (images, etc.)
├── loginBuyer/        # Buyer login
├── login_seller/      # Seller login
├── signInBuyer/       # Buyer registration
├── signInSeller/      # Seller registration
├── index.php          # Homepage
├── cart.php           # Shopping cart
├── checkout.php       # Checkout page
├── product.php        # Product details
├── logout.php         # Logout handler
└── database.sql       # Database schema
```

## Usage

### For Buyers:
1. Register at `/signInBuyer/register_buyer.php`
2. Browse products on homepage
3. Add products to cart
4. Checkout and place orders

### For Sellers:
1. Register at `/signInSeller/register_seller.php`
2. Wait for admin verification
3. Once verified, login and manage your products

### For Admins:
1. Login with admin credentials
2. Access admin panel from dropdown menu
3. Manage products, verify sellers, and view orders

## Database Schema

- **users**: Stores buyers, sellers, and admin accounts
- **products**: Product catalog
- **orders**: Customer orders
- **order_items**: Order line items

## Security Notes

- Passwords are hashed using PHP's `password_hash()`
- SQL injection protection using prepared statements
- Session-based authentication
- Admin-only routes protected

## Requirements

- PHP 7.4 or higher
- MySQL 5.7+ or MariaDB 10.3+
- MySQLi PHP extension
- Web server (Apache/Nginx) or PHP built-in server

## License

This is a demo project for educational purposes.

