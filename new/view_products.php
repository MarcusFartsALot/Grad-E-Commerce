<?php
include 'components/header.php';

$search_query = '';
if (isset($_GET['search'])) {
    $search_query = trim($_GET['search']);
}

if ($search_query !== '') {
    $select_products = $conn->prepare("SELECT * FROM products WHERE status='active' AND name LIKE ?");
    $select_products->execute(['%' . $search_query . '%']);
} else {
    $select_products = $conn->prepare("SELECT * FROM products WHERE status='active'");
    $select_products->execute();
}

// Handle add to cart
if (isset($_POST['add_to_cart'])) {
    if (!isset($_SESSION['user_id']) || empty($_SESSION['user_id'])) {
        echo "
        <script>
            document.addEventListener('DOMContentLoaded', function() {
                swal({
                    title: 'Login Required',
                    text: 'Please log in to add items to your cart.',
                    icon: 'warning',
                    buttons: {
                     ok : 'OK',
                     }
                })
            });
        </script>
        ";
    } else {
      
        $user_id = $_SESSION['user_id'];
        $product_id = filter_var($_POST['product_id'], FILTER_SANITIZE_STRING);
        $qty = filter_var($_POST['qty'], FILTER_SANITIZE_STRING);

        // Step 1: Check if user already has a cart
        $select_cart = $conn->prepare("SELECT * FROM carts WHERE user_id = ? LIMIT 1");
        $select_cart->execute([$user_id]);

        if ($select_cart->rowCount() > 0) {
            $fetch_cart = $select_cart->fetch(PDO::FETCH_ASSOC);
            $cart_id = $fetch_cart['cart_id'];
        } else {
            $create_cart = $conn->prepare("INSERT INTO carts (user_id) VALUES (?)");
            $create_cart->execute([$user_id]);
            $cart_id = $conn->lastInsertId();
        }

        // Step 2: Check if item already in cart
        $verify_item = $conn->prepare("SELECT * FROM cart_items WHERE cart_id = ? AND product_id = ?");
        $verify_item->execute([$cart_id, $product_id]);

        if ($verify_item->rowCount() > 0) {
            $warning_msg[] = 'Already added to cart!';
        } else {
            $insert_item = $conn->prepare("INSERT INTO cart_items (cart_id, product_id, quantity) VALUES (?, ?, ?)");
            $insert_item->execute([$cart_id, $product_id, $qty]);
            $success_msg[] = 'Added to cart!';
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
   <meta charset="UTF-8">
   <meta http-equiv="X-UA-Compatible" content="IE=edge">
   <meta name="viewport" content="width=device-width, initial-scale=1.0">
   <title>View Products</title>

   <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.2.1/css/all.min.css">
   <link rel="stylesheet" href="css/product.css">
</head>

<body>

<section class="products">
   <div class="heading">
      <h1><span>Products</span></h1>
   </div>

   <div class="search-container">
       <input type="text" id="search-input" placeholder="Search products...">
       <button id="search-btn"><i class="fa-solid fa-magnifying-glass"></i></button>
   </div>

   <div class="box-container">
      <?php
      
      if ($select_products->rowCount() > 0) {
          while ($fetch_product = $select_products->fetch(PDO::FETCH_ASSOC)) {
              ?>
              <form action="" method="POST" class="box">
                  <div class="image-container">
                      <img src="images/<?= htmlspecialchars($fetch_product['product_image']); ?>" class="image" alt="">
                  </div>
                  <div class="product-info">
                      <h3 class="name"><?= htmlspecialchars($fetch_product['name']); ?></h3>
                      <p class="description"><?= htmlspecialchars(substr($fetch_product['description'], 0, 500)); ?></p>
                  </div>
                  <div class="price-container">
                      <p class="price">RM <?= htmlspecialchars($fetch_product['price']); ?></p>
                      <input type="hidden" name="product_id" value="<?= htmlspecialchars($fetch_product['product_id']); ?>">
                      <input type="hidden" name="qty" value="1">
                  </div>
                  <input type="submit" name="add_to_cart" value="ADD TO CART" class="cart-btn">
              </form>
              <?php
          }
      } else {
          echo '<p class="empty">No products found!</p>';
      }
      ?>
   </div>
</section>

<?php include 'components/footer.php'; ?>

   <!-- SweetAlert -->
   <script>
      const searchInput = document.getElementById('search-input');
      const searchBtn = document.getElementById('search-btn');

         searchBtn.addEventListener('click', function() {
            const query = searchInput.value.trim();
            window.location.href = 'view_products.php?search=' + encodeURIComponent(query);
            searchInput.value = ''; 
         });

         searchInput.addEventListener('keypress', function(e) {
            if(e.key === 'Enter') {
               e.preventDefault();
               searchBtn.click();
               searchInput.value = ''; 
            }
      });
   </script>

   <script src="https://cdnjs.cloudflare.com/ajax/libs/sweetalert/2.1.2/sweetalert.min.js"></script>
   <?php include 'includes/alert.php'; ?>
   
</body>

</html>