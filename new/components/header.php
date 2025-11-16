<?php
session_start();
include 'includes/connect.php';
include 'includes/config.php';

include_once __DIR__ . '/../includes/config.php';

if (isset($_SESSION['user_id'])) {
    $user_id = $_SESSION['user_id'];
} else {
    $user_id = null;
}

$total_cart_items = 0;

// Only count cart items if customer is logged in
if (isset($_SESSION['user_id'])) {
    $user_id = $_SESSION['user_id'];
    $count_cart_items = $conn->prepare("SELECT * FROM carts WHERE user_id = ?");
    $count_cart_items->execute([$user_id]);
    $total_cart_items = $count_cart_items->rowCount();
}
?>

<head>
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link rel="stylesheet" href="<?= BASE_URL ?>css/layout.css">
</head>

<header>
    <nav>
        <input type="checkbox" id="sidebar-active">
        <a href="shopping_cart.php" class="cart-btn2">
            <i class="fa-solid fa-cart-shopping"></i>
            <span>
                <?= $total_cart_items; ?>
            </span>
        </a>
        <label for="sidebar-active" class="open-sidebar">
            <i id="menu-btn" class="fa-solid fa-bars"></i>
        </label>


        <label id="overlay" for="sidebar-active"></label>
        <div class="links-container">
            <label for="sidebar-active" class="close-sidebar">
                <i class="fa-solid fa-xmark"></i>
            </label>

            <a class="home-link" href="home.php">
                <p class="logo"><strong>MBV</strong></p>
            </a>

            <div class="sub-container" style="display : flex;">
                <a href="home.php">
                    <p class="p1">Home</p>
                </a>
                <a href="view_products.php">
                    <p class="p1">Products</p>
                </a>
                <a href="contact_us.php">
                    <p class="p1">Contact Us</p>
                </a>
                <?php if (isset($_SESSION['user_id'])): ?>
                    <a href="orders.php">
                        <p class="p1">My Orders</p>
                    </a>
                <?php endif; ?>
            </div>

            <div class="sub-container" style="display : flex;">
                <?php if (isset($_SESSION['user_id'])): ?>
                    <a href="shopping_cart.php" class="cart-btn">
                        <i class="fa-solid fa-cart-shopping"></i>
                        <span>
                            <?= $total_cart_items; ?>
                        </span>
                    </a>
                    <a href="includes/logout.php" class="navbar-icon">
                        <i class="fa-solid fa-right-to-bracket"></i>
                    </a>
                <?php else: ?>
                    <a href="#" class="navbar-icon login-btn">
                        <i class="fa-solid fa-user"></i>
                    </a>
                <?php endif; ?>
            </div>
        </div>
    </nav>

    <?php if (!isset($_SESSION['user_id'])): ?>
        <?php include 'login_popup.php'; ?>
    <?php endif; ?>
</header>
<script src="js/script.js"></script>