<?php
session_start();
include 'includes/db.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
}

$result = $conn->query("SELECT * FROM parking_slots");
?>

<?php include 'includes/header.php'; ?>


<h2 style="text-align:center; margin-top:20px;">🚗 Smart Parking Dashboard</h2>
<p style="text-align:center; margin-top:10px;">
    Welcome back, <?php echo $_SESSION['name']; ?> 👋
</p>

<div class="grid">
<?php while($row = $result->fetch_assoc()): ?>
    <div class="slot <?php echo $row['status']; ?>">

        <h3>Slot <?php echo $row['slot_number']; ?></h3>

        <p>
            Status: 
            <strong>
                <?php echo ucfirst($row['status']); ?>
            </strong>
        </p>

        <?php if($row['status'] == 'available'): ?>
            <form method="POST" action="reserve.php">
                <input type="hidden" name="slot_id" value="<?php echo $row['id']; ?>">
                <button class="btn">Reserve Spot</button>
            </form>
        <?php else: ?>
            <p style="color:#ef4444;">Unavailable</p>
        <?php endif; ?>

    </div>
<?php endwhile; ?>
</div>

<?php include 'includes/footer.php'; ?>