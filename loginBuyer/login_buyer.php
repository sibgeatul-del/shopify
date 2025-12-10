<?php
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../config/auth.php';

$error = '';
$success = '';

// If already logged in as buyer, redirect
if (isBuyer()) {
    header('Location: ../index.php');
    exit();
}

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';
    
    if (empty($email) || empty($password)) {
        $error = 'Please enter email and password.';
    } else {
        $user = loginUser($email, $password);
        
        if ($user) {
            if ($user['role'] !== 'buyer') {
                $error = 'This login is for buyers only. Use seller login for seller accounts.';
                logoutUser();
            } else {
                header('Location: ../index.php');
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
  <title>Buyer Login</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="login_buyer.css" rel="stylesheet">
</head>
<body>
  <nav class="navbar navbar-expand-lg navbar-light bg-white shadow-sm">
    <div class="container">
      <a class="navbar-brand" href="../index.php">Marketplace</a>
      <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#mainNav">
        <span class="navbar-toggler-icon"></span>
      </button>
      <div class="collapse navbar-collapse" id="mainNav">
        <ul class="navbar-nav ms-auto align-items-lg-center">
          <li class="nav-item"><a class="nav-link" href="../index.php">Home</a></li>
          <li class="nav-item"><a class="nav-link" href="../index.php#about">About</a></li>
          <li class="nav-item"><a class="nav-link" href="../login_seller/login_seller.php">Seller Login</a></li>
          <li class="nav-item"><a class="nav-link active" href="login_buyer.php">Buyer Login</a></li>
        </ul>
      </div>
    </div>
  </nav>

  <main class="container">
    <div class="row justify-content-center">
      <div class="col-md-7 col-lg-6">
        <div class="card mt-5 shadow-sm">
          <div class="card-body p-4">
            <h3 class="card-title mb-2">Buyer Log In</h3>
            <p class="text-muted small mb-3">Log in with the email you used during registration.</p>

            <div id="alertArea">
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
            </div>

            <form id="buyerLoginForm" method="POST" novalidate>
              <div class="mb-3">
                <label for="email" class="form-label">Email address</label>
                <input id="email" name="email" type="email" class="form-control" placeholder="you@example.com" required>
              </div>

              <div class="mb-3 position-relative">
                <label for="password" class="form-label">Password</label>
                <input id="password" name="password" type="password" class="form-control" placeholder="password" required>
                <button type="button" id="togglePwd" class="btn btn-sm btn-outline-secondary position-absolute" style="top:38px; right:8px;">Show</button>
              </div>

              <div class="mb-3 form-check">
                <input id="remember" name="remember" class="form-check-input" type="checkbox">
                <label class="form-check-label" for="remember">Remember me</label>
              </div>

              <div class="d-grid mb-2">
                <button class="btn btn-primary" type="submit">Log In as Buyer</button>
              </div>
            </form>

            <div class="text-center small">
              <a href="../signInBuyer/register_buyer.php">Create buyer account</a> ·
              <a href="../login_seller/login_seller.php">Seller sign in</a>
            </div>
          </div>
        </div>
        <p class="text-center text-muted small mt-3">Secure authentication with MySQL database.</p>
      </div>
    </div>
  </main>

  <footer class="mt-4 text-center small text-muted">© <?php echo date('Y'); ?> Marketplace</footer>
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
  <script>
    document.getElementById('togglePwd').addEventListener('click', function() {
      const pwd = document.getElementById('password');
      const btn = this;
      if (pwd.type === 'password') {
        pwd.type = 'text';
        btn.textContent = 'Hide';
      } else {
        pwd.type = 'password';
        btn.textContent = 'Show';
      }
    });
  </script>
</body>
</html>

