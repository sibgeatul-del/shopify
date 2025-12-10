<?php
// Enable error reporting for debugging
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../config/auth.php';

requireAdmin();

$conn = getDBConnection();
if (!$conn) {
    die('Database connection failed');
}

$error = '';
$success = '';
$product = null;
$isEdit = false;

// Get product if editing
if (isset($_GET['id'])) {
    $id = (int)$_GET['id'];
    $stmt = $conn->prepare("SELECT * FROM products WHERE id = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $result = $stmt->get_result();
    $product = $result->fetch_assoc();
    $stmt->close();
    $isEdit = true;
}

// Handle file upload
function handleImageUpload($file, $productId = null) {
    // Use absolute path to ensure we're in the right location
    $uploadDir = dirname(__DIR__) . '/uploads/products/';
    
    // Create parent directories if they don't exist
    $parentDir = dirname($uploadDir);
    if (!file_exists($parentDir)) {
        @mkdir($parentDir, 0777, true);
    }
    
    // Create directory if it doesn't exist
    if (!file_exists($uploadDir)) {
        if (!@mkdir($uploadDir, 0777, true)) {
            // Try alternative path (XAMPP location)
            $altPath = '/Applications/XAMPP/htdocs/Ecommerce/uploads/products/';
            if (file_exists($altPath) && is_writable($altPath)) {
                $uploadDir = $altPath;
            } else {
                return ['error' => 'Failed to create upload directory. Path: ' . $uploadDir];
            }
        }
    }
    
    // Check if directory is writable, try to fix if not
    if (!is_writable($uploadDir)) {
        // Try to make it writable
        @chmod($uploadDir, 0777);
        @chmod(dirname($uploadDir), 0777);
        // Check again
        if (!is_writable($uploadDir)) {
            // Try XAMPP path as fallback
            $xamppPath = '/Applications/XAMPP/htdocs/Ecommerce/uploads/products/';
            if (file_exists($xamppPath) && is_writable($xamppPath)) {
                $uploadDir = $xamppPath;
            } else {
                return ['error' => 'Upload directory is not writable. Path: ' . $uploadDir . ' | Try: chmod -R 777 ' . dirname($uploadDir)];
            }
        }
    }
    
    if (!isset($file['error'])) {
        return null; // No file uploaded
    }
    
    // Check for upload errors
    switch ($file['error']) {
        case UPLOAD_ERR_OK:
            break;
        case UPLOAD_ERR_INI_SIZE:
        case UPLOAD_ERR_FORM_SIZE:
            return ['error' => 'File size too large. Maximum size is 5MB.'];
        case UPLOAD_ERR_PARTIAL:
            return ['error' => 'File was only partially uploaded.'];
        case UPLOAD_ERR_NO_FILE:
            return null; // No file uploaded
        case UPLOAD_ERR_NO_TMP_DIR:
            return ['error' => 'Missing temporary folder.'];
        case UPLOAD_ERR_CANT_WRITE:
            return ['error' => 'Failed to write file to disk.'];
        case UPLOAD_ERR_EXTENSION:
            return ['error' => 'File upload stopped by extension.'];
        default:
            return ['error' => 'Unknown upload error.'];
    }
    
    // Validate file type
    $allowedTypes = ['image/jpeg', 'image/jpg', 'image/png', 'image/gif', 'image/webp'];
    $allowedExtensions = ['jpg', 'jpeg', 'png', 'gif', 'webp'];
    
    $fileType = $file['type'];
    $extension = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
    
    if (!in_array($fileType, $allowedTypes) && !in_array($extension, $allowedExtensions)) {
        return ['error' => 'Invalid file type. Only JPEG, PNG, GIF, and WebP are allowed.'];
    }
    
    // Validate file size (max 5MB)
    if ($file['size'] > 5 * 1024 * 1024) {
        return ['error' => 'File size too large. Maximum size is 5MB.'];
    }
    
    // Generate unique filename
    $filename = 'product_' . ($productId ? $productId . '_' : '') . time() . '_' . uniqid() . '.' . $extension;
    $filepath = $uploadDir . $filename;
    
    // Move uploaded file
    if (move_uploaded_file($file['tmp_name'], $filepath)) {
        // Return relative path from root (normalize path)
        $relativePath = str_replace(dirname(__DIR__) . '/', '', $filepath);
        $relativePath = str_replace('/Applications/XAMPP/htdocs/Ecommerce/', '', $relativePath);
        // If still absolute, just use relative
        if (strpos($relativePath, '/') === 0) {
            $relativePath = 'uploads/products/' . $filename;
        }
        return $relativePath;
    } else {
        // More detailed error
        $errorMsg = 'Failed to move uploaded file. ';
        if (!is_uploaded_file($file['tmp_name'])) {
            $errorMsg .= 'File was not uploaded via POST.';
        } elseif (!is_writable($uploadDir)) {
            $errorMsg .= 'Directory is not writable. Path: ' . $uploadDir;
        } else {
            $errorMsg .= 'Check file permissions. Path: ' . $filepath;
        }
        return ['error' => $errorMsg];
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
    $seller_id = !empty($_POST['seller_id']) ? (int)$_POST['seller_id'] : null;
    
    // Initialize error as empty string if not set
    $error = '';
    
    // Handle image upload
    if (isset($_FILES['product_image']) && $_FILES['product_image']['error'] !== UPLOAD_ERR_NO_FILE) {
        $uploadResult = handleImageUpload($_FILES['product_image'], $isEdit ? ($product['id'] ?? null) : null);
        if (is_array($uploadResult) && isset($uploadResult['error'])) {
            $error = $uploadResult['error'];
        } elseif ($uploadResult) {
            $image_path = $uploadResult; // Use uploaded image path
        }
    }
    
    // Validate required fields
    if (empty($title)) {
        $error = 'Product title is required.';
    } elseif ($price <= 0) {
        $error = 'Price must be greater than 0.';
    }
    
    // Only proceed if no errors
    if (empty($error)) {
        if ($isEdit && $product) {
            // Update
            $stmt = $conn->prepare("UPDATE products SET title = ?, description = ?, price = ?, image_path = ?, tag = ?, stock = ?, seller_id = ? WHERE id = ?");
            $stmt->bind_param("ssdssiii", $title, $description, $price, $image_path, $tag, $stock, $seller_id, $product['id']);
        } else {
            // Insert
            $stmt = $conn->prepare("INSERT INTO products (title, description, price, image_path, tag, stock, seller_id) VALUES (?, ?, ?, ?, ?, ?, ?)");
            $stmt->bind_param("ssdssii", $title, $description, $price, $image_path, $tag, $stock, $seller_id);
        }
        
        if ($stmt->execute()) {
            $success = $isEdit ? 'Product updated successfully!' : 'Product added successfully!';
            if (!$isEdit) {
                // For new products, redirect after a short delay or show success message
                // Check if products.php exists, if not, stay on page
                if (file_exists(__DIR__ . '/products.php')) {
                    // Clear form data by redirecting
                    header('Location: products.php?success=1');
                    exit();
                } else {
                    // Stay on page and show success message
                    $success .= ' You can add another product or go back to the dashboard.';
                    // Clear POST data to prevent resubmission
                    $_POST = [];
                }
            } else {
                // Reload product data
                $stmt2 = $conn->prepare("SELECT * FROM products WHERE id = ?");
                $stmt2->bind_param("i", $product['id']);
                $stmt2->execute();
                $result = $stmt2->get_result();
                $product = $result->fetch_assoc();
                $stmt2->close();
            }
        } else {
            $error = 'Failed to save product: ' . htmlspecialchars($conn->error);
        }
        $stmt->close();
    } else {
        // If we have an error, make sure it's displayed
        if (empty($error)) {
            $error = 'Please check the form and try again.';
        }
    }
}

// Get sellers for dropdown
$sellers = $conn->query("SELECT id, name, shop_name FROM users WHERE role = 'seller' AND verified = 1")->fetch_all(MYSQLI_ASSOC);
?>
<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?php echo $isEdit ? 'Edit' : 'Add'; ?> Product — Admin Panel</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { font-family: system-ui, -apple-system, 'Segoe UI', Roboto, Arial; background: #f8f9fa; }
        .sidebar { min-height: 100vh; background: #343a40; }
        .sidebar .nav-link { color: #adb5bd; }
        .sidebar .nav-link:hover, .sidebar .nav-link.active { color: #fff; background: #495057; }
    </style>
</head>
<body>
    <div class="container-fluid">
        <div class="row">
            <!-- Sidebar -->
            <nav class="col-md-3 col-lg-2 sidebar p-3">
                <h4 class="text-white mb-4">Admin Panel</h4>
                <ul class="nav flex-column">
                    <li class="nav-item">
                        <a class="nav-link" href="index.php">Dashboard</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link active" href="products.php">Products</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="sellers.php">Sellers</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="orders.php">Orders</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="../index.php">View Site</a>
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
                    <div class="alert alert-danger alert-dismissible fade show" role="alert">
                        <strong>Error:</strong> <?php echo htmlspecialchars($error); ?>
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                <?php endif; ?>
                <?php if ($success): ?>
                    <div class="alert alert-success alert-dismissible fade show" role="alert">
                        <strong>Success:</strong> <?php echo htmlspecialchars($success); ?>
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                <?php endif; ?>
                <?php if (isset($_GET['success'])): ?>
                    <div class="alert alert-success alert-dismissible fade show" role="alert">
                        <strong>Success:</strong> Product added successfully!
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
                                <small class="form-text text-muted">If you upload a file above, it will override this path. Leave empty to use uploaded image.</small>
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

                            <div class="mb-3">
                                <label for="seller_id" class="form-label">Seller (optional)</label>
                                <select class="form-select" id="seller_id" name="seller_id">
                                    <option value="">Admin (No seller)</option>
                                    <?php foreach ($sellers as $seller): ?>
                                        <option value="<?php echo $seller['id']; ?>" <?php echo (isset($product['seller_id']) && $product['seller_id'] == $seller['id']) ? 'selected' : ''; ?>>
                                            <?php echo htmlspecialchars($seller['shop_name'] . ' - ' . $seller['name']); ?>
                                        </option>
                                    <?php endforeach; ?>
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
    <script>
        // Show success message and scroll to top
        <?php if ($success): ?>
            window.scrollTo({ top: 0, behavior: 'smooth' });
        <?php endif; ?>
        
        // Prevent form resubmission on refresh
        if (window.history.replaceState) {
            window.history.replaceState(null, null, window.location.href);
        }
        
        // Form submission feedback
        document.querySelector('form').addEventListener('submit', function(e) {
            const submitBtn = this.querySelector('button[type="submit"]');
            if (submitBtn) {
                submitBtn.disabled = true;
                submitBtn.innerHTML = '<span class="spinner-border spinner-border-sm" role="status"></span> Processing...';
            }
        });
    </script>
</body>
</html>

