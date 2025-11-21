<?php
include 'components/header.php';

// Validate order_id
if (!isset($_GET['id'])) {
    header('location:orders.php');
    exit;
}
$order_id = $_GET['id'];

// Fetch order info
$orderStmt = $conn->prepare("
    SELECT o.*, u.username, u.gmail AS email, u.phone
    FROM orders o
    JOIN users u ON o.user_id = u.user_id
    WHERE o.order_id = ?
");
$orderStmt->execute([$order_id]);
$order = $orderStmt->fetch(PDO::FETCH_ASSOC);

if (!$order) {
    echo "<p>Order not found!</p>";
    exit;
}

// Fetch order items
$itemStmt = $conn->prepare("
    SELECT oi.*, p.name AS product_name, p.price, p.product_image
    FROM order_items oi
    JOIN products p ON oi.product_id = p.product_id
    WHERE oi.order_id = ?
");
$itemStmt->execute([$order_id]);
$items = $itemStmt->fetchAll(PDO::FETCH_ASSOC);

// Calculate total
$grand_total = array_sum(array_column($items, 'subtotal'));
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Invoice #<?= $order['order_id']; ?></title>
    <link rel="stylesheet" href="css/invoice.css">
</head>
<body>

<div class="invoice-container">

    <h2>Invoice #<?= $order['order_id']; ?></h2>

    <p><strong>Customer:</strong> <?= htmlspecialchars($order['username']); ?></p>
    <p><strong>Email:</strong> <?= htmlspecialchars($order['email']); ?></p>
    <p><strong>Phone:</strong> <?= htmlspecialchars($order['phone']); ?></p>
    <p><strong>Order Date:</strong> <?= date('d F, Y', strtotime($order['order_date'])); ?></p>
    <p><strong>Payment Status:</strong> <?= ucfirst($order['status']); ?></p>

    <table>
        <tr>
            <th>No.</th>
            <th>Product</th>
            <th>Qty</th>
            <th>Price (RM)</th>
            <th>Subtotal (RM)</th>
        </tr>

        <?php 
        $i = 1;
        foreach ($items as $item): ?>
            <tr>
                <td><?= $i++; ?></td>
                <td><?= htmlspecialchars($item['product_name']); ?></td>
                <td><?= $item['quantity']; ?></td>
                <td><?= number_format($item['price'],2); ?></td>
                <td><?= number_format($item['subtotal'],2); ?></td>
            </tr>
        <?php endforeach; ?>

        <tr>
            <td colspan="4" class="total">Grand Total</td>
            <td class="total"><?= number_format($grand_total,2); ?></td>
        </tr>
    </table>

    <button class="btn-print" onclick="window.print()">Print Receipt</button>

</div>

</body>
</html>
