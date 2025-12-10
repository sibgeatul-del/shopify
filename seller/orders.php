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

// Handle status update
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['update_status'])) {
    $orderId = (int)$_POST['order_id'];
    $newStatus = $_POST['status'];
    
    // Verify order contains products from this seller
    $check = $conn->prepare("SELECT DISTINCT o.id FROM orders o
        JOIN order_items oi ON o.id = oi.order_id
        JOIN products p ON oi.product_id = p.id
        WHERE o.id = ? AND p.seller_id = ?");
    $check->bind_param("ii", $orderId, $sellerId);
    $check->execute();
    $result = $check->get_result();
    
    if ($result->num_rows > 0) {
        $allowedStatuses = ['pending', 'processing', 'delivered'];
        if (in_array($newStatus, $allowedStatuses)) {
            $stmt = $conn->prepare("UPDATE orders SET status = ? WHERE id = ?");
            $stmt->bind_param("si", $newStatus, $orderId);
            if ($stmt->execute()) {
                $success = 'Order status updated successfully.';
            } else {
                $error = 'Failed to update order status.';
            }
            $stmt->close();
        } else {
            $error = 'Invalid status.';
        }
    } else {
        $error = 'Order not found or you do not have permission to update it.';
    }
    $check->close();
}

// Get order details if viewing single order
$orderDetail = null;
if (isset($_GET['id'])) {
    $orderId = (int)$_GET['id'];
    $stmt = $conn->prepare("SELECT DISTINCT o.* FROM orders o
        JOIN order_items oi ON o.id = oi.order_id
        JOIN products p ON oi.product_id = p.id
        WHERE o.id = ? AND p.seller_id = ?");
    $stmt->bind_param("ii", $orderId, $sellerId);
    $stmt->execute();
    $result = $stmt->get_result();
    $orderDetail = $result->fetch_assoc();
    $stmt->close();
    
    if ($orderDetail) {
        // Get order items for this seller
        $items = $conn->prepare("SELECT oi.*, p.title, p.image_path FROM order_items oi
            JOIN products p ON oi.product_id = p.id
            WHERE oi.order_id = ? AND p.seller_id = ?");
        $items->bind_param("ii", $orderId, $sellerId);
        $items->execute();
        $orderItems = $items->get_result()->fetch_all(MYSQLI_ASSOC);
        $items->close();
    }
}

// Get all orders for this seller
$orders = $conn->query("SELECT DISTINCT o.*, 
    GROUP_CONCAT(DISTINCT p.title SEPARATOR ', ') as products,
    SUM(oi.price * oi.quantity) as seller_total
    FROM orders o
    JOIN order_items oi ON o.id = oi.order_id
    JOIN products p ON oi.product_id = p.id
    WHERE p.seller_id = $sellerId
    GROUP BY o.id
    ORDER BY o.created_at DESC")->fetch_all(MYSQLI_ASSOC);
?>
<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?php echo $orderDetail ? 'Order Details' : 'Orders'; ?> — Seller Portal</title>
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
                        <a class="nav-link" href="products.php">My Products</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link active" href="orders.php">Orders</a>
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

                <?php if ($orderDetail): ?>
                    <!-- Order Detail View -->
                    <div class="d-flex justify-content-between align-items-center mb-4">
                        <h2>Order #<?php echo htmlspecialchars($orderDetail['order_number']); ?></h2>
                        <a href="orders.php" class="btn btn-secondary">← Back to Orders</a>
                    </div>

                    <div class="row">
                        <div class="col-md-8">
                            <div class="card mb-4">
                                <div class="card-header">
                                    <h5 class="mb-0">Order Items</h5>
                                </div>
                                <div class="card-body">
                                    <div class="table-responsive">
                                        <table class="table">
                                            <thead>
                                                <tr>
                                                    <th>Product</th>
                                                    <th>Quantity</th>
                                                    <th>Price</th>
                                                    <th>Total</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <?php 
                                                $subtotal = 0;
                                                foreach ($orderItems as $item): 
                                                    $itemTotal = $item['price'] * $item['quantity'];
                                                    $subtotal += $itemTotal;
                                                ?>
                                                <tr>
                                                    <td>
                                                        <div class="d-flex align-items-center">
                                                            <?php if ($item['image_path']): ?>
                                                            <img src="../../<?php echo htmlspecialchars($item['image_path']); ?>" alt="" style="width: 50px; height: 50px; object-fit: cover; border-radius: 4px; margin-right: 10px;">
                                                            <?php endif; ?>
                                                            <span><?php echo htmlspecialchars($item['title']); ?></span>
                                                        </div>
                                                    </td>
                                                    <td><?php echo $item['quantity']; ?></td>
                                                    <td>$<?php echo number_format($item['price'], 2); ?></td>
                                                    <td>$<?php echo number_format($itemTotal, 2); ?></td>
                                                </tr>
                                                <?php endforeach; ?>
                                            </tbody>
                                            <tfoot>
                                                <tr>
                                                    <th colspan="3">Subtotal</th>
                                                    <th>$<?php echo number_format($subtotal, 2); ?></th>
                                                </tr>
                                            </tfoot>
                                        </table>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="card mb-4">
                                <div class="card-header">
                                    <h5 class="mb-0">Order Status</h5>
                                </div>
                                <div class="card-body">
                                    <p class="mb-3">
                                        <strong>Current Status:</strong><br>
                                        <span class="badge bg-<?php 
                                            echo $orderDetail['status'] === 'delivered' ? 'success' : 
                                                ($orderDetail['status'] === 'processing' ? 'warning' : 'secondary'); 
                                        ?> fs-6">
                                            <?php echo ucfirst($orderDetail['status']); ?>
                                        </span>
                                    </p>
                                    
                                    <?php if ($orderDetail['status'] !== 'delivered'): ?>
                                    <form method="POST">
                                        <input type="hidden" name="order_id" value="<?php echo $orderDetail['id']; ?>">
                                        <div class="mb-3">
                                            <label for="status" class="form-label">Update Status</label>
                                            <select name="status" id="status" class="form-select" required>
                                                <option value="pending" <?php echo $orderDetail['status'] === 'pending' ? 'selected' : ''; ?>>Pending</option>
                                                <option value="processing" <?php echo $orderDetail['status'] === 'processing' ? 'selected' : ''; ?>>Processing</option>
                                                <option value="delivered" <?php echo $orderDetail['status'] === 'delivered' ? 'selected' : ''; ?>>Delivered</option>
                                            </select>
                                        </div>
                                        <button type="submit" name="update_status" class="btn btn-primary w-100">Update Status</button>
                                    </form>
                                    <?php else: ?>
                                    <p class="text-muted small">This order has been delivered.</p>
                                    <?php endif; ?>
                                </div>
                            </div>

                            <div class="card">
                                <div class="card-header">
                                    <h5 class="mb-0">Shipping Information</h5>
                                </div>
                                <div class="card-body">
                                    <p class="mb-2"><strong>Name:</strong><br><?php echo htmlspecialchars($orderDetail['shipping_name']); ?></p>
                                    <p class="mb-2"><strong>Email:</strong><br><?php echo htmlspecialchars($orderDetail['shipping_email']); ?></p>
                                    <p class="mb-2"><strong>Address:</strong><br><?php echo htmlspecialchars($orderDetail['shipping_address']); ?></p>
                                    <p class="mb-2"><strong>City:</strong><br><?php echo htmlspecialchars($orderDetail['shipping_city']); ?></p>
                                    <p class="mb-0"><strong>Country:</strong><br><?php echo htmlspecialchars($orderDetail['shipping_country']); ?></p>
                                </div>
                            </div>
                        </div>
                    </div>
                <?php else: ?>
                    <!-- Orders List View -->
                    <div class="d-flex justify-content-between align-items-center mb-4">
                        <h2>Orders</h2>
                    </div>

                    <?php if (count($orders) > 0): ?>
                    <div class="card">
                        <div class="card-body">
                            <div class="table-responsive">
                                <table class="table table-hover">
                                    <thead>
                                        <tr>
                                            <th>Order #</th>
                                            <th>Products</th>
                                            <th>Total</th>
                                            <th>Status</th>
                                            <th>Date</th>
                                            <th>Action</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php foreach ($orders as $order): ?>
                                        <tr>
                                            <td><?php echo htmlspecialchars($order['order_number']); ?></td>
                                            <td><?php echo htmlspecialchars(substr($order['products'], 0, 50)) . (strlen($order['products']) > 50 ? '...' : ''); ?></td>
                                            <td>$<?php echo number_format($order['seller_total'], 2); ?></td>
                                            <td>
                                                <span class="badge bg-<?php 
                                                    echo $order['status'] === 'delivered' ? 'success' : 
                                                        ($order['status'] === 'processing' ? 'warning' : 'secondary'); 
                                                ?>">
                                                    <?php echo ucfirst($order['status']); ?>
                                                </span>
                                            </td>
                                            <td><?php echo date('M d, Y', strtotime($order['created_at'])); ?></td>
                                            <td><a href="?id=<?php echo $order['id']; ?>" class="btn btn-sm btn-outline-primary">View</a></td>
                                        </tr>
                                        <?php endforeach; ?>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                    <?php else: ?>
                    <div class="card">
                        <div class="card-body text-center py-5">
                            <p class="text-muted">No orders yet.</p>
                        </div>
                    </div>
                    <?php endif; ?>
                <?php endif; ?>
            </main>
        </div>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>

