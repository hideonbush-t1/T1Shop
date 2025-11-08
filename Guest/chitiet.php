<!DOCTYPE html>
<html>
<head>
<?php
    include("indexhead.php");
  ?>
  <style>
  .no-effect-btn {
    background-color: black;
    color: white;
    border: 1px solid black;
    height: 38px;
    border-radius: 5px;   
    transition: none;          /* Tắt hiệu ứng chuyển */
  }
.no-effect-btns {
    background-color: white;
    color: black;
    border: 1px solid black;
    height: 38px;
    border-radius: 5px;   
    transition: none;          /* Tắt hiệu ứng chuyển */
  }
  .no-effect-btn:hover,
  .no-effect-btn:focus,
  .no-effect-btn:active {
    background-color: black;   /* Không đổi màu khi hover */
    color: white;
    border-color: black;
    box-shadow: none;          /* Tắt bóng */
    outline: none;
  }
  .no-effect-btns:hover,
  .no-effect-btns:focus,
  .no-effect-btns:active {
    background-color: white;   /* Không đổi màu khi hover */
    color: black;
    border-color: black;
    box-shadow: none;          /* Tắt bóng */
    outline: none;
  }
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
  <?php
    include("../model/control_product.php");
    $id = $_GET['id'];
    $model = new product();
    $sl_id = $model->select_product_id($id);
    $sl_id = $sl_id->fetch_assoc();
    ?>
    <div class="container mt-5">
        <div class="row">
            <div class="col-5">

                <img width="90%" src="../upload/<?php echo $sl_id['Picture'];?>">
            </div>
            <div class="col-6">
                <h2 style="color: #04000; font-weight: 650;"> <?php echo $sl_id['NamePro']; ?> </h2>
                <span>Danh Mục: </span> <span style="color:#04000 ;">  <?php echo $sl_id['CategoryPro']; ?></span>
                <hr style="width: 100%;">
                <p style="font-size: 25px; font-weight: 700; color:#04000;">  <?php echo number_format($sl_id['PricePro'], 0, ',', '.'); ?> VND </p>
                <p class="mt-3">Ngày nhập:  <?php echo $sl_id['DatePro']; ?> </p>
                <p class="mt-3">Mô tả:  <?php echo $sl_id['DesPro']; ?> </p>
                <!-- Hàng chứa số lượng và 2 nút -->
<div class="d-flex align-items-center" style="gap: 10px;">
  <!-- Ô nhập số lượng dùng chung -->
  <input type="number" id="quantityInput" class="form-control" value="1" min="1" style="width: 70px; height: 38px;">

  <!-- Form Mua ngay -->
  <form method="post" action="../controller/muangay.php" onsubmit="syncQuantity(this)">
    <input type="hidden" name="id_pro" value="<?= $id ?>">
    <input type="hidden" name="txtsl" value="">
    <button type="submit" name="muangay" class="no-effect-btn" style="height: 38px;">Mua ngay</button>
  </form>

  <!-- Form Thêm vào giỏ hàng -->
  <form method="post" action="../controller/add_cart.php" onsubmit="syncQuantity(this)">
    <input type="hidden" name="id_pro" value="<?= $id ?>">
    <input type="hidden" name="txtsl" value="">
    <button type="submit" name="txtsub" class="no-effect-btns" style="height: 38px;">Thêm vào giỏ hàng</button>
  </form>
</div>

<!-- Script đồng bộ số lượng -->
<script>
  function syncQuantity(form) {
    const quantity = document.getElementById('quantityInput').value;
    form.querySelector('input[name="txtsl"]').value = quantity;
  }
</script>
            </div>
        </div>
    </div>
</section>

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