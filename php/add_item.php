<?php
include 'db_connect.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $vendor_id = $_POST['vendor_id'];
    $name = $_POST['name'];
    $price = $_POST['price'];

    $sql = "INSERT INTO products (vendor_id, name, price) VALUES ('$vendor_id', '$name', '$price')";
    if ($conn->query($sql) === TRUE) {
        echo "success";
    } else {
        echo "error: " . $conn->error;
    }
}

$conn->close();
?>
