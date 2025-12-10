<?php
// Simplified index page without database dependency
?>
<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Shoply — Awesome Ecommerce</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body{font-family:'Poppins',system-ui,-apple-system,Segoe UI,Roboto,'Helvetica Neue',Arial; background:#f8f9fa}
        .navbar-brand{font-weight:700; letter-spacing:.3px}
    </style>
</head>
<body>
    <nav class="navbar navbar-expand-lg navbar-light bg-white border-bottom shadow-sm">
        <div class="container">
            <a class="navbar-brand text-primary" href="index_simple.php">Shoply</a>
            <div class="ms-auto">
                <a href="auth/login.php" class="btn btn-outline-primary me-2">🔑 Login</a>
                <a href="auth/register.php" class="btn btn-primary">✨ Sign Up</a>
            </div>
        </div>
    </nav>

    <div class="container py-5">
        <div class="alert alert-success">
            <h2>✅ Page is Loading!</h2>
            <p>This is a simplified version without database. If you see this, PHP is working!</p>
        </div>
        
        <div class="alert alert-info">
            <h5>Next Steps:</h5>
            <ol>
                <li>Test basic PHP: <a href="minimal.php">minimal.php</a></li>
                <li>Check debug info: <a href="debug.php">debug.php</a></li>
                <li>Check setup: <a href="check_setup.php">check_setup.php</a></li>
                <li>Try full homepage: <a href="index.php">index.php</a></li>
            </ol>
        </div>
        
        <div class="alert alert-warning">
            <h5>If index.php doesn't work:</h5>
            <p>It might be a database error. The page should still load but show a setup message.</p>
            <p>Run: <code>/Applications/XAMPP/xamppfiles/bin/php setup_database.php</code></p>
        </div>
    </div>
</body>
</html>

