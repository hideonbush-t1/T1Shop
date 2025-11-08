<?php
session_start();

// Lấy ID sản phẩm từ tham số URL
$product_id = $_GET['del'];


include('../model/cart.php');
include "../model/connect.php"; // file này cần có biến $conn (kết nối CSDL)

$cart = new cart($conn); // truyền tham số vào đây
$get_data = new cart($conn);

// Gọi phương thức xóa sản phẩm với session_id và product_id
$delete = $get_data->delete_cart($product_id);

if ($delete) {
    echo "<script> 
            alert('Xóa sản phẩm thành công');
            window.location='../Guest/cart.php';
          </script>";
} else {
    echo "<script> alert('Chưa thực thi được'); </script>";
}
?>
