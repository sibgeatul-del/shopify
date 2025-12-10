<?php
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../config/auth.php';

$error = '';
$success = '';

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $shopName = trim($_POST['shopName'] ?? '');
    $ownerName = trim($_POST['ownerName'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';
    $confirmPassword = $_POST['confirmPassword'] ?? '';
    $phone = trim($_POST['phone'] ?? '');
    $category = trim($_POST['category'] ?? '');
    
    // Validation
    if (empty($shopName)) {
        $error = 'Please enter your shop or business name.';
    } elseif (empty($ownerName)) {
        $error = 'Please enter owner full name.';
    } elseif (empty($email) || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = 'Please enter a valid email address.';
    } elseif (empty($password) || strlen($password) < 6) {
        $error = 'Password should be at least 6 characters.';
    } elseif ($password !== $confirmPassword) {
        $error = 'Passwords do not match.';
    } else {
        $result = registerUser([
            'name' => $ownerName,
            'email' => $email,
            'password' => $password,
            'phone' => $phone,
            'shop_name' => $shopName,
            'category' => $category,
            'role' => 'seller'
        ]);
        
        if ($result['success']) {
            $success = "Seller account created. Your account is <strong>pending verification</strong> by an admin. Once verified, you will be able to sign in. <a href='../login_seller/login_seller.php'>Go to Seller Login</a>";
        } else {
            $error = $result['message'];
        }
    }
}
?>
<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width,initial-scale=1" />
  <title>Seller Registration</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="register_seller.css" rel="stylesheet">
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
          <li class="nav-item"><a class="nav-link" href="../loginBuyer/login_buyer.php">Buyer Login</a></li>
        </ul>
      </div>
    </div>
  </nav>

  <main class="container">
    <div class="row justify-content-center">
      <div class="col-md-8 col-lg-7">
        <div class="card mt-5 shadow-sm">
          <div class="card-body p-4">
            <h3 class="card-title mb-2">Create Seller Account</h3>
            <p class="text-muted small mb-3">Register your shop. An admin must verify your account before you can sign in.</p>

            <div id="alertArea">
              <?php if ($error): ?>
                <div class="alert alert-danger alert-dismissible fade show" role="alert">
                  <?php echo htmlspecialchars($error); ?>
                  <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
              <?php endif; ?>
              <?php if ($success): ?>
                <div class="alert alert-success alert-dismissible fade show" role="alert">
                  <?php echo $success; ?>
                  <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
              <?php endif; ?>
            </div>

            <form id="sellerForm" method="POST" novalidate>
              <div class="mb-3">
                <label for="shopName" class="form-label">Shop / Business Name</label>
                <input type="text" id="shopName" name="shopName" class="form-control" placeholder="My Store" required value="<?php echo isset($_POST['shopName']) ? htmlspecialchars($_POST['shopName']) : ''; ?>">
              </div>

              <div class="mb-3">
                <label for="ownerName" class="form-label">Owner Full Name</label>
                <input type="text" id="ownerName" name="ownerName" class="form-control" placeholder="Your name" required value="<?php echo isset($_POST['ownerName']) ? htmlspecialchars($_POST['ownerName']) : ''; ?>">
              </div>

              <div class="mb-3">
                <label for="email" class="form-label">Email address</label>
                <input type="email" id="email" name="email" class="form-control" placeholder="seller@example.com" required value="<?php echo isset($_POST['email']) ? htmlspecialchars($_POST['email']) : ''; ?>">
                <div class="form-text">We'll use this to sign in and contact you.</div>
              </div>

              <div class="row">
                <div class="col-md-6 mb-3">
                  <label for="password" class="form-label">Password</label>
                  <input type="password" id="password" name="password" class="form-control" placeholder="At least 6 characters" required>
                </div>
                <div class="col-md-6 mb-3">
                  <label for="confirmPassword" class="form-label">Confirm password</label>
                  <input type="password" id="confirmPassword" name="confirmPassword" class="form-control" placeholder="Repeat password" required>
                </div>
              </div>

              <div class="mb-3">
                <label for="phone" class="form-label">Phone (optional)</label>
                <input type="text" id="phone" name="phone" class="form-control" placeholder="+8801XXXXXXXXX" value="<?php echo isset($_POST['phone']) ? htmlspecialchars($_POST['phone']) : ''; ?>">
              </div>

              <div class="mb-3">
                <label for="category" class="form-label">Business Category (optional)</label>
                <select id="category" name="category" class="form-select">
                  <option value="">Select category</option>
                  <option value="Clothing" <?php echo (isset($_POST['category']) && $_POST['category'] === 'Clothing') ? 'selected' : ''; ?>>Clothing</option>
                  <option value="Electronics" <?php echo (isset($_POST['category']) && $_POST['category'] === 'Electronics') ? 'selected' : ''; ?>>Electronics</option>
                  <option value="Groceries" <?php echo (isset($_POST['category']) && $_POST['category'] === 'Groceries') ? 'selected' : ''; ?>>Groceries</option>
                  <option value="Home & Living" <?php echo (isset($_POST['category']) && $_POST['category'] === 'Home & Living') ? 'selected' : ''; ?>>Home & Living</option>
                  <option value="Other" <?php echo (isset($_POST['category']) && $_POST['category'] === 'Other') ? 'selected' : ''; ?>>Other</option>
                </select>
              </div>

              <div class="d-grid">
                <button type="submit" class="btn btn-success">Create Seller Account</button>
              </div>
            </form>

            <hr class="my-4">
            <div class="d-flex justify-content-between small">
              <div>Already registered? <a href="../login_seller/login_seller.php">Seller sign in</a></div>
              <div><a href="../index.php">Back to home</a></div>
            </div>
          </div>
        </div>
        <p class="text-center text-muted small mt-3">Secure registration with MySQL database.</p>
      </div>
    </div>
  </main>

  <footer class="mt-5 pb-4 text-center small text-muted">© <?php echo date('Y'); ?> Marketplace</footer>
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>

