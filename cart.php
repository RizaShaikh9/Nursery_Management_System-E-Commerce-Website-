<?php
session_start();
include 'config.php';

// Update quantity
if (isset($_POST['update_qty'])) {
    $id = intval($_POST['id']);
    $quantity = intval($_POST['quantity']);
    if ($quantity > 0 && isset($_SESSION['cart'][$id])) {
        $_SESSION['cart'][$id]['quantity'] = $quantity;
    }
    header("Location: cart.php");
    exit();
}

// Remove item
if (isset($_GET['remove'])) {
    $remove_id = intval($_GET['remove']);
    if (isset($_SESSION['cart'][$remove_id])) {
        unset($_SESSION['cart'][$remove_id]);
    }
    header("Location: cart.php");
    exit();
}

// SIMPLE + CORRECT IMAGE FINDER
function findImageUrl($filename) {
    if (empty($filename)) {
        return 'uploads/products/placeholder.png';
    }

    $filePath = __DIR__ . '/uploads/products/' . $filename;

    if (file_exists($filePath)) {
        return 'uploads/products/' . $filename;   // Web path
    }

    return 'uploads/products/placeholder.png';
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>My Cart - GreenLeaf Nursery</title>
<link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet">
<style>
body {
    font-family: 'Poppins', sans-serif;
    margin: 0;
    background: #f9fafb;
    color: #333;
}
.cart-container {
    max-width: 1000px;
    margin: 50px auto;
    background: #fff;
    border-radius: 12px;
    box-shadow: 0 8px 25px rgba(0,0,0,0.1);
    padding: 30px;
}
.cart-container h2 {
    color: #2d6a4f;
    text-align: center;
    margin-bottom: 30px;
    font-size: 28px;
}
table {
    width: 100%;
    border-collapse: collapse;
}
th, td {
    padding: 15px;
    text-align: center;
    border-bottom: 1px solid #eee;
}
th {
    background: #2d6a4f;
    color: #fff;
    font-weight: 600;
}
tr:hover {
    background: #f1fdf4;
}
td img {
    border-radius: 6px;
    width: 70px;
    height: 70px;
    object-fit: cover;
}
.qty-input {
    width: 60px;
    text-align: center;
    padding: 5px;
    border: 1px solid #ccc;
    border-radius: 6px;
}
.update-btn {
    background: #40916c;
    color: #fff;
    border: none;
    padding: 6px 12px;
    border-radius: 6px;
    cursor: pointer;
}
.update-btn:hover {
    background: #2d6a4f;
}
.remove-btn {
    color: #fff;
    background: #e63946;
    padding: 6px 12px;
    border-radius: 6px;
    text-decoration: none;
    font-weight: bold;
    transition: background 0.2s;
    display:inline-block;
}
.remove-btn:hover {
    background: #c71f32;
}
.cart-summary {
    text-align: right;
    margin-top: 25px;
}
.cart-summary h3 {
    color: #2d6a4f;
    font-size: 22px;
}
.checkout-btn {
    display: inline-block;
    padding: 14px 28px;
    background: #52b788;
    color: #fff;
    text-decoration: none;
    border-radius: 8px;
    font-weight: 600;
    transition: background 0.3s;
}
.checkout-btn:hover {
    background: #40916c;
}
.empty-cart {
    text-align: center;
    font-size: 18px;
    color: #555;
    margin-top: 40px;
}
.empty-cart i {
    font-size: 60px;
    color: #94d2bd;
    margin-bottom: 10px;
}
</style>
</head>
<body>

<div class="cart-container">
    <h2><i class="fa-solid fa-cart-shopping"></i> Your Cart</h2>

    <?php if (!empty($_SESSION['cart']) && is_array($_SESSION['cart'])): ?>
        <table>
            <tr>
                <th>Image</th>
                <th>Plant</th>
                <th>Price</th>
                <th>Quantity</th>
                <th>Total</th>
                <th>Action</th>
            </tr>

            <?php 
            $grand_total = 0;
            foreach ($_SESSION['cart'] as $item):
                $id = $item['id'];
                $name = $item['name'];
                $price = floatval($item['price']);
                $qty = intval($item['quantity']);
                $imgFile = $item['image'];

                $total = $price * $qty;
                $grand_total += $total;
                $imgUrl = findImageUrl($imgFile);
            ?>
            <tr>
                <td><img src="<?php echo $imgUrl; ?>" alt="<?php echo htmlspecialchars($name); ?>"></td>
                <td><?php echo htmlspecialchars($name); ?></td>
                <td>₹<?php echo number_format($price, 2); ?></td>
                <td>
                    <form method="post" action="cart.php">
                        <input type="hidden" name="id" value="<?php echo $id; ?>">
                        <input type="number" name="quantity" class="qty-input" value="<?php echo $qty; ?>" min="1">
                        <button type="submit" name="update_qty" class="update-btn">Update</button>
                    </form>
                </td>
                <td>₹<?php echo number_format($total, 2); ?></td>
                <td>
                    <a class="remove-btn" href="cart.php?remove=<?php echo $id; ?>">&times;</a>
                </td>
            </tr>
            <?php endforeach; ?>
        </table>

        <div class="cart-summary">
            <h3>Grand Total: ₹<?php echo number_format($grand_total, 2); ?></h3>
            <a href="checkout.php" class="checkout-btn">Proceed to Checkout</a>
        </div>

    <?php else: ?>
        <div class="empty-cart">
            <i class="fa-solid fa-seedling"></i>
            <p>Your cart is empty 🌿</p>
            <a href="shop.php" class="checkout-btn">Go to Shop</a>
        </div>
    <?php endif; ?>
</div>

</body>
</html>
