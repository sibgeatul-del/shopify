<?php
// Authentication helper functions
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

require_once __DIR__ . '/database.php';

// Check if user is logged in
function isLoggedIn() {
    return isset($_SESSION['user_id']) && isset($_SESSION['user_role']);
}

// Check if user is admin
function isAdmin() {
    return isLoggedIn() && $_SESSION['user_role'] === 'admin';
}

// Check if user is seller
function isSeller() {
    return isLoggedIn() && $_SESSION['user_role'] === 'seller';
}

// Check if user is buyer
function isBuyer() {
    return isLoggedIn() && $_SESSION['user_role'] === 'buyer';
}

// Get current user data
function getCurrentUser() {
    if (!isLoggedIn()) {
        return null;
    }
    
    $conn = getDBConnection();
    $stmt = $conn->prepare("SELECT id, name, email, role, shop_name, verified FROM users WHERE id = ?");
    $stmt->bind_param("i", $_SESSION['user_id']);
    $stmt->execute();
    $result = $stmt->get_result();
    $user = $result->fetch_assoc();
    $stmt->close();
    
    return $user;
}

// Login user
function loginUser($email, $password) {
    $conn = getDBConnection();
    $stmt = $conn->prepare("SELECT id, name, email, password, role, verified FROM users WHERE email = ?");
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $result = $stmt->get_result();
    $user = $result->fetch_assoc();
    $stmt->close();
    
    if ($user && password_verify($password, $user['password'])) {
        $_SESSION['user_id'] = $user['id'];
        $_SESSION['user_name'] = $user['name'];
        $_SESSION['user_email'] = $user['email'];
        $_SESSION['user_role'] = $user['role'];
        return $user;
    }
    
    return false;
}

// Logout user
function logoutUser() {
    session_unset();
    session_destroy();
    
    // Clear remember me cookies
    if (isset($_COOKIE['remember_email'])) {
        setcookie('remember_email', '', time() - 3600, '/');
    }
    if (isset($_COOKIE['remember_user_type'])) {
        setcookie('remember_user_type', '', time() - 3600, '/');
    }
}

// Register new user
function registerUser($data) {
    $conn = getDBConnection();
    
    // Check if email exists
    $stmt = $conn->prepare("SELECT id FROM users WHERE email = ?");
    $stmt->bind_param("s", $data['email']);
    $stmt->execute();
    $result = $stmt->get_result();
    if ($result->num_rows > 0) {
        $stmt->close();
        return ['success' => false, 'message' => 'Email already exists'];
    }
    $stmt->close();
    
    // Hash password
    $hashedPassword = password_hash($data['password'], PASSWORD_DEFAULT);
    
    // Insert user
    if ($data['role'] === 'seller') {
        $stmt = $conn->prepare("INSERT INTO users (name, email, password, phone, role, shop_name, category, verified) VALUES (?, ?, ?, ?, 'seller', ?, ?, ?)");
        $verified = 0; // Sellers need admin verification
        $stmt->bind_param("ssssssi", $data['name'], $data['email'], $hashedPassword, $data['phone'], $data['shop_name'], $data['category'], $verified);
    } else {
        $stmt = $conn->prepare("INSERT INTO users (name, email, password, phone, role, verified) VALUES (?, ?, ?, ?, 'buyer', 1)");
        $stmt->bind_param("ssss", $data['name'], $data['email'], $hashedPassword, $data['phone']);
    }
    
    if ($stmt->execute()) {
        $userId = $conn->insert_id;
        $stmt->close();
        return ['success' => true, 'user_id' => $userId];
    } else {
        $stmt->close();
        return ['success' => false, 'message' => 'Registration failed'];
    }
}

// Require login
function requireLogin() {
    if (!isLoggedIn()) {
        header('Location: /loginBuyer/login_buyer.php');
        exit();
    }
}

// Require admin
function requireAdmin() {
    if (!isAdmin()) {
        header('Location: /index.php');
        exit();
    }
}

// Require seller
function requireSeller() {
    if (!isSeller()) {
        header('Location: /index.php');
        exit();
    }
}
?>

