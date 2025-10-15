<?php
session_start();
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    die("Access denied. Only admin can view this page.");
}
include 'navbar.php';
?>
<!DOCTYPE html>
<html>
<head>
  <title>Admin Dashboard</title>
  <link rel="stylesheet" href="style.css">
</head>
<body>
  <h2>Welcome, Admin</h2>
  <ul>
    <li><a href="add_product.php">Add Product</a></li>
    <li><a href="products.php">Manage Products</a></li>
    <li><a href="view_customers.php">View Customers</a></li>
    <li><a href="logout.php">Logout</a></li>
  </ul>
</body>
</html>