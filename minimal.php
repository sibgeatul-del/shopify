<?php
// Minimal test - no includes, no database
?>
<!DOCTYPE html>
<html>
<head>
    <title>Minimal Test</title>
    <style>
        body {
            font-family: Arial;
            padding: 40px;
            background: #f0f0f0;
        }
        .success {
            background: #d4edda;
            border: 2px solid #28a745;
            padding: 20px;
            border-radius: 8px;
            margin: 20px 0;
        }
    </style>
</head>
<body>
    <div class="success">
        <h1>✅ SUCCESS! PHP is Working!</h1>
        <p>If you see this page, PHP and Apache are working correctly.</p>
        <p><strong>Current Time:</strong> <?php echo date('Y-m-d H:i:s'); ?></p>
        <p><strong>PHP Version:</strong> <?php echo phpversion(); ?></p>
    </div>
    
    <h2>Next Steps:</h2>
    <ol>
        <li><a href="debug.php">Run Debug Page</a> - See detailed information</li>
        <li><a href="check_setup.php">Check Setup</a> - Verify database and files</li>
        <li><a href="index.php">Try Homepage</a> - Main site</li>
    </ol>
    
    <h2>If Homepage Doesn't Work:</h2>
    <p>The homepage might have errors. Check:</p>
    <ul>
        <li><a href="debug.php">debug.php</a> - Will show what's wrong</li>
        <li>Browser console (F12) - Check for JavaScript errors</li>
        <li>Make sure MySQL is running in XAMPP</li>
    </ul>
</body>
</html>

