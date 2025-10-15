<?php include 'navbar.php'; ?>
<!DOCTYPE html>
<html>
<head>
  <title>Customer Registration</title>
  <link rel="stylesheet" href="style.css">
</head>
<body>
  <h2>Customer Registration</h2>
  <form action="save_customer.php" method="post">
    Name: <input type="text" name="name" required><br><br>
    Email: <input type="email" name="email" required><br><br>
    Address: <textarea name="address" required></textarea><br><br>
    <input type="submit" value="Register">
  </form>
</body>
</html>