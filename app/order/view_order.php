<?php
include '../header.php';


// Validate order ID
if (isset($_GET['id'])) {
   $get_id = $_GET['id'];
} else {
   header('location:orders.php');
   exit;
}

// Cancel order
if (isset($_POST['cancel'])) {
   $update_order = $conn->prepare("UPDATE `orders` SET status = ? WHERE order_id = ?");
   $update_order->execute(['cancelled', $get_id]);
   header('Location: orders.php');
   exit;
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
   <meta charset="UTF-8">
   <meta http-equiv="X-UA-Compatible" content="IE=edge">
   <meta name="viewport" content="width=device-width, initial-scale=1.0">
   <title>View Orders</title>

   <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.2.1/css/all.min.css">
   <link rel="stylesheet" href="<?= BASE_URL ?>css/viewOrders.css">
</head>

<body>
   <section class="order-details">
      <h1 class="heading">Order Details</h1>
      <p class="subtext">Check the status of recent and old orders & discover more products</p>

      <?php
      $grand_total = 0;

      $select_order = $conn->prepare("
            SELECT o.*, u.username, u.gmail AS email, u.phone
            FROM orders o
            JOIN users u ON o.user_id = u.user_id
            WHERE o.order_id = ?
            LIMIT 1
         ");
      $select_order->execute([$get_id]);

      if ($select_order->rowCount() > 0) {
         $order = $select_order->fetch(PDO::FETCH_ASSOC);

         $select_items = $conn->prepare("
            SELECT oi.*, p.name AS product_name, p.product_image, p.price
            FROM order_items oi
            JOIN products p ON oi.product_id = p.product_id
            WHERE oi.order_id = ?
         ");
         $select_items->execute([$get_id]);

         $items = $select_items->fetchAll(PDO::FETCH_ASSOC);
         $grand_total = array_sum(array_column($items, 'subtotal'));
         ?>
         <div class="order-card">
            <div class="order-summary">
               <p><strong>Order ID</strong><br>#<?= htmlspecialchars($order['order_id']); ?></p>
               <p><strong>Date</strong><br><?= date('d F, Y', strtotime($order['order_date'])); ?></p>
               <p><strong>Total Amount</strong><br>$<?= number_format($grand_total, 2); ?></p>
               <p><strong>Order Status</strong><br>
                  <span class="status <?= strtolower($order['status']); ?>">
                     <?= ucfirst($order['status']); ?>
                  </span>
               </p>
            </div>

            <div class="order-products">
               <?php foreach ($items as $item): ?>
                  <div class="product-row">
                     <img src="<?= BASE_URL ?>images/products/<?= htmlspecialchars($item['product_image']); ?>" alt="">
                     <div class="product-info">
                        <h3><?= htmlspecialchars($item['product_name']); ?></h3>
                        <p>RM<?= number_format($item['price'], 2); ?> (x<?= $item['quantity']; ?>)</p>
                        <div class="links">
                           <a href="view_product.php?id=<?= $item['product_id']; ?>">View Product</a> |
                           <a href="#">Similar Product</a>
                        </div>
                     </div>
                     <p class="product-price">RM<?= number_format($item['subtotal'], 2); ?></p>
                  </div>
               <?php endforeach; ?>

               <div class="order-actions">
                  <a href="orders.php" class="btn">View Order</a>
                  <a href="invoice.php?id=<?= $order['order_id']; ?>" class="btn outline">View Invoice</a>
               </div>
            </div>
         </div>
         <?php
      } else {
         echo '<p class="empty">No orders found!</p>';
      }
      ?>
   </section>

   <script src="https://cdnjs.cloudflare.com/ajax/libs/sweetalert/2.1.2/sweetalert.min.js"></script>

   <?php include '../footer.php'; ?>

</body>

</html>