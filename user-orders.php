<?php
session_start();
include 'config.php';

if(!isset($_SESSION['user_id'])){
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['user_id'];

// Handle feedback submission
if (isset($_POST['submit_feedback'])) {
    $order_id = $_POST['order_id'];
    $plant_quality = $_POST['plant_quality'];
    $service_rating = $_POST['service_rating'];
    $comments = mysqli_real_escape_string($conn, $_POST['comments']);

    mysqli_query($conn, "INSERT INTO feedback (user_id, order_id, plant_quality, service_rating, comments)
                         VALUES ('$user_id', '$order_id', '$plant_quality', '$service_rating', '$comments')");

    echo "<script>
            alert('Thank you! Your feedback has been submitted.');
            window.location.href='user-orders.php';
          </script>";
    exit();
}

$sql = "SELECT o.*, 
        (SELECT COUNT(*) FROM feedback WHERE feedback.order_id = o.order_id) AS already_feedback
        FROM orders o 
        WHERE o.user_id = $user_id 
        ORDER BY o.order_id DESC";

$result = mysqli_query($conn, $sql);
?>
<!DOCTYPE html>
<html>
<head>
<title>My Orders</title>
<style>
table {
    width: 80%;
    margin: 40px auto;
    border-collapse: collapse;
}
table, th, td {
    border: 1px solid #ddd;
}
th, td {
    padding: 12px;
    text-align: center;
}
th {
    background: #4caf50;
    color: white;
}

.feedback-form {
    width: 50%;
    background: #f1f1f1;
    padding: 20px;
    margin: 20px auto;
    border-radius: 8px;
}
</style>
</head>
<body>

<h2 style="text-align:center;">My Orders</h2>

<table>
    <tr>
        <th>Order ID</th>
        <th>Date</th>
        <th>Total Amount</th>
        <th>Status</th>
        <th>Action</th>
    </tr>

<?php
if(mysqli_num_rows($result) > 0){
    while($row = mysqli_fetch_assoc($result)){

        echo "<tr>
            <td>{$row['order_id']}</td>
            <td>{$row['order_date']}</td>
            <td>₹{$row['total_amount']}</td>
            <td>{$row['status']}</td>
            <td>
                <a href='user-track-order.php?order_id={$row['order_id']}'>Track</a>
            ";

        // Cancel option
        if ($row['status'] == "Pending") {
            echo " | <a href='cancel_order.php?order_id={$row['order_id']}'
                    style='color:red;'
                    onclick=\"return confirm('Cancel this order?');\">Cancel</a>";
        }

        // Feedback option only if delivered and not yet given
        if ($row['status'] == "Delivered" && $row['already_feedback'] == 0) {
            echo " | <a href='user-orders.php?feedback={$row['order_id']}' style='color:blue;'>Give Feedback</a>";
        }

        echo "</td></tr>";
    }
} else {
    echo "<tr><td colspan='5'>No orders found.</td></tr>";
}
?>
</table>

<?php
// Show feedback FORM only if ?feedback= is set
if (isset($_GET['feedback'])) {
    $order_id = $_GET['feedback'];

    // Check if already submitted
    $check = mysqli_query($conn, "SELECT * FROM feedback WHERE order_id = $order_id");
    if (mysqli_num_rows($check) == 0) {
?>
<div class="feedback-form">
    <h3>Give Feedback for Order #<?php echo $order_id; ?></h3>

    <form method="POST">
        <input type="hidden" name="order_id" value="<?php echo $order_id; ?>">

        <label>Plant Quality:</label><br>
        <select name="plant_quality" required>
            <option>Excellent</option>
            <option>Good</option>
            <option>Average</option>
            <option>Poor</option>
        </select><br><br>

        <label>Service Rating:</label><br>
        <select name="service_rating" required>
            <option>Excellent</option>
            <option>Good</option>
            <option>Average</option>
            <option>Poor</option>
        </select><br><br>

        <label>Comments:</label><br>
        <textarea name="comments" rows="4" style="width:100%;"></textarea><br><br>

        <button type="submit" name="submit_feedback" style="padding:10px 20px; background:#4caf50; color:white; border:none; border-radius:4px;">
            Submit Feedback
        </button>
    </form>
</div>

<?php 
    }
}
?>

</body>
</html>
