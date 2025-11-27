<?php
include '../header.php';

// --- FETCH ALL CATEGORIES FOR FILTER ---
$categories_stmt = $conn->prepare("SELECT DISTINCT category FROM products WHERE status='active'");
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
    <link rel="stylesheet" href="<?= BASE_URL ?>css/product.css">
</head>

<body>

    <section class="products">
        <div class="heading">
            <h1><span>Products</span></h1>
        </div>

        <!-- SEARCH + CATEGORY + PRICE -->
        <div class="search-bar">
            <input type="text" id="search-input" placeholder="Search products..." value="<?= htmlspecialchars($search_query) ?>">
            <select id="category-select">
                <option value="all">All Categories</option>
                <?php foreach ($categories as $cat): ?>
                    <option value="<?= htmlspecialchars($cat) ?>" <?= $cat === $selected_category ? 'selected' : '' ?>>
                        <?= htmlspecialchars($cat) ?>
                    </option>
                <?php endforeach; ?>
            </select>
            <input type="number" id="min-price" placeholder="Min Price" value="<?= htmlspecialchars($min_price) ?>" min="0">
            <input type="number" id="max-price" placeholder="Max Price" value="<?= htmlspecialchars($max_price) ?>" min="0">
            <button id="search-btn">Search</button>
        </div>

        <div class="box-container">
            <?php

            if ($select_products->rowCount() > 0) {
                while ($fetch_product = $select_products->fetch(PDO::FETCH_ASSOC)) {
            ?>
                    <a style="text-decoration: none;" href="productDESC.php?product_id=<?= htmlspecialchars($fetch_product['product_id']); ?> ">
                        <form action="" method="POST" class="box">
                            <div class="image-container">
                                <img src="http://localhost/PHPASS/app/product/prod/images/<?= htmlspecialchars($fetch_product['product_image']); ?>" class="image" alt="">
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
                    </a>
            <?php
                }
            } else {
                echo '<p class="empty">No products found!</p>';
            }
            ?>
        </div>
    </section>

    <?php include '../footer.php'; ?>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/sweetalert/2.1.2/sweetalert.min.js"></script>
    <script src="<?= BASE_URL ?>js/product-search.js"></script>

</body>

</html>