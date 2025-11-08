<?php
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

include_once("../model/connect.php");
include_once("../model/cart.php");

$cart_count = 0;

if (isset($_SESSION['user_id'])) {
    $user_id = $_SESSION['user_id'];
    $cart = new cart($conn);
    $sl_cart = $cart->sl_cart_user($user_id);
    foreach ($sl_cart as $item) {
        $cart_count += $item['Soluong'];
    }
}
