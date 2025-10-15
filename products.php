<?php include 'navbar.php'; ?>
<!DOCTYPE html>
<html>
<head>
  <title>Products</title>
  <link rel="stylesheet" href="style.css">
</head>
<body>
  <h2>Products</h2>
  <table border="1" cellpadding="10">
    <tr>
      <th>ID</th>
      <th>Image</th>
      <th>Name</th>
      <th>Price</th>
      <?php if (isset($_SESSION['role']) && $_SESSION['role'] == 'admin'): ?>
        <th>Action</th>
      <?php endif; ?>
    </tr>
    <?php
    include 'db.php';
    $result = $conn->query("SELECT * FROM products");
    if ($result->num_rows > 0) {
        while ($row = $result->fetch_assoc()) {
            echo "<div class='product'>";
            echo "<img src='images/".$row['image']."' alt='".$row['name']."'>";
            echo "<strong>".$row['name']."</strong>";
            echo "<div class='price'>₹".$row['price']."</div>";
            echo "<form method='post' action='cart.php'>
                    <input type='hidden' name='id' value='".$row['id']."'>
                    <input type='hidden' name='name' value='".$row['name']."'>
                    <input type='hidden' name='price' value='".$row['price']."'>
                    <input type='submit' name='add_to_cart' value='Add to Cart'>
                 </form>";
            echo "</div>";
            if (isset($_SESSION['role']) && $_SESSION['role'] == 'admin') {
                echo "<td><a href='delete_product.php?id=".$row['id']."'>Delete</a></td>";
            }
            echo "</tr>";
        }
    } else {
        echo "<tr><td colspan='5'>No products available</td></tr>";
    }
    ?>
  </table>
</body>
</html>