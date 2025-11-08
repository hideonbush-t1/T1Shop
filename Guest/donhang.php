<!DOCTYPE html>
<html>

<head>
  <?php include("indexhead.php"); ?>
  <style>
    .social-icons a {
  color: white;
  font-size: 20px;
  margin-right: 10px;
  transition: color 0.3s;
}

.social-icons a:hover {
  color: red;
}
</style>
</head>

<body class="sub_page">
  <?php 
    session_start(); // THÊM DÒNG NÀY để dùng $_SESSION
    include("nav.php"); 

if (!isset($_SESSION['user_id'])) {
    echo "<div class='alert alert-danger'>⚠️ Bạn chưa đăng nhập!</div>";
    exit;
}

$user_id = $_SESSION['user_id'];

  ?>

  <section class="fruit_section layout_padding">
    <div class="container">
      <h2 class="text-center mb-4">Danh sách đơn hàng</h2>
      <!-- Thông báo sau khi xác nhận, hủy, xóa hoặc thanh toán -->
<?php if (isset($_GET['success'])): ?>
<script>
    document.addEventListener("DOMContentLoaded", function() {
        <?php
            $msg = '';
            if ($_GET['success'] == 'xacnhan') {
                $msg = "Đơn hàng đã được xác nhận!";
            } elseif ($_GET['success'] == 'huy') {
                $msg = "Đơn hàng đã bị hủy!";
            } elseif ($_GET['success'] == 'xoa') {
                $msg = "Đơn hàng đã được xóa!";
            } elseif ($_GET['success'] == 'choduyet') {
                $msg = "Đơn hàng đang chờ xác nhận!";
            }
        ?>
        alert("<?php echo $msg; ?>");
    });
</script>
<?php endif; ?>

<!-- Script để xóa tham số URL sau khi hiển thị thông báo -->
<script>
    if (window.history.replaceState) {
        const url = new URL(window.location);
        url.searchParams.delete("success");
        url.searchParams.delete("error");
        window.history.replaceState(null, null, url);
    }
</script>
      <table class="table table-bordered table-m table-hover w-auto m-auto" style="max-width: 100%;">
        <thead>
          <tr>
            <th>Tên sản phẩm</th>
            <th>Số lượng</th>
            <th>Họ tên</th>
            <th>Địa chỉ</th>
            <th>Số điện thoại</th>
            <th>Ngày nhận</th>
            <th>Chi tiết</th>
            <th>Trạng thái</th>
          </tr>
        </thead>
        <tbody>
          <?php 
            include("../model/order.php");
            $order = new order();
$user_id = $_SESSION['user_id'];
$orders = $order->get_all_order_details($user_id); 

            if ($orders) {
                foreach($orders as $row){
          ?>
          <tr>
            <td><?php echo $row['NamePro']; ?></td>
            <td><?php echo $row['soluong']; ?></td>
            <td><?php echo $row['hoten']; ?></td>
            <td><?php echo $row['diachi']; ?></td>
            <td><?php echo $row['sdt']; ?></td>
            <td><?php echo date("d/m/Y", strtotime($row['ngaynhan'])); ?></td>
            <td>
  <button class="btn btn-dark btn-sm text-white"
        data-toggle="modal" 
        data-target="#modal_<?php echo $row['id_donhang']; ?>">
  Xem
</button>
</td>
  <td>
  <?php 
    if ($row['trangthai'] === 'Đã xác nhận') {
      echo '<span class="text-success font-weight-bold">Đã xác nhận</span>';
    } elseif ($row['trangthai'] === 'Đã hủy') {
      echo '<span class="text-danger font-weight-bold">Đã hủy</span>';
      echo '<form method="post" action="../model/xuly_xacnhan.php" class="d-inline-block ml-2" onsubmit="return confirm(\'Bạn có chắc muốn xóa đơn hàng này?\')">
              <input type="hidden" name="id_donhang" value="' . $row['id_donhang'] . '">
              <button type="submit" name="xoa" class="btn btn-danger btn-sm">XÓA</button>
            </form>';
    } else {
      echo '<span class="text-dark font-weight-bold d-inline-block">Chờ xác nhận</span>';
      echo '<form method="post" action="../model/xuly_xacnhan.php" class="d-inline-block ml-2" onsubmit="return confirm(\'Bạn có chắc muốn hủy đơn hàng này?\')">
              <input type="hidden" name="id_donhang" value="' . $row['id_donhang'] . '">
              <button type="submit" name="huy" class="btn btn-danger btn-sm">HỦY</button>
            </form>';
    }
  ?>
</td>
          </tr>
          <?php 
                }
            } else {
                echo "<tr><td colspan='8' class='text-center'>Không có đơn hàng nào.</td></tr>";
            }
          ?>
          <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/js/bootstrap.bundle.min.js"></script>
        </tbody>
      </table>
      <?php 
