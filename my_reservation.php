<?php
session_start();
include 'includes/db.php';

/* CHECK LOGIN FIRST */
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['user_id'];

/* FETCH RESERVATION */
$res = $conn->query("SELECT * FROM reservations WHERE user_id='$user_id' ORDER BY id DESC LIMIT 1");

if (!$res) {
    die("Query Error: " . $conn->error);
}

$data = $res->fetch_assoc();
?>

<?php include 'includes/header.php'; ?>

<h2 style="text-align:center;">Your Reservation</h2>

<?php if (!$data): ?>

    <!-- 🚫 NO RESERVATION -->
    <div style="text-align:center; margin-top:30px;">
        <p>You have no active reservation.</p>
        <a href="dashboard.php" class="btn">Reserve a Slot</a>
    </div>

<?php else: ?>

    <?php $end_time = strtotime($data['end_time']); ?>

    <div class="form-container">

        <p style="text-align:center;">
            Time left: <span id="timer"></span>
        </p>

        <div style="text-align:center; margin-top:15px;">
            <a href="generate_qr.php?id=<?php echo $data['id']; ?>" class="btn">
                View QR Code
            </a>
        </div>

    </div>

    <script>
    let endTime = <?php echo $end_time * 1000; ?>;

    function updateTimer() {
        let now = new Date().getTime();
        let distance = endTime - now;

        if (distance < 0) {
            document.getElementById("timer").innerHTML = "EXPIRED";
            return;
        }

        let minutes = Math.floor((distance % (1000 * 60 * 60)) / (1000 * 60));
        let seconds = Math.floor((distance % (1000 * 60)) / 1000);

        document.getElementById("timer").innerHTML = minutes + "m " + seconds + "s";
    }

    setInterval(updateTimer, 1000);
    </script>

<?php endif; ?>

<?php include 'includes/footer.php'; ?>