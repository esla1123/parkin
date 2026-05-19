<?php
include 'db.php';

$now = date("Y-m-d H:i:s");

/* 🔥 EXPIRE RESERVATIONS */
$conn->query("
    UPDATE reservations 
    SET status='completed' 
    WHERE end_time <= '$now' AND status='active'
");

/* 🔥 FREE PARKING SLOTS */
$conn->query("
    UPDATE parking_slots 
    SET status='available' 
    WHERE id IN (
        SELECT slot_id FROM reservations 
        WHERE end_time <= '$now'
    )
");