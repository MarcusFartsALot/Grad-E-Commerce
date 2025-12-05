<?php
include 'employees_sidebar.php';

// --- UPDATE ORDER STATUS ---
if (is_post() && isset($_POST['update_status'])) {
   $order_id = filter_var($_POST['order_id'], FILTER_SANITIZE_NUMBER_INT);
   $new_status = filter_var($_POST['status'], FILTER_SANITIZE_STRING);
   $admin_id = $_SESSION['user_id'];

   // Update order status
   $update_order = $conn->prepare("UPDATE orders SET status = ? WHERE order_id = ?");
   $update_order->execute([$new_status, $order_id]);

   // Log action
   log_user_action($conn, $admin_id, "Update Order", "Updated order ID: " . $order_id . " to status: " . $new_status);

   temp('info', 'Order status updated successfully!');
   redirect($_SERVER['REQUEST_URI']); // reload same page
}

// --- FETCH CUSTOMER ORDERS ---
$customer_id = filter_var($_GET['id'] ?? 0, FILTER_SANITIZE_NUMBER_INT);

$fetch_orders = $conn->prepare("
    SELECT o.order_id, o.address, o.order_date, o.total_amount, o.status,
           u.username, u.gmail
    FROM orders o
    JOIN users u ON o.user_id = u.user_id
    WHERE o.user_id = ?
    ORDER BY o.order_date DESC
");
$fetch_orders->execute([$customer_id]);
$orders = $fetch_orders->fetchAll(PDO::FETCH_ASSOC);

?>

<!DOCTYPE html>
<html lang="en">

<head>
   <meta charset="UTF-8">
   <title>Update Orders</title>
   <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.2.1/css/all.min.css">
   <link rel="stylesheet" href="<?= BASE_URL ?>css/crud_product.css">
</head>

<body>
   <section class="side-section">
      <div class="section">
         <div class="product-header">
            <h3><?= htmlspecialchars($orders[0]['username'] ?? 'Unknown'); ?> Orders</h3>
            <a href="admin_crud_customer.php" style="background : #333;" class="popup-trigger">Go Back</a>
         </div>

         <?php if (count($orders) === 0): ?>
            <p class="empty">No orders found for this customer.</p>
         <?php else: ?>
            <table>
               <thead>
                  <tr>
                     <th>Order ID</th>
                     <th>Address</th>
                     <th>Order Date</th>
                     <th>Total Amount</th>
                     <th>Status</th>
                     <th>Update</th>
                  </tr>
               </thead>
               <tbody>
                  <?php foreach ($orders as $order): ?>
                     <tr>
                        <td><?= $order['order_id']; ?></td>
                        <td><?= htmlspecialchars($order['address']); ?></td>
                        <td><?= $order['order_date']; ?></td>
                        <td>RM<?= number_format($order['total_amount'], 2); ?></td>
                        <td><?= ucfirst($order['status']); ?></td>
                        <td>
                           <form action="" method="POST">
                              <input type="hidden" name="order_id" value="<?= $order['order_id']; ?>">
                              <select name="status">
                                 <?php
                                 $statuses = ['pending', 'processing', 'completed', 'cancelled'];
                                 foreach ($statuses as $s):
                                    ?>
                                    <option value="<?= $s; ?>" <?= $order['status'] === $s ? 'selected' : ''; ?>>
                                       <?= ucfirst($s); ?>
                                    </option>
                                 <?php endforeach; ?>
                              </select>
                              <input type="submit" class="btn edit" name="update_status" value="Update">
                           </form>
                        </td>
                     </tr>
                  <?php endforeach; ?>
               </tbody>
            </table>
         <?php endif; ?>
      </div>
   </section>
</body>

</html>