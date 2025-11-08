<?php
include("../model/connect.php");

if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['id_donhang'])) {
    $id = intval($_POST['id_donhang']);
    
    // Kiểm tra nút nào được bấm (Xác nhận, Hủy hoặc Xóa)
    if (isset($_POST['xacnhan'])) {
        $status = "Đã xác nhận";
        $redirect = "../Guest/donhang.php?success=xacnhan";
        
        // Cập nhật trạng thái đơn hàng
        $stmt = mysqli_prepare($conn, "UPDATE donhang SET trangthai = ? WHERE id_donhang = ?");
        mysqli_stmt_bind_param($stmt, "si", $status, $id);
        mysqli_stmt_execute($stmt);
        mysqli_stmt_close($stmt);
        
    } elseif (isset($_POST['huy'])) {
        $status = "Đã hủy";
        $redirect = "../Guest/donhang.php?success=huy";
        
        // Cập nhật trạng thái đơn hàng
        $stmt = mysqli_prepare($conn, "UPDATE donhang SET trangthai = ? WHERE id_donhang = ?");
        mysqli_stmt_bind_param($stmt, "si", $status, $id);
        mysqli_stmt_execute($stmt);
        mysqli_stmt_close($stmt);
        
    } elseif (isset($_POST['xoa'])) {
    // 1. Xóa chi tiết đơn hàng
    $stmt1 = mysqli_prepare($conn, "DELETE FROM chitiet_donhang WHERE donhang_id = ?");
    mysqli_stmt_bind_param($stmt1, "i", $id);
    mysqli_stmt_execute($stmt1);
    mysqli_stmt_close($stmt1);

    // 2. Xóa sản phẩm trong giỏ nếu có liên kết
    $stmt2 = mysqli_prepare($conn, "DELETE FROM cart WHERE donhang = ?");
    mysqli_stmt_bind_param($stmt2, "i", $id);
    mysqli_stmt_execute($stmt2);
    mysqli_stmt_close($stmt2);

    // 3. Xóa đơn hàng
    $stmt3 = mysqli_prepare($conn, "DELETE FROM donhang WHERE id_donhang = ?");
    mysqli_stmt_bind_param($stmt3, "i", $id);
    mysqli_stmt_execute($stmt3);
    mysqli_stmt_close($stmt3);

    $redirect = "../Guest/donhang.php?success=xoa";
}
 else {
        header("Location: ../Guest/donhang.php?error=invalid_action");
        exit();
    }

    // Chuyển hướng kèm theo thông báo
    header("Location: $redirect");
    exit();
}
?>
