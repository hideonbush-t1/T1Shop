<?php
session_start();
include("../model/connect.php");
include("../model/cart.php");

// Kiểm tra thông tin chung
if (empty($_POST['txtten']) || empty($_POST['txtho']) || empty($_POST['txtdiachi']) || empty($_POST['txtsdt'])) {
    echo "<script>alert('Vui lòng nhập đủ thông tin');
        window.history.back();
    </script>";
    exit();
}

$hoten = $_POST['txtho'] . ' ' . $_POST['txtten'];
$diachi = $_POST['txtdiachi'];
$sdt = $_POST['txtsdt'];
$ngaynhan = $_POST['txttime'];
$user_id = $_SESSION['user_id'] ?? 1;

// 1. Tạo đơn hàng
$sql_donhang = "INSERT INTO donhang (user_id, hoten, diachi, sdt, ngaynhan, trangthai) 
                VALUES (?, ?, ?, ?, ?, 'Chưa xác nhận')";
$stmt = mysqli_prepare($conn, $sql_donhang);
mysqli_stmt_bind_param($stmt, "issss", $user_id, $hoten, $diachi, $sdt, $ngaynhan);
mysqli_stmt_execute($stmt);
$id_donhang = mysqli_insert_id($conn);
mysqli_stmt_close($stmt);

// 2. Xử lý theo loại: giỏ hàng hay mua ngay
if (isset($_POST['txtsub'])) {
    // 🛒 Trường hợp giỏ hàng
    // Cập nhật đơn hàng cho cart
    $sql_update_cart = "UPDATE cart SET donhang = ? WHERE user_id = ? AND donhang = 0";
    $stmt = mysqli_prepare($conn, $sql_update_cart);
    mysqli_stmt_bind_param($stmt, "ii", $id_donhang, $user_id);
    mysqli_stmt_execute($stmt);
    mysqli_stmt_close($stmt);

    // Lấy sản phẩm từ cart
    $sql_cart = "SELECT * FROM cart WHERE user_id = ? AND donhang = ?";
    $stmt = mysqli_prepare($conn, $sql_cart);
    mysqli_stmt_bind_param($stmt, "ii", $user_id, $id_donhang);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);

    while ($item = mysqli_fetch_assoc($result)) {
        $product_id = $item['product_id'];
        $soluong = $item['Soluong'];

        // Lấy đơn giá
        $q_price = mysqli_query($conn, "SELECT PricePro FROM product WHERE ID_Pro = $product_id");
        $dongia = mysqli_fetch_assoc($q_price)['PricePro'];

        // Chèn vào bảng chi tiết
        $sql_insert_detail = "INSERT INTO chitiet_donhang (donhang_id, product_id, soluong, dongia) 
                              VALUES (?, ?, ?, ?)";
        $stmt_detail = mysqli_prepare($conn, $sql_insert_detail);
        mysqli_stmt_bind_param($stmt_detail, "iiid", $id_donhang, $product_id, $soluong, $dongia);
        mysqli_stmt_execute($stmt_detail);
        mysqli_stmt_close($stmt_detail);
    }

    // Xóa giỏ hàng
    $cart = new cart($conn);
    $cart->clear_cart($user_id);

    echo "<script>alert('Đặt hàng thành công từ giỏ hàng!');
        window.location.href = '../Guest/donhang.php?success=choduyet';
    </script>";
    exit();

} elseif (isset($_POST['submit_muangay']) && isset($_SESSION['muangay'])) {
    // ⚡ Trường hợp "mua ngay"
    $product_id = $_SESSION['muangay']['product_id'];
    $soluong = $_SESSION['muangay']['Soluong'];

    // Lấy đơn giá
    $q_price = mysqli_query($conn, "SELECT PricePro FROM product WHERE ID_Pro = $product_id");
    $dongia = mysqli_fetch_assoc($q_price)['PricePro'];

    // Chèn vào bảng chi tiết
    $sql_insert_detail = "INSERT INTO chitiet_donhang (donhang_id, product_id, soluong, dongia) 
                          VALUES (?, ?, ?, ?)";
    $stmt_detail = mysqli_prepare($conn, $sql_insert_detail);
    mysqli_stmt_bind_param($stmt_detail, "iiid", $id_donhang, $product_id, $soluong, $dongia);
    mysqli_stmt_execute($stmt_detail);
    mysqli_stmt_close($stmt_detail);

    // Xóa session mua ngay
    unset($_SESSION['muangay']);

    echo "<script>alert('Đặt hàng thành công từ mua ngay!');
        window.location.href = '../Guest/donhang.php?success=choduyet';
    </script>";
    exit();
} else {
    echo "<script>alert('Lỗi: Không xác định hành động!');
        window.location.href = '../Guest/index.php';
    </script>";
    exit();
}
?>
