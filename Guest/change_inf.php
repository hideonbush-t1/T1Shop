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
    include("../model/control_user.php");
    $model = new data_account();
    $infor = $model->sl_username($_SESSION['user_name']);
    $infor = $infor->fetch_assoc(); 
  ?>

  <!-- end nav section -->


  <!-- contact section -->
    <div class="container" style="margin-bottom: 100px;">
        <form method="post" action="../controller/sub_change_inf.php" enctype="multipart/form-data"> 
            <div class="row mt-5">
                <div class="offset-1 col-4">
                    <h4>HÌNH ĐẠI DIỆN</h4>
                    <img class="rounded" width="165px" height="165px" src="../upload/<?php echo$infor['avatar'];?>">
                </div>
                <div class="col-7 lh-lg" >
                    <h4>THÔNG TIN CÁ NHÂN</h4>
                        EMAIL:
                        <input type="text" class="form-control mb-3" name="txtemail" value="<?php echo$infor['email'];?>"> 
                        ADDRESS:
                        <input type="textarea" class="form-control mb-3" name="txtaddress" value="<?php echo$infor['address'];?>"> 
                        AVATAR:
                        <input type="file" class="form-control mb-3" name="txtavatar">
                        GENDER:
                        <select class="form-select mb-3" name="txtgender">
                            <option value="Male" <?php if ($infor['gender'] == 'Male') echo 'selected'; ?>>Male</option>
                            <option value="Female" <?php if ($infor['gender'] == 'Female') echo 'selected'; ?>>Female</option>
                            <option value="Other" <?php if ($infor['gender'] == 'Other') echo 'selected'; ?>>Other</option>
                        </select>
                        HOBBY:
                        <textarea name="txthobby" class="form-control"> <?php echo$infor['hobby'];?></textarea>
                </div>
                <div class="row d-flex justify-content-center mt-5">
                <button name="txtsub"  type="submit" style="width: 100px;" class="btn btn-dark">Cập Nhật</button>
            
            </div>
            </div>
        </form>
    </div>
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