<?php
include 'employees_sidebar.php';
require_once '../lib/SimplePager.php';

auth('admin');

// Fetch users (safe: only admins reach here)
$fetch_users = $conn->prepare("SELECT * FROM users ORDER BY created_at DESC");
$fetch_users->execute();
$users = $fetch_users->fetchAll(PDO::FETCH_ASSOC);

$page = req('page', 1);
// Updated query to match new table and columns
$query = "SELECT ua.action_id, u.username AS admin_name,
                 ua.action_type, ua.description,ua.created_at
                 FROM user_actions ua
                 JOIN users u ON ua.user_id = u.user_id
                 WHERE u.role = 'customer'
                 ORDER BY ua.created_at DESC
";

$pager = new SimplePager($query, null, '10', $page);
$paginatedRecords = $pager->result;

// --- DELETE USER ---
if (is_post() && isset($_POST['delete'])) {
   $id = filter_var(req('user_id'), FILTER_SANITIZE_NUMBER_INT);
   $admin_id = $_SESSION['user_id'];
   $user_role = $_SESSION['user_role'] ?? '';

   if ($id == $admin_id) {
      temp('error', 'You cannot delete your own account!');
   } else {
      $check_user = $conn->prepare("SELECT * FROM users WHERE user_id = ?");
      $check_user->execute([$id]);

      if ($check_user->rowCount() > 0) {
         $user = $check_user->fetch(PDO::FETCH_ASSOC);

         if ($user_role !== 'admin' && $user['role'] === 'admin') {
            temp('error', 'Only admins can delete other admins!');
         } else {
            // Delete profile image if exists
            $image_path = __DIR__ . '/../images/' . $user['profile_image'];
            if (!empty($user['profile_image']) && file_exists($image_path)) {
               unlink($image_path);
            }

            // Log action
            $log_action = $conn->prepare("INSERT INTO user_actions (user_id, action_type, description) VALUES (?, 'delete', ?)");
            $log_action->execute([$admin_id, 'Deleted user ID: ' . $id]);

            // Delete related carts first
            $delete_carts = $conn->prepare("DELETE FROM carts WHERE user_id = ?");
            $delete_carts->execute([$id]);

            // Delete user
            $delete_user = $conn->prepare("DELETE FROM users WHERE user_id = ?");
            $delete_user->execute([$id]);

            temp('info', 'User deleted successfully!');
            redirect('admin_crud_customer.php');
         }
      } else {
         temp('error', 'User not found!');
      }
   }
}

?>

<!DOCTYPE html>
<html lang="en">

<head>
   <meta charset="UTF-8">
   <title>Manage Users</title>
   <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.2.1/css/all.min.css">
   <link rel="stylesheet" href="<?= BASE_URL ?>css/crud_product.css">
</head>

<body>
   <section class="home-section">
      <h3>Customer Action List</h3>
      <p class="pager-info">
         <?= $pager->count ?> of <?= $pager->item_count ?> action(s) |
         Page <?= $pager->page ?> of <?= $pager->page_count ?>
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
            <?php $index = 1 + ($pager->page - 1) * $pager->limit;
            foreach ($paginatedRecords as $record): ?>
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
      <?= $pager->html() ?>

      <div class="product-header">
         <h3>User Management</h3>
         <a href="admin_add_customer.php" style="text-decoration: none;color:white" class="popup-trigger">+ Add User</a>
      </div>

      <!-- USERS TABLE -->
      <table>
         <thead>
            <tr>
               <th>ID</th>
               <th>Profile</th>
               <th>Username</th>
               <th>Email</th>
               <th>Phone</th>
               <th>Role</th>
               <th>Created At</th>
               <th>Order Details</th>
               <th>Update</th>
               <th>Delete</th>
            </tr>
         </thead>
         <tbody>
            <?php foreach ($users as $user): ?>
               <tr>
                  <td><?= $user['user_id']; ?></td>
                  <td>
                     <div class="image-container">
                        <?php if (!empty($user['profile_image'])): ?>
                           <img src="<?= BASE_URL ?>images/<?= htmlspecialchars($user['profile_image']); ?>"
                              alt="Profile Image">
                        <?php else: ?>
                           <img src="<?= BASE_URL ?>images/default.png" alt="No Image">
                        <?php endif; ?>
                     </div>
                  </td>
                  <td><?= htmlspecialchars($user['username']); ?></td>
                  <td><?= htmlspecialchars($user['gmail']); ?></td>
                  <td><?= htmlspecialchars($user['phone']); ?></td>
                  <td><?= ucfirst($user['role']); ?></td>
                  <td><?= $user['created_at']; ?></td>
                  <td><a href="admin_update_order.php?id=<?= $user['user_id']; ?>" class="btn edit">View Order</a></td>
                  <td><a href="admin_update_customer.php?id=<?= $user['user_id']; ?>" class="btn edit">Update</a></td>
                  <td>
                     <form action="" method="POST">
                        <input type="hidden" name="user_id" value="<?= $user['user_id']; ?>">
                        <input type="submit" class="btn delete" name="delete" value="Delete"
                           onclick="return confirm('Are you sure you want to delete this user?');">
                     </form>
                  </td>
               </tr>
            <?php endforeach; ?>
         </tbody>
      </table>
   </section>
</body>

</html>