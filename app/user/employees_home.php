<?php

include 'employees_sidebar.php';
require_once '../lib/SimplePager.php';

if (!isset($_SESSION['alert_shown']) && isset($_SESSION['name'])) {
    $_SESSION['alert_shown'] = true;
    echo "<script>alert('Welcome, " . htmlspecialchars($_SESSION['name']) . "');</script>";
}
$page = req('page', 1);
// Updated query to match new table and columns
$query = "SELECT a.action_id, u.username AS admin_name, 
                 a.action_type, a.description, a.created_at
          FROM admin_actions a
          LEFT JOIN users u ON a.user_id = u.user_id
          ORDER BY a.created_at DESC";

$stmt = $conn->prepare($query);
$stmt->execute();

// Fetching the data
$actionRecords = $stmt->fetchAll(PDO::FETCH_ASSOC);
$pager = new SimplePager($query,null, 10, $page);
$paginatedRecords = $pager->result;
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Home</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.2.1/css/all.min.css">
    <link rel="stylesheet" href="http://localhost/PHPASS/app/css/crud_product.css">
    <link rel="stylesheet" href="http://localhost/PHPASS/app/css/pager.css">
</head>

<body>
    <section class="home-section">
        <h3>Action List</h3>
        <p class="pager-info">
                <?= $pager->count ?> of <?= $pager->item_count ?> product(s) |
                Page <?= $pager->page ?> of <?= $pager->page_count ?>
            </p>
        <table>
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Action ID</th>
                    <th>Admin Name</th>
                    <th>Description</th>
                    <th>Action</th>
                    <th>Action Date</th>
                </tr>
            </thead>
            <tbody>
                <?php $index = 1 + ($pager->page - 1) * $pager->limit;
                foreach ($paginatedRecords as $record): ?>
                    <tr>
                    <td><?= $index++ ?>.</td>
                        <td><?= htmlspecialchars($record['action_id']); ?></td>
                        <td><?= htmlspecialchars($record['admin_name']); ?></td>
                        <td><?= htmlspecialchars($record['description']); ?></td>
                        <td><?= htmlspecialchars($record['action_type']); ?></td>
                        <td><?= htmlspecialchars($record['created_at']); ?></td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
        <?= $pager->html() ?>
    </section>
</body>

</html>