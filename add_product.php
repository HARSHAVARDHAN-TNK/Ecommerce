<?php
session_start();
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    die("Access denied. Only admin can perform this action.");
}
include 'db.php';
include 'navbar.php';
?>
<!DOCTYPE html>
<html>
<head>
  <title>Add Product</title>
  <link rel="stylesheet" href="style.css">
</head>
<body>
  <h2>Add Product</h2>
  <form method="post" action="" enctype="multipart/form-data">
    Name: <input type="text" name="name" required><br><br>
    Price: <input type="number" step="0.01" name="price" required><br><br>
    Image: <input type="file" name="image" accept="image/*" required><br><br>
    <input type="submit" name="submit" value="Add Product">
  </form>
</body>
</html>
<?php
if (isset($_POST['submit'])) {
    $name = $_POST['name'];
    $price = $_POST['price'];

    // Handle image upload
    $targetDir = "images/";
    $imageName = basename($_FILES["image"]["name"]);
    $targetFile = $targetDir . $imageName;

    if (move_uploaded_file($_FILES["image"]["tmp_name"], $targetFile)) {
        $sql = "INSERT INTO products (name, price, image) VALUES ('$name', '$price', '$imageName')";
        if ($conn->query($sql)) {
            echo "✅ Product added successfully!";
        } else {
            echo "❌ Error: " . $conn->error;
        }
    } else {
        echo "❌ Failed to upload image.";
    }
}
?>