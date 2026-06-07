<?php
$host = "sql208.infinityfree.com";
$user = "if0_41934054";
$password = "YOUR_DATABASE_PASSWORD"; // User needs to replace this
$database = "if0_41934054_tguide";

$conn = new mysqli($host, $user, $password, $database);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Set charset to utf8mb4
$conn->set_charset("utf8mb4");
?>
