<?php
session_start();
include("../model/control_product.php");
include("../model/connect.php");

$product = new product();

if (isset($_POST['muangay'])) {
    if (!isset($_POST['id_pro']) || !isset($_POST['txtsl'])) {
        echo "<script>alert('Dữ liệu không đầy đủ. Vui lòng thử lại!');</script>";
        exit();
    }

    $id = $_POST['id_pro'];
    $sl = $_POST['txtsl'];

    // Kiểm tra số lượng hợp lệ (lớn hơn 0)
    if ($sl <= 0) {
        echo "<script>alert('Số lượng không hợp lệ.'); window.location.href = '../Guest/chitietsanpham.php?id=$id';</script>";
        exit();
    }

    // Lấy thông tin sản phẩm từ CSDL
    $sp = $product->select_product_id($id)->fetch_assoc();
    if (!$sp) {
        echo "<script>alert('Sản phẩm không tồn tại.'); window.location.href = '../Guest/index.php';</script>";
        exit();
    }

    $tong = $sp['PricePro'] * $sl;

    // Reset giỏ hàng và chỉ chứa sản phẩm này
    $_SESSION['muangay'] = [
        'product_id' => $id,
        'NamePro' => $sp['NamePro'],
        'PricePro' => $sp['PricePro'],
        'Soluong' => $sl,
        'Tong' => $tong
    ];

    header("Location: ../Guest/thanhtoanmuangay.php?type=muangay");
    exit();
}
?>
