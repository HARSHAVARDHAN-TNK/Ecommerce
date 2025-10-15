<?php
session_start();
$conn = mysqli_connect("localhost", "root", "", "ecommerce");
if (!$conn) { die("DB connection failed: " . mysqli_connect_error()); }

// Restrict access to admin only
if (!isset($_SESSION['user']) || $_SESSION['user'] !== 'admin') {
    die("Access denied. Only admin can view this page.");
}

// ===== Add Product =====
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['add_product'])) {
    $name = $_POST['name'];
    $price = $_POST['price'];

    $targetDir = "images/";
    if (!is_dir($targetDir)) mkdir($targetDir);

    $fileName = time() . "_" . basename($_FILES["image"]["name"]);
    $targetFile = $targetDir . $fileName;

    if (move_uploaded_file($_FILES["image"]["tmp_name"], $targetFile)) {
        $sql = "INSERT INTO products (name, price, image) VALUES ('$name','$price','$targetFile')";
        mysqli_query($conn, $sql);
        echo "<p style='color:green;'>Product added successfully!</p>";
    } else {
        echo "<p style='color:red;'>Image upload failed!</p>";
    }
}

// ===== Update Product =====
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['update_product'])) {
    $id = intval($_POST['id']);
    $name = $_POST['name'];
    $price = $_POST['price'];

    if (!empty($_FILES["image"]["name"])) {
        $targetDir = "images/";
        if (!is_dir($targetDir)) mkdir($targetDir);

        $fileName = time() . "_" . basename($_FILES["image"]["name"]);
        $targetFile = $targetDir . $fileName;

        if (move_uploaded_file($_FILES["image"]["tmp_name"], $targetFile)) {
            $sql = "UPDATE products SET name='$name', price='$price', image='$targetFile' WHERE id=$id";
        } else {
            echo "<p style='color:red;'>Image upload failed!</p>";
            $sql = "UPDATE products SET name='$name', price='$price' WHERE id=$id";
        }
    } else {
        $sql = "UPDATE products SET name='$name', price='$price' WHERE id=$id";
    }

    mysqli_query($conn, $sql);
    echo "<p style='color:green;'>Product updated successfully!</p>";
}

// ===== Delete Product =====
if (isset($_GET['delete'])) {
    $id = intval($_GET['delete']);
    mysqli_query($conn, "DELETE FROM products WHERE id=$id");
    echo "<p style='color:red;'>Product deleted!</p>";
}

