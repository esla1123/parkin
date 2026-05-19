<?php
include 'includes/db.php';

$id = $_GET['id'];

$res = $conn->query("SELECT * FROM reservations WHERE id='$id'");
$data = $res->fetch_assoc();

if($data && $data['payment_status'] == 'paid'){
    echo "✅ VALID ENTRY";
} else {
    echo "❌ INVALID OR UNPAID";
}