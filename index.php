<?php
session_start();
include 'config.php';

// Fetch categories
$cat_result = mysqli_query($conn, "SELECT * FROM categories");
if (!$cat_result) {
    $cat_result = [];
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>GreenNest Nursery</title>
<link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet">

<style>
/* -------------------- BASIC STYLES -------------------- */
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
    letter-spacing: 1px;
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
    transition: color 0.3s;
}
nav ul li a:hover {
    color: #d4f8e8;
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
    transition: color 0.3s;
}
.icons a:hover {
    color: #95d5b2;
}
.icons span {
    font-size: 15px;
    margin-right: 10px;
}

/* -------------------- HERO SECTION -------------------- */
.hero {
    background-image: url('uploads/hero/hero-image.jpg');
    background-size: cover;
    background-position: center;
    background-repeat: no-repeat;
    height: 100vh;
    display: flex;
    flex-direction: column;
    align-items: center;
    justify-content: center;
    text-align: center;
    color: #fff;
    position: relative;
}
.hero::before {
    content: "";
    position: absolute;
    top: 0; left: 0;
    width: 100%; height: 100%;
    background: rgba(0, 0, 0, 0.45);
    z-index: 0;
}
.hero h1, .hero p, .hero .btn {
    position: relative;
    z-index: 1;
    opacity: 0;
    transform: translateY(30px);
    animation: fadeUp 1.2s ease forwards;
}
.hero h1 { font-size: 54px; animation-delay: 0.3s; }
.hero p { font-size: 22px; animation-delay: 0.6s; margin-bottom: 25px; }
.btn {
    padding: 14px 32px;
    background: #52b788;
    color: #fff;
    text-decoration: none;
    border-radius: 8px;
    font-weight: bold;
    transition: background 0.3s ease;
    animation-delay: 0.9s;
}
.btn:hover { background: #40916c; }

@keyframes fadeUp {
    from { opacity: 0; transform: translateY(40px); }
    to { opacity: 1; transform: translateY(0); }
}

/* -------------------- CATEGORIES -------------------- */
.categories {
    padding: 60px 20px;
    text-align: center;
}
.categories h2 {
    font-size: 32px;
    color: #2d6a4f;
    margin-bottom: 30px;
    font-weight: 700;
}
.category-container {
    display: flex;
    flex-wrap: wrap;
    justify-content: center;
    gap: 25px;
}
.category-card {
    border: none;
    border-radius: 12px;
    overflow: hidden;
    width: 220px;
    background: #fff;
    box-shadow: 0 8px 18px rgba(0,0,0,0.1);
    transition: transform 0.35s ease, box-shadow 0.35s ease;
    text-decoration: none;
}
.category-card:hover {
    transform: translateY(-8px);
    box-shadow: 0 14px 25px rgba(0,0,0,0.15);
}
.category-card img {
    width: 100%;
    height: 180px;
    object-fit: cover;
}
.category-card h3 {
    margin: 0;
    padding: 15px;
    color: #2d6a4f;
    background: #d8f3dc;
    font-size: 18px;
    font-weight: 600;
    transition: background 0.3s;
}
.category-card:hover h3 {
    background: #b7e4c7;
}

/* FOOTER */
footer {
    text-align: center;
    padding: 20px;
    background: #2d6a4f;
    color: #fff;
    margin-top: 50px;
}

/* DROPDOWN MENU */
.dropdown-content {
    display: none;
    position: absolute;
    background: #fff;
    color: #000;
    min-width: 160px;
    box-shadow: 0px 8px 16px rgba(0,0,0,0.2);
    z-index: 10;
    max-height: 300px;
    overflow-y: auto;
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

/* RESPONSIVE */
@media (max-width: 768px) {
    nav ul {
        flex-direction: column;
        background: #2d6a4f;
        padding: 10px;
    }
    nav ul li { margin: 10px 0; }
    .hero h1 { font-size: 36px; }
    .hero p { font-size: 18px; }
    .category-container { flex-direction: column; align-items: center; }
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
                            echo '<li><a href="shop.php?category_id='.$cat['category_id'].'">'.$cat['category_name'].'</a></li>';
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
        <a href="admin/login.php" title="Admin Login"><i class="fa fa-lock"></i></a>

        <?php if(isset($_SESSION['user_id'])): ?>
            <span>Hi, <?php echo htmlspecialchars($_SESSION['username']); ?></span>
            <a href="logout.php" title="Logout"><i class="fa fa-sign-out"></i></a>
        <?php else: ?>
            <a href="login.php" title="Login"><i class="fa fa-user"></i></a>
        <?php endif; ?>

        <a href="cart.php" title="Cart"><i class="fa fa-shopping-cart"></i></a>
        
</a>

    </div>
</header>

<section class="hero">
    <h1>Welcome to GreenNest</h1>
    <p>Bring Nature to Your Home 🌱</p>
    <a href="shop.php" class="btn">Shop Now</a>
</section>

<section class="categories">
    <h2>Shop by Category</h2>
    <div class="category-container">
        <?php
        if ($cat_result && mysqli_num_rows($cat_result) > 0) {
            mysqli_data_seek($cat_result, 0);
            while($cat = mysqli_fetch_assoc($cat_result)){
                echo '<a href="shop.php?category_id='.$cat['category_id'].'" class="category-card">';
                echo '<img src="uploads/categories/'.$cat['category_image'].'" alt="'.$cat['category_name'].'">';
                echo '<h3>'.$cat['category_name'].'</h3>';
                echo '</a>';
            }
        } else {
            echo '<p>No categories available.</p>';
        }
        ?>
    </div>
    <?php if(isset($_SESSION['user_id'])): ?>
    <a href="user-orders.php" style="text-decoration:none;">
        <button style="padding:6px 10px; background:#4caf50; border:none; color:#fff; border-radius:6px;">
            My Orders
        </button>
    </a>
<?php endif; ?>

</section>

<footer>
    <p>&copy; 2025 GreenNest Nursery | All rights reserved.</p>
</footer>

</body>
</html>
