
<?php
require_once 'config/Database.php';

$message = "";

// Get product ID
if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    die("Invalid Product ID");
}

$id = (int) $_GET['id'];

// Get existing product
$sql = "SELECT * FROM product WHERE id = ?";
$stmt = mysqli_prepare($conn, $sql);
mysqli_stmt_bind_param($stmt, "i", $id);
mysqli_stmt_execute($stmt);

$result = mysqli_stmt_get_result($stmt);
$product = mysqli_fetch_assoc($result);

if (!$product) {
    die("Product not found!");
}

// Update product
if (isset($_POST['submit'])) {

    $categoryId = $_POST['categoryId'];
    $product_name = $_POST['product_name'];
    $description = $_POST['description'];
    $price = $_POST['price'];

    // Keep old image
    $image = $product['image'];

    // Check whether a new image was uploaded
    if (isset($_FILES['images']) &&
        $_FILES['images']['error'] === UPLOAD_ERR_OK) {

        $tmp_name = $_FILES['images']['tmp_name'];

        // Validate image
        $check_image = getimagesize($tmp_name);

        if ($check_image === false) {
            die("Invalid image file!");
        }

        // Create uploads directory
        $upload_dir = __DIR__ . "/uploads/";

        if (!is_dir($upload_dir)) {
            mkdir($upload_dir, 0777, true);
        }

        // Generate unique filename
        $extension = strtolower(
            pathinfo($_FILES['images']['name'], PATHINFO_EXTENSION)
        );

        $allowed = ['jpg', 'jpeg', 'png', 'gif', 'webp'];

        if (!in_array($extension, $allowed, true)) {
            die("Only JPG, PNG, GIF and WEBP images are allowed.");
        }

        $new_image = uniqid('product_', true) . '.' . $extension;

        $target = $upload_dir . $new_image;

        if (move_uploaded_file($tmp_name, $target)) {

            // Delete old image
            $old_image_path = $upload_dir . $product['image'];

            if (!empty($product['image']) &&
                is_file($old_image_path)) {
                unlink($old_image_path);
            }

            $image = $new_image;

        } else {
            die("Image upload failed!");
        }
    }

    // Update database
    $sql = "UPDATE product SET
            category_id = ?,
            product_name = ?,
            descriptions = ?,
            price = ?,
            image = ?
            WHERE id = ?";

    $stmt = mysqli_prepare($conn, $sql);

    mysqli_stmt_bind_param(
        $stmt,
        "issdsi",
        $categoryId,
        $product_name,
        $description,
        $price,
        $image,
        $id
    );

    if (mysqli_stmt_execute($stmt)) {

        header("Location: index.php");
        exit();

    } else {
        $message = "Update Error: " . mysqli_error($conn);
    }
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Product</title>
</head>

<body>

<h2>Edit Product</h2>

<?php if (!empty($message)): ?>
    <p style="color:red;">
        <?php echo htmlspecialchars($message); ?>
    </p>
<?php endif; ?>

<form method="POST" enctype="multipart/form-data">

    <label>Category ID</label>
    <input type="number" name="categoryId"
        value="<?php echo htmlspecialchars($product['category_id']); ?>"
        required>

    <br><br>

    <label>Product Name</label>
    <input type="text" name="product_name"
        value="<?php echo htmlspecialchars($product['product_name']); ?>"
        required>

    <br><br>

    <label>Description</label>
    <input type="text" name="description"
        value="<?php echo htmlspecialchars($product['descriptions']); ?>"
        required>

    <br><br>

    <label>Price</label>
    <input type="number" step="0.01" name="price"
        value="<?php echo htmlspecialchars($product['price']); ?>"
        required>

    <br><br>

    <label>Current Image</label>
    <br>

    <?php if (!empty($product['image'])): ?>
        <img src="uploads/<?php echo htmlspecialchars($product['image']); ?>"
             width="120" alt="Product Image">
    <?php endif; ?>

    <br><br>

    <label>Upload New Image</label>
    <input type="file" name="images" accept="image/*">

    <br><br>

    <button type="submit" name="submit">
        Update Product
    </button>

    <a href="index.php">Back</a>

</form>
</body>
</html>
