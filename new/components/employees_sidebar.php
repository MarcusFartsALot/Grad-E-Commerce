<?php
include 'C:\xampp\htdocs\PHPASS\new\includes\auth.php';
// Allow only admin or manager
requireRoles(['admin', 'manager', 'staff']);

include_once __DIR__ . '/../includes/config.php';
include_once __DIR__ . '/../includes/connect.php';
?>

<!DOCTYPE html>
<html lang="en" dir="ltr">

<head>
  <meta charset="UTF-8">
  <title>Admin Dashboard</title>
  <link rel="stylesheet" href="<?= BASE_URL ?>css/sidebar.css">
  <link href='https://unpkg.com/boxicons@2.0.7/css/boxicons.min.css' rel='stylesheet'>
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
</head>

<body>
  <div class="sidebar">
    <div class="logo-details">
      <i class='bx bxl-c-plus-plus icon'></i>
      <div class="logo_name">
        <?php echo ucfirst($_SESSION['user_role']); ?>
      </div>
      <i class='bx bx-menu' id="btn"></i>
    </div>

    <!-- Common for Admin, Manager & Staff -->
    <li>
      <a href="<?= BASE_URL ?>shared/employees_home.php">
        <i class='bx bx-grid-alt'></i>
        <span class="links_name">Dashboard</span>
      </a>
      <span class="tooltip">Dashboard</span>
    </li>

    <li>
      <a href="<?= BASE_URL ?>shared/prod/productList.php">
        <i class='bx bx-box'></i>
        <span class="links_name">Products</span>
      </a>
      <span class="tooltip">Manage Products</span>
    </li>

    <!-- Admin only -->
    <?php if ($_SESSION['user_role'] === 'admin'): ?>
      <li>
        <a href="../admin/admin_crud_banner.php">
          <i class='bx bx-image-alt'></i>
          <span class="links_name">Banners</span>
        </a>
        <span class="tooltip">Banners</span>
      </li>
    <?php endif; ?>

    <!-- Manager only -->
    <?php if ($_SESSION['user_role'] === 'manager'): ?>
      <li>
        <a href="<?= BASE_URL ?>shared/crud_users.php">
          <i class='bx bx-user'></i>
          <span class="links_name">Manage Staff</span>
        </a>
        <span class="tooltip">User Management</span>
      </li>
    <?php endif; ?>

    <li>
      <a href="<?= BASE_URL ?>shared/edit_profile.php">
        <i class='bx bx-user-circle'></i>
        <span class="links_name">Profile</span>
      </a>
      <span class="tooltip">Edit Profile</span>
    </li>

    <li class="profile">
      <div class="profile-details">
        <img src="../images/<?php echo htmlspecialchars($_SESSION['profile_image'] ?? 'default.png'); ?>"
          alt="Profile Picture">
        <div class="name_job">
          <div class="name"><?php echo htmlspecialchars($_SESSION['name']); ?></div>
          <div class="job"><?php echo ucfirst($_SESSION['user_role']); ?></div>
        </div>
        <a href="../includes/logout.php" title="Logout"><i class='bx bx-log-out' id="log_out"></i></a>
      </div>
    </li>
  </div>

  <script>
    let sidebar = document.querySelector(".sidebar");
    let offBtn = document.querySelector("#btn");

    offBtn.addEventListener("click", () => {
      sidebar.classList.toggle("open");
      menuBtnChange();
    });

    function menuBtnChange() {
      if (sidebar.classList.contains("open")) {
        offBtn.classList.replace("bx-menu", "bx-menu-alt-right");
      } else {
        offBtn.classList.replace("bx-menu-alt-right", "bx-menu");
      }
    }
  </script>
</body>

</html>