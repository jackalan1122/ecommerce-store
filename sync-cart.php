<?php
require_once 'config.php';

if (isset($_POST['cart_data'])) {
    $cart_data = json_decode($_POST['cart_data'], true);
    if (is_array($cart_data)) {
        $_SESSION['cart'] = $cart_data;
    }
}
?>