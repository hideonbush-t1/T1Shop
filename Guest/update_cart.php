<?php
session_start();
include("../model/cart.php");
include("../model/connect.php"); // Kết nối đến cơ sở dữ liệu

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $product_id = $_POST['product_id'];
    $soluong = (int)$_POST['soluong'];
    $user_id = $_SESSION['user_id']; // Lấy user_id từ session

    if ($soluong < 1) {
        echo "<script>alert('Số lượng phải lớn hơn 0'); window.history.back();</script>";
        exit;
    }

    // Khởi tạo đối tượng cart và truyền kết nối cơ sở dữ liệu vào
    $cart = new cart($conn);  // Truyền $conn vào constructor của cart
    $update = $cart->update_cart($user_id, $product_id, $soluong);

    if ($update) {
        echo "<script>alert('Cập nhật số lượng thành công!'); window.location.href='../Guest/cart.php';</script>";
    } else {
        echo "<script>alert('Cập nhật thất bại!'); window.history.back();</script>";
    }
}
?>
