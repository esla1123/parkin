<?php
session_start();
include 'includes/db.php';
include 'send_email.php';

/* ✅ CHECK LOGIN */
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['user_id'];
$slot_id = $_POST['slot_id'] ?? null;

if (!$slot_id) {
    die("Invalid slot selection.");
}

/* ✅ TIME */
$start = date("Y-m-d H:i:s");
$end = date("Y-m-d H:i:s", strtotime("+15 minutes"));

/* ✅ INSERT RESERVATION */
$conn->query("INSERT INTO reservations (user_id, slot_id, start_time, end_time)
VALUES ('$user_id','$slot_id','$start','$end')");

/* ✅ UPDATE SLOT */
$conn->query("UPDATE parking_slots SET status='reserved' WHERE id='$slot_id'");

/* ✅ (OPTIONAL) GET USER EMAIL */
$user_q = $conn->query("SELECT email FROM users WHERE id='$user_id'");
$user = $user_q->fetch_assoc();
$user_email = $user['email'];

/* ✅ SEND EMAIL 
sendMail($user_email, "Booking Confirmed", "Your parking slot is reserved.");*/

/* ✅ REDIRECT */
header("Location: my_reservation.php");
exit();