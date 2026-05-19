<?php
$host = "localhost"; // use this instead of localhost
$user = "root";
$pass = "";
$db = "smart_parking";

$conn = new mysqli($host, $user, $pass, $db);

if ($conn->connect_error) {
    die("Database connection failed: " . $conn->connect_error);
}
?>



