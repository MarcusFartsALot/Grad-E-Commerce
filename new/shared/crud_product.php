<?php
include '../components/employees_sidebar.php';
include '../_base.php';
// Ensure only admins can access
if (!isset($_SESSION['user_id'])) {
   header("Location: login.php");
   exit();
}

// --- DELETE PRODUCT ---
if (isset($_POST['delete'])) {
   $id = filter_var($_POST['product_id'], FILTER_SANITIZE_NUMBER_INT);
   $admin_id = $_SESSION['user_id'];

   $check_product = $conn->prepare("SELECT * FROM `products` WHERE product_id = ?");
   $check_product->execute([$id]);

   if ($check_product->rowCount() > 0) {
      // Delete image file if exists 
      $product = $check_product->fetch(PDO::FETCH_ASSOC);
      if (!empty($product['product_image']) && file_exists('../images/' . $product['product_image'])) {
         unlink('../images/' . $product['product_image']);
      }

      // Log before delete
      $log_action = $conn->prepare("INSERT INTO `admin_actions` (user_id, action_type, description) VALUES (?, 'delete', ?)");
      $log_action->execute([$admin_id, 'Deleted product ID: ' . $id]);

      // Delete product
      $delete_product = $conn->prepare("DELETE FROM `products` WHERE product_id = ?");
      $delete_product->execute([$id]);

      echo "<script>alert('Product deleted successfully!'); window.location.href='crud_product.php';</script>";
      exit();
   } else {
      echo "<script>alert('Product not found!');</script>";
   }
}

// --- ADD PRODUCT ---
if (isset($_POST['add'])) {
   $admin_id = $_SESSION['user_id'];

   $name = filter_var($_POST['name'], FILTER_SANITIZE_STRING);
   $description = filter_var($_POST['description'], FILTER_SANITIZE_STRING);
   $price = filter_var($_POST['price'], FILTER_SANITIZE_NUMBER_FLOAT, FILTER_FLAG_ALLOW_FRACTION);
   $stock = filter_var($_POST['stock'], FILTER_SANITIZE_NUMBER_INT);
   $status = $_POST['status'] ?? 'active';

   // Handle image upload
   $image_name = $_FILES['product_image']['name'];
   $image_tmp_name = $_FILES['product_image']['tmp_name'];
   $image_folder = '../images/';
   $image_new_name = '';

   if (empty($name)) {
      $_err['fields'] = "All fields are required.";
   }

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
         // Insert product
         $add_product = $conn->prepare("INSERT INTO `products` (name, description, price, stock, status, product_image) VALUES (?, ?, ?, ?, ?, ?)");
         $add_product->execute([$name, $description, $price, $stock, $status, $image_new_name]);

         $product_id = $conn->lastInsertId();

         // Log action
         $log_action = $conn->prepare("INSERT INTO `admin_actions` (user_id, action_type, description) VALUES (?, 'add', ?)");
         $log_action->execute([$admin_id, 'Added new product ID: ' . $product_id]);

         echo "<script>alert('Product added successfully!'); window.location.href='crud_product.php';</script>";
         exit();
      } catch (PDOException $e) {
         $_err['db'] = "Database error: " . $e->getMessage();
      }
   }
}

// --- FETCH ALL PRODUCTS ---
$fetch_products = $conn->prepare("SELECT * FROM `products` ORDER BY created_at DESC");
$fetch_products->execute();
$products = $fetch_products->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="en">

<head>
   <meta charset="UTF-8">
   <title>Manage Products</title>
   <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.2.1/css/all.min.css">
   <link rel="stylesheet" href="../css/crud_product.css">
</head>

<body>
   <section class="home-section">
      <div class="product-header">
         <h3>Product List</h3>
         <button class="popup-trigger"><i class="fa-solid fa-plus"></i> Add Product</button>

         <!-- ADD PRODUCT POPUP -->
         <div id="popup-overlay" class="popup-overlay">
            <div class="product-form">
               <div class="product-container">
                  <form action="" method="POST" enctype="multipart/form-data" class="product_form">
                     <div class="close-container"><span class="close-btn">&times;</span></div>
                     <h2>Add Product</h2>
                     
                     <?php err('fields'); ?><br><br>

                     <div class="input-group">
                        <span class="icon"><i class="fa-solid fa-box"></i></span>
                        <input type="text" name="name" id="name" placeholder="Enter product name"><br><br>
                     </div>

                     <div class="input-group">
                        <span class="icon"><i class="fa-solid fa-file-lines"></i></span>
                        <input type="text" name="description" placeholder="Enter product description" maxlength="255">
                     </div>

                     <div class="input-group">
                        <span class="icon"><i class="fa-solid fa-dollar-sign"></i></span>
                        <input type="number" name="price" step="0.01" placeholder="Enter price" required>
                     </div>

                     <div class="input-group">
                        <span class="icon"><i class="fa-solid fa-cubes"></i></span>
                        <input type="number" name="stock" min="0" placeholder="Enter stock quantity" required>
                     </div>

                     <div class="input-group">
                        <span class="icon"><i class="fa-solid fa-image"></i></span>
                        <input type="file" name="product_image" accept="image/*" required>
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
               </div>
            </div>
         </div>
      </div>

      <!-- PRODUCT TABLE -->
      <table>
         <thead>
            <tr>
               <th>ID</th>
               <th>Image</th>
               <th>Name</th>
               <th>Description</th>
               <th>Price</th>
               <th>Stock</th>
               <th>Status</th>
               <th>Created At</th>
               <th>Update</th>
               <th>Delete</th>
            </tr>
         </thead>
         <tbody>
            <?php foreach ($products as $product): ?>
               <tr>
                  <td><?= $product['product_id']; ?></td>
                  <td>
                     <div class="image-container">
                        <?php if (!empty($product['product_image'])): ?>
                           <img src="../images/<?= htmlspecialchars($product['product_image']); ?>" alt="Product Image">
                        <?php else: ?>
                           <img src="../images/default.png" alt="No Image">
                        <?php endif; ?>
                     </div>
                  </td>
                  <td><?= htmlspecialchars($product['name']); ?></td>
                  <td><?= htmlspecialchars($product['description']); ?></td>
                  <td>$<?= htmlspecialchars(number_format($product['price'], 2)); ?></td>
                  <td><?= $product['stock']; ?></td>
                  <td><?= ucfirst($product['status']); ?></td>
                  <td><?= $product['created_at']; ?></td>
                  <td><a href="update_product.php?id=<?= $product['product_id']; ?>" class="btn edit">Update</a></td>
                  <td>
                     <form action="" method="POST">
                        <input type="hidden" name="product_id" value="<?= $product['product_id']; ?>">
                        <input type="submit" class="btn delete" name="delete" value="Delete"
                           onclick="return confirm('Are you sure you want to delete this product?');">
                     </form>
                  </td>
               </tr>
            <?php endforeach; ?>
         </tbody>
      </table>
   </section>

   <script src="../js/popup.js"></script>
   <?php if (!empty($_err)): ?>
      <script>
         document.addEventListener('DOMContentLoaded', function() {
            document.getElementById('popup-overlay').style.display = 'flex';
         });
      </script>
   <?php endif; ?>

</body>

</html>