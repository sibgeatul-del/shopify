<?php
require_once __DIR__ . '/config/database.php';
require_once __DIR__ . '/config/auth.php';
require_once __DIR__ . '/config/cart.php';

$productId = isset($_GET['id']) ? (int)$_GET['id'] : 0;

if (!$productId) {
    header('Location: index.php');
    exit();
}

$conn = getDBConnection();
$stmt = $conn->prepare("SELECT * FROM products WHERE id = ?");
$stmt->bind_param("i", $productId);
$stmt->execute();
$result = $stmt->get_result();
$product = $result->fetch_assoc();
$stmt->close();

if (!$product) {
    header('Location: index.php');
    exit();
}

// Handle add to cart
if (isset($_GET['add'])) {
    addToCart($productId);
    header('Location: product.php?id=' . $productId);
    exit();
}
?>
<!doctype html>
<html lang="en">
  <head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Product details — Shoply</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
      body{font-family:system-ui, -apple-system, 'Segoe UI', Roboto, Arial; background:#f8f9fa}
      .product-media{max-height:420px; object-fit:cover}
      .price{color:#0d6efd; font-weight:700; font-size:1.35rem}
    </style>
  </head>
  <body>
    <nav class="navbar navbar-expand-lg navbar-light bg-white shadow-sm">
      <div class="container">
        <a class="navbar-brand" href="index.php">Shoply</a>
        <div class="collapse navbar-collapse" id="mainNav"></div>
      </div>
    </nav>

    <main class="container py-5">
      <div id="productArea" class="row">
        <div class="col-md-6">
          <img src="<?php echo htmlspecialchars($product['image_path'] ?: 'assets/images/one-black-sneaker-shoe-isolated-white.jpg'); ?>" alt="<?php echo htmlspecialchars($product['title']); ?>" class="img-fluid rounded product-media shadow-sm">
        </div>
        <div class="col-md-6">
          <h2><?php echo htmlspecialchars($product['title']); ?></h2>
          <?php if ($product['tag']): ?>
            <div class="mb-2"><span class="badge bg-success"><?php echo htmlspecialchars($product['tag']); ?></span></div>
          <?php endif; ?>
          <div class="price mb-3">$<?php echo number_format($product['price'], 2); ?></div>
          <p class="text-muted"><?php echo htmlspecialchars($product['description'] ?: 'No description available.'); ?></p>
          <div class="mt-4 d-flex gap-2">
            <a href="product.php?id=<?php echo $product['id']; ?>&add=1" class="btn btn-primary">Add to cart</a>
            <a href="index.php" class="btn btn-outline-secondary">Continue shopping</a>
          </div>
        </div>
      </div>
    </main>

    <footer class="text-center small text-muted py-4">© <?php echo date('Y'); ?> Shoply</footer>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
  </body>
</html>

