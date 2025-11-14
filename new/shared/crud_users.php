<?php
include '../components/employees_sidebar.php';

// --- DELETE USER ---
if (isset($_POST['delete'])) {
   $id = filter_var($_POST['user_id'], FILTER_SANITIZE_NUMBER_INT);
   $admin_id = $_SESSION['user_id'];
   $user_role = $_SESSION['user_role'] ?? '';

   // Prevent deleting self
   if ($id == $admin_id) {
      echo "<script>alert('You cannot delete your own account!');</script>";
   } else {
      $check_user = $conn->prepare("SELECT * FROM users WHERE user_id = ?");
      $check_user->execute([$id]);

      if ($check_user->rowCount() > 0) {
         $user = $check_user->fetch(PDO::FETCH_ASSOC);

         // Restrict managers from deleting admins or managers
         if ($user_role === 'manager' && in_array($user['role'], ['admin', 'manager'])) {
            echo "<script>alert('You cannot delete admins or managers!');</script>";
         } else {
            // Delete profile image if exists
            if (!empty($user['profile_image']) && file_exists('../images/' . $user['profile_image'])) {
               unlink('../images/' . $user['profile_image']);
            }

            // Log action
            $log_action = $conn->prepare("INSERT INTO admin_actions (user_id, action_type, description) VALUES (?, 'delete', ?)");
            $log_action->execute([$admin_id, 'Deleted user ID: ' . $id]);

            // Delete user
            $delete_user = $conn->prepare("DELETE FROM users WHERE user_id = ?");
            $delete_user->execute([$id]);

            echo "<script>alert('User deleted successfully!'); window.location.href='crud_users.php';</script>";
            exit();
         }
      } else {
         echo "<script>alert('User not found!');</script>";
      }
   }
}

// --- ADD USER ---
if (isset($_POST['add'])) {
   $admin_id = $_SESSION['user_id'];
   $user_role = $_SESSION['user_role'] ?? '';

   $username = filter_var($_POST['username'], FILTER_SANITIZE_STRING);
   $gmail = filter_var($_POST['gmail'], FILTER_SANITIZE_EMAIL);
   $phone = filter_var($_POST['phone'], FILTER_SANITIZE_STRING);
   $password = password_hash($_POST['password'], PASSWORD_DEFAULT);
   $role = $_POST['role'];

   // Manager restriction
   if ($user_role === 'manager' && in_array($role, ['admin', 'manager'])) {
      echo "<script>alert('Managers can only add staff or customers!');</script>";
   } else {
      // Handle image upload
      $image_name = $_FILES['profile_image']['name'];
      $image_tmp_name = $_FILES['profile_image']['tmp_name'];
      $image_folder = '../images/';
      $image_new_name = '';

      if (!empty($image_name)) {
         $ext = pathinfo($image_name, PATHINFO_EXTENSION);
         $image_new_name = uniqid('user_', true) . '.' . $ext;
         $target_file = $image_folder . $image_new_name;
         if (!file_exists($image_folder))
            mkdir($image_folder, 0777, true);
         move_uploaded_file($image_tmp_name, $target_file);
      }

      $add_user = $conn->prepare("INSERT INTO users (username, gmail, phone, password, role, profile_image) VALUES (?, ?, ?, ?, ?, ?)");
      $add_user->execute([$username, $gmail, $phone, $password, $role, $image_new_name]);

      $user_id = $conn->lastInsertId();

      $log_action = $conn->prepare("INSERT INTO admin_actions (user_id, action_type, description) VALUES (?, 'add', ?)");
      $log_action->execute([$admin_id, 'Added new user ID: ' . $user_id]);

      echo "<script>alert('User added successfully!'); window.location.href='crud_users.php';</script>";
      exit();
   }
}

// --- FETCH USERS ---
$user_role = $_SESSION['user_role'] ?? '';

if ($user_role === 'admin') {
   $fetch_users = $conn->prepare("SELECT * FROM users ORDER BY created_at DESC");
} else {
   // Manager sees only staff + customers
   $fetch_users = $conn->prepare("SELECT * FROM users WHERE role IN ('staff','customer') ORDER BY created_at DESC");
}
$fetch_users->execute();
$users = $fetch_users->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="en">

<head>
   <meta charset="UTF-8">
   <title>Manage Users</title>
   <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.2.1/css/all.min.css">
   <link rel="stylesheet" href="../css/crud_product.css">
</head>

<body>
   <section class="home-section">
      <div class="product-header">
         <h3>User Management</h3>
         <button class="popup-trigger"><i class="fa-solid fa-plus"></i> Add User</button>

         <!-- ADD USER POPUP -->
         <div id="popup-overlay" class="popup-overlay">
            <div class="product-form">
               <div class="product-container">
                  <form action="" method="POST" enctype="multipart/form-data" class="product_form">
                     <div class="close-container"><span class="close-btn">&times;</span></div>
                     <h2>Add User</h2>

                     <div class="input-group">
                        <span class="icon"><i class="fa-solid fa-user"></i></span>
                        <input type="text" name="username" placeholder="Enter username" required maxlength="100">
                     </div>

                     <div class="input-group">
                        <span class="icon"><i class="fa-solid fa-envelope"></i></span>
                        <input type="email" name="gmail" placeholder="Enter email" required>
                     </div>

                     <div class="input-group">
                        <span class="icon"><i class="fa-solid fa-phone"></i></span>
                        <input type="text" name="phone" placeholder="Enter phone number">
                     </div>

                     <div class="input-group">
                        <span class="icon"><i class="fa-solid fa-lock"></i></span>
                        <input type="password" name="password" placeholder="Enter password" required>
                     </div>

                     <div class="input-group">
                        <label>Role:</label>
                        <select name="role" required>
                           <?php if ($current_role === 'admin'): ?>
                              <option value="admin">Admin</option>
                              <option value="manager">Manager</option>
                           <?php endif; ?>
                           <option value="staff">Staff</option>
                           <option value="customer">Customer</option>
                        </select>
                     </div>

                     <div class="input-group">
                        <span class="icon"><i class="fa-solid fa-image"></i></span>
                        <input type="file" name="profile_image" accept="image/*">
                     </div>

                     <input type="submit" class="add-btn" name="add" value="Add User">
                  </form>
               </div>
            </div>
         </div>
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
                           <img src="../images/<?= htmlspecialchars($user['profile_image']); ?>" alt="Profile Image">
                        <?php else: ?>
                           <img src="../images/default.png" alt="No Image">
                        <?php endif; ?>
                     </div>
                  </td>
                  <td><?= htmlspecialchars($user['username']); ?></td>
                  <td><?= htmlspecialchars($user['gmail']); ?></td>
                  <td><?= htmlspecialchars($user['phone']); ?></td>
                  <td><?= ucfirst($user['role']); ?></td>
                  <td><?= $user['created_at']; ?></td>
                  <td><a href="update_user.php?id=<?= $user['user_id']; ?>" class="btn edit">Update</a></td>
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

   <script src="../js/popup.js"></script>
</body>

</html>