<?php
/**
 * Debug Page - This will help us see what's wrong
 * Access: http://localhost/Ecommerce/debug.php
 */

// Show all errors
error_reporting(E_ALL);
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);

echo "<!DOCTYPE html><html><head><title>Debug</title>";
echo "<style>body{font-family:Arial;padding:20px;background:#f5f5f5;}";
echo ".box{background:white;padding:15px;margin:10px 0;border-radius:8px;border-left:4px solid #0d6efd;}";
echo ".error{color:red;} .success{color:green;}";
echo "pre{background:#f0f0f0;padding:10px;border-radius:4px;overflow:auto;}";
echo "</style></head><body>";
echo "<h1>🔍 Debug Information</h1>";

// Test 1: Basic PHP
echo "<div class='box'><h3>Test 1: PHP Working</h3>";
echo "<p class='success'>✅ PHP Version: " . phpversion() . "</p>";
echo "<p class='success'>✅ Current Time: " . date('Y-m-d H:i:s') . "</p>";
echo "</div>";

// Test 2: File locations
echo "<div class='box'><h3>Test 2: File Locations</h3>";
echo "<p>Current file: " . __FILE__ . "</p>";
echo "<p>Current directory: " . __DIR__ . "</p>";
echo "<p>Document root: " . ($_SERVER['DOCUMENT_ROOT'] ?? 'Not set') . "</p>";
echo "<p>Script name: " . ($_SERVER['SCRIPT_NAME'] ?? 'Not set') . "</p>";
echo "</div>";

// Test 3: Check if files exist
echo "<div class='box'><h3>Test 3: Required Files</h3>";
$files = [
    'index.php',
    'config/database.php',
    'config/auth.php',
    'config/cart.php'
];

foreach ($files as $file) {
    $exists = file_exists($file);
    $color = $exists ? 'success' : 'error';
    $icon = $exists ? '✅' : '❌';
    echo "<p class='$color'>$icon $file - " . ($exists ? 'EXISTS' : 'NOT FOUND') . "</p>";
    if ($exists) {
        echo "<small>Size: " . filesize($file) . " bytes | Readable: " . (is_readable($file) ? 'Yes' : 'No') . "</small><br>";
    }
}
echo "</div>";

// Test 4: Try to include config files
echo "<div class='box'><h3>Test 4: Include Files</h3>";
try {
    if (file_exists('config/database.php')) {
        require_once 'config/database.php';
        echo "<p class='success'>✅ config/database.php loaded</p>";
    } else {
        echo "<p class='error'>❌ config/database.php NOT FOUND</p>";
    }
} catch (Exception $e) {
    echo "<p class='error'>❌ Error loading config: " . $e->getMessage() . "</p>";
}
echo "</div>";

// Test 5: Database connection
echo "<div class='box'><h3>Test 5: Database Connection</h3>";
if (function_exists('getDBConnection')) {
    $conn = getDBConnection();
    if ($conn) {
        echo "<p class='success'>✅ Database connection successful</p>";
        echo "<p>Server info: " . $conn->server_info . "</p>";
    } else {
        echo "<p class='error'>❌ Database connection failed</p>";
        echo "<p>This is expected if database isn't set up yet.</p>";
    }
} else {
    echo "<p class='error'>❌ getDBConnection() function not found</p>";
}
echo "</div>";

// Test 6: Try to load index.php
echo "<div class='box'><h3>Test 6: Index.php Check</h3>";
if (file_exists('index.php')) {
    echo "<p class='success'>✅ index.php exists</p>";
    
    // Check for syntax errors
    $output = [];
    $return = 0;
    exec("php -l index.php 2>&1", $output, $return);
    
    if ($return === 0) {
        echo "<p class='success'>✅ No PHP syntax errors</p>";
    } else {
        echo "<p class='error'>❌ PHP syntax errors found:</p>";
        echo "<pre>" . implode("\n", $output) . "</pre>";
    }
} else {
    echo "<p class='error'>❌ index.php NOT FOUND</p>";
}
echo "</div>";

// Test 7: Server info
echo "<div class='box'><h3>Test 7: Server Information</h3>";
echo "<pre>";
echo "SERVER_SOFTWARE: " . ($_SERVER['SERVER_SOFTWARE'] ?? 'Not set') . "\n";
echo "SERVER_NAME: " . ($_SERVER['SERVER_NAME'] ?? 'Not set') . "\n";
echo "REQUEST_URI: " . ($_SERVER['REQUEST_URI'] ?? 'Not set') . "\n";
echo "HTTP_HOST: " . ($_SERVER['HTTP_HOST'] ?? 'Not set') . "\n";
echo "SCRIPT_FILENAME: " . ($_SERVER['SCRIPT_FILENAME'] ?? 'Not set') . "\n";
echo "</pre>";
echo "</div>";

// Test 8: Direct link test
echo "<div class='box'><h3>Test 8: Quick Links</h3>";
echo "<ul>";
echo "<li><a href='index.php'>index.php</a></li>";
echo "<li><a href='test.php'>test.php</a></li>";
echo "<li><a href='simple_test.php'>simple_test.php</a></li>";
echo "<li><a href='check_setup.php'>check_setup.php</a></li>";
echo "</ul>";
echo "</div>";

echo "</body></html>";
?>

