<?php 
include 'includes/header.php';
include 'includes/db.php'; // 👈 IMPORTANT: make sure this exists and connects $conn

// =======================
// SAFE DEFAULTS (PREVENT ERRORS)
// =======================
$total_users = 0;
$active_reservations = 0;
$available_slots = 0;
$reservations = null;

// =======================
// TOTAL USERS
// =======================
$result = $conn->query("SELECT COUNT(*) AS total FROM users");
if ($result) {
    $total_users = $result->fetch_assoc()['total'];
}

// =======================
// ACTIVE RESERVATIONS
// =======================
$result = $conn->query("SELECT COUNT(*) AS total FROM reservations WHERE status='active'");
if ($result) {
    $active_reservations = $result->fetch_assoc()['total'];
}

// =======================
// AVAILABLE SLOTS (FIXED TABLE NAME)
// =======================
$result = $conn->query("SELECT COUNT(*) AS total FROM parking_slots WHERE status='available'");
if ($result) {
    $available_slots = $result->fetch_assoc()['total'];
}

// =======================
// RECENT RESERVATIONS (FIXED + SAFE JOIN)
// =======================
$sql = "
SELECT 
    r.end_time,
    r.status,
    u.name,
    p.slot_number
FROM reservations r
JOIN users u ON r.user_id = u.id
JOIN parking_slots p ON r.slot_id = p.id
ORDER BY r.created_at DESC
LIMIT 10
";

$reservations = $conn->query($sql);
?>

<style>
.dashboard {
    max-width: 1100px;
    margin: 40px auto;
}

.cards {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
    gap: 20px;
}

.card {
    background: #fff;
    border-radius: 15px;
    padding: 25px;
    box-shadow: 0 5px 15px rgba(0,0,0,0.08);
    text-align: center;
    transition: 0.3s;
}

.card:hover {
    transform: translateY(-5px);
}

.card h2 {
    font-size: 32px;
    margin: 10px 0;
    color: #333;
}

.card p {
    color: #777;
}

.table-container table {
    width: 100%;
    border-collapse: collapse;
    color: #111 !important;  /* FORCE DARK TEXT */
    background: #fff;
}

.table-container th {
    background: #e6e6e6 !important;
    color: #111 !important;
    font-weight: 600;
}

.table-container td {
    color: #111 !important;  /* FORCE READABLE TEXT */
    background: #fff;
}

/* zebra rows */
.table-container tr:nth-child(even) td {
    background: #f7f7f7 !important;
}

/* hover effect */
.table-container tr:hover td {
    background: #eef3ff !important;
}

/* extra safety override (VERY IMPORTANT) */
.table-container * {
    color: #111;
}

</style>

<div class="dashboard">

    <h1 style="text-align:center;">Admin Dashboard</h1>

    <div class="cards">
        <div class="card">
            <p>Total Users</p>
            <h2><?php echo $total_users; ?></h2>
        </div>

        <div class="card">
            <p>Active Reservations</p>
            <h2><?php echo $active_reservations; ?></h2>
        </div>

        <div class="card">
            <p>Available Slots</p>
            <h2><?php echo $available_slots; ?></h2>
        </div>
    </div>

    <div class="table-container">
        <h3>Recent Reservations</h3>

        <table>
            <tr>
                <th>User</th>
                <th>Slot</th>
                <th>Status</th>
                <th>End Time</th>
            </tr>

            <?php if ($reservations && $reservations->num_rows > 0): ?>
                <?php while($row = $reservations->fetch_assoc()): ?>
                <tr>
                    <td><?php echo $row['name']; ?></td>
                    <td><?php echo $row['slot_number']; ?></td>
                    <td><?php echo $row['status']; ?></td>
                    <td><?php echo $row['end_time']; ?></td>
                </tr>
                <?php endwhile; ?>
            <?php else: ?>
                <tr>
                    <td colspan="4">No reservations found</td>
                </tr>
            <?php endif; ?>

        </table>
    </div>

</div>

<?php include 'includes/footer.php'; ?>