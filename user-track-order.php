<?php
session_start();
include 'config.php';

if (!isset($_SESSION['user_id'])) { 
    header('Location: login.php'); 
    exit; 
}

if (!isset($_GET['order_id'])) { 
    echo "Invalid order"; 
    exit; 
}

$order_id = intval($_GET['order_id']);
$uid = intval($_SESSION['user_id']);

// Fetch order details
$q = mysqli_query($conn, "SELECT * FROM orders WHERE order_id=$order_id AND user_id=$uid");
if (mysqli_num_rows($q) == 0) { 
    echo "Order not found"; 
    exit; 
}

$order = mysqli_fetch_assoc($q);
$status = strtolower($order['status']);

// Fetch all products from order_items
$itemsQ = mysqli_query($conn, "SELECT product_name, quantity FROM order_items WHERE order_id = $order_id");

if(mysqli_num_rows($itemsQ) == 0){
    echo "No products found for this order."; 
    exit;
}

$products = [];
while($item = mysqli_fetch_assoc($itemsQ)) {
    $products[] = $item;
}
?>
<!doctype html>
<html>
<head>
<meta charset="utf-8">
<title>Track Order #<?php echo $order_id; ?></title>
<style>
body{font-family:Poppins,Arial,sans-serif;background:#f4f6f8;margin:0;padding:20px}
.box{max-width:760px;margin:30px auto;background:#fff;padding:26px;border-radius:12px;box-shadow:0 10px 30px rgba(0,0,0,.06)}
h2{color:#2d6a4f;text-align:center}
.product{margin:18px 0;padding:12px;background:#fafafa;border-radius:8px}
.small{font-size:14px;color:#666}
.steps{display:flex;justify-content:space-between;margin-top:24px}
.step{text-align:center;flex:1;position:relative}
.step:not(:last-child)::after{content:"";position:absolute;right:0;top:14px;height:3px;width:100%;background:#e6e6e6;z-index:-1}
.dot{width:18px;height:18px;border-radius:50%;background:#bbb;margin:0 auto 8px}
.active .dot{background:#4caf50}
label{display:block;font-weight:600;color:#333}
</style>
</head>
<body>

<div class="box">
  <h2>Track Order #<?php echo htmlspecialchars($order_id); ?></h2>

  <?php foreach($products as $product): ?>
  <div class="product">
    <!-- <div style="font-weight:700">Plant: 
        <?php echo htmlspecialchars($product['product_name']); ?>
    </div> -->
    <div class="small">Quantity: <?php echo intval($product['quantity']); ?></div>
    <div class="small">Placed on: <?php echo htmlspecialchars($order['order_date']); ?></div>
    <div class="small">Total: ₹<?php echo number_format($order['total_amount'],2); ?></div>
</div>

  <?php endforeach; ?>

  <?php
    $stages = ['pending'=>'Pending','confirmed'=>'Confirmed','shipped'=>'Shipped','delivered'=>'Delivered'];
  ?>

  <div class="steps">
    <?php foreach($stages as $key => $label):
        $isActive =
            ($key == $status) ||
            ($key == 'pending'   && in_array($status,['confirmed','shipped','delivered'])) ||
            ($key == 'confirmed' && in_array($status,['shipped','delivered'])) ||
            ($key == 'shipped'   && $status=='delivered');
    ?>
      <div class="step <?php echo $isActive ? 'active' : ''; ?>">
        <div class="dot"></div>
        <label><?php echo $label; ?></label>
      </div>
    <?php endforeach; ?>
  </div>

  <p style="margin-top:18px;color:#666">Current status: <strong><?php echo htmlspecialchars($order['status']); ?></strong></p>
</div>

</body>
</html>
