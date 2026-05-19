<?php
include 'includes/db.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $name = $_POST['name'];
    $email = $_POST['email'];
    $phone = $_POST['phone'];
    $car_plate = $_POST['car_plate'];
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);

    // ✅ CHECK IF EMAIL EXISTS FIRST
    $check = $conn->query("SELECT * FROM users WHERE email='$email'");

    if ($check->num_rows > 0) {

        $error = "⚠️ Email already registered. Please login.";

    } else {

        $sql = "INSERT INTO users (name, email, password, phone, car_plate) 
                VALUES ('$name','$email','$password','$phone','$car_plate')";

        if ($conn->query($sql) === TRUE) {
            header("Location: login.php");
            exit();
        } else {
            $error = "Something went wrong. Try again.";
        }
    }
}
?>

<?php include 'includes/header.php'; ?>

<body class="auth-body">

<div class="form-container">
    <h2>Create Account</h2>
	<?php if(isset($error)): ?>
    <p style="color:red; text-align:center;">
        <?php echo $error; ?>
    </p>
<?php endif; ?>
    <form method="POST">
        <input type="text" name="name" placeholder="Full Name" required>
        <input type="email" name="email" placeholder="Email" required>
        <input type="text" name="phone" placeholder="Phone Number" required>
        <input type="text" name="car_plate" placeholder="Car Plate Number" required>
        <input type="password" name="password" placeholder="Password" required>

        <button type="submit">Register</button>
    </form>

    <p>Already have an account? <a href="login.php">Login</a></p>
</div>

</body>

<?php include 'includes/footer.php'; ?>