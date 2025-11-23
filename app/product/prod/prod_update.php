<?php
include '../../user/employees_sidebar.php';

// Ensure only admins can access
if (!isset($_SESSION['user_id'])) {
    header("Location: login_form.php");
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

    $_err = [];

    // Validate inputs
    if (empty($name) || empty($price) || empty($stock) || empty($categoryValue)) {
        $_err['fields'] = "All fields except description are required.";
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
    if (empty($_err)) {
        try {
            $update_query = $conn->prepare("UPDATE `products` SET 
                name = ?, category = ?, description = ?, price = ?, stock = ?, status = ?, product_image = ? 
                WHERE product_id = ?"
            );

            $update_query->execute([
                $name,
                $categoryValue,
                $description,
                $price,
                $stock,
                $status,
                $new_image_name,
                $product_id
            ]);

            // Log admin action
            $log = $conn->prepare("INSERT INTO `admin_actions` (user_id, action_type, description) VALUES (?, 'update', ?)");
            $log->execute([$admin_id, 'Updated product ID: ' . $product_id]);

            temp('info', "Product '$product_id' updated successfully");
            redirect('productList.php');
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
    <link rel="stylesheet" href="<?= BASE_URL ?>css/edit_profile.css">
</head>

<body>
    <section class="home-section">
        <div class="product-container">
            <form id="editProfileForm" action="" method="POST" enctype="multipart/form-data" class="admin_form">
                <div class="profile-header">
                    <h3>Update Product</h3>
                    <div>
                        <a href="productList.php" style="text-decoration:none;">
                            <button type="button" class="save-trigger" style="background-color:#333;color:#fff;">
                                Back
                            </button>
                        </a>
                        <button type="submit" name="update" class="save-trigger">Update</button>
                    </div>
                </div>

                <!-- Error Display -->
                <?php err('fields'); ?>
                <?php err('db'); ?>

                <div class="form-group">
                    <label>PRODUCT NAME</label>
                    <div class="input-group">
                        <?php html_text('name', "placeholder='Enter product name' required maxlength='100'", $product_data['name']); ?>
                    </div>
                </div>

                <div class="form-group">
                    <label>CATEGORY</label>
                    <div class="input-group">
                        <?php
                        $gcategory = [
                            "Flowers" => "Flowers",
                            "GraduationGown" => "GraduationGown",
                            "GraduationScroll" => "GraduationScroll",
                            "Dolls" => "Dolls",
                            "Hats" => "Hats"
                        ];
                        html_select('category', $gcategory, $product_data['category'], "required");
                        ?>
                    </div>
                </div>

                <div class="form-group">
                    <label>DESCRIPTION</label>
                    <div class="input-group">
                        <?php html_text('description', "placeholder='Enter product description' required maxlength='255'", $product_data['description']); ?>
                    </div>
                </div>

                <div class="form-group">
                    <label>PRICE</label>
                    <div class="input-group">
                        <?php html_text('price', "type='number' step='0.01' placeholder='Enter price' required", $product_data['price']); ?>
                    </div>
                </div>

                <div class="form-group">
                    <label>STOCK QUANTITY</label>
                    <div class="input-group">
                        <?php html_text('stock', "type='number' min='0' placeholder='Enter stock quantity' required", $product_data['stock']); ?>
                    </div>
                </div>

                <div class="form-group">
                    <label>CURRENT PROFILE IMAGE</label>
                    <div class="image-container">
                        <?php if ($product_data['product_image']): ?>
                            <img src="<?= BASE_URL ?>images/<?= htmlspecialchars($product_data['product_image']); ?>"
                                width="80">
                        <?php else: ?>
                            <p>No image</p>
                        <?php endif; ?>
                    </div>
                </div>

                <div class="form-group">
                    <label>PROFILE IMAGE</label>
                    <div class="input-group">
                        <?php html_file('product_image', 'image/*'); ?>
                    </div>
                </div>

                <div class="form-group">
                    <label>STATUS</label>
                    <div class="input-group">
                        <?php
                        $statuses = [
                            'active' => 'Active',
                            'inactive' => 'Inactive'
                        ];
                        // Pre-fill with current status
                        $GLOBALS['status'] = $product_data['status'];
                        html_select('status', $statuses, null, "required");
                        ?>
                    </div>
                </div>
            </form>
        </div>
    </section>
</body>

</html>