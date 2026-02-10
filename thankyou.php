<?php
include 'config.php';
include 'header.php';

$order_id = isset($_GET['order_id']) ? intval($_GET['order_id']) : 0;
$order = null;
$order_items = [];

if ($order_id > 0) {
    // Fetch order details
    $result = mysqli_query($conn, "SELECT * FROM orders WHERE order_id = $order_id");
    $order = mysqli_fetch_assoc($result);

    // Fetch ordered items
    $items_result = mysqli_query($conn, "SELECT * FROM order_items WHERE order_id = $order_id");
    while ($row = mysqli_fetch_assoc($items_result)) {
        $order_items[] = $row;
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Thank You - GreenNest Nursery</title>
<style>
    body {
        font-family: 'Poppins', sans-serif;
        background: linear-gradient(135deg, #e8f5e9, #f1f8e9);
        margin: 0;
        padding: 0;
        color: #2e7d32;
    }

    .thankyou-container {
        max-width: 850px;
        margin: 70px auto;
        background: #ffffff;
        padding: 50px 40px;
        border-radius: 20px;
        text-align: center;
        box-shadow: 0 8px 30px rgba(0,0,0,0.12);
        position: relative;
        overflow: hidden;
    }

    .thankyou-container::before {
        content: "";
        position: absolute;
        top: -100px;
        left: -100px;
        width: 300px;
        height: 300px;
        background: rgba(76, 175, 80, 0.1);
        border-radius: 50%;
        z-index: 0;
    }

    .thankyou-container h1 {
        color: #1b5e20;
        margin-bottom: 10px;
        font-size: 34px;
        font-weight: 700;
        z-index: 1;
        position: relative;
    }

    .thankyou-container p {
        color: #4e4e4e;
        font-size: 16px;
        margin-bottom: 20px;
        z-index: 1;
        position: relative;
    }

    .order-details {
        background: #f9fbe7;
        border-radius: 16px;
        padding: 25px;
        margin-top: 25px;
        text-align: left;
        z-index: 1;
        position: relative;
        box-shadow: inset 0 0 10px rgba(0,0,0,0.05);
    }

    .order-details h3 {
        color: #33691e;
        margin-bottom: 15px;
        font-size: 20px;
    }

    .order-info p {
        font-size: 15px;
        color: #555;
        margin: 4px 0;
    }

    .order-item {
        display: flex;
        align-items: center;
        background: #ffffff;
        border-radius: 12px;
        margin-top: 12px;
        padding: 10px 15px;
        box-shadow: 0 3px 8px rgba(0,0,0,0.08);
        transition: 0.3s;
    }

    .order-item:hover {
        transform: translateY(-3px);
        box-shadow: 0 6px 12px rgba(0,0,0,0.12);
    }

    .order-item img {
        width: 70px;
        height: 70px;
        border-radius: 12px;
        object-fit: cover;
        margin-right: 20px;
        border: 2px solid #c8e6c9;
    }

    .item-info {
        flex: 1;
    }

    .item-info strong {
        display: block;
        color: #1b5e20;
        font-size: 16px;
        margin-bottom: 5px;
    }

    .item-info span {
        color: #444;
        font-size: 14px;
    }

    .total {
        text-align: right;
        font-weight: bold;
        color: #1b5e20;
        margin-top: 15px;
        font-size: 18px;
    }

    .continue-btn {
        display: inline-block;
        margin-top: 35px;
        background: linear-gradient(135deg, #66bb6a, #43a047);
        color: white;
        text-decoration: none;
        padding: 14px 28px;
        border-radius: 10px;
        font-weight: 600;
        font-size: 16px;
        transition: all 0.3s ease;
        box-shadow: 0 4px 12px rgba(67,160,71,0.4);
    }

    .continue-btn:hover {
        background: linear-gradient(135deg, #2e7d32, #388e3c);
        transform: translateY(-2px);
        box-shadow: 0 6px 18px rgba(46,125,50,0.4);
    }

    .emoji {
        font-size: 40px;
        margin-bottom: 10px;
        animation: bounce 1.2s infinite;
    }

    @keyframes bounce {
        0%, 100% { transform: translateY(0); }
        50% { transform: translateY(-8px); }
    }

    @media (max-width: 768px) {
        .thankyou-container {
            width: 90%;
            padding: 30px 20px;
        }
        .order-item {
            flex-direction: column;
            align-items: flex-start;
        }
        .order-item img {
            margin-bottom: 10px;
        }
        .total {
            text-align: center;
        }
    }
</style>
</head>
<body>

<div class="thankyou-container">
    <div class="emoji">🎉</div>
    <h1>Thank You for Your Order!</h1>

    <?php if ($order): ?>
        <p>Dear <strong><?php echo htmlspecialchars($order['customer_name']); ?></strong>, your order has been placed successfully.<br>
        We’ll deliver your beautiful plants soon 🌿</p>

        <div class="order-details">
            <h3>Order Summary</h3>

            <div class="order-info">
                <p><strong>Order ID:</strong> #<?php echo $order['order_id']; ?></p>
                <p><strong>Delivery Address:</strong> <?php echo htmlspecialchars($order['address']); ?></p>
            </div>

            <?php foreach ($order_items as $item): ?>
                <div class="order-item">
                    <img src="uploads/products/<?php echo htmlspecialchars($item['product_name']); ?>.jpg" alt="Plant Image">
                    <div class="item-info">
                        <strong><?php echo htmlspecialchars($item['product_name']); ?></strong>
                        <span>Quantity: <?php echo $item['quantity']; ?> × ₹<?php echo $item['price']; ?></span>
                    </div>
                </div>
            <?php endforeach; ?>

            <p class="total">Total Amount: ₹<?php echo $order['total_amount']; ?></p>
        </div>

        <a href="shop.php" class="continue-btn">Continue Shopping 🌱</a>
    <?php else: ?>
        <p>Order not found. Please go back and try again.</p>
        <a href="shop.php" class="continue-btn">Back to Shop</a>
    <?php endif; ?>
</div>

</body>
</html>
