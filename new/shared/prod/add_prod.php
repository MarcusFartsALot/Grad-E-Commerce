<?php
include '../../components/employees_sidebar.php';
include '../../_base.php';

// Ensure only admins can access
if (!isset($_SESSION['user_id'])) {
   header("Location: login.php");
   exit();
}


// --- ADD PRODUCT ---
if (isset($_POST['add'])) {
   $admin_id = $_SESSION['user_id'];

   $name = filter_var($_POST['name'], FILTER_SANITIZE_STRING);
   $categoryValue = filter_var($_POST['category'], FILTER_SANITIZE_STRING);
   $description = filter_var($_POST['description'], FILTER_SANITIZE_STRING);
   $price = filter_var($_POST['price'], FILTER_SANITIZE_NUMBER_FLOAT, FILTER_FLAG_ALLOW_FRACTION);
   $stock = filter_var($_POST['stock'], FILTER_SANITIZE_NUMBER_INT);
   $status = $_POST['status'] ?? 'active';

   // Handle image upload
   $image_name = $_FILES['product_image']['name'];
   $image_tmp_name = $_FILES['product_image']['tmp_name'];
   $image_folder = '../../images/';
   $image_new_name = '';

   // Validate required fields
   if (empty($name) || empty($price) || empty($stock) || empty($image_name)) {
      $_err['fields'] = "All fields except description are required.";
   }

   // Upload image
   if (!empty($image_name)) {
      $ext = pathinfo($image_name, PATHINFO_EXTENSION);
      $image_new_name = uniqid('prod_', true) . '.' . $ext;
      $target_file = $image_folder . $image_new_name;

      if (!file_exists($image_folder)) {
         mkdir($image_folder, 0777, true);
      }

      move_uploaded_file($image_tmp_name, $target_file);
   }

   if (empty($_err)) {
      try {
         $add_product = $conn->prepare("INSERT INTO `products` 
         (name, category, description, price, stock, status, product_image) VALUES (?, ?, ?, ?, ?, ?, ?)");

         $add_product->execute([$name, $categoryValue, $description, $price, $stock, $status, $image_new_name]);


         $product_id = $conn->lastInsertId();

         // Log action
         $log_action = $conn->prepare("INSERT INTO `admin_actions` (user_id, action_type, description) VALUES (?, 'add', ?)");
         $log_action->execute([$admin_id, 'Added new product ID: ' . $product_id]);

         echo "<script>alert('Product added successfully!'); window.location.href='productList.php';</script>";
         exit();
      } catch (PDOException $e) {
         $_err['db'] = "Database error: " . $e->getMessage();
      }
   }
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
   <meta charset="UTF-8">
   <title>Add Product</title>
   <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.2.1/css/all.min.css">
   <link rel="stylesheet" href="../../css/crud_product.css">
</head>

<body>
   <section class="home-section">

      <div class="product-container">
         <form action="" method="POST" enctype="multipart/form-data" class="product_form">
            <h2>Add Product</h2>

            <!-- Error Display -->
            <?php err('fields'); ?>
            <?php err('db'); ?>

            <div class="input-group">
               <span class="icon"><i class="fa-solid fa-box"></i></span>
               <input type="text" name="name" placeholder="Enter product name">
            </div>

            <div class="input-group">
               <label for="category">Category:</label>
               <select name="category" id="category" required>
                  <?php foreach ($category as $cat_value): ?>
                     <option value="<?= $cat_value; ?>"><?= $cat_value; ?></option>
                  <?php endforeach; ?>
               </select>
            </div>

            <div class="input-group">
               <span class="icon"><i class="fa-solid fa-file-lines"></i></span>
               <input type="text" name="description" placeholder="Enter product description (optional)" maxlength="255">
            </div>

            <div class="input-group">
               <span class="icon"><i class="fa-solid fa-dollar-sign"></i></span>
               <input type="number" name="price" step="0.01" placeholder="Enter price">
            </div>

            <div class="input-group">
               <span class="icon"><i class="fa-solid fa-cubes"></i></span>
               <input type="number" name="stock" min="0" placeholder="Enter stock quantity">
            </div>

            <div class="input-group">
               <span class="icon"><i class="fa-solid fa-image"></i></span>
               <input type="file" name="product_image" accept="image/*">
            </div>

            <div class="input-group">
               <label>Status:</label>
               <select name="status">
                  <option value="active">Active</option>
                  <option value="inactive">Inactive</option>
               </select>
            </div>

            <input type="submit" class="add-btn" name="add" value="Add Product">

         </form>

         <br>

         <a href="productList.php" style="text-decoration: none;color:white">
            <button class="popup-trigger" style="border-radius: 10px;background-color:black;width:10%">Back</button></a>
      </div>
   </section>

</body>

</html>