<?php
/**
 * Database Setup Script
 * This will create the database and tables if they don't exist
 * Run: php setup_database.php
 */

// Database configuration
$host = 'localhost';
$user = 'root';
$pass = ''; // Change if you have a password
$dbname = 'shoply_db';

echo "🔧 Setting up database...\n\n";

// Connect to MySQL (without selecting database)
try {
    $conn = new mysqli($host, $user, $pass);
    
    if ($conn->connect_error) {
        die("❌ Connection failed: " . $conn->connect_error . "\n");
    }
    
    echo "✅ Connected to MySQL server\n";
    
    // Create database if it doesn't exist
    $sql = "CREATE DATABASE IF NOT EXISTS `$dbname` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci";
    if ($conn->query($sql)) {
        echo "✅ Database '$dbname' created or already exists\n";
    } else {
        die("❌ Error creating database: " . $conn->error . "\n");
    }
    
    // Select the database
    $conn->select_db($dbname);
    echo "✅ Selected database '$dbname'\n\n";
    
    // Read and execute SQL file
    $sqlFile = __DIR__ . '/database.sql';
    if (!file_exists($sqlFile)) {
        die("❌ SQL file not found: $sqlFile\n");
    }
    
    $sql = file_get_contents($sqlFile);
    
    // Remove CREATE DATABASE and USE statements (already done)
    $sql = preg_replace('/CREATE DATABASE.*?;/is', '', $sql);
    $sql = preg_replace('/USE.*?;/is', '', $sql);
    
    // Split into statements properly
    $statements = [];
    $current = '';
    $inString = false;
    $stringChar = '';
    
    for ($i = 0; $i < strlen($sql); $i++) {
        $char = $sql[$i];
        $prev = $i > 0 ? $sql[$i-1] : '';
        
        // Handle string literals
        if (($char === '"' || $char === "'") && $prev !== '\\') {
            if (!$inString) {
                $inString = true;
                $stringChar = $char;
            } elseif ($char === $stringChar) {
                $inString = false;
            }
        }
        
        $current .= $char;
        
        // If we hit a semicolon and we're not in a string, it's end of statement
        if ($char === ';' && !$inString) {
            $stmt = trim($current);
            if (!empty($stmt) && !preg_match('/^--/', $stmt)) {
                $statements[] = $stmt;
            }
            $current = '';
        }
    }
    
    // Execute each statement
    $successCount = 0;
    $errorCount = 0;
    
    foreach ($statements as $statement) {
        $statement = trim($statement);
        if (empty($statement) || strpos($statement, '--') === 0) {
            continue;
        }
        
        if ($conn->query($statement)) {
            $successCount++;
            // Show what was created
            if (preg_match('/CREATE TABLE.*?`?(\w+)`?/i', $statement, $matches)) {
                echo "✅ Created table: {$matches[1]}\n";
            } elseif (preg_match('/INSERT INTO.*?`?(\w+)`?/i', $statement, $matches)) {
                echo "✅ Inserted into: {$matches[1]}\n";
            }
        } else {
            // Only show errors that aren't "table already exists" or "Duplicate entry"
            if (strpos($conn->error, 'already exists') === false && 
                strpos($conn->error, 'Duplicate entry') === false &&
                strpos($conn->error, 'Duplicate key') === false) {
                echo "⚠️  Warning: " . $conn->error . "\n";
                $errorCount++;
            }
        }
    }
    
    echo "\n";
    echo "📊 Summary:\n";
    echo "   - Successful operations: $successCount\n";
    if ($errorCount > 0) {
        echo "   - Warnings/Errors: $errorCount\n";
    }
    
    // Verify tables were created
    $result = $conn->query("SHOW TABLES");
    $tables = [];
    while ($row = $result->fetch_array()) {
        $tables[] = $row[0];
    }
    
    echo "\n📋 Tables in database:\n";
    if (empty($tables)) {
        echo "   ⚠️  No tables found!\n";
    } else {
        foreach ($tables as $table) {
            echo "   ✅ $table\n";
        }
    }
    
    // Check for admin user
    $result = $conn->query("SELECT COUNT(*) as count FROM users WHERE role = 'admin'");
    $row = $result->fetch_assoc();
    if ($row['count'] > 0) {
        echo "\n✅ Admin user exists in database\n";
        echo "   Email: admin@shoply.com\n";
        echo "   Password: admin123\n";
    } else {
        echo "\n⚠️  No admin user found. Run: php setup_admin.php\n";
    }
    
    $conn->close();
    
    echo "\n🎉 Database setup complete!\n";
    echo "\nNext steps:\n";
    echo "1. Update database credentials in config/database.php if needed\n";
    echo "2. Run: php setup_admin.php (if admin user doesn't exist)\n";
    echo "3. Access your site at: http://localhost:8000/index.php\n";
    
} catch (Exception $e) {
    die("❌ Error: " . $e->getMessage() . "\n");
}
?>

