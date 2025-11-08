<?php
session_start();
include('../model/order.php');

$order = new order();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id_donhang = $_POST['id_donhang'];

    if (isset($_POST['xacnhan'])) {
        $result = $order->update_status($id_donhang, 'Đã xác nhận');
        $_SESSION['message'] = $result ? '✅ Đơn hàng đã được xác nhận!' : '❌ Cập nhật thất bại!';
    } elseif (isset($_POST['huy'])) {
        $result = $order->update_status($id_donhang, 'Đã hủy');
        $_SESSION['message'] = $result ? '✅ Đơn hàng đã bị hủy!' : '❌ Hủy thất bại!';
    } elseif (isset($_POST['xoa'])) {
        $result = $order->delete_order($id_donhang);
        $_SESSION['message'] = $result ? '✅ Đơn hàng đã được xóa!' : '❌ Xóa thất bại!';
    }

    header("Location: ../advance-admin/donhang_select.php");
    exit();
}
