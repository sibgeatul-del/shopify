<?php
/**
 * Setup Checker
 * Access: http://localhost/Ecommerce/check_setup.php
 * This will check if everything is configured correctly
 */

echo "<!DOCTYPE html><html><head><title>Setup Check</title>";
echo "<style>body{font-family:Arial;padding:20px;background:#f5f5f5;}";
echo ".box{background:white;padding:15px;margin:10px 0;border-radius:8px;border-left:4px solid #0d6efd;}";
echo ".success{border-color:#28a745;} .error{border-color:#dc3545;} .warning{border-color:#ffc107;}";
echo "</style></head><body>";
echo "<h1>🔍 Shoply Setup Checker</h1>";

// Check 1: PHP
echo "<div class='box success'><h3>✅ PHP is Working</h3><p>Version: " . phpversion() . "</p></div>";

// Check 2: Database connection
echo "<div class='box'>";
echo "<h3>📊 Database Connection</h3>";

$host = 'localhost';
$user = 'root';
$pass = '';
$dbname = 'shoply_db';

try {
    // Test connection without database
    $conn = new mysqli($host, $user, $pass);
    
    if ($conn->connect_error) {
        echo "<p class='error'>❌ Cannot connect to MySQL: " . $conn->connect_error . "</p>";
        echo "<p><strong>Solution:</strong> Make sure MySQL is running in XAMPP Control Panel</p>";
    } else {
        echo "<p class='success'>✅ Connected to MySQL server</p>";
        
        // Check if database exists
        $result = $conn->query("SHOW DATABASES LIKE '$dbname'");
        if ($result->num_rows > 0) {
            echo "<p class='success'>✅ Database '$dbname' exists</p>";
            
            // Check tables
            $conn->select_db($dbname);
            $tables = $conn->query("SHOW TABLES");
            $tableCount = $tables->num_rows;
            
            if ($tableCount > 0) {
                echo "<p class='success'>✅ Found $tableCount table(s):</p><ul>";
                while ($row = $tables->fetch_array()) {
                    echo "<li>" . $row[0] . "</li>";
                }
                echo "</ul>";
            } else {
                echo "<p class='warning'>⚠️ Database exists but no tables found</p>";
                echo "<p><strong>Solution:</strong> Run: <code>php setup_database.php</code></p>";
            }
        } else {
            echo "<p class='warning'>⚠️ Database '$dbname' does not exist</p>";
            echo "<p><strong>Solution:</strong> Run: <code>php setup_database.php</code></p>";
        }
        
        $conn->close();
    }
} catch (Exception $e) {
    echo "<p class='error'>❌ Error: " . $e->getMessage() . "</p>";
}

echo "</div>";

// Check 3: File structure
echo "<div class='box'>";
echo "<h3>📁 File Structure</h3>";

$requiredFiles = [
    'index.php' => 'Homepage',
    'config/database.php' => 'Database config',
    'config/auth.php' => 'Auth config',
    'config/cart.php' => 'Cart config',
    'auth/login.php' => 'Login page',
    'auth/register.php' => 'Register page',
];

foreach ($requiredFiles as $file => $desc) {
    if (file_exists($file)) {
        echo "<p class='success'>✅ $desc ($file)</p>";
    } else {
        echo "<p class='error'>❌ Missing: $desc ($file)</p>";
    }
}

echo "</div>";

// Check 4: Permissions
echo "<div class='box'>";
echo "<h3>🔐 Permissions</h3>";
echo "<p>Current directory: " . __DIR__ . "</p>";
echo "<p>Writable: " . (is_writable(__DIR__) ? "✅ Yes" : "❌ No") . "</p>";
echo "</div>";

// Summary
echo "<div class='box'>";
echo "<h3>📋 Next Steps</h3>";
echo "<ol>";
echo "<li>Make sure <strong>Apache</strong> and <strong>MySQL</strong> are running in XAMPP</li>";
echo "<li>If database doesn't exist, run: <code>/Applications/XAMPP/xamppfiles/bin/php setup_database.php</code></li>";
echo "<li>Access homepage: <a href='index.php'>index.php</a></li>";
echo "<li>If you see database errors, check <code>config/database.php</code> credentials</li>";
echo "</ol>";
echo "</div>";

echo "</body></html>";
?>

