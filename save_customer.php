<?php
include 'db.php';

$name = $_POST['name'];
$email = $_POST['email'];
$address = $_POST['address'];

$sql = "INSERT INTO customers (name, email, address) VALUES ('$name', '$email', '$address')";
if ($conn->query($sql)) {
    echo "✅ Customer registered! <a href='view_customers.php'>View Customers</a>";
} else {
    echo "❌ Error: " . $conn->error;
}
?>