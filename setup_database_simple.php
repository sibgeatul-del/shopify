<?php
/**
 * Simple Database Setup - Creates database and tables one by one
 */

$host = 'localhost';
$user = 'root';
$pass = '';
$dbname = 'shoply_db';

echo "🔧 Setting up database...\n\n";

try {
    // Connect to MySQL
    $conn = new mysqli($host, $user, $pass);
    
    if ($conn->connect_error) {
        die("❌ Connection failed: " . $conn->connect_error . "\n");
    }
    
    echo "✅ Connected to MySQL\n";
    
    // Create database
    $sql = "CREATE DATABASE IF NOT EXISTS `$dbname` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci";
    if ($conn->query($sql)) {
        echo "✅ Database created\n";
    }
    
    $conn->select_db($dbname);
    echo "✅ Using database '$dbname'\n\n";
    
    // Create tables one by one
    $tables = [
        "CREATE TABLE IF NOT EXISTS users (
            id INT AUTO_INCREMENT PRIMARY KEY,
            name VARCHAR(255) NOT NULL,
            email VARCHAR(255) UNIQUE NOT NULL,
            password VARCHAR(255) NOT NULL,
            phone VARCHAR(50) DEFAULT NULL,
            role ENUM('buyer', 'seller', 'admin') DEFAULT 'buyer',
            shop_name VARCHAR(255) DEFAULT NULL,
            category VARCHAR(100) DEFAULT NULL,
            verified BOOLEAN DEFAULT FALSE,
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
            INDEX idx_email (email),
            INDEX idx_role (role)
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci",
        
        "CREATE TABLE IF NOT EXISTS products (
            id INT AUTO_INCREMENT PRIMARY KEY,
            title VARCHAR(255) NOT NULL,
            description TEXT DEFAULT NULL,
            price DECIMAL(10, 2) NOT NULL,
            image_path VARCHAR(500) DEFAULT NULL,
            tag VARCHAR(50) DEFAULT NULL,
            seller_id INT DEFAULT NULL,
            stock INT DEFAULT 0,
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
            updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
            FOREIGN KEY (seller_id) REFERENCES users(id) ON DELETE SET NULL,
            INDEX idx_seller (seller_id),
            INDEX idx_tag (tag)
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci",
        
        "CREATE TABLE IF NOT EXISTS orders (
            id INT AUTO_INCREMENT PRIMARY KEY,
            order_number VARCHAR(50) UNIQUE NOT NULL,
            user_id INT DEFAULT NULL,
            total_amount DECIMAL(10, 2) NOT NULL,
            status ENUM('pending', 'processing', 'shipped', 'delivered', 'cancelled') DEFAULT 'pending',
            shipping_name VARCHAR(255) NOT NULL,
            shipping_email VARCHAR(255) NOT NULL,
            shipping_address TEXT NOT NULL,
            shipping_city VARCHAR(100) NOT NULL,
            shipping_country VARCHAR(100) NOT NULL,
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
            FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE SET NULL,
            INDEX idx_user (user_id),
            INDEX idx_order_number (order_number)
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci",
        
        "CREATE TABLE IF NOT EXISTS order_items (
            id INT AUTO_INCREMENT PRIMARY KEY,
            order_id INT NOT NULL,
            product_id INT NOT NULL,
            quantity INT NOT NULL DEFAULT 1,
            price DECIMAL(10, 2) NOT NULL,
            FOREIGN KEY (order_id) REFERENCES orders(id) ON DELETE CASCADE,
            FOREIGN KEY (product_id) REFERENCES products(id) ON DELETE CASCADE,
            INDEX idx_order (order_id)
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci"
    ];
    
    foreach ($tables as $sql) {
        if ($conn->query($sql)) {
            if (preg_match('/CREATE TABLE.*?`?(\w+)`?/i', $sql, $matches)) {
                echo "✅ Created table: {$matches[1]}\n";
            }
        } else {
            if (strpos($conn->error, 'already exists') === false) {
                echo "⚠️  Error: " . $conn->error . "\n";
            }
        }
    }
    
    // Create admin user
    $adminEmail = 'admin@shoply.com';
    $adminPassword = password_hash('admin123', PASSWORD_DEFAULT);
    
    // Check if admin exists
    $check = $conn->query("SELECT id FROM users WHERE email = '$adminEmail' AND role = 'admin'");
    if ($check->num_rows == 0) {
        $sql = "INSERT INTO users (name, email, password, role, verified) VALUES ('Admin User', '$adminEmail', '$adminPassword', 'admin', 1)";
        if ($conn->query($sql)) {
            echo "✅ Created admin user\n";
        }
    } else {
        echo "✅ Admin user already exists\n";
    }
    
    // Show summary
    $result = $conn->query("SHOW TABLES");
    $tableCount = $result->num_rows;
    
    echo "\n📊 Summary:\n";
    echo "   - Tables created: $tableCount\n";
    echo "   - Database: $dbname\n";
    echo "   - Admin email: $adminEmail\n";
    echo "   - Admin password: admin123\n";
    
    $conn->close();
    
    echo "\n🎉 Database setup complete!\n";
    echo "\nNext: Visit http://localhost/Ecommerce/index.php\n";
    
} catch (Exception $e) {
    die("❌ Error: " . $e->getMessage() . "\n");
}
?>

