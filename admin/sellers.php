<?php
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../config/auth.php';

requireAdmin();

$conn = getDBConnection();
$error = '';
$success = '';

// Handle verify
if (isset($_GET['verify'])) {
    $id = (int)$_GET['verify'];
    $stmt = $conn->prepare("UPDATE users SET verified = 1 WHERE id = ? AND role = 'seller'");
    $stmt->bind_param("i", $id);
    if ($stmt->execute()) {
        $success = 'Seller verified successfully.';
    } else {
        $error = 'Failed to verify seller.';
    }
    $stmt->close();
}

// Handle reject/delete
if (isset($_GET['reject'])) {
    $id = (int)$_GET['reject'];
    $stmt = $conn->prepare("DELETE FROM users WHERE id = ? AND role = 'seller' AND verified = 0");
    $stmt->bind_param("i", $id);
    if ($stmt->execute()) {
        $success = 'Seller rejected and removed.';
    } else {
        $error = 'Failed to reject seller.';
    }
    $stmt->close();
}

// Get all sellers
$sellers = $conn->query("SELECT * FROM users WHERE role = 'seller' ORDER BY verified ASC, created_at DESC")->fetch_all(MYSQLI_ASSOC);
?>
<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Sellers — Admin Panel</title>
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
                        <a class="nav-link" href="products.php">Products</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link active" href="sellers.php">Sellers</a>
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
                <h2>Sellers</h2>

                <?php if ($error): ?>
                    <div class="alert alert-danger"><?php echo htmlspecialchars($error); ?></div>
                <?php endif; ?>
                <?php if ($success): ?>
                    <div class="alert alert-success"><?php echo htmlspecialchars($success); ?></div>
                <?php endif; ?>

                <div class="card">
                    <div class="card-body">
                        <?php if (empty($sellers)): ?>
                            <p class="text-muted">No sellers found.</p>
                        <?php else: ?>
                            <div class="table-responsive">
                                <table class="table table-hover">
                                    <thead>
                                        <tr>
                                            <th>ID</th>
                                            <th>Shop Name</th>
                                            <th>Owner</th>
                                            <th>Email</th>
                                            <th>Phone</th>
                                            <th>Category</th>
                                            <th>Status</th>
                                            <th>Registered</th>
                                            <th>Actions</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php foreach ($sellers as $seller): ?>
                                            <tr>
                                                <td><?php echo $seller['id']; ?></td>
                                                <td><?php echo htmlspecialchars($seller['shop_name']); ?></td>
                                                <td><?php echo htmlspecialchars($seller['name']); ?></td>
                                                <td><?php echo htmlspecialchars($seller['email']); ?></td>
                                                <td><?php echo htmlspecialchars($seller['phone'] ?: '-'); ?></td>
                                                <td><?php echo htmlspecialchars($seller['category'] ?: '-'); ?></td>
                                                <td>
                                                    <?php if ($seller['verified']): ?>
                                                        <span class="badge bg-success">Verified</span>
                                                    <?php else: ?>
                                                        <span class="badge bg-warning">Pending</span>
                                                    <?php endif; ?>
                                                </td>
                                                <td><?php echo date('M d, Y', strtotime($seller['created_at'])); ?></td>
                                                <td>
                                                    <?php if (!$seller['verified']): ?>
                                                        <a href="sellers.php?verify=<?php echo $seller['id']; ?>" class="btn btn-sm btn-success">Verify</a>
                                                        <a href="sellers.php?reject=<?php echo $seller['id']; ?>" class="btn btn-sm btn-danger" onclick="return confirm('Are you sure you want to reject this seller?')">Reject</a>
                                                    <?php else: ?>
                                                        <span class="text-muted">Verified</span>
                                                    <?php endif; ?>
                                                </td>
                                            </tr>
                                        <?php endforeach; ?>
                                    </tbody>
                                </table>
                            </div>
                        <?php endif; ?>
                    </div>
                </div>
            </main>
        </div>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>

