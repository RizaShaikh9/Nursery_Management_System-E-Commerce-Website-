<?php
//session_start();
include 'config.php';
?>

<header style="background:#e8f5e9; padding:15px 40px; display:flex; align-items:center; justify-content:space-between; 
box-shadow:0 2px 8px rgba(0,0,0,0.1); position:sticky; top:0; z-index:100;">

    <!-- Logo -->
    <div class="logo" style="font-size:24px; font-weight:bold; color:#2e7d32;">
        🌿 GreenLeaf
    </div>

    <!-- Navigation -->
    <nav>
        <ul style="list-style:none; display:flex; gap:20px; margin:0; padding:0; align-items:center;">

            <li><a href="index.php" style="text-decoration:none; color:#2e7d32; font-weight:500;">Home</a></li>

            <li><a href="shop.php" style="text-decoration:none; color:#2e7d32; font-weight:500;">Shop</a></li>

            <!-- Categories Dropdown -->
            <li class="dropdown" style="position:relative;">
                <a href="#" style="text-decoration:none; color:#2e7d32; font-weight:500;">Categories ▾</a>

                <ul class="dropdown-menu" style="
                    display:none; position:absolute; background:#fff; border-radius:8px;
                    box-shadow:0 4px 10px rgba(0,0,0,0.1); padding:10px 0; list-style:none;
                    margin:0; min-width:180px; top:100%; left:0;">
                    
                    <?php
                    $cat_query = mysqli_query($conn, "SELECT * FROM categories");
                    if (mysqli_num_rows($cat_query) > 0) {
                        while ($cat = mysqli_fetch_assoc($cat_query)) {
                            echo '<li><a href="shop.php?category=' . urlencode($cat['name']) . '" 
                                style="display:block; padding:10px 15px; color:#2e7d32; text-decoration:none;">
                                ' . htmlspecialchars($cat['name']) . '</a></li>';
                        }
                    } else {
                        echo '<li><span style="display:block; padding:10px 15px; color:#777;">No Categories</span></li>';
                    }
                    ?>
                </ul>
            </li>

            <li><a href="about.php" style="text-decoration:none; color:#2e7d32; font-weight:500;">About</a></li>
            <li><a href="contact.php" style="text-decoration:none; color:#2e7d32; font-weight:500;">Contact</a></li>
        </ul>
    </nav>

    <!-- RIGHT SIDE ICONS -->
    <div class="icons" style="display:flex; align-items:center; gap:15px; font-size:18px;">

        <!-- Admin Login -->
        <a href="admin/login.php" title="Admin Login"><i class="fa fa-lock" style="color:#2e7d32;"></i></a>

        <?php if(isset($_SESSION['user_id'])): ?>
            
            <!-- Username -->
            <span style="font-size:14px; color:#2e7d32; font-weight:600;">
                Hi, <?php echo htmlspecialchars($_SESSION['username']); ?>
            </span>

            <!-- My Orders button -->
            <a href="user-orders.php" style="text-decoration:none;">
                <button style="
                    padding:6px 12px;
                    background:#4caf50;
                    border:none;
                    color:white;
                    font-size:13px;
                    border-radius:6px;
                    cursor:pointer;">
                    My Orders
                </button>
            </a>

            <!-- Logout -->
            <a href="logout.php" title="Logout"><i class="fa fa-sign-out" style="color:#c62828;"></i></a>

        <?php else: ?>

            <!-- Login -->
            <a href="login.php" title="Login"><i class="fa fa-user" style="color:#2e7d32;"></i></a>

        <?php endif; ?>

        <!-- Cart -->
        <a href="cart.php" title="Cart"><i class="fa fa-shopping-cart" style="color:#2e7d32;"></i></a>
    </div>
</header>

<!-- Dropdown Hover CSS -->
<style>
.dropdown:hover .dropdown-menu {
    display: block !important;
}
.dropdown-menu li a:hover {
    background: #d8f3dc;
}
</style>
