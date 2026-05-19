<?php
session_start();
include 'includes/db.php';

$reservation_id = $_GET['reservation_id'];
$payment_id = $_GET['payment_id'];

// Mark as paid
$conn->query("UPDATE reservations SET payment_status='paid', payment_id='$payment_id' WHERE id='$reservation_id'");

// Redirect to QR page
header("Location: generate_qr.php?id=$reservation_id");
exit();