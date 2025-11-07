<?php
include 'db_connect.php';

$vendor_id = $_GET['vendor_id'];

$sql = "SELECT * FROM products WHERE vendor_id='$vendor_id'";
$result = $conn->query($sql);

$items = [];
while ($row = $result->fetch_assoc()) {
    $items[] = $row;
}

echo json_encode($items);

$conn->close();
?>
