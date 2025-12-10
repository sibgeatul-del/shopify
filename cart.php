<?php
require_once __DIR__ . '/config/database.php';
require_once __DIR__ . '/config/auth.php';
require_once __DIR__ . '/config/cart.php';

// Handle add to cart
if (isset($_GET['add'])) {
    $productId = (int)$_GET['add'];
    addToCart($productId);
    header('Location: cart.php');
    exit();
}

// Handle remove from cart
if (isset($_GET['remove'])) {
    $productId = (int)$_GET['remove'];
    removeFromCart($productId);
    header('Location: cart.php');
    exit();
}

// Handle update quantity
if (isset($_POST['update_qty'])) {
    $productId = (int)$_POST['product_id'];
    $quantity = (int)$_POST['quantity'];
    updateCartQuantity($productId, $quantity);
    header('Location: cart.php');
    exit();
}

$cartItems = getCartItems();
$subtotal = getCartTotal();
?>
<!doctype html>
<html lang="en">
  <head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Cart — Shoply</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
      body{font-family:system-ui,-apple-system,'Segoe UI',Roboto,Arial; background:#f8f9fa}
      .thumb{width:96px; height:72px; object-fit:cover; border-radius:6px}
      .qty-input{width:72px}
    </style>
  </head>
  <body>
    <nav class="navbar navbar-light bg-white shadow-sm">
      <div class="container">
        <a class="navbar-brand" href="index.php">Shoply</a>
      </div>
    </nav>

    <main class="container py-5">
      <h2 class="mb-4">Your Cart</h2>
      <div id="cartArea">
        <?php if (empty($cartItems)): ?>
          <div class="card p-4 text-center">
            <p class="mb-3">Your cart is empty.</p>
            <a href="index.php" class="btn btn-primary">Continue shopping</a>
          </div>
        <?php else: ?>
          <div class="row g-4">
            <div class="col-lg-8">
              <?php foreach ($cartItems as $item): ?>
                <div class="d-flex align-items-center mb-3 p-3 bg-white rounded shadow-sm">
                  <img src="<?php echo htmlspecialchars($item['product']['image_path'] ?: 'assets/images/one-black-sneaker-shoe-isolated-white.jpg'); ?>" class="thumb me-3" alt="<?php echo htmlspecialchars($item['product']['title']); ?>">
                  <div class="flex-grow-1">
                    <div class="d-flex justify-content-between">
                      <div><strong><?php echo htmlspecialchars($item['product']['title']); ?></strong></div>
                      <div class="text-muted">$<?php echo number_format($item['product']['price'] * $item['quantity'], 2); ?></div>
                    </div>
                    <div class="d-flex align-items-center mt-2">
                      <form method="POST" class="d-flex align-items-center">
                        <input type="hidden" name="product_id" value="<?php echo $item['product']['id']; ?>">
                        <input type="number" min="1" name="quantity" value="<?php echo $item['quantity']; ?>" class="form-control form-control-sm qty-input me-3">
                        <button type="submit" name="update_qty" class="btn btn-sm btn-outline-secondary me-2">Update</button>
                      </form>
                      <a href="cart.php?remove=<?php echo $item['product']['id']; ?>" class="btn btn-sm btn-outline-danger">Remove</a>
                    </div>
                  </div>
                </div>
              <?php endforeach; ?>
            </div>
            <div class="col-lg-4">
              <div class="card p-3">
                <h5>Order summary</h5>
                <div class="d-flex justify-content-between mt-3">
                  <div>Subtotal</div>
                  <div>$<?php echo number_format($subtotal, 2); ?></div>
                </div>
                <div class="mt-3">
                  <a href="checkout.php" class="btn btn-success w-100">Proceed to Checkout</a>
                </div>
                <div class="mt-2 text-muted small">Secure checkout — payment processing.</div>
              </div>
            </div>
          </div>
        <?php endif; ?>
      </div>
    </main>

    <footer class="text-center small text-muted py-4">© <?php echo date('Y'); ?> Shoply</footer>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
  </body>
</html>

