<?php
session_start();
include 'config.php';

// Redirect if cart is empty
if (empty($_SESSION['cart'])) {
    echo "<script>alert('Your cart is empty!'); window.location='shop.php';</script>";
    exit;
}

// Handle order confirmation
if (isset($_POST['confirm_order'])) {

    $name    = mysqli_real_escape_string($conn, $_POST['name']);
    $address = mysqli_real_escape_string($conn, $_POST['address']);
    $phone   = mysqli_real_escape_string($conn, $_POST['phone']);

    // Calculate total amount
    $total_amount = 0;
    foreach ($_SESSION['cart'] as $item) {
        $total_amount += $item['price'] * $item['quantity'];
    }

    // Insert into orders table
    $insert_order = $conn->prepare(
        "INSERT INTO orders (user_id, customer_name, address, phone, total_amount) 
        VALUES (?, ?, ?, ?, ?)"
    );
    $insert_order->bind_param("isssd", $_SESSION['user_id'], $name, $address, $phone, $total_amount);

    if ($insert_order->execute()) {

        $order_id = $insert_order->insert_id;

        // Insert products into order_items
        $item_stmt = $conn->prepare(
            "INSERT INTO order_items (order_id, product_name, quantity, price) 
            VALUES (?, ?, ?, ?)"
        );

        foreach ($_SESSION['cart'] as $item) {

            // FIXED BUG 🔥
            $product_name = $item['name'];  // Correct key

            $quantity = $item['quantity'];
            $price    = $item['price'];

            $item_stmt->bind_param("isid", $order_id, $product_name, $quantity, $price);
            $item_stmt->execute();
        }

        // Clear cart
        unset($_SESSION['cart']);

        echo "<script>
                window.location='thankyou.php?order_id={$order_id}';
              </script>";
        exit;

    } else {
        echo "<script>alert('Something went wrong while placing your order.');</script>";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Checkout - GreenNest Nursery</title>
<link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet">
<style>
body {
    font-family: 'Poppins', sans-serif;
    background: #f9fafb;
    margin: 0;
    padding: 0;
    color: #333;
}
.checkout-container {
    max-width: 900px;
    margin: 50px auto;
    background: #fff;
    padding: 40px;
    border-radius: 12px;
    box-shadow: 0 10px 25px rgba(0,0,0,0.1);
}
.checkout-container h2 {
    text-align: center;
    color: #2d6a4f;
    font-size: 28px;
    margin-bottom: 25px;
}
form {
    display: flex;
    flex-direction: column;
    gap: 15px;
}
label {
    font-weight: 600;
    color: #1b4332;
}
input[type="text"], textarea {
    padding: 12px;
    border: 1px solid #ccc;
    border-radius: 8px;
    font-size: 15px;
    width: 100%;
    resize: none;
}
.checkout-btn {
    background: #52b788;
    color: #fff;
    border: none;
    padding: 14px;
    border-radius: 8px;
    font-size: 16px;
    font-weight: 600;
    cursor: pointer;
    transition: background 0.3s;
}
.checkout-btn:hover {
    background: #40916c;
}
.order-summary {
    margin-top: 30px;
    border-top: 2px solid #d8f3dc;
    padding-top: 20px;
}
.order-summary h3 {
    color: #2d6a4f;
    margin-bottom: 10px;
}
.order-summary table {
    width: 100%;
    border-collapse: collapse;
}
.order-summary th, .order-summary td {
    padding: 12px;
    text-align: center;
    border-bottom: 1px solid #eee;
}
.order-summary th {
    background: #2d6a4f;
    color: #fff;
}
.total {
    text-align: right;
    font-size: 20px;
    color: #1b4332;
    font-weight: bold;
    margin-top: 10px;
}
</style>
</head>
<body>

<?php include 'header.php'; ?>

<div class="checkout-container">
    <h2><i class="fa-solid fa-cash-register"></i> Checkout (Cash on Delivery)</h2>

    <form method="POST">
        <label>Full Name:</label>
        <input type="text" name="name" required>

        <label>Address:</label>
        <textarea name="address" rows="3" required></textarea>

        <label>Phone Number:</label>
        <input type="text" name="phone" required>

        <div class="order-summary">
            <h3>Order Summary</h3>
            <table>
                <tr>
                    <th>Plant</th>
                    <th>Price</th>
                    <th>Qty</th>
                    <th>Subtotal</th>
                </tr>

                <?php
                $grand_total = 0;
                foreach ($_SESSION['cart'] as $item) {
                    $subtotal = $item['price'] * $item['quantity'];
                    $grand_total += $subtotal;

                    echo "<tr>
                            <td>{$item['name']}</td>
                            <td>₹".number_format($item['price'], 2)."</td>
                            <td>{$item['quantity']}</td>
                            <td>₹".number_format($subtotal, 2)."</td>
                          </tr>";
                }
                ?>
            </table>

            <div class="total">
                Grand Total: ₹<?php echo number_format($grand_total, 2); ?>
            </div>
        </div>

        <button type="submit" name="confirm_order" class="checkout-btn">Confirm Order</button>
    </form>
</div>

</body>
</html>
