<?php
session_start();
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    die("Access denied. Only admin can perform this action.");
}
include 'db.php';

$id = $_GET['id'];
$sql = "DELETE FROM products WHERE id=$id";
$conn->query($sql);

header("Location: products.php");
exit;
?>