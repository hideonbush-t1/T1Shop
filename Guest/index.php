<!DOCTYPE html>
<html>
<head>
  <meta charset="UTF-8">
  <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

  <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<style>
  .custom-btn:hover {
    background-color: red !important;
    color: white !important;
    border-color: red !important;
  }
  body {
    background-color: #1f1f1f !important;
    color: white;
  }

  .fruit_section {
    background-color: #1f1f1f !important;
  }

  .heading_container h1 {
    color: white !important;
  }

  .heading_container hr {
    border-color: white !important;
  }
  
</style>

</style>

<?php
  include("indexhead.php");
?>
</head>

<body>
<style>
 
.navbar-wrapper {
  background-color: #1f1f1f !important;
  margin-left: 0 !important;
  margin-right: 0 !important;
  padding-left: 0 !important;
  padding-right: 0 !important;
  border: none !important;
  box-shadow: none !important;
}

body, .container, .main-content, .header-wrapper {
  margin: 0 auto;
  padding: 0;
  background-color: #1f1f1f !important;
}
.container .align-items-start {
  background-color: #000 !important ;
}
.info_section {
    padding-bottom: 0 !important;
    margin-bottom: 0 !important;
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
  <?php
    include("head.php");
  ?>
    <!-- end header section -->
    <!-- slider section -->
    
    <?php
      include("head-banner.php")
    ?>

  <!-- nav section -->

  <?php
    include("nav.php");
  ?>

  <!-- end nav section -->

  <!-- shop section -->

  <section class="fruit_section layout_padding">
  <div class="container">
    <div class="heading_container">
      <h1>ALL</h1>
    </div>

    <div id="product-container" class="row mt-5">
      <!-- Sản phẩm sẽ được load ở đây -->
    </div>

    <div class="text-center mt-4">
      <button id="load-more" class="btn btn-outline-light custom-btn mx-1">Xem thêm</button>
    </div>
  </div>
</section>


  <section class="info_section layout_padding" style="background-color: #000; color: white; padding: 40px 0;">
  <div class="container">
    <div class="row align-items-start">
      <!-- Cột 1: Logo + Thông tin -->
      <div class="col-md-4">
  <div class="d-flex align-items-start">
    <img src="../upload/t1logo.png" alt="T1 Logo" style="width: 80px; height: auto; margin-right: 20px;">
    <div>
      <h5 style="color: #fff;">Thông tin</h5>
      <p>
        Người tạo trang web: Nguyễn Viết Thành<br>
        Địa chỉ: Hà Nội<br>
        Email: vietthanhtt100@gmail.com
      </p>
    </div>
  </div>
</div>
      <!-- Cột 2: Hỗ trợ -->
      <div class="col-md-3">
        <h5 style="color: #fff;">Trung tâm hỗ trợ</h5>
        <p>
          Hotline: 0123 456 789<br>
          Giờ làm việc: 9:00 - 18:00 (T2 - T7)<br>
          Nghỉ CN và ngày lễ
        </p>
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
<div class="text-center mt-4-dark" style="font-size: 13px; background-color: #000; padding: 10px 0; margin: 0;">
  © 2025 T1 Shop. All rights reserved.
</div>
</section>


</body>
<script>
let offset = 0;

function loadProducts() {
  $.ajax({
    url: "load_more_products.php",
    type: "POST",
    data: { offset: offset },
    success: function(data) {
      if (data.trim() === '') {
        $('#load-more').hide();
      } else {
        $('#product-container').append(data);
        offset += 12;
      }
    }
  });
}

$(document).ready(function() {
  loadProducts(); // Load lần đầu

  $('#load-more').click(function() {
    loadProducts();
  });
});
</script>

</html>