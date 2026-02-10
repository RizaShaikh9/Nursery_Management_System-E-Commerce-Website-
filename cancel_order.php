<?php
session_start();
include 'config.php';

// User must be logged in
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

if (isset($_GET['order_id'])) {
    $order_id = intval($_GET['order_id']);
    $user_id = $_SESSION['user_id'];

    // Check if this order belongs to the user
    $check = mysqli_query($conn, "SELECT * FROM orders WHERE order_id=$order_id AND user_id=$user_id");

    if (mysqli_num_rows($check) == 1) {

        // Update status → Cancelled (DON'T delete)
        $update = mysqli_query($conn, 
            "UPDATE orders SET status='Cancelled' WHERE order_id=$order_id"
        );

        if ($update) {
            echo "<script>alert('Order Cancelled Successfully.');
            window.location='user-orders.php';</script>";
        } else {
            echo "<script>alert('Failed to cancel order.'); 
            window.location='user-orders.php';</script>";
        }

    } else {
        echo "<script>alert('Invalid Order.'); 
        window.location='user-orders.php';</script>";
    }
}
?>
