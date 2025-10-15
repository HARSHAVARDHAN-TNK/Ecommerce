<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
?>
<nav style="background:#333; padding:10px;">
  <a href="index.php" style="color:white; margin-right:15px;">Home</a>
  <a href="products.php" style="color:white; margin-right:15px;">Products</a>
  <a href="customer_register.php" style="color:white; margin-right:15px;">Register</a>
  <a href="cart.php">Cart</a> |

  <?php if (isset($_SESSION['role']) && $_SESSION['role'] == 'admin'): ?>
      <a href="admin_dashboard.php" style="color:yellow; margin-right:15px;">Admin Panel</a>
  <?php endif; ?>

  <?php if (isset($_SESSION['username'])): ?>
      <span style="color:white; margin-right:15px;">Welcome, <?= $_SESSION['username'] ?></span>
      <a href="logout.php" style="color:red;">Logout</a>
  <?php else: ?>
      <a href="login.php" style="color:white;">Login</a>
  <?php endif; ?>
</nav>