foreach($orders as $row) {
  $id = $row['id_donhang'];
  $order_details = $order->get_order_details($id);
  if (!$order_details || empty($order_details['items'])) continue;
?>
<!-- Modal chi tiết -->
<div class="modal fade" id="modal_<?php echo $id; ?>" tabindex="-1" role="dialog" aria-labelledby="modalLabel_<?php echo $id; ?>" aria-hidden="true">
  <div class="modal-dialog modal-lg" role="document">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="modalLabel_<?php echo $id; ?>">Chi tiết đơn hàng #<?php echo $id; ?></h5>
        <button type="button" class="close" data-dismiss="modal" aria-label="Đóng">
          <span aria-hidden="true">&times;</span>
        </button>
      </div>
      <div class="modal-body">
        <p><strong>Người nhận:</strong> <?php echo $order_details['hoten']; ?></p>
        <p><strong>Địa chỉ:</strong> <?php echo $order_details['diachi']; ?></p>
        <p><strong>SĐT:</strong> <?php echo $order_details['sdt']; ?></p>
        <p><strong>Ngày nhận:</strong> <?php echo date("d/m/Y", strtotime($order_details['ngaynhan'])); ?></p>
        <p><strong>Trạng thái:</strong> <?php echo $order_details['trangthai']; ?></p>
        <hr>
        <h5>Sản phẩm:</h5>
        <ul>
          <?php foreach ($order_details['items'] as $item): ?>
            <li>
              <?php echo $item['NamePro']; ?> - 
              SL: <?php echo $item['soluong']; ?> - 
              Đơn giá: <?php echo number_format($item['dongia'], 0, ',', '.'); ?>₫ - 
              Thành tiền: <?php echo number_format($item['soluong'] * $item['dongia'], 0, ',', '.'); ?>₫
            </li>
          <?php endforeach; ?>
        </ul>
      </div>
    </div>
  </div>
</div>
<?php } ?>

    </div>
  </section>

  <!-- Footer -->
  <section class="info_section layout_padding" style="background-color: #111; color: white; padding: 40px 0;">
  <div class="container">
    <div class="row align-items-start">
      <div class="col-md-4 d-flex">
  <!-- Logo -->
  <div style="margin-right: 10px; margin-left: 10px;">
    <img src="../upload/t1logo.png" alt="T1 Logo" style="width: 80px; height: auto;">
  </div>

  <!-- Nội dung văn bản -->
  <div>
    <h5 style="color: #fff;">Thông tin</h5>
    <p>
      Người tạo trang web: Nguyễn Viết Thành<br>
      Địa chỉ: Hà Nội<br>
      Email: vietthanhtt100@gmail.com
    </p>
  </div>
</div>
      <div class="col-md-3">
        <h5 style="color: #fff;">Trung tâm hỗ trợ</h5>
        <p>Hotline: 0123 456 789<br>
        Giờ làm việc: 9:00 - 18:00 (T2 - T7)<br>
        Nghỉ CN và ngày lễ</p>
      </div>

      <!-- Cột 3: Liên kết -->
      <div class="col-md-3">
        <h5 style="color: #fff;">Liên kết nhanh</h5>
        <ul style="list-style: none; padding-left: 0;">
          <li><a href="#" style="color: #ccc; text-decoration: none;">Giới thiệu</a></li>
          <li><a href="#" style="color: #ccc; text-decoration: none;">Chính sách bảo mật</a></li>
          <li><a href="#" style="color: #ccc; text-decoration: none;">Điều khoản dịch vụ</a></li>
        </ul>
      </div>

      <!-- Cột 4: Social media -->
      <div class="col-md-2">
        <h5 style="color: #fff;">Mạng xã hội</h5>
        <div style="display: flex; gap: 10px;">
          <div class="social-icons">
  <a href="#"><i class="fab fa-facebook-f"></i></a>
  <a href="#"><i class="fab fa-twitter"></i></a>
  <a href="#"><i class="fab fa-linkedin-in"></i></a>
  <a href="#"><i class="fab fa-instagram"></i></a>
</div>
        </div>
      </div>
    </div>

    <hr style="border-color: #333;">
    <div class="text-center mt-4" style="font-size: 13px;">
      © 2025 T1 Shop. All rights reserved.
    </div>
  </div>
</section>
</body>

</html>