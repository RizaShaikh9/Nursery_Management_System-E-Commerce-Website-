<?php
session_start();

if (isset($_GET['id'])) {
    $id = $_GET['id'];

    // If cart exists and has items
    if (isset($_SESSION['cart']) && !empty($_SESSION['cart'])) {
        foreach ($_SESSION['cart'] as $key => $item) {
            if ($item['id'] == $id) {
                unset($_SESSION['cart'][$key]);
                break;
            }
        }

        // Re-index array after removal
        $_SESSION['cart'] = array_values($_SESSION['cart']);
    }
}

// Redirect back to cart page
header("Location: cart.php");
exit;
?>
