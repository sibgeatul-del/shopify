<?php
// Debug script to test form submission
ini_set('display_errors', 1);
error_reporting(E_ALL);

echo "<h2>Form Submission Debug</h2>";
echo "<pre>";
echo "REQUEST_METHOD: " . $_SERVER['REQUEST_METHOD'] . "\n";
echo "POST data:\n";
print_r($_POST);
echo "\nFILES data:\n";
print_r($_FILES);
echo "</pre>";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    echo "<h3>✅ Form was submitted!</h3>";
    echo "<p>Title: " . htmlspecialchars($_POST['title'] ?? 'NOT SET') . "</p>";
    echo "<p>Price: " . htmlspecialchars($_POST['price'] ?? 'NOT SET') . "</p>";
    
    if (isset($_FILES['product_image'])) {
        echo "<p>File uploaded: " . ($_FILES['product_image']['name'] ?? 'NO FILE') . "</p>";
        echo "<p>File error code: " . ($_FILES['product_image']['error'] ?? 'NO ERROR CODE') . "</p>";
    }
} else {
    echo "<h3>⚠️ No POST data received</h3>";
}
?>

<form method="POST" enctype="multipart/form-data">
    <input type="text" name="title" placeholder="Title" required><br><br>
    <input type="number" name="price" placeholder="Price" step="0.01" required><br><br>
    <input type="file" name="product_image"><br><br>
    <button type="submit">Test Submit</button>
</form>

