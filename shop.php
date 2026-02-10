<?php
session_start();
include 'config.php';

// Get selected category if available
$category_id = isset($_GET['category_id']) ? intval($_GET['category_id']) : 0;

// Fetch categories for header dropdown
$cat_result = mysqli_query($conn, "SELECT * FROM categories");

// Fetch products (filtered if category selected)
if ($category_id > 0) {
    $product_query = "SELECT * FROM products WHERE category_id = $category_id";
    $category_name_query = mysqli_query($conn, "SELECT category_name FROM categories WHERE category_id = $category_id");
    $category_row = mysqli_fetch_assoc($category_name_query);
    $category_name = $category_row ? $category_row['category_name'] : "Unknown Category";
} else {
    $product_query = "SELECT * FROM products";
    $category_name = "All Products";
}

$product_result = mysqli_query($conn, $product_query);
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Shop | GreenNest Nursery</title>
<link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet">

<style>
body {
    font-family: 'Poppins', Arial, sans-serif;
    margin: 0;
    padding: 0;
    background-color: #f9fafb;
    color: #333;
}

/* HEADER */
header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    padding: 15px 30px;
    background: #2d6a4f;
    color: #fff;
}
.logo {
    font-size: 28px;
    font-weight: bold;
}
nav ul {
    list-style: none;
    display: flex;
    margin: 0;
    padding: 0;
}
nav ul li {
    position: relative;
    margin: 0 15px;
}
nav ul li a {
    color: #fff;
    text-decoration: none;
    font-weight: 500;
}
nav ul li a:hover {
    color: #d4f8e8;
}
.dropdown-content {
    display: none;
    position: absolute;
    background: #fff;
    color: #000;
    min-width: 160px;
    box-shadow: 0px 8px 16px rgba(0,0,0,0.2);
    z-index: 10;
}
.dropdown:hover .dropdown-content {
    display: block;
}
.dropdown-content li {
    padding: 8px 12px;
}
.dropdown-content li a {
    color: #000;
    text-decoration: none;
    display: block;
}
.dropdown-content li a:hover {
    background: #f1f1f1;
}
.icons {
    display: flex;
    align-items: center;
}
.icons a {
    color: #fff;
    margin-left: 15px;
    font-size: 18px;
    text-decoration: none;
}
.icons a:hover {
    color: #95d5b2;
}

/* SHOP SECTION */
.shop-container {
    padding: 60px 30px;
    text-align: center;
}
.shop-container h2 {
    font-size: 32px;
    color: #2d6a4f;
    margin-bottom: 40px;
}

/* PRODUCT GRID */
.products {
    display: flex;
    flex-wrap: wrap;
    justify-content: center;
    gap: 25px;
}
.product-card {
    background: #fff;
    border-radius: 12px;
    width: 250px;
    box-shadow: 0 8px 20px rgba(0,0,0,0.1);
    transition: transform 0.3s ease, box-shadow 0.3s ease;
    overflow: hidden;
}
.product-card:hover {
    transform: translateY(-5px);
    box-shadow: 0 14px 25px rgba(0,0,0,0.15);
}
.product-card img {
    width: 100%;
    height: 220px;
    object-fit: cover;
}
.product-card h3 {
    color: #2d6a4f;
    font-size: 20px;
    margin: 10px 0 5px;
}
.product-card p {
    color: #555;
    margin: 5px 12px;
    min-height: 40px;
}
.price {
    color: #1b4332;
    font-weight: bold;
    font-size: 18px;
}
.add-to-cart {
    display: inline-block;
    margin: 10px 0 20px;
    padding: 10px 18px;
    background: #52b788;
    color: #fff;
    border-radius: 8px;
    text-decoration: none;
    transition: background 0.3s;
}
.add-to-cart:hover {
    background: #40916c;
}

/* FOOTER */
footer {
    text-align: center;
    padding: 20px;
    background: #2d6a4f;
    color: #fff;
    margin-top: 50px;
}
</style>
</head>
<body>

<header>
    <div class="logo">🌿 GreenNest</div>
    <nav>
        <ul>
            <li><a href="index.php">Home</a></li>
            <li class="dropdown">
                <a href="#">Categories <i class="fa fa-caret-down"></i></a>
                <ul class="dropdown-content">
                    <?php
                    if ($cat_result && mysqli_num_rows($cat_result) > 0) {
                        mysqli_data_seek($cat_result, 0);
                        while($cat = mysqli_fetch_assoc($cat_result)){
                            echo '<li><a href="shop.php?category_id='.$cat['category_id'].'">'.htmlspecialchars($cat['category_name']).'</a></li>';
                        }
                    } else {
                        echo '<li>No categories</li>';
                    }
                    ?>
                </ul>
            </li>
            <li><a href="shop.php">Shop</a></li>
            <li><a href="about.php">About</a></li>
        </ul>
    </nav>
    <div class="icons">
        <?php if(isset($_SESSION['user_id'])): ?>
            <span>Hi, <?php echo htmlspecialchars($_SESSION['username']); ?></span>
            <a href="logout.php" title="Logout"><i class="fa fa-sign-out"></i></a>
        <?php else: ?>
            <a href="login.php" title="Login"><i class="fa fa-user"></i></a>
        <?php endif; ?>
        <a href="cart.php" title="Cart"><i class="fa fa-shopping-cart"></i></a>
    </div>
</header>

<section class="shop-container">
    <h2><?php echo htmlspecialchars($category_name); ?></h2>
    <div class="products">
        <?php
        if ($product_result && mysqli_num_rows($product_result) > 0) {
            while ($product = mysqli_fetch_assoc($product_result)) {
                // Use actual column names from your products table.
                // I assume columns: product_id, category_id, name, description, price, image
                $pid   = isset($product['product_id']) ? (int)$product['product_id'] : 0;
                $name  = isset($product['name']) ? $product['name'] : (isset($product['product_name']) ? $product['product_name'] : 'Unnamed');
                $img   = isset($product['image']) ? $product['image'] : (isset($product['product_image']) ? $product['product_image'] : 'default.jpg');
                $price = isset($product['price']) ? number_format($product['price'], 2) : '0.00';
                $desc  = isset($product['description']) ? $product['description'] : '';

                echo '<div class="product-card">';
                echo '<img src="uploads/products/'.htmlspecialchars($img).'" alt="'.htmlspecialchars($name).'">';
                echo '<h3>'.htmlspecialchars($name).'</h3>';
                if (!empty($desc)) echo '<p>'.htmlspecialchars($desc).'</p>';
                echo '<p class="price">₹'.htmlspecialchars($price).'</p>';
                echo '<a href="add_to_cart.php?id='.urlencode($pid).'" class="add-to-cart"><i class="fa fa-cart-plus"></i> Add to Cart</a>';
                echo '</div>';
            }
        } else {
            echo '<p>No products available in this category.</p>';
        }
        ?>
    </div>
</section>

<footer>
    <p>&copy; 2025 GreenNest Nursery | All rights reserved.</p>
</footer>

</body>
</html>
