<?php
include '../../components/employees_sidebar.php';
include '../../_base.php';

// Ensure only admins can access
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$admin_id = $_SESSION['user_id'];
$product_id = $_GET['id'] ?? null;

if (!$product_id) {
    die("Product ID is required!");
}

// Fetch existing product
$product = $conn->prepare("SELECT * FROM `products` WHERE product_id = ?");
$product->execute([$product_id]);

if ($product->rowCount() == 0) {
    die("Product not found!");
}

$product_data = $product->fetch(PDO::FETCH_ASSOC);

// --- UPDATE PRODUCT ---
if (isset($_POST['update'])) {
    $name = $_POST['name'];
    $categoryValue = $_POST['category'];
    $description = $_POST['description'];
    $price = $_POST['price'];
    $stock = $_POST['stock'];
    $status = $_POST['status'] ?? 'active';

    // Check for new image upload
    $image_name = $_FILES['product_image']['name'];
    $image_tmp_name = $_FILES['product_image']['tmp_name'];
    $image_folder = '../../images/';
    $new_image_name = $product_data['product_image']; // Default use current image

    $errors = [];

    // Validate inputs
    if (empty($name) || empty($price) || empty($stock) || empty($categoryValue)) {
        $errors['fields'] = "All fields except description are required.";
    }

    // Handle new image upload if uploaded
    if (!empty($image_name)) {
        $ext = pathinfo($image_name, PATHINFO_EXTENSION);
        $new_image_name = uniqid('prod_', true) . '.' . $ext;
        $target_file = $image_folder . $new_image_name;

        if (!file_exists($image_folder)) {
            mkdir($image_folder, 0777, true);
        }

        move_uploaded_file($image_tmp_name, $target_file);

        // Optionally delete old image
        if (!empty($product_data['product_image']) && file_exists($image_folder . $product_data['product_image'])) {
            unlink($image_folder . $product_data['product_image']);
        }
    }

    // Update DB if no errors
    if (empty($errors)) {
        try {
            $update_query = $conn->prepare("UPDATE `products` SET 
                name = ?, category = ?, description = ?, price = ?, stock = ?, status = ?, product_image = ? 
                WHERE product_id = ?"
            );

            $update_query->execute([
                $name, $categoryValue, $description, $price, $stock, $status, $new_image_name, $product_id
            ]);

            // Log admin action
            $log = $conn->prepare("INSERT INTO `admin_actions` (user_id, action_type, description) VALUES (?, 'update', ?)");
            $log->execute([$admin_id, 'Updated product ID: ' . $product_id]);

            echo "<script>alert('Product updated successfully!'); window.location.href='productList.php';</script>";
            exit();
        } catch (PDOException $e) {
            $errors['db'] = "Database error: " . $e->getMessage();
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Update Product</title>

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.2.1/css/all.min.css">
    <link rel="stylesheet" href="../../css/crud_product.css">
</head>

<body>
    <section class="home-section">

        <div class="product-container">
            <form action="" method="POST" enctype="multipart/form-data" class="product_form">
                <h2>Update Product</h2>

                <!-- Error Display -->
                <?php if (!empty($errors['fields'])) echo "<p class='error'>{$errors['fields']}</p>"; ?>
                <?php if (!empty($errors['db'])) echo "<p class='error'>{$errors['db']}</p>"; ?>

                <div class="input-group">
                    <span class="icon"><i class="fa-solid fa-box"></i></span>
                    <input type="text" name="name" value="<?= htmlspecialchars($product_data['name']) ?>" placeholder="Enter product name">
                </div>

                <div class="input-group">
                    <label for="category">Category:</label>
                    <select name="category" id="category" required>
                        <?php foreach ($category as $cat_value): ?>
                            <option value="<?= $cat_value; ?>" <?= $product_data['category'] == $cat_value ? 'selected' : '' ?>>
                                <?= $cat_value; ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div class="input-group">
                    <span class="icon"><i class="fa-solid fa-file-lines"></i></span>
                    <input type="text" name="description" value="<?= htmlspecialchars($product_data['description']) ?>" placeholder="Enter product description" maxlength="255">
                </div>

                <div class="input-group">
                    <span class="icon"><i class="fa-solid fa-dollar-sign"></i></span>
                    <input type="number" name="price" step="0.01" value="<?= htmlspecialchars($product_data['price']) ?>" placeholder="Enter price">
                </div>

                <div class="input-group">
                    <span class="icon"><i class="fa-solid fa-cubes"></i></span>
                    <input type="number" name="stock" min="0" value="<?= htmlspecialchars($product_data['stock']) ?>" placeholder="Enter stock quantity">
                </div>

                <div class="input-group">
                    <label>Current Image:</label><br>
                    <?php if ($product_data['product_image']): ?>
                        <img src="../../images/<?= $product_data['product_image']; ?>" width="80">
                    <?php else: ?>
                        <p>No image</p>
                    <?php endif; ?>
                </div>

                <div class="input-group">
                    <span class="icon"><i class="fa-solid fa-image"></i></span>
                    <input type="file" name="product_image" accept="image/*">
                </div>

                <div class="input-group">
                    <label>Status:</label>
                    <select name="status">
                        <option value="active" <?= $product_data['status'] === 'active' ? 'selected' : '' ?>>Active</option>
                        <option value="inactive" <?= $product_data['status'] === 'inactive' ? 'selected' : '' ?>>Inactive</option>
                    </select>
                </div>

                <input type="submit" class="add-btn" name="update" value="Update Product">
            </form>

            <br>

            <a href="productList.php" style="text-decoration: none;color:white">
                <button class="popup-trigger" style="border-radius: 10px;background-color:black;width:10%">Back</button>
            </a>
        </div>
    </section>
</body>
</html>
