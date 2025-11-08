<!DOCTYPE html>
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Quản lý đơn hàng</title>
    <!-- BOOTSTRAP STYLES-->
    <link href="assets/css/bootstrap.css" rel="stylesheet" />
    <!-- FONTAWESOME STYLES-->
    <link href="assets/css/font-awesome.css" rel="stylesheet" />
    <!--CUSTOM BASIC STYLES-->
    <link href="assets/css/basic.css" rel="stylesheet" />
    <!--CUSTOM MAIN STYLES-->
    <link href="assets/css/custom.css" rel="stylesheet" />
    <!-- GOOGLE FONTS-->
    <link href='http://fonts.googleapis.com/css?family=Open+Sans' rel='stylesheet' type='text/css' />
</head>
<body>
    <div id="wrapper">
        <?php include("navtop.php"); ?>
        <?php include("navside.php"); ?>
        <div id="page-wrapper">
            <div id="page-inner">
                <div class="row">
                    <div class="col-md-12">
                        <h1 class="page-head-line">Quản lý đơn hàng</h1>
                        <h1 class="page-subhead-line">Xem và quản lý tất cả các đơn hàng của khách hàng.</h1>
                        <?php if (isset($_GET['success'])): ?>
    <div class="alert alert-success">
        ✅ <?php echo $_GET['success']; ?>
    </div>
<?php elseif (isset($_GET['error'])): ?>
    <div class="alert alert-danger">
        ❌ <?php echo $_GET['error']; ?>
    </div>
<?php endif; ?>
<script>
    if (window.history.replaceState) {
        const url = new URL(window.location);
        url.searchParams.delete("success");
        url.searchParams.delete("error");
        window.history.replaceState(null, null, url);
    }
</script>

                    </div>
                </div>
                <div class="row">
                    <div class="col-md-12">
                        <div class="panel panel-default">
                            <div class="panel-heading">Danh sách đơn hàng</div>
                            <div class="panel-body">
                                <div class="table-responsive">
                                    <table class="table table-striped table-bordered table-hover">
                                        <thead>
                                            <tr>
                                                <th>ID Đơn hàng</th>
                                                <th>Tên sản phẩm</th>
                                                <th>Số lượng</th>
                                                <th>Họ tên</th>
                                                <th>Địa chỉ</th>
                                                <th>Số điện thoại</th>
                                                <th>Ngày nhận</th>
                                                <th>Chi tiết</th>
                                                <th>Trạng thái</th>
                                                <th>Hành động</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <?php
                                                include('../model/order.php');
                                                $order = new order();
                                                $orders = $order->get_all_orders();
                                                if ($orders) {
                                                    foreach($orders as $row){
                                            ?>
                                            <tr>
    <td><?php echo $row['id_donhang']; ?></td>
    <td><?php echo $row['NamePro']; ?></td>
    <td><?php echo $row['soluong']; ?></td>
    <td><?php echo $row['hoten']; ?></td>
    <td><?php echo $row['diachi']; ?></td>
    <td><?php echo $row['sdt']; ?></td>
    <td><?php echo date("d/m/Y", strtotime($row['ngaynhan'])); ?></td>
    <td>
    <a href="order_details.php?id_donhang=<?php echo $row['id_donhang']; ?>" class="btn btn-info btn-sm mb-1">Xem</a>
</td>
<td>
  <span class="status-label" id="status_<?php echo $row['id_donhang']; ?>">
    <?php echo $row['trangthai']; ?>
  </span>
    </td>
    <td>
  <button class="btn btn-success btn-sm btn-update-status" 
        data-id="<?php echo $row['id_donhang']; ?>" 
        data-action="xacnhan">Xác nhận</button>
<button class="btn btn-danger btn-sm btn-update-status" 
        data-id="<?php echo $row['id_donhang']; ?>" 
        data-action="xoa">Xóa</button>
</td>
</tr>

                                            <?php 
                                                    }
                                                } else {
                                                    echo "<tr><td colspan='9' class='text-center'>Không có đơn hàng nào.</td></tr>";
                                                }
                                            ?>
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div id="footer-sec">
        &copy; 2025 T1 Shop. All rights reserved.
    </div>
    <script src="assets/js/jquery-1.10.2.js"></script>
    <script src="assets/js/bootstrap.js"></script>
    <script src="assets/js/jquery.metisMenu.js"></script>
    <script src="assets/js/custom.js"></script>
    <?php
session_start();
if (isset($_SESSION['message'])) {
    $message = $_SESSION['message'];
    echo "<script>alert('$message');</script>";
    unset($_SESSION['message']);
}
?>
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script>
$(document).ready(function() {
  $('.btn-update-status').click(function(e) {
    e.preventDefault();
    const id = $(this).data('id');
    const action = $(this).data('action');

    // Hiển thị hộp thoại xác nhận trước khi thực hiện
    if (action === 'xacnhan') {
      if (!confirm('Bạn có chắc muốn xác nhận đơn hàng này?')) return;
    } else if (action === 'xoa') {
      if (!confirm('Bạn có chắc muốn xóa đơn hàng này?')) return;
    }

    // Gửi request xử lý
    $.post('../controller/xuly_xacnhan.php', { id_donhang: id, [action]: true }, function(response) {
      if (action === 'xacnhan') {
        $('#status_' + id).text('Đã xác nhận').addClass('text-success').removeClass('text-warning');
        alert('✅ Bạn đã xác nhận đơn hàng thành công.');
      } else if (action === 'xoa') {
        $('tr:has(button[data-id="' + id + '"])').remove(); // Xóa dòng
        alert('❌ Đơn hàng đã bị xóa.');
      }
    });
  });
});
</script>
</body>
</html>
