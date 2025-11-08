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
  <!-- contact section -->
  <form method="post" action="../controller/sub_register.php">
      <div  style="width: 400px; margin-top: 100px; margin-bottom: 100px;" class="border p-3 mx-auto">
        <h4 class="text-center">Sign Up</h4>
        <div class="mt-3 mb-3 form-floating">
          <input type="text" class="form-control" name="txtname" placeholder="UserName" id="txtname">
          <label for="txtname" >UserName</label>
        </div>
        <div class="mt-3 mb-3 form-floating">
          <input type="text" class="form-control" name="txtmail" placeholder="Email" id="txtmail">
          <label for="txtmail" >Email</label>
        </div>
        <div  class="mt-3 mb-3 form-floating">      
          <input type="password" class="form-control" name="txtpass" placeholder="Password"  id="txtpass">
          <label for="txtpass" >Password</label>
        </div>
        <div  class="mt-3 mb-3 form-floating">      
          <input type="password" class="form-control" name="txtconfirm" placeholder="Confirm Password"  id="txtconfirm">
          <label for="txtpass" >Confirm Password</label>
        </div>
        <div class="text-center mt-3">
          <input type="submit" class="btn btn-primary" style="width: 100% ;" value="Sign Up" name="txtsub">
          <p class=" d-inline">Have an account? </p> <a class="text-decoration-none" href="register.php"> Sign in</a>
        </div>
       
      </div>
    </form>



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