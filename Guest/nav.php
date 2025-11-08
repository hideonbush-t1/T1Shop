<?php
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}
include_once("../model/cart_count.php");
// Đảm bảo biến $cart_count luôn tồn tại
$cart_count = $cart_count ?? 0;
?>

<section class="nav_section sticky-top shadow" style="background-color:rgb(37, 37, 37);">
  <div class="container">
    <div class="custom_nav2">
      <nav class="navbar navbar-expand custom_nav-container ">
        <button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#navbarSupportedContent"
          aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="Toggle navigation">
          <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navbarSupportedContent">
          <div class="d-flex flex-column flex-lg-row align-items-center">
            <ul class="navbar-nav">
              <li class="nav-item active">
                <a class="btn btn-outline-light custom-btn mx-1" href="index.php">ALL</a>
              </li>
              <li class="nav-item">
                <a class="btn btn-outline-light custom-btn mx-1" href="teamkit.php">TEAM KIT</a>
              </li>
              <li class="nav-item">
                <a class="btn btn-outline-light custom-btn mx-1" href="collection.php">COLLECTION</a>
              </li>
              <li class="nav-item">
                <a class="btn btn-outline-light custom-btn mx-1" href="collaboration.php">COLLABORATION</a>
              </li>
              <li class="nav-item">
                <a class="btn btn-outline-light custom-btn mx-1" href="sale.php">SALE</a>
              </li>
              <?php 
              if (isset($_SESSION['user_name'])) {
                  echo '
                  <li class="nav-item dropdown">
                    <a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown">
                      Xin chào, ' . htmlspecialchars($_SESSION['user_name']) . '
                    </a>
                    <ul class="dropdown-menu">
                      <li><a class="dropdown-item" href="profile.php">Thông tin tài khoản</a></li>
                      <li><a class="dropdown-item" href="change_inf.php">Cập nhật thông tin</a></li>
                      <li><hr class="dropdown-divider"></li>
                      <li><a class="dropdown-item" href="donhang.php">Danh sách đơn hàng</a></li>
                      <li><hr class="dropdown-divider"></li>
                      <li><a class="dropdown-item" href="changepass.php">Đổi mật khẩu</a></li>
                      <li><a class="dropdown-item" href="logout.php">Đăng xuất</a></li>
                    </ul>
                  </li>';
              } else {
                  echo '
                  <li class="nav-item">
                    <a class="nav-link" href="login.php">Login</a>
                  </li>';
              }
              ?>
            </ul>

            <!-- Tìm kiếm -->
            <form class="position-relative" onsubmit="return false;">
              <input id="search-input" class="form-control" type="search" placeholder="Tìm sản phẩm..." autocomplete="off">
              <ul id="suggestions" class="list-group position-absolute" style="z-index:1000; width:100%; display:none;"></ul>
            </form>

            <!-- Giỏ hàng có badge số lượng -->
            <a href="cart.php" class="btn btn-outline-light custom-btn mx-1 position-relative">
              <i class="fas fa-shopping-cart"></i>
              <?php if ($cart_count > 0): ?>
                <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger">
                  <?php echo $cart_count; ?>
                </span>
              <?php endif; ?>
            </a>

          </div>
        </div>
      </nav>
    </div>
  </div>
</section>

<!-- Script autocomplete -->
<script>
  const input = document.getElementById('search-input');
  const list  = document.getElementById('suggestions');

  let timer;
  input.addEventListener('input', () => {
    clearTimeout(timer);
    const q = input.value.trim();
    if (q.length < 1) {
      list.style.display = 'none';
      return;
    }
    timer = setTimeout(() => {
      fetch(`search_suggest.php?q=${encodeURIComponent(q)}`)
        .then(res => res.json())
        .then(data => {
          list.innerHTML = '';
          if (data.length === 0) {
            list.style.display = 'none';
            return;
          }
          data.forEach(item => {
            const li = document.createElement('li');
            li.className = 'list-group-item list-group-item-action';
            li.textContent = item.name;
            li.addEventListener('click', () => {
              window.location.href = `chitiet.php?id=${item.id}`;
            });
            list.appendChild(li);
          });
          list.style.display = 'block';
        });
    }, 300);
  });

  document.addEventListener('click', e => {
    if (!input.contains(e.target) && !list.contains(e.target)) {
      list.style.display = 'none';
    }
  });
</script>
