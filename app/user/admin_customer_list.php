<?php
include 'employees_sidebar.php';
require_once '../lib/SimplePager.php';

auth('admin');

// --- FETCH USERS FOR FILTER ---
$fetch_users = $conn->prepare("SELECT user_id, username FROM users WHERE role='customer' ORDER BY username ASC");
$fetch_users->execute();
$users = $fetch_users->fetchAll(PDO::FETCH_ASSOC);

// Prepare users list for select dropdown
$users_list = [];
foreach ($users as $u) {
   $users_list[$u['user_id']] = $u['username'];
}

$roles = ['admin' => 'Admin', 'customer' => 'Customer'];

// --- FETCH ALL ACTION TYPES FOR FILTER ---
$action_types_stmt = $conn->prepare("SELECT DISTINCT action_type FROM user_actions");
$action_types_stmt->execute();
$action_types = $action_types_stmt->fetchAll(PDO::FETCH_COLUMN);

// --- HANDLE FILTERS ---
$search_query = $_GET['search'] ?? '';
$selected_user = $_GET['user'] ?? '';
$selected_action = $_GET['action_type'] ?? '';
$selected_role = $_GET['role'] ?? ''; // for User Management
$action_page = req('action_page', 1);

// --- BUILD DYNAMIC SQL FOR ACTIONS ---
$sql = "SELECT ua.action_id, u.username AS customer_name, ua.action_type, ua.description, ua.created_at
        FROM user_actions ua
        JOIN users u ON ua.user_id = u.user_id
        WHERE u.role = 'customer'";
$action_params = [];

if ($search_query !== '') {
   $sql .= " AND ua.description LIKE ?";
   $action_params[] = '%' . $search_query . '%';
}

if ($selected_user !== '') {
   $sql .= " AND ua.user_id = ?";
   $action_params[] = $selected_user;
}

if ($selected_action !== '') {
   $sql .= " AND ua.action_type = ?";
   $action_params[] = $selected_action;
}

$sql .= " ORDER BY ua.created_at DESC";

// --- PAGINATE ACTIONS ---
$actionPager = new SimplePager($sql, $action_params, 10, $action_page);
$actionRecords = $actionPager->result;
?>

<!DOCTYPE html>
<html lang="en">

<head>
   <meta charset="UTF-8">
   <title>Manage Users</title>
   <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.2.1/css/all.min.css">
   <link rel="stylesheet" href="<?= BASE_URL ?>css/crud_product.css">
   <link rel="stylesheet" href="<?= BASE_URL ?>css/pager.css">
   <link rel="stylesheet" href="<?= BASE_URL ?>css/search.css">
</head>

<body>
   <section class="side-section">
      <div class="section">
         <form class="search-bar" method="GET" action="">
            <?= html_search('search', $search_query ?? '', "placeholder='Search by description'") ?>
            <?= html_select('action_type', array_combine($action_types, $action_types), 'All Actions', "class='action-select'", $selected_action ?? '') ?>
            <button type="submit">Filter</button>
         </form>

         <h3>Customer Action List</h3>
         <p class="pager-info">
            <?= $actionPager->count ?> of <?= $actionPager->item_count ?> action(s) |
            Page <?= $actionPager->page ?> of <?= $actionPager->page_count ?>
         </p>
         <table>
            <thead>
               <tr>
                  <th>ID</th>
                  <th>Action ID</th>
                  <th>Customer Name</th>
                  <th>Description</th>
                  <th>Action</th>
                  <th>Action Date</th>
               </tr>
            </thead>
            <tbody>
               <?php $index = 1 + ($actionPager->page - 1) * $actionPager->limit; ?>
               <?php foreach ($actionRecords as $record): ?>
                  <tr>
                     <td><?= $index++ ?>.</td>
                     <td><?= htmlspecialchars($record['action_id']); ?></td>
                     <td><?= htmlspecialchars($record['customer_name']); ?></td>
                     <td><?= htmlspecialchars($record['description']); ?></td>
                     <td><?= htmlspecialchars($record['action_type']); ?></td>
                     <td><?= htmlspecialchars($record['created_at']); ?></td>
                  </tr>
               <?php endforeach; ?>
            </tbody>
         </table>
         <?= $actionPager->html() ?>
      </div>
   </section>
</body>

</html>