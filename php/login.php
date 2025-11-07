<?php
session_start();
include 'db_connect.php';

$email = $_POST['email'];
$password = $_POST['password'];

$sql = "SELECT * FROM users WHERE email='$email' AND password='$password'";
$result = $conn->query($sql);

if ($result->num_rows > 0) {
    $row = $result->fetch_assoc();
    $_SESSION['user'] = $row;

    if ($row['role'] == 'admin') {
        echo "admin";
    } elseif ($row['role'] == 'vendor') {
        echo "vendor";
    } else {
        echo "user";
    }
} else {
    echo "error";
}

$conn->close();
?>
