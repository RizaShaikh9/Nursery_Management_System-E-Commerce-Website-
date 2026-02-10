<?php
session_start();
include 'config.php';

if(!isset($_SESSION['user_id'])){
    header("Location: login.php");
    exit();
}

$order_id = $_GET['order_id'];

// Insert feedback
if(isset($_POST['submit_feedback'])){
    $quality = $_POST['quality'];
    $service = $_POST['service'];
    $comments = mysqli_real_escape_string($conn, $_POST['comments']);
    $user_id = $_SESSION['user_id'];

    $sql = "INSERT INTO feedback (order_id, user_id, quality_rating, service_rating, comments)
            VALUES ('$order_id', '$user_id', '$quality', '$service', '$comments')";
    mysqli_query($conn, $sql);

    echo "<script>alert('Thank you for your feedback!'); window.location='user-orders.php';</script>";
    exit();
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Order Feedback</title>
<style>
body { font-family: Arial; background:#f2f2f2; }
.container {
    width: 50%;
    margin: 40px auto;
    background: #fff;
    padding: 25px;
    border-radius: 8px;
    box-shadow: 0 2px 10px rgba(0,0,0,0.1);
}
label { font-weight: bold; }
input, select, textarea {
    width: 100%; padding: 10px;
    margin-top: 8px; margin-bottom: 20px;
}
button {
    background: #4caf50; color: #fff;
    padding: 10px 20px; border: none;
    border-radius: 6px; cursor: pointer;
}
button:hover { background: #43a047; }
</style>
</head>
<body>

<div class="container">
    <h2>Rate Your Experience</h2>
    <form method="POST">

        <label>Plant Quality:</label>
        <select name="quality" required>
            <option value="">Select rating</option>
            <option>1 - Poor</option>
            <option>2 - Average</option>
            <option>3 - Good</option>
            <option>4 - Very Good</option>
            <option>5 - Excellent</option>
        </select>

        <label>Service Quality:</label>
        <select name="service" required>
            <option value="">Select rating</option>
            <option>1 - Poor</option>
            <option>2 - Average</option>
            <option>3 - Good</option>
            <option>4 - Very Good</option>
            <option>5 - Excellent</option>
        </select>

        <label>Your Comments:</label>
        <textarea name="comments" rows="5" placeholder="Write your experience..." required></textarea>

        <button type="submit" name="submit_feedback">Submit Feedback</button>
    </form>
</div>

</body>
</html>
