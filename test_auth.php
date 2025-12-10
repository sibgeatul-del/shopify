<?php
// Quick test to verify auth system is working
require_once __DIR__ . '/config/database.php';
require_once __DIR__ . '/config/auth.php';

$currentUser = getCurrentUser();
?>
<!doctype html>
<html>
<head>
    <title>Auth Test</title>
    <style>
        body { font-family: Arial; padding: 20px; background: #f0f0f0; }
        .box { background: white; padding: 20px; border-radius: 8px; margin: 10px 0; }
        .success { background: #d4edda; border: 1px solid #c3e6cb; }
        .info { background: #d1ecf1; border: 1px solid #bee5eb; }
    </style>
</head>
<body>
    <h1>🔍 Authentication System Test</h1>
    
    <div class="box success">
        <h2>✅ PHP is Working!</h2>
        <p>If you see this, PHP is running correctly.</p>
    </div>
    
    <div class="box info">
        <h2>Current Status:</h2>
        <?php if ($currentUser): ?>
            <p><strong>You are logged in as:</strong> <?php echo htmlspecialchars($currentUser['name']); ?></p>
            <p><strong>Email:</strong> <?php echo htmlspecialchars($currentUser['email']); ?></p>
            <p><strong>Role:</strong> <?php echo htmlspecialchars($currentUser['role']); ?></p>
            <p><a href="logout.php">Logout</a> | <a href="index.php">Go to Homepage</a></p>
        <?php else: ?>
            <p><strong>You are NOT logged in</strong></p>
            <p><strong>You should see Login/Sign Up buttons on homepage</strong></p>
            <p><a href="auth/login.php">Go to Login Page</a> | <a href="auth/register.php">Go to Register Page</a></p>
        <?php endif; ?>
    </div>
    
    <div class="box">
        <h2>Quick Links:</h2>
        <ul>
            <li><a href="index.php">Homepage (index.php)</a> - <strong>USE THIS ONE!</strong></li>
            <li><a href="index.html">Old Homepage (index.html)</a> - Don't use this</li>
            <li><a href="auth/login.php">New Login Page</a></li>
            <li><a href="auth/register.php">New Register Page</a></li>
        </ul>
    </div>
    
    <div class="box">
        <h2>What to Check:</h2>
        <ol>
            <li>Make sure you're viewing: <code>http://localhost:8000/index.php</code> (NOT index.html)</li>
            <li>If logged in, you'll see your name in the navbar</li>
            <li>If NOT logged in, you should see:
                <ul>
                    <li>🔑 Login button (top right)</li>
                    <li>✨ Sign Up button (top right)</li>
                    <li>Blue banner at top saying "Welcome to Shoply!"</li>
                    <li>"New to Shoply?" section in hero area</li>
                </ul>
            </li>
        </ol>
    </div>
</body>
</html>

