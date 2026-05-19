<?php 
if(session_status() === PHP_SESSION_NONE) session_start(); 
?>

<!DOCTYPE html>
<html>
<head>
    <title>Smart Parking</title>
    <link rel="stylesheet" href="/smart_parking/assets/css/style.css">
</head>
<body>

<nav class="navbar">

    <!-- LOGO -->
    <h1 class="logo">
        <a href="/smart_parking/index.php">SmartPark</a>
    </h1>

    <!-- MAIN NAV (ALWAYS VISIBLE) -->
    <div class="nav-links">
        <a href="/smart_parking/index.php">Home</a>
        <a href="/smart_parking/dashboard.php">Parking</a>
        <a href="/smart_parking/my_reservation.php">My Reservation</a>
    </div>

    <!-- AUTH NAV (CHANGES BASED ON LOGIN) -->
    <div class="auth-links">
        <?php if(isset($_SESSION['user_id'])): ?>
            <span class="welcome">Hi, <?php echo $_SESSION['name']; ?></span>
            <a href="/smart_parking/logout.php" class="btn logout">Logout</a>
        <?php else: ?>
            <a href="/smart_parking/login.php" class="btn">Login</a>
            <a href="/smart_parking/register.php" class="btn register">Register</a>
        <?php endif; ?>
    </div>

</nav>