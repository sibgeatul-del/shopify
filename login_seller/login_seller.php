<?php
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../config/auth.php';

$error = '';
$success = '';

// If already logged in as seller, redirect
if (isSeller()) {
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
            if ($user['role'] !== 'seller') {
                $error = 'This login is for sellers only. Use buyer login for buyer accounts.';
                logoutUser();
            } elseif ($user['verified'] == 0) {
                $error = 'Your seller account is pending admin verification. Please wait or contact admin.';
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
  <title>Seller Login</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="login_seller.css" rel="stylesheet">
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
          <li class="nav-item"><a class="nav-link active" href="login_seller.php">Seller Login</a></li>
          <li class="nav-item"><a class="nav-link" href="../loginBuyer/login_buyer.php">Buyer Login</a></li>
        </ul>
      </div>
    </div>
  </nav>

  <main class="container">
    <div class="row justify-content-center">
      <div class="col-md-7 col-lg-6">
        <div class="card mt-5 shadow-sm">
          <div class="card-body p-4">
            <h3 class="card-title mb-2">Seller Log In</h3>
            <p class="text-muted small mb-3">Log in with the email you used during seller registration.</p>

            <div id="alertArea">
              <?php if ($error): ?>
                <div class="alert alert-danger alert-dismissible fade show" role="alert">
                  <?php echo htmlspecialchars($error); ?>
                  <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
              <?php endif; ?>
            </div>

            <form id="sellerLoginForm" method="POST" novalidate>
              <div class="mb-3">
                <label for="email" class="form-label">Email address</label>
                <input id="email" name="email" type="email" class="form-control" placeholder="seller@example.com" required>
              </div>

              <div class="mb-3">
                <label for="password" class="form-label">Password</label>
                <input id="password" name="password" type="password" class="form-control" placeholder="password" required>
              </div>

              <div class="d-grid mb-2">
                <button class="btn btn-success" type="submit">Log In as Seller</button>
              </div>
            </form>

            <div class="text-center small">
              <a href="../signInSeller/register_seller.php">Create seller account</a> ·
              <a href="../loginBuyer/login_buyer.php">Buyer sign in</a>
            </div>
          </div>
        </div>
        <p class="text-center text-muted small mt-3">Secure authentication with MySQL database.</p>
      </div>
    </div>
  </main>

  <footer class="mt-4 text-center small text-muted">© <?php echo date('Y'); ?> Marketplace</footer>
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>

