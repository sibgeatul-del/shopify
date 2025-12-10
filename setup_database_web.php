<?php
/**
 * Web-based Database Setup
 * Access this file in your browser: http://localhost:8000/setup_database_web.php
 * This will create the database through the web interface
 */

// Database configuration
$host = 'localhost';
$user = 'root';
$pass = isset($_POST['password']) ? $_POST['password'] : ''; // Get from form or use empty
$dbname = 'shoply_db';

$step = isset($_GET['step']) ? $_GET['step'] : 'form';
$message = '';
$success = false;
$tables = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['setup'])) {
    $pass = $_POST['password'] ?? '';
    
    try {
        // Connect to MySQL (without selecting database)
        $conn = new mysqli($host, $user, $pass);
        
        if ($conn->connect_error) {
            $message = "❌ Connection failed: " . $conn->connect_error;
        } else {
            // Create database
            $sql = "CREATE DATABASE IF NOT EXISTS `$dbname` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci";
            if ($conn->query($sql)) {
                $conn->select_db($dbname);
                
                // Read SQL file
                $sqlFile = __DIR__ . '/database.sql';
                $sql = file_get_contents($sqlFile);
                
                // Remove CREATE DATABASE and USE statements
                $sql = preg_replace('/CREATE DATABASE.*?;/is', '', $sql);
                $sql = preg_replace('/USE.*?;/is', '', $sql);
                
                // Execute statements
                $statements = array_filter(array_map('trim', explode(';', $sql)));
                $successCount = 0;
                
                foreach ($statements as $statement) {
                    if (empty($statement) || strpos($statement, '--') === 0) {
                        continue;
                    }
                    if ($conn->query($statement)) {
                        $successCount++;
                    }
                }
                
                // Get tables
                $result = $conn->query("SHOW TABLES");
                while ($row = $result->fetch_array()) {
                    $tables[] = $row[0];
                }
                
                // Check admin user
                $adminCheck = $conn->query("SELECT COUNT(*) as count FROM users WHERE role = 'admin'");
                $adminExists = $adminCheck->fetch_assoc()['count'] > 0;
                
                $conn->close();
                
                $message = "✅ Database setup complete! Created " . count($tables) . " tables.";
                $success = true;
                
                if (!$adminExists) {
                    $message .= "<br>⚠️ Admin user not found. Run setup_admin.php next.";
                }
            } else {
                $message = "❌ Error creating database: " . $conn->error;
            }
        }
    } catch (Exception $e) {
        $message = "❌ Error: " . $e->getMessage();
    }
}
?>
<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Database Setup — Shoply</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            padding: 40px 20px;
            font-family: system-ui, -apple-system, sans-serif;
        }
        .setup-card {
            background: white;
            border-radius: 16px;
            box-shadow: 0 20px 60px rgba(0,0,0,0.3);
            max-width: 600px;
            margin: 0 auto;
        }
    </style>
</head>
<body>
    <div class="setup-card">
        <div class="card-body p-5">
            <h2 class="mb-4">🔧 Database Setup</h2>
            
            <?php if ($message): ?>
                <div class="alert alert-<?php echo $success ? 'success' : 'danger'; ?>">
                    <?php echo $message; ?>
                </div>
            <?php endif; ?>
            
            <?php if ($success): ?>
                <div class="alert alert-info">
                    <h5>✅ Setup Complete!</h5>
                    <p><strong>Tables created:</strong></p>
                    <ul>
                        <?php foreach ($tables as $table): ?>
                            <li><?php echo htmlspecialchars($table); ?></li>
                        <?php endforeach; ?>
                    </ul>
                    <hr>
                    <p><strong>Next steps:</strong></p>
                    <ol>
                        <li>Update <code>config/database.php</code> if you set a MySQL password</li>
                        <li>Run: <code>php setup_admin.php</code> (or use web version if available)</li>
                        <li>Visit: <a href="index.php">Homepage</a></li>
                    </ol>
                </div>
            <?php else: ?>
                <form method="POST">
                    <div class="mb-3">
                        <label for="password" class="form-label">MySQL Root Password</label>
                        <input type="password" class="form-control" id="password" name="password" placeholder="Leave empty if no password">
                        <small class="form-text text-muted">If you haven't set a MySQL password, leave this empty.</small>
                    </div>
                    
                    <div class="alert alert-warning">
                        <strong>⚠️ This will:</strong>
                        <ul class="mb-0">
                            <li>Create database: <code>shoply_db</code></li>
                            <li>Create all required tables</li>
                            <li>Set up the database structure</li>
                        </ul>
                    </div>
                    
                    <button type="submit" name="setup" class="btn btn-primary btn-lg w-100">🚀 Setup Database</button>
                </form>
            <?php endif; ?>
            
            <hr class="my-4">
            
            <div class="text-muted small">
                <p><strong>Alternative methods:</strong></p>
                <ul>
                    <li>Use phpMyAdmin to import <code>database.sql</code></li>
                    <li>Use MySQL command line: <code>mysql -u root -p < database.sql</code></li>
                    <li>Use MAMP/XAMPP MySQL path if PHP is not in PATH</li>
                </ul>
            </div>
        </div>
    </div>
</body>
</html>

