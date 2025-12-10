<?php
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../config/auth.php';

$error = '';
$success = '';
$activeTab = isset($_GET['type']) ? $_GET['type'] : 'buyer'; // buyer or seller

// If already logged in, redirect
if (isLoggedIn()) {
    header('Location: ../index.php');
    exit();
}

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $userType = $_POST['user_type'] ?? 'buyer';
    
    if ($userType === 'seller') {
        // Seller registration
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
                $success = "Seller account created! Your account is <strong>pending verification</strong> by an admin. Once verified, you can login. <a href='login.php'>Go to Login</a>";
                $activeTab = 'seller';
            } else {
                $error = $result['message'];
            }
        }
    } else {
        // Buyer registration
        $name = trim($_POST['name'] ?? '');
        $email = trim($_POST['email'] ?? '');
        $password = $_POST['password'] ?? '';
        $confirmPassword = $_POST['confirmPassword'] ?? '';
        $phone = trim($_POST['phone'] ?? '');
        $autoLogin = isset($_POST['autoLogin']);
        
        // Validation
        if (empty($name)) {
            $error = 'Please enter your full name.';
        } elseif (empty($email) || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $error = 'Please enter a valid email address.';
        } elseif (empty($password) || strlen($password) < 6) {
            $error = 'Password should be at least 6 characters.';
        } elseif ($password !== $confirmPassword) {
            $error = 'Passwords do not match.';
        } else {
            $result = registerUser([
                'name' => $name,
                'email' => $email,
                'password' => $password,
                'phone' => $phone,
                'role' => 'buyer'
            ]);
            
            if ($result['success']) {
                if ($autoLogin) {
                    loginUser($email, $password);
                    header('Location: ../index.php');
                    exit();
                } else {
                    $success = "Account created successfully! <a href='login.php'>Login now</a>";
                    $activeTab = 'buyer';
                }
            } else {
                $error = $result['message'];
            }
        }
    }
}
?>
<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width,initial-scale=1" />
  <title>Register — Shoply</title>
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
    .register-container {
      max-width: 550px;
      margin: 0 auto;
    }
    .register-card {
      background: white;
      border-radius: 12px;
      box-shadow: 0 2px 10px rgba(0,0,0,0.08);
      overflow: hidden;
    }
    .register-header {
      background: linear-gradient(90deg, rgba(13,110,253,0.08), rgba(13,110,253,0.02));
      padding: 2rem;
      text-align: center;
      border-bottom: 1px solid #e9ecef;
    }
    .register-header h2 {
      margin: 0;
      font-weight: 700;
      color: #212529;
      font-size: 1.75rem;
    }
    .register-header p {
      margin: 0.5rem 0 0;
      color: var(--muted);
    }
    .register-body {
      padding: 2rem;
    }
    .user-type-tabs {
      display: flex;
      gap: 0.5rem;
      margin-bottom: 1.5rem;
      background: #f8f9fa;
      padding: 0.5rem;
      border-radius: 8px;
    }
    .user-type-tab {
      flex: 1;
      padding: 0.625rem 0.75rem;
      border: none;
      background: transparent;
      cursor: pointer;
      border-radius: 6px;
      transition: all 0.2s;
      font-weight: 500;
      font-size: 0.9rem;
      color: var(--muted);
    }
    .user-type-tab.active {
      background: var(--brand);
      color: white;
    }
    .user-type-tab:hover:not(.active) {
      background: #e9ecef;
    }
    .form-label {
      font-weight: 600;
      color: #212529;
      margin-bottom: 0.5rem;
      font-size: 0.9rem;
    }
    .form-control, .form-select {
      border-radius: 8px;
      border: 1px solid #dee2e6;
      padding: 0.75rem;
    }
    .form-control:focus, .form-select:focus {
      border-color: var(--brand);
      box-shadow: 0 0 0 0.2rem rgba(13, 110, 253, 0.1);
    }
    .btn-register {
      background: var(--brand);
      border: none;
      padding: 0.75rem;
      font-weight: 600;
      border-radius: 8px;
      width: 100%;
    }
    .btn-register:hover {
      background: #0b5ed7;
      transform: translateY(-1px);
      box-shadow: 0 4px 12px rgba(13, 110, 253, 0.3);
    }
    .btn-success.btn-register {
      background: #198754;
    }
    .btn-success.btn-register:hover {
      background: #157347;
    }
    .tab-content {
      display: none;
    }
    .tab-content.active {
      display: block;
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
    .alert-info {
      border-radius: 8px;
      font-size: 0.9rem;
    }
  </style>
</head>
<body>
  <div class="register-container">
    <div class="register-card">
      <div class="register-header">
        <h2>Create Account</h2>
        <p>Join Shoply today</p>
      </div>
    
    <div class="register-body">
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

      <!-- User Type Selection -->
      <div class="user-type-tabs">
        <button type="button" class="user-type-tab <?php echo $activeTab === 'buyer' ? 'active' : ''; ?>" data-type="buyer" onclick="switchUserType('buyer')">
          👤 Buyer
        </button>
        <button type="button" class="user-type-tab <?php echo $activeTab === 'seller' ? 'active' : ''; ?>" data-type="seller" onclick="switchUserType('seller')">
          🏪 Seller
        </button>
      </div>

      <!-- Buyer Registration Form -->
      <form method="POST" id="buyerForm" class="tab-content <?php echo $activeTab === 'buyer' ? 'active' : ''; ?>" novalidate>
        <input type="hidden" name="user_type" value="buyer">
        
        <div class="mb-3">
          <label for="buyer_name" class="form-label">Full Name</label>
          <input type="text" id="buyer_name" name="name" class="form-control form-control-lg" placeholder="Your full name" required value="<?php echo isset($_POST['name']) ? htmlspecialchars($_POST['name']) : ''; ?>">
        </div>

        <div class="mb-3">
          <label for="buyer_email" class="form-label">Email Address</label>
          <input type="email" id="buyer_email" name="email" class="form-control form-control-lg" placeholder="you@example.com" required value="<?php echo isset($_POST['email']) ? htmlspecialchars($_POST['email']) : ''; ?>">
        </div>

        <div class="row">
          <div class="col-md-6 mb-3">
            <label for="buyer_password" class="form-label">Password</label>
            <input type="password" id="buyer_password" name="password" class="form-control form-control-lg" placeholder="Min. 6 characters" required>
          </div>
          <div class="col-md-6 mb-3">
            <label for="buyer_confirm" class="form-label">Confirm Password</label>
            <input type="password" id="buyer_confirm" name="confirmPassword" class="form-control form-control-lg" placeholder="Repeat password" required>
          </div>
        </div>

        <div class="mb-3">
          <label for="buyer_phone" class="form-label">Phone (Optional)</label>
          <input type="text" id="buyer_phone" name="phone" class="form-control form-control-lg" placeholder="+8801XXXXXXXXX" value="<?php echo isset($_POST['phone']) ? htmlspecialchars($_POST['phone']) : ''; ?>">
        </div>

        <div class="mb-3 form-check">
          <input type="checkbox" id="autoLogin" name="autoLogin" class="form-check-input">
          <label class="form-check-label" for="autoLogin">Sign me in after registration</label>
        </div>

        <div class="d-grid mb-3">
          <button type="submit" class="btn btn-primary btn-register btn-lg">Create Buyer Account</button>
        </div>
      </form>

      <!-- Seller Registration Form -->
      <form method="POST" id="sellerForm" class="tab-content <?php echo $activeTab === 'seller' ? 'active' : ''; ?>" novalidate>
        <input type="hidden" name="user_type" value="seller">
        
        <div class="mb-3">
          <label for="shopName" class="form-label">Shop / Business Name</label>
          <input type="text" id="shopName" name="shopName" class="form-control form-control-lg" placeholder="My Store" required value="<?php echo isset($_POST['shopName']) ? htmlspecialchars($_POST['shopName']) : ''; ?>">
        </div>

        <div class="mb-3">
          <label for="ownerName" class="form-label">Owner Full Name</label>
          <input type="text" id="ownerName" name="ownerName" class="form-control form-control-lg" placeholder="Your name" required value="<?php echo isset($_POST['ownerName']) ? htmlspecialchars($_POST['ownerName']) : ''; ?>">
        </div>

        <div class="mb-3">
          <label for="seller_email" class="form-label">Email Address</label>
          <input type="email" id="seller_email" name="email" class="form-control form-control-lg" placeholder="seller@example.com" required value="<?php echo isset($_POST['email']) ? htmlspecialchars($_POST['email']) : ''; ?>">
          <small class="form-text text-muted">We'll use this to sign in and contact you.</small>
        </div>

        <div class="row">
          <div class="col-md-6 mb-3">
            <label for="seller_password" class="form-label">Password</label>
            <input type="password" id="seller_password" name="password" class="form-control form-control-lg" placeholder="Min. 6 characters" required>
          </div>
          <div class="col-md-6 mb-3">
            <label for="seller_confirm" class="form-label">Confirm Password</label>
            <input type="password" id="seller_confirm" name="confirmPassword" class="form-control form-control-lg" placeholder="Repeat password" required>
          </div>
        </div>

        <div class="mb-3">
          <label for="seller_phone" class="form-label">Phone (Optional)</label>
          <input type="text" id="seller_phone" name="phone" class="form-control form-control-lg" placeholder="+8801XXXXXXXXX" value="<?php echo isset($_POST['phone']) ? htmlspecialchars($_POST['phone']) : ''; ?>">
        </div>

        <div class="mb-3">
          <label for="category" class="form-label">Business Category (Optional)</label>
          <select id="category" name="category" class="form-select form-select-lg">
            <option value="">Select category</option>
            <option value="Clothing" <?php echo (isset($_POST['category']) && $_POST['category'] === 'Clothing') ? 'selected' : ''; ?>>Clothing</option>
            <option value="Electronics" <?php echo (isset($_POST['category']) && $_POST['category'] === 'Electronics') ? 'selected' : ''; ?>>Electronics</option>
            <option value="Groceries" <?php echo (isset($_POST['category']) && $_POST['category'] === 'Groceries') ? 'selected' : ''; ?>>Groceries</option>
            <option value="Home & Living" <?php echo (isset($_POST['category']) && $_POST['category'] === 'Home & Living') ? 'selected' : ''; ?>>Home & Living</option>
            <option value="Other" <?php echo (isset($_POST['category']) && $_POST['category'] === 'Other') ? 'selected' : ''; ?>>Other</option>
          </select>
        </div>

        <div class="alert alert-info small mb-3">
          <strong>Note:</strong> Your seller account will need admin verification before you can login.
        </div>

        <div class="d-grid mb-3">
          <button type="submit" class="btn btn-success btn-register btn-lg">Create Seller Account</button>
        </div>
      </form>

      <div class="text-center">
        <p class="mb-2">Already have an account? <a href="login.php">Login</a></p>
        <p class="mb-0"><a href="../index.php" class="back-link">← Back to Homepage</a></p>
      </div>
    </div>
  </div>
  </div>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
  <script>
    function switchUserType(type) {
      // Update active tab
      document.querySelectorAll('.user-type-tab').forEach(tab => {
        tab.classList.remove('active');
      });
      document.querySelector(`[data-type="${type}"]`).classList.add('active');
      
      // Show/hide forms
      document.getElementById('buyerForm').classList.toggle('active', type === 'buyer');
      document.getElementById('sellerForm').classList.toggle('active', type === 'seller');
    }
  </script>
</body>
</html>

