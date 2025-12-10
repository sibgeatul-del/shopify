<?php
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../config/auth.php';

$error = '';
$success = '';

// If already logged in, redirect based on role
if (isLoggedIn()) {
    if (isAdmin()) {
        header('Location: ../admin/index.php');
    } else {
        header('Location: ../index.php');
    }
    exit();
}

// Handle remember me cookie
$rememberedEmail = '';
if (isset($_COOKIE['remember_email'])) {
    $rememberedEmail = $_COOKIE['remember_email'];
}

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';
    $rememberMe = isset($_POST['remember']) && $_POST['remember'] === '1';
    
    if (empty($email) || empty($password)) {
        $error = 'Please enter email and password.';
    } else {
        $user = loginUser($email, $password);
        
        if ($user) {
            // Check if seller account is verified
            if ($user['role'] === 'seller' && $user['verified'] == 0) {
                $error = 'Your seller account is pending admin verification. Please wait or contact admin.';
                logoutUser();
            } else {
                // Handle Remember Me cookie (only email, no user type)
                if ($rememberMe) {
                    // Save email in cookie (30 days)
                    setcookie('remember_email', $email, time() + (30 * 24 * 60 * 60), '/', '', false, true); // httpOnly for security
                } else {
                    // Clear cookies if not remembering
                    setcookie('remember_email', '', time() - 3600, '/');
                }
                
                // Success - redirect based on automatically detected role
                if ($user['role'] === 'admin') {
                    header('Location: ../admin/index.php');
                } else {
                    header('Location: ../index.php');
                }
                exit();
            }
        } else {
            $error = 'Invalid email or password.';
        }
    }
}
?>
<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8"/>
  <meta name="viewport" content="width=device-width,initial-scale=1"/>
  <title>Login — Shoply</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;700&display=swap" rel="stylesheet">
  <style>
    :root {
      --brand: #0d6efd;
      --muted: #6c757d;
    }
    body {
      font-family: 'Poppins', system-ui, -apple-system, 'Segoe UI', Roboto, Arial;
      background: #f8f9fa;
      min-height: 100vh;
      padding: 2rem 1rem;
    }
    .login-container {
      max-width: 450px;
      margin: 0 auto;
    }
    .login-card {
      background: white;
      border-radius: 12px;
      box-shadow: 0 2px 10px rgba(0,0,0,0.08);
      overflow: hidden;
    }
    .login-header {
      background: linear-gradient(90deg, rgba(13,110,253,0.08), rgba(13,110,253,0.02));
      padding: 2rem;
      text-align: center;
      border-bottom: 1px solid #e9ecef;
    }
    .login-header h2 {
      margin: 0;
      font-weight: 700;
      color: #212529;
      font-size: 1.75rem;
    }
    .login-header p {
      margin: 0.5rem 0 0;
      color: var(--muted);
    }
    .login-body {
      padding: 2rem;
    }
    .form-label {
      font-weight: 600;
      color: #212529;
      margin-bottom: 0.5rem;
      font-size: 0.9rem;
    }
    .form-control {
      border-radius: 8px;
      border: 1px solid #dee2e6;
      padding: 0.75rem;
    }
    .form-control:focus {
      border-color: var(--brand);
      box-shadow: 0 0 0 0.2rem rgba(13, 110, 253, 0.1);
    }
    .btn-login {
      background: var(--brand);
      border: none;
      padding: 0.75rem;
      font-weight: 600;
      border-radius: 8px;
      width: 100%;
    }
    .btn-login:hover {
      background: #0b5ed7;
      transform: translateY(-1px);
      box-shadow: 0 4px 12px rgba(13, 110, 253, 0.3);
    }
    .password-toggle {
      position: absolute;
      right: 12px;
      top: 50%;
      transform: translateY(-50%);
      border: none;
      background: transparent;
      color: var(--muted);
      cursor: pointer;
      font-size: 1.1rem;
    }
    .password-toggle:hover {
      color: #212529;
    }
    .form-check-label {
      font-size: 0.9rem;
      color: var(--muted);
    }
    .text-center a {
      color: var(--brand);
      text-decoration: none;
      font-weight: 500;
    }
    .text-center a:hover {
      text-decoration: underline;
    }
    .back-link {
      color: var(--muted);
      font-size: 0.9rem;
    }
  </style>
</head>
<body>
  <div class="login-container">
    <div class="login-card">
    <div class="login-header">
      <h2>Welcome Back</h2>
      <p>Login to your account</p>
    </div>
    
    <div class="login-body">
      <?php if ($error): ?>
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
          <?php echo htmlspecialchars($error); ?>
          <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
      <?php endif; ?>
      <?php if ($success): ?>
        <div class="alert alert-success alert-dismissible fade show" role="alert">
          <?php echo htmlspecialchars($success); ?>
          <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
      <?php endif; ?>

      <form method="POST" id="loginForm" novalidate>
        
        <div class="mb-3">
          <label for="email" class="form-label">Email address</label>
          <input id="email" name="email" type="email" class="form-control form-control-lg" placeholder="Enter your email" required autofocus value="<?php echo htmlspecialchars($rememberedEmail); ?>">
        </div>

        <div class="mb-3 position-relative">
          <label for="password" class="form-label">Password</label>
          <input id="password" name="password" type="password" class="form-control form-control-lg" placeholder="Enter your password" required>
          <button type="button" class="password-toggle" onclick="togglePassword()">
            <span id="toggleIcon">👁️</span>
          </button>
        </div>

        <div class="mb-3 form-check">
          <input type="checkbox" class="form-check-input" id="remember" name="remember" value="1" <?php echo !empty($rememberedEmail) ? 'checked' : ''; ?>>
          <label class="form-check-label" for="remember">Remember me (saves email for next time)</label>
        </div>

        <div class="d-grid mb-3">
          <button type="submit" class="btn btn-primary btn-login btn-lg">
            Login
          </button>
        </div>
      </form>

      <div class="text-center">
        <p class="mb-2">Don't have an account? <a href="register.php">Sign up</a></p>
        <p class="mb-0"><a href="../index.php" class="back-link">← Back to Homepage</a></p>
      </div>
    </div>
  </div>
  </div>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
  <script>
    function togglePassword() {
      const passwordInput = document.getElementById('password');
      const toggleIcon = document.getElementById('toggleIcon');
      
      if (passwordInput.type === 'password') {
        passwordInput.type = 'text';
        toggleIcon.textContent = '🙈';
      } else {
        passwordInput.type = 'password';
        toggleIcon.textContent = '👁️';
      }
    }
  </script>
</body>
</html>

