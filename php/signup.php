<?php
include 'db_connect.php';

// Receive data from signup form
$name = $_POST['name'];
$email = $_POST['email'];
$password = $_POST['password'];
$role = $_POST['role'];      // admin / vendor / user
$category = isset($_POST['category']) ? $_POST['category'] : '';  // only for vendor

// Insert query
$sql = "INSERT INTO users (name, email, password, role, category)
        VALUES ('$name', '$email', '$password', '$role', '$category')";

if ($conn->query($sql)) {
    echo "success";
} else {
    echo "error";
}

$conn->close();
?>
