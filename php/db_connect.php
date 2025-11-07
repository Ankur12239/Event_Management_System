<?php
// Database Connection File

$host = "localhost";   // XAMPP default host
$user = "root";        // default MySQL username
$pass = "";            // default password (blank)
$db   = "event_db";    // your database name

$conn = new mysqli($host, $user, $pass, $db);

if ($conn->connect_error) {
    die("❌ Database Connection Failed: " . $conn->connect_error);
}
// echo "✅ Connected Successfully";  // Uncomment this to test
?>
