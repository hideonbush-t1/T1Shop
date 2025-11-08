<?php
session_start();
include("../model/cart.php");
include("../model/connect.php"); 

if (isset($_POST['txtsub'])) {
    $user_id = $_SESSION['user_id'];  // Lấy user_id từ session
    $product_id = $_POST['id_pro'];
    $soluong = $_POST['txtsl'];

    $model = new cart($conn); // Truyền $conn vào constructor
    $sl = $model->sl_cart($user_id, $product_id); 

    if ($sl->num_rows == 0) {
        $add = $model->add_cart($user_id, $product_id, $soluong); 
        echo "<script>
                alert('Đã thêm vào giỏ hàng');
                window.location.href = '../Guest/chitiet.php?id=$product_id';
              </script>";
    } else {
        $update = $model->update_cart($user_id, $product_id, $soluong); 
        echo "<script>
                alert('Đã cập nhật giỏ hàng');
                window.location.href = '../Guest/chitiet.php?id=$product_id';
              </script>"; 
    } 
}
?>
