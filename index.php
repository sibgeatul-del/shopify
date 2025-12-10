<?php
// Show all errors
error_reporting(E_ALL);
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);

// Start session
session_start();

// Initialize variables
$dbError = false;
$products = [];
$cartCount = 0;
$currentUser = null;

// Try to load configs
if (file_exists(__DIR__ . '/config/database.php')) {
    require_once __DIR__ . '/config/database.php';
    
    if (file_exists(__DIR__ . '/config/auth.php')) {
        require_once __DIR__ . '/config/auth.php';
    }
    
    if (file_exists(__DIR__ . '/config/cart.php')) {
        require_once __DIR__ . '/config/cart.php';
    }
    
    // Try database connection
    if (function_exists('getDBConnection')) {
        $conn = getDBConnection();
        
        if ($conn) {
            // Check if products table exists first
            $tableCheck = $conn->query("SHOW TABLES LIKE 'products'");
            if ($tableCheck && $tableCheck->num_rows > 0) {
                $searchQuery = isset($_GET['search']) ? trim($_GET['search']) : '';
                
                if (!empty($searchQuery)) {
                    $stmt = $conn->prepare("SELECT * FROM products WHERE title LIKE ? OR tag LIKE ? ORDER BY id DESC");
                    if ($stmt) {
                        $searchTerm = "%$searchQuery%";
                        $stmt->bind_param("ss", $searchTerm, $searchTerm);
                        $stmt->execute();
                        $products = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
                        $stmt->close();
                    }
                } else {
                    $stmt = $conn->prepare("SELECT * FROM products ORDER BY id DESC LIMIT 20");
                    if ($stmt) {
                        $stmt->execute();
                        $products = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
                        $stmt->close();
                    }
                }
            } else {
                $dbError = true;
            }
            
            if (function_exists('getCartCount')) {
                $cartCount = getCartCount();
            }
            if (function_exists('getCurrentUser')) {
                $currentUser = getCurrentUser();
            }
        } else {
            $dbError = true;
        }
    } else {
        $dbError = true;
    }
} else {
    $dbError = true;
}
?>
<!doctype html>
<html lang="en">
	<head>
		<meta charset="utf-8">
		<meta name="viewport" content="width=device-width, initial-scale=1">
		<title>Shoply — Awesome Ecommerce</title>
		<link rel="preconnect" href="https://fonts.googleapis.com">
		<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
		<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;700&display=swap" rel="stylesheet">
		<!-- Bootstrap CSS -->
		<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
		<style>
			:root{--brand:#0d6efd;--muted:#6c757d}
			body{font-family:'Poppins',system-ui,-apple-system,Segoe UI,Roboto,'Helvetica Neue',Arial; background:#f8f9fa}
			.navbar-brand{font-weight:700; letter-spacing:.3px}
			.hero{background:linear-gradient(90deg, rgba(13,110,253,0.08), rgba(13,110,253,0.02)); padding:60px 0}
			.product-card{transition:transform .18s ease, box-shadow .18s ease}
			.product-card:hover{transform:translateY(-6px); box-shadow:0 10px 30px rgba(0,0,0,.08)}
			.price{font-weight:700; color:var(--brand)}
			.badge-sale{background:#ff6b6b}
			.search-input{max-width:520px}
			footer{background:#fff; border-top:1px solid #e9ecef; padding:28px 0}
			.navbar .btn { font-weight: 500; }
			@media (max-width:576px){ .hero{padding:36px 0} }
		</style>
	</head>
	<body>
		<!-- Navbar -->
		<nav class="navbar navbar-expand-lg navbar-light bg-white border-bottom shadow-sm">
			<div class="container">
				<a class="navbar-brand text-primary" href="index.php">Shoply</a>
				<button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navMenu">
					<span class="navbar-toggler-icon"></span>
				</button>
				<div class="collapse navbar-collapse" id="navMenu">
					<ul class="navbar-nav me-auto mb-2 mb-lg-0">
						<li class="nav-item"><a class="nav-link active" aria-current="page" href="index.php">Home</a></li>
						<li class="nav-item"><a class="nav-link" href="#products">Products</a></li>
						<li class="nav-item"><a class="nav-link" href="#about">About</a></li>
					</ul>

					<form class="d-flex me-3" role="search" method="GET" action="index.php">
						<input name="search" class="form-control search-input" type="search" placeholder="Search products, e.g. sneakers" aria-label="Search" value="<?php echo htmlspecialchars($searchQuery); ?>">
					</form>

					<div class="d-flex align-items-center gap-2">
						<?php if ($currentUser): ?>
							<div class="dropdown">
								<button class="btn btn-outline-secondary dropdown-toggle" type="button" id="userDropdown" data-bs-toggle="dropdown">
									👤 <?php echo htmlspecialchars($currentUser['name']); ?>
								</button>
								<ul class="dropdown-menu dropdown-menu-end">
									<li><span class="dropdown-item-text small"><?php echo htmlspecialchars($currentUser['email']); ?></span></li>
									<?php if (function_exists('isAdmin') && isAdmin()): ?>
										<li><a class="dropdown-item" href="admin/index.php">Admin Panel</a></li>
									<?php endif; ?>
									<?php if (function_exists('isSeller') && isSeller() && $currentUser['verified'] == 1): ?>
										<li><a class="dropdown-item" href="seller/index.php">Seller Portal</a></li>
									<?php endif; ?>
									<li><hr class="dropdown-divider"></li>
									<li><a class="dropdown-item" href="logout.php">Logout</a></li>
								</ul>
							</div>
						<?php else: ?>
							<a href="auth/login.php" class="btn btn-outline-primary">Login</a>
							<a href="auth/register.php" class="btn btn-primary">Sign Up</a>
						<?php endif; ?>
						<a href="cart.php" class="btn btn-primary position-relative">
							Cart
							<?php if ($cartCount > 0): ?>
							<span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger"><?php echo $cartCount; ?></span>
							<?php endif; ?>
						</a>
					</div>
				</div>
			</div>
		</nav>

		<?php if ($dbError): ?>
		<div class="alert alert-warning mb-0 text-center" style="border-radius: 0;">
			<strong>⚠️ Database Not Set Up</strong> - 
			<a href="setup_database_web.php">Click here to set up database</a>
		</div>
		<?php elseif (!$currentUser): ?>
		<div class="alert alert-info mb-0 text-center" style="border-radius: 0;">
			<strong>Welcome!</strong> 
			<a href="auth/register.php">Sign Up</a> or 
			<a href="auth/login.php">Login</a>
		</div>
		<?php endif; ?>

		<!-- Hero -->
		<section class="hero">
			<div class="container">
				<div class="row align-items-center">
					<div class="col-lg-6">
						<h1 class="display-6">Discover amazing products. Shop smarter.</h1>
						<p class="lead text-muted">Hey , Get ready to buy and get what you will actually need. </p>
						<div class="mt-4">
							<a href="#products" class="btn btn-primary btn-lg me-2">🛍️ Shop Now</a>
							<a href="#about" class="btn btn-outline-secondary btn-lg">Learn more</a>
						</div>
						<div class="mt-4 text-muted small">Best product in the Dhaka city and upcoming more</div>
					</div>
					<div class="col-lg-6 text-center d-none d-lg-block">
						<img src="./assets/images/4043726.jpg" alt="hero" class="img-fluid rounded shadow-sm">
					</div>
				</div>
			</div>
		</section>

		<!-- Product grid -->
		<section id="products" class="py-5">
			<div class="container">
				<div class="d-flex justify-content-between align-items-center mb-4">
					<h2 class="h4 mb-0">Featured Products</h2>
					<div class="text-muted small">Showing <span id="shownCount"><?php echo count($products); ?></span> products</div>
				</div>

				<div id="productGrid" class="row g-4">
					<?php if ($dbError): ?>
						<div class="col-12">
							<div class="alert alert-warning">
								<h5>⚠️ Database Not Set Up</h5>
								<p>The database hasn't been created yet. Please set it up first:</p>
								<ol>
									<li>Make sure <strong>MySQL is running</strong> in XAMPP Control Panel</li>
									<li>Run: <code>/Applications/XAMPP/xamppfiles/bin/php setup_database.php</code></li>
									<li>Or use the web setup: <a href="setup_database_web.php">setup_database_web.php</a></li>
									<li>Or check setup: <a href="check_setup.php">check_setup.php</a></li>
								</ol>
							</div>
						</div>
					<?php elseif (empty($products)): ?>
						<div class="col-12">
							<div class="alert alert-info">No products found. <?php if (isAdmin()): ?><a href="admin/index.php">Add products</a><?php endif; ?></div>
						</div>
					<?php else: ?>
						<?php foreach ($products as $product): ?>
							<div class="col-12 col-sm-6 col-md-4 col-lg-3">
								<div class="card product-card h-100">
									<img src="<?php echo htmlspecialchars($product['image_path'] ?: 'assets/images/one-black-sneaker-shoe-isolated-white.jpg'); ?>" class="card-img-top" alt="<?php echo htmlspecialchars($product['title']); ?>">
									<div class="card-body d-flex flex-column">
										<div class="d-flex justify-content-between align-items-start mb-2">
											<h5 class="card-title mb-0"><?php echo htmlspecialchars($product['title']); ?></h5>
											<?php if ($product['tag']): ?>
												<span class="badge text-white <?php echo $product['tag'] === 'Hot' ? 'badge-sale bg-danger' : 'bg-success'; ?>"><?php echo htmlspecialchars($product['tag']); ?></span>
											<?php endif; ?>
										</div>
										<p class="card-text text-muted small mb-3"><?php echo htmlspecialchars($product['description'] ?: 'Short product description goes here. Lightweight and stylish.'); ?></p>
										<div class="mt-auto d-flex justify-content-between align-items-center">
											<div class="price">$<?php echo number_format($product['price'], 2); ?></div>
											<div class="btn-group">
												<a href="product.php?id=<?php echo $product['id']; ?>" class="btn btn-sm btn-outline-secondary">View Details</a>
												<a href="cart.php?add=<?php echo $product['id']; ?>" class="btn btn-sm btn-outline-primary">Add</a>
											</div>
										</div>
									</div>
								</div>
							</div>
						<?php endforeach; ?>
					<?php endif; ?>
				</div>
			</div>
		</section>

		<!-- About / Info -->
		<section id="about" class="py-5 bg-white">
			<div class="container">
				<div class="row g-4 align-items-center">
					<div class="col-md-6">
						<h3>Why Shoply?</h3>
						<p class="text-muted">You will get products from us not onion or potato.</p>
						<ul class="text-muted">
							<li>No Return policy</li>
							<li>No trash product</li>
							<li>Good quality product</li>
						</ul>
					</div>
					<div class="col-md-6 text-center">
						<img src="./assets/images/openair-market-with-traders-selling-spices-herbs-aromatic-colorful.jpg" alt="about" class="img-fluid rounded">
					</div>
				</div>
			</div>
		</section>

		<footer>
			<div class="container d-flex justify-content-between align-items-center">
				<div class="small text-muted">© <?php echo date('Y'); ?> Shoply</div>
				<div>
					<a href="#" class="me-3 text-muted">Privacy</a>
					<a href="#" class="text-muted">Terms</a>
				</div>
			</div>
		</footer>

		<!-- Bootstrap JS -->
		<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
	</body>
</html>