// ===== Fetch Products & Users =====
$products = mysqli_query($conn, "SELECT * FROM products");
$users = mysqli_query($conn, "SELECT id, username FROM users");
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Admin Dashboard</title>
  <link rel="stylesheet" href="style.css">
  <style>
    body { font-family: Arial, sans-serif; background: #f4f6f9; margin: 0; }
    header { background: #0078d7; color: #fff; padding: 15px; }
    header h1 { margin: 0; }
    header nav a { color: #fff; margin-right: 15px; text-decoration: none; }
    .admin-container { max-width: 1000px; margin: 30px auto; padding: 20px; }
    .admin-section { background: #fff; padding: 20px; margin-bottom: 30px; border-radius: 8px; box-shadow: 0 4px 12px rgba(0,0,0,0.08); }
    .admin-section h2 { margin-bottom: 15px; font-size: 22px; color: #0078d7; border-bottom: 2px solid #eee; padding-bottom: 8px; }
    .admin-section form input[type="text"],
    .admin-section form input[type="number"],
    .admin-section form input[type="file"] { width: 100%; padding: 10px; margin-bottom: 12px; border: 1px solid #ccc; border-radius: 6px; font-size: 15px; }
    .admin-section form button { padding: 12px 20px; background: #0078d7; color: #fff; border: none; border-radius: 6px; font-size: 15px; cursor: pointer; transition: background 0.2s; }
    .admin-section form button:hover { background: #005a9e; }
    .admin-table { width: 100%; border-collapse: collapse; margin-top: 15px; }
    .admin-table th, .admin-table td { border: 1px solid #ddd; padding: 10px; text-align: center; }
    .admin-table th { background: #0078d7; color: #fff; }
    .admin-table tr:nth-child(even) { background: #f9f9f9; }
    .admin-table img { max-width: 70px; border-radius: 4px; }
    .delete-btn { color: #fff; background: #d9534f; padding: 6px 12px; border-radius: 4px; text-decoration: none; font-size: 14px; }
    .delete-btn:hover { background: #c9302c; }
    .edit-btn { color: #fff; background: #5cb85c; padding: 6px 12px; border-radius: 4px; text-decoration: none; font-size: 14px; }
    .edit-btn:hover { background: #449d44; }
  </style>
</head>
<body>

<header>
  <h1>Admin Dashboard</h1>
  <nav>
    <a href="index.php">Back to Shop</a>
    <a href="logout.php">Logout</a>
  </nav>
</header>

<div class="admin-container">

  <!-- Add Product -->
  <div class="admin-section">
    <h2>Add Product</h2>
    <form method="post" enctype="multipart/form-data">
      <input type="text" name="name" placeholder="Product Name" required>
      <input type="number" name="price" placeholder="Price" required>
      <input type="file" name="image" required>
      <button type="submit" name="add_product">Add Product</button>
    </form>
  </div>

  <!-- Edit Product -->
  <?php if (isset($_GET['edit'])): 
    $editId = intval($_GET['edit']);
    $editProduct = mysqli_fetch_assoc(mysqli_query($conn, "SELECT * FROM products WHERE id=$editId"));
  ?>
  <div class="admin-section">
    <h2>Edit Product</h2>
    <form method="post" enctype="multipart/form-data">
      <input type="hidden" name="id" value="<?php echo $editProduct['id']; ?>">
      <input type="text" name="name" value="<?php echo htmlspecialchars($editProduct['name']); ?>" required>
      <input type="number" name="price" value="<?php echo $editProduct['price']; ?>" required>
      <p>Current Image:</p>
      <?php if (!empty($editProduct['image'])): ?>
        <img src="<?php echo $editProduct['image']; ?>" width="100"><br>
      <?php else: ?>
        <em>No image uploaded</em><br>
      <?php endif; ?>
      <input type="file" name="image">
      <button type="submit" name="update_product">Update Product</button>
    </form>
  </div>
  <?php endif; ?>

  <!-- Products -->
  <div class="admin-section">
    <h2>Manage Products</h2>
    <table class="admin-table">
      <tr>
        <th>ID</th><th>Name</th><th>Price</th><th>Image</th><th>Action</th>
      </tr>
      <?php while($p = mysqli_fetch_assoc($products)): ?>
      <tr>
        <td><?php echo $p['id']; ?></td>
        <td><?php echo htmlspecialchars($p['name']); ?></td>
        <td>₹<?php echo $p['price']; ?></td>
        <td>
          <?php if (!empty($p['image'])): ?>
            <img src="<?php echo $p['image']; ?>" alt="">
          <?php else: ?>
            <em>No image</em>
          <?php endif; ?>
        </td>
        <td>
          <a class="edit-btn" href="admin.php?edit=<?php echo $p['id']; ?>">Edit</a>
          <a class="delete-btn" href="admin.php?delete=<?php echo $p['id']; ?>" onclick="return confirm('Delete this product?')">Delete</a>
        </td>
      </tr>
      <?php endwhile; ?>
    </table>
  </div>

  <!-- Users -->
  <div class="admin-section">
    <h2>Registered Users</h2>
    <table class="admin-table">
      <tr><th>ID</th><th>Username</th></tr>
      <?php while($u = mysqli_fetch_assoc($users)): ?>
      <tr>
        <td><?php echo $u['id']; ?></td>
        <td><?php echo htmlspecialchars($u['username']); ?></td>
      </tr>
      <?php endwhile; ?>
    </table>
  </div>

</div>
</body>
</html>