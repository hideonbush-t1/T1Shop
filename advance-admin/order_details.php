<!-- order_details.php -->
<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8" />
    <title>Chi tiết đơn hàng</title>
    <link href="assets/css/bootstrap.css" rel="stylesheet" />
    <link href="assets/css/font-awesome.css" rel="stylesheet" />
    <link href="assets/css/basic.css" rel="stylesheet" />
    <link href="assets/css/custom.css" rel="stylesheet" />
</head>
<body>
    <div id="wrapper">
        <?php include("navtop.php"); ?>
        <?php include("navside.php"); ?>
        <div id="page-wrapper">
            <div id="page-inner">
                <h2>Chi tiết đơn hàng</h2>
                <?php
                include('../model/order.php');
                $order = new order();

                // Lấy ID đơn hàng từ URL
                if (isset($_GET['id_donhang']) && is_numeric($_GET['id_donhang'])) {
                    $id_donhang = $_GET['id_donhang'];
                    $order_details = $order->get_order_details($id_donhang);

                    if ($order_details) {
                        echo "<table class='table table-bordered'>";
                        echo "<tr><th>ID Đơn hàng</th><td>{$order_details['id_donhang']}</td></tr>";
                        echo "<tr><th>Họ tên</th><td>{$order_details['hoten']}</td></tr>";
                        echo "<tr><th>Địa chỉ</th><td>{$order_details['diachi']}</td></tr>";
                        echo "<tr><th>Số điện thoại</th><td>{$order_details['sdt']}</td></tr>";
                        echo "<tr><th>Ngày nhận</th><td>" . date("d/m/Y", strtotime($order_details['ngaynhan'])) . "</td></tr>";
                        echo "<tr><th>Trạng thái</th><td>{$order_details['trangthai']}</td></tr>";
                        echo "<tr><th>Sản phẩm</th><td>";

                        foreach ($order_details['items'] as $item) {
    $tensp = $item['NamePro'];
    $soluong = $item['soluong'];
    $dongia = $item['dongia'];
    $thanhtien = $soluong * $dongia;

    echo "<p>{$tensp} - Số lượng: {$soluong} - Đơn giá: " . number_format($dongia, 0, ',', '.') . " VND - Thành tiền: " . number_format($thanhtien, 0, ',', '.') . " VND</p>";
}

                        echo "</td></tr>";
                        echo "</table>";
                    } else {
                        echo "<div class='alert alert-warning'>Không tìm thấy chi tiết đơn hàng.</div>";
                    }
                } else {
                    echo "<div class='alert alert-danger'>ID đơn hàng không hợp lệ.</div>";
                }
                ?>
            </div>
        </div>
    </div>
</body>
</html>
