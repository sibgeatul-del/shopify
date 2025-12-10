<?php
// Quick upload test
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../config/auth.php';

requireAdmin();

$uploadDir = __DIR__ . '/../uploads/products/';

echo "<h2>Upload Directory Test</h2>";
echo "<p>Directory: $uploadDir</p>";
echo "<p>Exists: " . (file_exists($uploadDir) ? 'Yes' : 'No') . "</p>";
echo "<p>Writable: " . (is_writable($uploadDir) ? 'Yes' : 'No') . "</p>";
echo "<p>Readable: " . (is_readable($uploadDir) ? 'Yes' : 'No') . "</p>";

if (!file_exists($uploadDir)) {
    echo "<p>Creating directory...</p>";
    if (mkdir($uploadDir, 0755, true)) {
        echo "<p style='color:green'>✅ Directory created!</p>";
    } else {
        echo "<p style='color:red'>❌ Failed to create directory</p>";
    }
} else {
    echo "<p style='color:green'>✅ Directory exists</p>";
}

if (!is_writable($uploadDir)) {
    echo "<p>Setting permissions...</p>";
    chmod($uploadDir, 0755);
    echo "<p>Writable now: " . (is_writable($uploadDir) ? 'Yes' : 'No') . "</p>";
}

echo "<hr>";
echo "<h3>PHP Upload Settings:</h3>";
echo "<p>upload_max_filesize: " . ini_get('upload_max_filesize') . "</p>";
echo "<p>post_max_size: " . ini_get('post_max_size') . "</p>";
echo "<p>max_file_uploads: " . ini_get('max_file_uploads') . "</p>";
?>

