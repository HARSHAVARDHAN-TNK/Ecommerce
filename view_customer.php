<?php include 'navbar.php'; ?>
<!DOCTYPE html>
<html>
<head>
  <title>View Customers</title>
  <link rel="stylesheet" href="style.css">
</head>
<body>
  <h2>Registered Customers</h2>
  <table border="1" cellpadding="10">
    <tr><th>ID</th><th>Name</th><th>Email</th><th>Address</th></tr>
    <?php
    include 'db.php';
    $result = $conn->query("SELECT * FROM customers");
    if ($result->num_rows > 0) {
        while ($row = $result->fetch_assoc()) {
            echo "<tr>";
            echo "<td>".$row['id']."</td>";
            echo "<td>".$row['name']."</td>";
            echo "<td>".$row['email']."</td>";
            echo "<td>".$row['address']."</td>";
            echo "</tr>";
        }
    } else {
        echo "<tr><td colspan='4'>No customers found</td></tr>";
    }
    ?>
  </table>
</body>
</html>