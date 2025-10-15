<?php
session_start();
$conn = mysqli_connect("localhost", "root", "", "ecommerce");
if (!$conn) { die("DB connection failed: " . mysqli_connect_error()); }

$result = mysqli_query($conn, "SELECT * FROM products");
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>E‑commerce Site</title>
  <link rel="stylesheet" href="style.css">
</head>
<body>
<header class="site-header">
  <h1>Welcome to Our E‑commerce Site</h1>
  <nav>
    <ul>
      <li><a href="index.php">Products</a></li>
      <li><a href="cart.php">Cart (<?php echo isset($_SESSION['cart']) ? count($_SESSION['cart']) : 0; ?>)</a></li>
      <?php if (isset($_SESSION['user'])): ?>
        <li>Hello, <?php echo htmlspecialchars($_SESSION['user']); ?></li>
        <?php if ($_SESSION['user'] === 'admin'): ?>
          <li><a href="admin.php">Admin Panel</a></li>
        <?php endif; ?>
        <li><a href="logout.php">Logout</a></li>
      <?php else: ?>
        <li><a href="login.php">Login</a></li>
        <li><a href="register.php">Register</a></li>
      <?php endif; ?>
    </ul>
  </nav>
</header>

<div class="container">
  <div class="product-grid">
    <?php while($row = mysqli_fetch_assoc($result)): ?>
      <div class="product-card">
        <img src="<?php echo htmlspecialchars($row['image']); ?>" alt="<?php echo htmlspecialchars($row['name']); ?>">
        <h3><?php echo htmlspecialchars($row['name']); ?></h3>
        <p class="price">₹<?php echo number_format($row['price']); ?></p>
        <form method="post" action="cart.php">
          <input type="hidden" name="id" value="<?php echo $row['id']; ?>">
          <button type="submit">Add to Cart</button>
        </form>
      </div>
    <?php endwhile; ?>
  </div>
</div>

<footer class="site-footer">
  <p>&copy; 2025 E‑commerce Site</p>
</footer>
</body>
</html>