<?php

require_once 'config/Database.php';

$categoryId = "";
$product_name = "";
$description = "";
$price = "";
$image = "";
$target = "";
$message = "";

if (isset($_POST['submit'])) {

    // Get form data
    $categoryId = $_POST['categoryId'];
    $product_name = $_POST['product_name'];
    $description = $_POST['description'];
    $price = $_POST['price'];

    // Check uploaded file
    if (isset($_FILES['images']) && $_FILES['images']['error'] === UPLOAD_ERR_OK) {

        // Upload directory
        $upload_dir = __DIR__ . "/uploads/";

        // Create uploads folder if it doesn't exist
        if (!is_dir($upload_dir)) {
            mkdir($upload_dir, 0777, true);
        }

        // Get original filename
        $file_name = basename($_FILES['images']['name']);

        // Get temporary filename
        $tmp_name = $_FILES['images']['tmp_name'];

        // Generate unique filename
        $image = time() . "_" . $file_name;

        // Full upload path
        $target = $upload_dir . $image;

        // Validate image
        $check_image = getimagesize($tmp_name);

        if ($check_image !== false) {

            // Upload image
            if (move_uploaded_file($tmp_name, $target)) {

                // Insert product into database
                $sql = "INSERT INTO product
                        (category_id, product_name, descriptions, price, image)
                        VALUES (?, ?, ?, ?, ?)";

                $stmt = mysqli_prepare($conn, $sql);

                mysqli_stmt_bind_param(
                    $stmt,
                    "issds",
                    $categoryId,
                    $product_name,
                    $description,
                    $price,
                    $image
                );

                if (mysqli_stmt_execute($stmt)) {

                    header("Location: index.php");
                    exit();

                } else {

                    echo "Database Error: " . mysqli_error($conn);

                    // Remove uploaded image if database insert fails
                    unlink($target);
                }

                mysqli_stmt_close($stmt);

            } else {

                $message = "Sorry, there was an error uploading your file.";
            }

        } else {

            $message = "Please upload a valid image file.";
        }

    } else {

        $message = "Please select an image to upload.";
    }
}

?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">

    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Create Product</title>
</head>

<body>

    <h2>Create New Product</h2>

    <?php if (!empty($message)): ?>

        <p style="color:red;">
            <?php echo htmlspecialchars($message); ?>
        </p>

    <?php endif; ?>

    <form method="POST" enctype="multipart/form-data">

        <label>Category ID</label>
        <input type="number" name="categoryId" required>

        <br><br>

        <label>Product Name</label>
        <input type="text" name="product_name" required>

        <br><br>

        <label>Description</label>
        <input type="text" name="description" required>

        <br><br>

        <label>Price</label>
        <input type="number" step="0.01" name="price" required>

        <br><br>

        <label>Image</label>
        <input type="file" name="images" accept="image/*" required>

        <br><br>

        <input type="submit" name="submit" value="Save Product">

        <a href="index.php">Back</a>

    </form>

</body>

</html>