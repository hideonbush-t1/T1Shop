<?php
session_start();
include_once("../model/cart.php");  // Thay include bằng include_once
include_once("../model/connect.php"); // Thay include bằng include_once

// Kiểm tra xem người dùng đã đăng nhập chưa
if (!isset($_SESSION['user_id'])) {
    echo "<script>alert('Bạn chưa đăng nhập!'); window.location.href='login.php';</script>";
    exit();
}
$user_id = $_SESSION['user_id'];

include_once("../model/control_product.php");  // Thay include bằng include_once
$user_identify = $_SESSION['user_id']; // Sử dụng user_id thay vì user_name
$cart = new cart($conn);
$product = new product();
$sl_cart = $cart->sl_cart_user($user_identify); // Truy vấn giỏ hàng theo user_id
$total = 0;
?>

<!-- Nội dung trang web của bạn -->

<!DOCTYPE html>
<html>
<head>
<?php
    include("indexhead.php");
?>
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
  
    include("nav.php");
  ?>

  <section class="fruit_section layout_padding">
    <div class="container" style="margin-top: 120px;">
      <table class="table">
        <tr>
            <th></th>
            <th style="width: 400px;">Sản Phẩm</th>
            <th style="width: 450px;">Giá</th>
            <th style="width: 450px;">Số lượng</th>
            <th style="width: 500px;">Tổng</th>
            <th style="width: 500px;">Thực hiện</th>
        </tr>
        <?php
            foreach($sl_cart as $row){
                $sl_pro = $product->select_product_id($row['product_id']);
                $sl_pro = $sl_pro->fetch_assoc();
        ?>
        <tr>
            <td><img class="rounded" width="100px" height="100px" src="../upload/<?php echo $sl_pro['Picture']; ?>"> </td>
            <td><?php echo $sl_pro['NamePro']; ?></td>
            <td><?php echo number_format($sl_pro['PricePro'], 0, ',', '.'); ?> VND</td>
            <td>
                <form method="post" action="update_cart.php">
                    <input type="hidden" name="product_id" value="<?php echo $row['product_id']; ?>">
                    <input type="hidden" name="session_id" value="<?php echo session_id(); ?>">
                    <input type="number" name="soluong" value="<?php echo $row['Soluong']; ?>" min="1" style="width: 60px;">
                    <button type="submit" class="btn btn-success btn-sm">Cập nhật</button>
                </form>
            </td>
            <?php 
                $sum = $sl_pro['PricePro'] * $row['Soluong']; 
                $total += $sum;
            ?>
            <td><?php echo number_format($sum, 0, ',', '.'); ?> VND</td>
            <td>
                <a href="delete_cart.php?del=<?php echo $row['product_id']; ?>" onClick="if(confirm('Bạn có chắc chắn xóa')) return true; else return false;">Xóa</a>
            </td>
        </tr>
        <?php } ?>
        <tr>
            <td colspan="4" style="font-size:22px; color:red; font-weight: 600;">Tổng</td>
            <td style="font-size:22px; color:red; font-weight: 600;"><?php echo number_format($total, 0, ',', '.'); ?> VND</td>
        </tr>
        <form method="post" action="thanhtoan.php">
        <tr>
            <td colspan="3"></td>
            <td colspan="2">
                <button class="btn btn-danger" name="txtsubb" style="height:40px; width:150px; margin-left:300px; margin-top:20px;">
                    Thanh toán
                </button>
            </td>
        </tr>
        </form>
      </table>
    </div>
  </section>

  <section class="info_section layout_padding" style="background-color: #111; color: white; padding: 40px 0;">
    <div class="container">
      <div class="row align-items-start">
        <div class="col-md-4 d-flex">
          <div style="margin-right: 10px; margin-left: 10px;">
            <img src="../upload/t1logo.png" alt="T1 Logo" style="width: 80px; height: auto;">
          </div>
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
        <div class="col-md-3">
          <h5 style="color: #fff;">Liên kết nhanh</h5>
          <ul style="list-style: none; padding-left: 0;">
            <li><a href="#" style="color: #ccc; text-decoration: none;">Giới thiệu</a></li>
            <li><a href="#" style="color: #ccc; text-decoration: none;">Chính sách bảo mật</a></li>
            <li><a href="#" style="color: #ccc; text-decoration: none;">Điều khoản dịch vụ</a></li>
          </ul>
        </div>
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
