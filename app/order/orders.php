<?php
include '../header.php';
auth("customer", "admin");

?>
<!DOCTYPE html>
<html lang="en">

<head>
   <meta charset="UTF-8">
   <meta http-equiv="X-UA-Compatible" content="IE=edge">
   <meta name="viewport" content="width=device-width, initial-scale=1.0">
   <title>My Orders</title>

   <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.2.1/css/all.min.css">
   <link rel="stylesheet" href="<?= BASE_URL ?>css/order.css">
</head>

<body>

   <section class="orders">

      <?php 
      // Fetch any type of message 
      $msg = temp('error') ?? temp('success') ?? temp('info');
      ?>
      
      <div id="info"><?= $msg ?></div>
      <div class="heading">
         <h1><span>My Orders</span></h1>
      </div>

      <div class="box-container">

         <?php
         // Fetch all orders by this user
         $select_orders = $conn->prepare("SELECT * FROM orders WHERE user_id = ? ORDER BY order_date DESC");
         $select_orders->execute([$user_id]);

         if ($select_orders->rowCount() > 0) {
            while ($fetch_order = $select_orders->fetch(PDO::FETCH_ASSOC)) {
               ?>
               <div class="box">
                  <a href="view_order.php?id=<?= $fetch_order['order_id']; ?>">
                     <p class="date">
                        <i class="fa fa-calendar"></i>
                        <span><?= htmlspecialchars($fetch_order['order_date']); ?></span>
                     </p>

                     <div class="product-list">
                        <?php
                        // Fetch all products for this order
                        $select_items = $conn->prepare("
                           SELECT oi.*, p.name, p.product_image AS image 
                           FROM order_items oi
                           JOIN products p ON oi.product_id = p.product_id
                           WHERE oi.order_id = ?
                        ");
                        $select_items->execute([$fetch_order['order_id']]);

                        while ($item = $select_items->fetch(PDO::FETCH_ASSOC)) {
                           ?>
                           <div class="product-item">
                              <div class="image-container">
                                 <img src="<?= BASE_URL ?>images/products/<?= htmlspecialchars($item['image']); ?>"
                                    class="image" alt="">
                              </div>
                              <h3 class="name"><?= htmlspecialchars($item['name']); ?></h3>
                              <p class="price">
                                 RM <?= number_format($item['subtotal'], 2); ?>
                                 <small>(x<?= (int) $item['quantity']; ?>)</small>
                              </p>
                           </div>
                        <?php } ?>
                     </div>

                     <p class="total">
                        <strong>Total:</strong> RM <?= number_format($fetch_order['total_amount'], 2); ?>
                     </p>
                  </a>

                  <p class="status" style="background-color: 
                  <?php
                  if ($fetch_order['status'] == 'completed') {
                     echo 'green';
                  } else if ($fetch_order['status'] == 'cancelled') {
                     echo '#ff6b6b';
                  } else {
                     echo 'orange';
                  }
                  ?>">
                     <?= ucfirst($fetch_order['status']); ?>
                  </p>
               </div>
               <?php
            }
         } else {
            echo '<p class="empty">No orders found!</p>';
         }
         ?>
      </div>

   </section>

   <?php include '../footer.php'; ?>

   <script src="https://cdnjs.cloudflare.com/ajax/libs/sweetalert/2.1.2/sweetalert.min.js"></script>
   <script src="js/script.js"></script>

</body>

</html>