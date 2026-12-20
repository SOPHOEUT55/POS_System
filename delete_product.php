<?php

require_once 'config/Database.php';

// Check product ID
if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    die("Invalid Product ID");
}

$id = (int) $_GET['id'];

// Get product image
$sql = "SELECT image FROM product WHERE id = ?";

$stmt = mysqli_prepare($conn, $sql);

mysqli_stmt_bind_param($stmt, "i", $id);

mysqli_stmt_execute($stmt);

$result = mysqli_stmt_get_result($stmt);

$product = mysqli_fetch_assoc($result);

if (!$product) {
    die("Product not found!");
}

// Delete product from database
$sql = "DELETE FROM product WHERE id = ?";

$stmt = mysqli_prepare($conn, $sql);

mysqli_stmt_bind_param($stmt, "i", $id);

if (mysqli_stmt_execute($stmt)) {

    // Delete associated image
    $image_path = __DIR__ . "/uploads/" . basename($product['image']);

    if (!empty($product['image']) && is_file($image_path)) {
        unlink($image_path);
    }

    header("Location: index.php");
    exit();

} else {

    echo "Delete Error: " . mysqli_error($conn);

}
?>
