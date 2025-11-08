<?php
ob_start(); // Bắt đầu bộ đệm đầu ra
session_start();
?>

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
    <!-- end header section -->
  </div>

  <!-- nav section -->

  <?php
    include("nav.php");
  ?>

  <!-- end nav section -->

  <!-- fruit section -->


  <section class="fruit_section layout_padding">
  <div class="container mt-5">
        <form method="post" action="../controller/xuly_thanhtoan.php">  
            <div class="row">
            <div class="col-4" style="color:black;font-weight: 600;border-right: 2px solid gray;">
                <h4 > <i style="color:#4D372E;" class="bi bi-1-circle-fill"></i>Thông tin hoá đơn</h4>
                <div class="d-flex"> 
                    <div style="display: inline-block; width: 200px;margin-top: 10px;">
                        Họ <input type="text" class="form-control" name="txtho">
                    </div>
                    <div style="display: inline-block;width: 200px;margin-left: 27px;margin-top: 10px;">
                        Tên <input type="text" class="form-control" name="txtten">
                    </div>
                </div>
                <div style="margin-top: 10px;">
                    Địa chỉ <input type="text" class="form-control" name="txtdiachi">
                </div>
                <div  style="margin-top: 10px;">
                    Số điện thoại <input type="text" class="form-control" name="txtsdt">
                </div>
                <div  style="margin-top: 10px;">
                    Ngày nhận <input type="date" class="form-control" name="txttime">
                </div>
            </div>
            <div class="col-4" style="color:black;font-weight: 600;">
                <h4  style="text-align: center;"> <i style="color:#4D372E;" class="bi bi-2-circle-fill"></i>Phương thức thanh toán</h4>
                <p style="color:#EC1618;width: 300px;margin-left: 75px;border-bottom: 2px solid gray;">Đơn hàng sau khi có nhân viên gọi xác nhận sẽ thanh toán qua chuyển khoản</p>
            </div>
            <div class="col-4" style="color:black;font-weight: 600;border-left: 2px solid gray;">
                <h4 > <i style="color:#4D372E;" class="bi bi-3-circle-fill"></i>Thông tin giỏ hàng</h4>
                <table class="table">
    <?php
    include_once("../model/control_product.php");
    include_once("../model/cart.php");

    $product = new product();
    $cart = new cart($conn);
    $total = 0;

    $user_id = $_SESSION['user_id']; // Đảm bảo session user_id đã tồn tại

    echo '<tr>
        <th>Sản phẩm</th>
        <th>Tổng</th>
      </tr>';

if (isset($_GET['type']) && $_GET['type'] == 'muangay' && isset($_SESSION['muangay'])) {
    // Hiển thị sản phẩm mua ngay
    $item = $_SESSION['muangay'];
    $tensp = $item['NamePro'];
    $soluong = $item['Soluong'];
    $thanhtien = $item['Tong'];
    $total = $thanhtien;

    echo "<tr>
            <td>$tensp (x$soluong)</td>
            <td>" . number_format($thanhtien, 0, ',', '.') . " VND</td>
          </tr>";
} else {
    // Hiển thị sản phẩm trong giỏ hàng (từ CSDL)
    $sl_cart = $cart->sl_cart_user($user_id);
    if ($sl_cart && count($sl_cart) > 0) {
        foreach ($sl_cart as $row) {
            $product_detail = $product->select_product_id($row['product_id'])->fetch_assoc();
            $tensp = $product_detail['NamePro'];
            $soluong = $row['Soluong'];
            $dongia = $product_detail['PricePro'];
            $thanhtien = $dongia * $soluong;
            $total += $thanhtien;

            echo "<tr>
                    <td>$tensp (x$soluong)</td>
                    <td>" . number_format($thanhtien, 0, ',', '.') . " VND</td>
                  </tr>";
        }
    } else {
        echo "<tr><td colspan='2'>Giỏ hàng rỗng</td></tr>";
    }
}

// Tổng tiền
echo "<tr>
        <td><strong>Tổng</strong></td>
        <td style='color:red; font-size: 18px;'>" . number_format($total, 0, ',', '.') . " VND</td>
      </tr>";
?>
<tr>
    <td colspan="2">
        <button type="submit" class="btn btn-secondary" style="background-color:green;" name="txtsub">Đặt hàng ngay</button>
    </td>
</tr>
                </table>
            </div>
            </div>
        </form>
    </div>
  </section>

  <!-- end fruit section -->


  <!-- info section -->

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