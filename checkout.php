<?php
require_once __DIR__ . '/config/database.php';
require_once __DIR__ . '/config/auth.php';
require_once __DIR__ . '/config/cart.php';

$cartItems = getCartItems();
$subtotal = getCartTotal();
$currentUser = getCurrentUser();

if (empty($cartItems)) {
    header('Location: cart.php');
    exit();
}

$error = '';
$success = '';

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $address = trim($_POST['address'] ?? '');
    $city = trim($_POST['city'] ?? '');
    $country = trim($_POST['country'] ?? '');
    
    if (empty($name) || empty($email) || empty($address) || empty($city) || empty($country)) {
        $error = 'Please fill in all required fields.';
    } else {
        $conn = getDBConnection();
        
        // Create order
        $orderNumber = 'ORD' . time() . rand(1000, 9999);
        $userId = isLoggedIn() ? (int)$_SESSION['user_id'] : null;
        
        if ($userId) {
            $stmt = $conn->prepare("INSERT INTO orders (order_number, user_id, total_amount, shipping_name, shipping_email, shipping_address, shipping_city, shipping_country) VALUES (?, ?, ?, ?, ?, ?, ?, ?)");
            $stmt->bind_param("sidsssss", $orderNumber, $userId, $subtotal, $name, $email, $address, $city, $country);
        } else {
            // Guest checkout
            $stmt = $conn->prepare("INSERT INTO orders (order_number, user_id, total_amount, shipping_name, shipping_email, shipping_address, shipping_city, shipping_country) VALUES (?, NULL, ?, ?, ?, ?, ?, ?)");
            $stmt->bind_param("sdsssss", $orderNumber, $subtotal, $name, $email, $address, $city, $country);
        }
        
        if ($stmt->execute()) {
            $orderId = $conn->insert_id;
            
            // Add order items
            $stmt2 = $conn->prepare("INSERT INTO order_items (order_id, product_id, quantity, price) VALUES (?, ?, ?, ?)");
            foreach ($cartItems as $item) {
                $stmt2->bind_param("iiid", $orderId, $item['product']['id'], $item['quantity'], $item['product']['price']);
                $stmt2->execute();
            }
            $stmt2->close();
            
            // Clear cart
            clearCart();
            
            $success = "Order placed successfully! Order number: <strong>$orderNumber</strong>";
            $cartItems = [];
            $subtotal = 0;
        } else {
            $error = 'Failed to place order. Please try again.';
        }
        
        $stmt->close();
    }
}
?>
<!doctype html>
<html lang="en">
  <head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Checkout — Shoply</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>body{font-family:system-ui,-apple-system,'Segoe UI',Roboto,Arial; background:#f8f9fa}</style>
  </head>
  <body>
    <nav class="navbar navbar-light bg-white shadow-sm">
      <div class="container">
        <a class="navbar-brand" href="index.php">Shoply</a>
      </div>
    </nav>

    <main class="container py-5">
      <div class="row">
        <div class="col-lg-7">
          <h3>Shipping & Billing</h3>
          <div id="alertArea">
            <?php if ($error): ?>
              <div class="alert alert-danger"><?php echo $error; ?></div>
            <?php endif; ?>
            <?php if ($success): ?>
              <div class="alert alert-success"><?php echo $success; ?> <a href="index.php">Continue shopping</a></div>
            <?php endif; ?>
          </div>
          <form id="checkoutForm" method="POST">
            <div class="mb-3">
              <label class="form-label">Full name</label>
              <input name="name" class="form-control" required value="<?php echo isset($_POST['name']) ? htmlspecialchars($_POST['name']) : ''; ?>">
            </div>
            <div class="mb-3">
              <label class="form-label">Email</label>
              <input name="email" type="email" class="form-control" required value="<?php echo isset($_POST['email']) ? htmlspecialchars($_POST['email']) : (isset($currentUser) && $currentUser ? htmlspecialchars($currentUser['email']) : ''); ?>">
            </div>
            <div class="mb-3">
              <label class="form-label">Address</label>
              <input name="address" class="form-control" required value="<?php echo isset($_POST['address']) ? htmlspecialchars($_POST['address']) : ''; ?>">
            </div>
            <div class="mb-3">
              <label class="form-label">City</label>
              <input name="city" class="form-control" required value="<?php echo isset($_POST['city']) ? htmlspecialchars($_POST['city']) : ''; ?>">
            </div>
            <div class="mb-3">
              <label class="form-label">Country</label>
              <input name="country" class="form-control" required value="<?php echo isset($_POST['country']) ? htmlspecialchars($_POST['country']) : ''; ?>">
            </div>
            <div class="d-grid">
              <button type="submit" class="btn btn-success">Place order</button>
            </div>
          </form>
        </div>
        <div class="col-lg-5">
          <div id="summaryArea">
            <div class="card p-3">
              <h5>Order summary</h5>
              <?php if (empty($cartItems)): ?>
                <div class="mt-3 text-muted">Your cart is empty.</div>
              <?php else: ?>
                <div class="mt-3">
                  <?php foreach ($cartItems as $item): ?>
                    <div class="d-flex justify-content-between">
                      <div><?php echo htmlspecialchars($item['product']['title']); ?> x <?php echo $item['quantity']; ?></div>
                      <div>$<?php echo number_format($item['product']['price'] * $item['quantity'], 2); ?></div>
                    </div>
                  <?php endforeach; ?>
                </div>
                <hr>
                <div class="d-flex justify-content-between"><strong>Total</strong><strong>$<?php echo number_format($subtotal, 2); ?></strong></div>
              <?php endif; ?>
            </div>
          </div>
        </div>
      </div>
    </main>

    <footer class="text-center small text-muted py-4">© <?php echo date('Y'); ?> Shoply</footer>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
  </body>
</html>

