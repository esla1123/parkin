<?php
include 'includes/phpqrcode/qrlib.php';
include 'includes/db.php';

$id = $_GET['id'];

$data = "http://localhost/smart_parking/validate_qr.php?id=$id";
$file = "assets/qrcodes/qr_$id.png";

QRcode::png($data, $file, QR_ECLEVEL_L, 5);
?>

<?php include 'includes/header.php'; ?>

<h2 style="text-align:center;">Your QR Code</h2>

<div style="text-align:center;">
    <img src="<?php echo $file; ?>">
    <p>Show this at entry</p>
</div>

<?php include 'includes/footer.php'; ?>