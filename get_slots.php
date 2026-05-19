<?php
include '../includes/db.php';
$result = $conn->query("SELECT * FROM parking_slots");
echo json_encode($result->fetch_all(MYSQLI_ASSOC));
?>