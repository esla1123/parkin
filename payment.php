<?php
session_start();
$reservation_id = $_GET['reservation_id'];
?>

<?php include 'includes/header.php'; ?>

<h2 style="text-align:center;">Complete Payment</h2>

<div style="text-align:center;">
    <div id="paypal-button-container"></div>
</div>

<script src="https://www.paypal.com/sdk/js?client-id=YOUR_CLIENT_ID&currency=USD"></script>

<script>
paypal.Buttons({
    createOrder: function(data, actions) {
        return actions.order.create({
            purchase_units: [{
                amount: { value: '5.00' }
            }]
        });
    },

    onApprove: function(data, actions) {
        return actions.order.capture().then(function(details) {
            window.location.href = "verify_payment.php?reservation_id=<?php echo $reservation_id; ?>&payment_id=" + details.id;
        });
    }

}).render('#paypal-button-container');
</script>

<?php include 'includes/footer.php'; ?>