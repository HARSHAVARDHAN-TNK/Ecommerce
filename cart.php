<?php
session_start();
$conn = mysqli_connect("localhost", "root", "", "ecommerce");

// Add item to cart
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = $_POST['id'];
    if (!isset($_SESSION['cart'])) {
        $_SESSION['cart'] = [];
    }
    $_SESSION['cart'][] = $id;
    header("Location: cart.php");
    exit;
}

// Show cart items
$cartItems = [];
$total = 0;

if (!empty($_SESSION['cart'])) {
    $ids = implode(",", $_SESSION['cart']);
    $result = mysqli_query($conn, "SELECT * FROM products WHERE id IN ($ids)");
    while($row = mysqli_fetch_assoc($result)) {
        $cartItems[] = $row;
        $total += $row['price'];
    }
}
?>

<!DOCTYPE html>
<html>
<head>
  <title>Your Cart</title>
  <link rel="stylesheet" href="style.css">
</head>
<body>
<header class="site-header">
  <h1>Your Cart</h1>
  <nav><a href="index.php">Back to Shop</a></nav>
</header>

<div class="container">
  <?php if (empty($cartItems)): ?>
    <p>Your cart is empty.</p>
  <?php else: ?>
    <ul>
      <?php foreach($cartItems as $item): ?>
        <li><?php echo $item['name']; ?> - ₹<?php echo $item['price']; ?></li>
      <?php endforeach; ?>
    </ul>
    <h3>Total: ₹<?php echo $total; ?></h3>
  <?php endif; ?>
</div>
</body>
</html>