<?php
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../config/auth.php';

// Check if user is a verified seller
if (!isLoggedIn()) {
    header('Location: ../auth/login.php');
    exit();
}

$currentUser = getCurrentUser();
if (!$currentUser || $currentUser['role'] !== 'seller' || $currentUser['verified'] != 1) {
    header('Location: ../index.php');
    exit();
}

$conn = getDBConnection();
$sellerId = $currentUser['id'];
$error = '';
$success = '';
$product = null;
$isEdit = false;

// Get product if editing (only if it belongs to this seller)
if (isset($_GET['id'])) {
    $id = (int)$_GET['id'];
    $stmt = $conn->prepare("SELECT * FROM products WHERE id = ? AND seller_id = ?");
    $stmt->bind_param("ii", $id, $sellerId);
    $stmt->execute();
    $result = $stmt->get_result();
    $product = $result->fetch_assoc();
    $stmt->close();
    if ($product) {
        $isEdit = true;
    } else {
        header('Location: products.php');
        exit();
    }
}

// Handle file upload (same function as admin)
function handleImageUpload($file, $productId = null) {
    $uploadDir = dirname(__DIR__) . '/uploads/products/';
    
    $parentDir = dirname($uploadDir);
    if (!file_exists($parentDir)) {
        @mkdir($parentDir, 0777, true);
    }
    
    if (!file_exists($uploadDir)) {
        if (!@mkdir($uploadDir, 0777, true)) {
            $altPath = '/Applications/XAMPP/htdocs/Ecommerce/uploads/products/';
            if (file_exists($altPath) && is_writable($altPath)) {
                $uploadDir = $altPath;
            } else {
                return ['error' => 'Failed to create upload directory.'];
            }
        }
    }
    
    if (!is_writable($uploadDir)) {
        @chmod($uploadDir, 0777);
        @chmod(dirname($uploadDir), 0777);
        if (!is_writable($uploadDir)) {
            $xamppPath = '/Applications/XAMPP/htdocs/Ecommerce/uploads/products/';
            if (file_exists($xamppPath) && is_writable($xamppPath)) {
                $uploadDir = $xamppPath;
            } else {
                return ['error' => 'Upload directory is not writable.'];
            }
        }
    }
    
    if (!isset($file['error'])) {
        return null;
    }
    
    switch ($file['error']) {
        case UPLOAD_ERR_OK:
            break;
        case UPLOAD_ERR_INI_SIZE:
        case UPLOAD_ERR_FORM_SIZE:
            return ['error' => 'File size too large. Maximum size is 5MB.'];
        case UPLOAD_ERR_PARTIAL:
            return ['error' => 'File was only partially uploaded.'];
        case UPLOAD_ERR_NO_FILE:
            return null;
        case UPLOAD_ERR_NO_TMP_DIR:
            return ['error' => 'Missing temporary folder.'];
        case UPLOAD_ERR_CANT_WRITE:
            return ['error' => 'Failed to write file to disk.'];
        case UPLOAD_ERR_EXTENSION:
            return ['error' => 'File upload stopped by extension.'];
        default:
            return ['error' => 'Unknown upload error.'];
    }
    
    $allowedTypes = ['image/jpeg', 'image/jpg', 'image/png', 'image/gif', 'image/webp'];
    $allowedExtensions = ['jpg', 'jpeg', 'png', 'gif', 'webp'];
    
    $fileType = $file['type'];
    $extension = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
    
    if (!in_array($fileType, $allowedTypes) && !in_array($extension, $allowedExtensions)) {
        return ['error' => 'Invalid file type. Only JPEG, PNG, GIF, and WebP are allowed.'];
    }
    
    if ($file['size'] > 5 * 1024 * 1024) {
        return ['error' => 'File size too large. Maximum size is 5MB.'];
    }
    
    $filename = 'product_' . ($productId ? $productId . '_' : '') . time() . '_' . uniqid() . '.' . $extension;
    $filepath = $uploadDir . $filename;
    
    if (move_uploaded_file($file['tmp_name'], $filepath)) {
        $relativePath = str_replace(dirname(__DIR__) . '/', '', $filepath);
        $relativePath = str_replace('/Applications/XAMPP/htdocs/Ecommerce/', '', $relativePath);
        if (strpos($relativePath, '/') === 0) {
            $relativePath = 'uploads/products/' . $filename;
        }
        return $relativePath;
    } else {
        return ['error' => 'Failed to move uploaded file.'];
    }
}

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title = trim($_POST['title'] ?? '');
    $description = trim($_POST['description'] ?? '');
    $price = floatval($_POST['price'] ?? 0);
    $image_path = trim($_POST['image_path'] ?? '');
    $tag = trim($_POST['tag'] ?? '');
    $stock = intval($_POST['stock'] ?? 0);
    
    $error = '';
    
    // Handle image upload
    if (isset($_FILES['product_image']) && $_FILES['product_image']['error'] !== UPLOAD_ERR_NO_FILE) {
        $uploadResult = handleImageUpload($_FILES['product_image'], $isEdit ? ($product['id'] ?? null) : null);
        if (is_array($uploadResult) && isset($uploadResult['error'])) {
            $error = $uploadResult['error'];
        } elseif ($uploadResult) {
            $image_path = $uploadResult;
        }
    }
    
    if (empty($title)) {
        $error = 'Product title is required.';
    } elseif ($price <= 0) {
        $error = 'Price must be greater than 0.';
    }
    
    if (empty($error)) {
        if ($isEdit && $product) {
            // Update - verify it belongs to this seller
            $stmt = $conn->prepare("UPDATE products SET title = ?, description = ?, price = ?, image_path = ?, tag = ?, stock = ? WHERE id = ? AND seller_id = ?");
            $stmt->bind_param("ssdssiii", $title, $description, $price, $image_path, $tag, $stock, $product['id'], $sellerId);
        } else {
            // Insert - automatically set seller_id
            $stmt = $conn->prepare("INSERT INTO products (title, description, price, image_path, tag, stock, seller_id) VALUES (?, ?, ?, ?, ?, ?, ?)");
            $stmt->bind_param("ssdssii", $title, $description, $price, $image_path, $tag, $stock, $sellerId);
        }
        
        if ($stmt->execute()) {
            $success = $isEdit ? 'Product updated successfully!' : 'Product added successfully!';
            if (!$isEdit) {
                header('Location: products.php?success=1');
                exit();
            } else {
                // Reload product data
                $stmt2 = $conn->prepare("SELECT * FROM products WHERE id = ? AND seller_id = ?");
                $stmt2->bind_param("ii", $product['id'], $sellerId);
                $stmt2->execute();
                $result = $stmt2->get_result();
                $product = $result->fetch_assoc();
                $stmt2->close();
            }
        } else {
            $error = 'Failed to save product: ' . htmlspecialchars($conn->error);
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
    <title><?php echo $isEdit ? 'Edit' : 'Add'; ?> Product — Seller Portal</title>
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
        }
        .sidebar {
            min-height: 100vh;
            background: #343a40;
        }
        .sidebar .nav-link {
            color: #adb5bd;
        }
        .sidebar .nav-link:hover,
        .sidebar .nav-link.active {
            color: #fff;
            background: #495057;
        }
    </style>
</head>
<body>
    <div class="container-fluid">
        <div class="row">
            <!-- Sidebar -->
            <nav class="col-md-3 col-lg-2 sidebar p-3">
                <h4 class="text-white mb-4">Seller Portal</h4>
                <p class="text-white-50 small mb-3"><?php echo htmlspecialchars($currentUser['shop_name'] ?? $currentUser['name']); ?></p>
                <ul class="nav flex-column">
                    <li class="nav-item">
                        <a class="nav-link" href="index.php">Dashboard</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link active" href="products.php">My Products</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="orders.php">Orders</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="../index.php">Shop as Buyer</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="../logout.php">Logout</a>
                    </li>
                </ul>
            </nav>

            <!-- Main content -->
            <main class="col-md-9 col-lg-10 ms-sm-auto px-md-4 py-4">
                <h2><?php echo $isEdit ? 'Edit Product' : 'Add New Product'; ?></h2>

                <?php if ($error): ?>
                    <div class="alert alert-danger alert-dismissible fade show"><?php echo htmlspecialchars($error); ?>
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                <?php endif; ?>
                <?php if ($success): ?>
                    <div class="alert alert-success alert-dismissible fade show"><?php echo htmlspecialchars($success); ?>
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                <?php endif; ?>

                <div class="card">
                    <div class="card-body">
                        <form method="POST" enctype="multipart/form-data">
                            <div class="mb-3">
                                <label for="title" class="form-label">Product Title *</label>
                                <input type="text" class="form-control" id="title" name="title" required value="<?php echo htmlspecialchars($product['title'] ?? ''); ?>">
                            </div>

                            <div class="mb-3">
                                <label for="description" class="form-label">Description</label>
                                <textarea class="form-control" id="description" name="description" rows="3"><?php echo htmlspecialchars($product['description'] ?? ''); ?></textarea>
                            </div>

                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label for="price" class="form-label">Price *</label>
                                    <input type="number" step="0.01" class="form-control" id="price" name="price" required value="<?php echo $product['price'] ?? ''; ?>">
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label for="stock" class="form-label">Stock</label>
                                    <input type="number" class="form-control" id="stock" name="stock" value="<?php echo $product['stock'] ?? 0; ?>">
                                </div>
                            </div>

                            <div class="mb-3">
                                <label for="product_image" class="form-label">Product Image</label>
                                <input type="file" class="form-control" id="product_image" name="product_image" accept="image/jpeg,image/jpg,image/png,image/gif,image/webp">
                                <small class="form-text text-muted">Upload an image (JPEG, PNG, GIF, WebP - Max 5MB)</small>
                                <?php if (isset($product['image_path']) && !empty($product['image_path'])): ?>
                                    <div class="mt-2">
                                        <p class="small text-muted mb-1">Current image:</p>
                                        <img src="../<?php echo htmlspecialchars($product['image_path']); ?>" alt="Current" style="max-width: 200px; max-height: 200px; border-radius: 8px; border: 1px solid #ddd;">
                                    </div>
                                <?php endif; ?>
                            </div>

                            <div class="mb-3">
                                <label for="image_path" class="form-label">Or Enter Image Path (Alternative)</label>
                                <input type="text" class="form-control" id="image_path" name="image_path" placeholder="assets/images/product.jpg" value="<?php echo htmlspecialchars($product['image_path'] ?? ''); ?>">
                                <small class="form-text text-muted">If you upload a file above, it will override this path.</small>
                            </div>

                            <div class="mb-3">
                                <label for="tag" class="form-label">Tag</label>
                                <select class="form-select" id="tag" name="tag">
                                    <option value="">None</option>
                                    <option value="New" <?php echo (isset($product['tag']) && $product['tag'] === 'New') ? 'selected' : ''; ?>>New</option>
                                    <option value="Hot" <?php echo (isset($product['tag']) && $product['tag'] === 'Hot') ? 'selected' : ''; ?>>Hot</option>
                                    <option value="Sale" <?php echo (isset($product['tag']) && $product['tag'] === 'Sale') ? 'selected' : ''; ?>>Sale</option>
                                </select>
                            </div>

                            <div class="d-flex gap-2">
                                <button type="submit" class="btn btn-primary"><?php echo $isEdit ? 'Update Product' : 'Add Product'; ?></button>
                                <a href="products.php" class="btn btn-secondary">Cancel</a>
                            </div>
                        </form>
                    </div>
                </div>
            </main>
        </div>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>

