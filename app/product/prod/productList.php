<?php
include '../../user/employees_sidebar.php';
require_once '../../lib/SimplePager.php';

$page = req('page', 1);
$name = req('name');
$category = req('category');

$query = "SELECT * FROM products WHERE name LIKE ? AND (category = ? OR ?)";
$params = ["%$name%", $category, $category == null];


// Pass PDO object to SimplePager
$p = new SimplePager($query, $params, '5', $page);
$product_allData = $p->result;

// --- FETCH ALL CATEGORIES FOR FILTER ---
$categories_stmt = $conn->prepare("SELECT DISTINCT category FROM products");
$categories_stmt->execute();
$categories = $categories_stmt->fetchAll(PDO::FETCH_COLUMN);

// --- HANDLE SEARCH, CATEGORY & PRICE FILTER ---
$search_query = $_GET['search'] ?? '';
$selected_category = $_GET['category'] ?? '';
$min_price = $_GET['min_price'] ?? '';
$max_price = $_GET['max_price'] ?? '';

// --- BUILD SQL DYNAMICALLY ---
$sql = "SELECT * FROM products WHERE status='active'";
$params = [];

if ($search_query !== '') {
   $sql .= " AND name LIKE ?";
   $params[] = '%' . $search_query . '%';
}

if ($selected_category !== '' && $selected_category !== 'all') {
   $sql .= " AND category = ?";
   $params[] = $selected_category;
}

if ($min_price !== '' && is_numeric($min_price)) {
   $sql .= " AND price >= ?";
   $params[] = $min_price;
}

if ($max_price !== '' && is_numeric($max_price)) {
   $sql .= " AND price <= ?";
   $params[] = $max_price;
}

$select_products = $conn->prepare($sql);
$select_products->execute($params);


auth("admin");

// --- DELETE PRODUCT ---
if (isset($_POST['delete'])) {
   $id = filter_var($_POST['product_id'], FILTER_SANITIZE_NUMBER_INT);
   $admin_id = $_SESSION['user_id'];

   try {
      // Check if product exists
      $check_product = $conn->prepare("SELECT * FROM `products` WHERE product_id = ?");
      $check_product->execute([$id]);

      if ($check_product->rowCount() > 0) {
         $product = $check_product->fetch(PDO::FETCH_ASSOC);

         // --- DELETE ALL LOCAL IMAGES ---
         $stmt_images = $conn->prepare("SELECT file_name FROM product_images WHERE product_id = ?");
         $stmt_images->execute([$id]);
         $images = $stmt_images->fetchAll(PDO::FETCH_ASSOC);

         foreach ($images as $img) {
            $img_path = '../prod/images/' . $img['file_name'];
            if (file_exists($img_path)) {
               unlink($img_path); // delete the file
            }
         }

         // Delete image records from database
         $conn->prepare("DELETE FROM product_images WHERE product_id = ?")->execute([$id]);

         log_user_action($conn, $admin_id, 'delete', 'Deleted product ID: ' . $product_id);

         // Delete product
         $delete_product = $conn->prepare("DELETE FROM `products` WHERE product_id = ?");
         $delete_product->execute([$id]);

         temp('info', "Product '$id' and its images deleted successfully");

      } else {
         temp('info', "Product '$id' not found or already deleted");
      }

   } catch (PDOException $e) {
      if ($e->getCode() == '23000') {
         temp('info', "Cannot delete product '$id' because it is being used.");
      } else {
         throw $e;
      }
   }

   redirect('productList.php');
   exit();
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
   <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.7.1/jquery.min.js"></script>
   <script src="../../js/app.js"></script>
   <link rel="stylesheet" href="<?= BASE_URL ?>css/crud_product.css">
   <link rel="stylesheet" href="<?= BASE_URL ?>css/pager.css">
   <link rel="stylesheet" href="<?= BASE_URL ?>css/search.css">
</head>

<body>
   <section class="side-section">
      <div class="section">
         <form class="search-bar" method="GET" action="">
            <?= html_search('name', '', "placeholder='Search by product name'") ?>
            <?= html_select('category', array_combine($categories, $categories), 'All', "class='category-select'", $selected_category ?? '') ?>
            <?= html_number('min_price', $min_price ?? '', 0, '', 1, "placeholder='Min Price' id='min-price'") ?>
            <?= html_number('max_price', $max_price ?? '', 0, '', 1, "placeholder='Max Price' id='max-price'") ?>
            <button type="submit">Search</button>
            <a href="add_prod.php" class="popup-trigger">+ Add Product</a>
         </form>

         <!-- PRODUCT TABLE -->
         <p class="pager-info">
            <?= $p->count ?> of <?= $p->item_count ?> product(s) |
            Page <?= $p->page ?> of <?= $p->page_count ?>
         </p>
         <table>
            <thead>
               <tr>
                  <th>No.</th>
                  <th>Product ID</th>
                  <th>Image</th>
                  <th>Name</th>
                  <th>Category</th>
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
               <?php
               $index = 1 + ($p->page - 1) * $p->limit;
               foreach ($product_allData as $product): ?>
                  <tr>
                     <td><?= $index++ ?>.</td>
                     <td><?= $product['product_id']; ?></td>
                     <td>
                        <div class="image-container">
                           <?php if (!empty($product['product_image'])): ?>
                              <img src="<?= BASE_URL ?>images/products/<?= htmlspecialchars($product['product_image']); ?>"
                                 alt="Product Image">
                           <?php else: ?>
                              <img src="<?= BASE_URL ?>images/default.png" alt="No Image">
                           <?php endif; ?>
                        </div>
                     </td>
                     <td><?= htmlspecialchars($product['name']); ?></td>
                     <td><?= htmlspecialchars($product['category']); ?></td>
                     <td><?= htmlspecialchars($product['description']); ?></td>
                     <td>$<?= htmlspecialchars(number_format($product['price'], 2)); ?></td>
                     <td><?= $product['stock']; ?></td>
                     <td><?= ucfirst($product['status']); ?></td>
                     <td><?= $product['created_at']; ?></td>
                     <td><button data-get="prod_update.php?pid=<?= $product['product_id']; ?>"
                           class="btn edit">Modify</button></td>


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
         <?= $p->html("name=$name&category=$category") ?>
      </div>
   </section>

   <?php if (!empty($_err)): ?>
      <script>
         document.addEventListener('DOMContentLoaded', function () {
            document.getElementById('popup-overlay').style.display = 'flex';
         });
      </script>
   <?php endif; ?>

</body>

</html>

<style>

</style>