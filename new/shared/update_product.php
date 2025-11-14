<?php
include 'components/admin_session.php';
include 'components/connect.php';

// Ensure $product is initialized
$product = null;

if (isset($_GET['id'])) {
   $id = filter_var($_GET['id'], FILTER_SANITIZE_STRING);

   // Fetch product details
   $fetch_product = $conn->prepare("SELECT * FROM `products` WHERE prodID = ?");
   $fetch_product->execute([$id]);
   $product = $fetch_product->fetch(PDO::FETCH_ASSOC);

}

// If no product found, stop execution and redirect
if (!$product) {
   echo "<script>alert('Product not found!'); window.location.href='crud_product.php';</script>";
   exit;
}

// Handle update
if (isset($_POST['update'])) {
   $id = $_POST['product_id'];
   $name = $_POST['name'];
   $description = $_POST['description'];
   $price = $_POST['price'];

   // Update query
   $update_product = $conn->prepare("UPDATE `products` SET name = ?, description = ?, price = ? WHERE prodID = ?");
   $update_product->execute([$name, $description, $price, $id]);

   // Handle image update
   if (!empty($_FILES['image']['name'])) {
      $image_name = $_FILES['image']['name'];
      $image_tmp = $_FILES['image']['tmp_name'];
      $image_path = 'images/' . $image_name;

      // Move new image
      move_uploaded_file($image_tmp, $image_path);

      // Update image in database
      $update_image = $conn->prepare("UPDATE `products` SET image = ? WHERE prodID = ?");
      $update_image->execute([$image_name, $id]);
   }

   $admin_id = $_SESSION['user_id'];
   $log_action = $conn->prepare("INSERT INTO `admin_product_actions` (adminID, prodID, action) VALUES (?, ?, 'update')");
   $log_action->execute([$admin_id, $id]);

   echo "<script>alert('Product updated successfully!'); window.location.href='crud_product.php';</script>";
   exit;
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
   <meta charset="UTF-8">
   <meta name="viewport" content="width=device-width, initial-scale=1.0">
   <title>Update Product</title>
   <link rel="stylesheet" href="css/style.css">
   <style>
      body {
         font-family: Arial, sans-serif;
         background-color: #f4f4f4;
         display: flex;
         justify-content: center;
         align-items: center;
         height: 100vh;
      }

      .update-container {
         background: white;
         padding: 20px;
         border-radius: 10px;
         box-shadow: 0px 0px 10px rgba(0, 0, 0, 0.1);
         width: 400px;
         text-align: center;
      }

      .update-container h3 {
         margin-bottom: 20px;
         font-size: 22px;
      }

      .update-container input,
      .update-container textarea {
         width: 100%;
         padding: 10px;
         margin: 10px 0;
         border: 1px solid #ccc;
         border-radius: 5px;
      }

      .update-container img {
         width: 100px;
         height: auto;
         margin: 10px 0;
      }

      .btn {
         width: 100%;
         padding: 10px;
         border: none;
         cursor: pointer;
         margin-top: 10px;
         border-radius: 5px;
      }

      .update-btn {
         background-color: #28a745;
         color: white;
      }

      .cancel-btn {
         background-color: #dc3545;
         color: white;
         text-decoration: none;
         display: inline-block;
         text-align: center;
         padding: 10px;
         width: 100%;
         border-radius: 5px;
      }
   </style>
</head>

<body>

   <div class="update-container">
      <h3>Update Product</h3>
      <form action="" method="POST" enctype="multipart/form-data">
         <input type="hidden" name="product_id" value="<?= htmlspecialchars($product['prodID']); ?>">

         <label>Name:</label>
         <input type="text" name="name" value="<?= htmlspecialchars($product['name']); ?>" required>

         <label>Description:</label>
         <textarea name="description" required><?= htmlspecialchars($product['description']); ?></textarea>

         <label>Price:</label>
         <input type="number" name="price" value="<?= htmlspecialchars($product['price']); ?>" required>

         <label>Current Image:</label><br>
         <img src="images/<?= htmlspecialchars($product['image']); ?>" alt="Product Image"><br>

         <label>Change Image:</label>
         <input type="file" name="image">

         <input type="submit" name="update" value="Update Product" class="btn update-btn">
         <a href="crud_product.php" class="btn cancel-btn">Cancel</a>
      </form>
   </div>

</body>

</html>