    <?php
    session_start();
    include("../model/cart.php");
    include("../model/connect.php");

    if (isset($_POST['txtsub'])) {
        if (empty($_POST['txtten']) || empty($_POST['txtho']) || empty($_POST['txtdiachi']) || empty($_POST['txtsdt'])) {
            echo "<script>alert('Vui lòng nhập đủ thông tin');
                window.location.href = '../Guest/thanhtoan.php';
            </script>";
            exit();
        }

        $hoten = $_POST['txtho'] . ' ' . $_POST['txtten'];
        $diachi = $_POST['txtdiachi'];
        $sdt = $_POST['txtsdt'];
        $ngaynhan = $_POST['txttime'];
        $user_id = $_SESSION['user_id'] ?? 0;

        // 1. Thêm đơn hàng mới
        $sql_donhang = "INSERT INTO donhang (user_id, hoten, diachi, sdt, ngaynhan, trangthai) 
                        VALUES (?, ?, ?, ?, ?, 'Chưa xác nhận')";
        $stmt = mysqli_prepare($conn, $sql_donhang);
        mysqli_stmt_bind_param($stmt, "issss", $user_id, $hoten, $diachi, $sdt, $ngaynhan);
        $insert_result = mysqli_stmt_execute($stmt);
        mysqli_stmt_close($stmt);

        if (!$insert_result) {
            die("Lỗi khi thêm đơn hàng: " . mysqli_error($conn));
        }

        // 2. Lấy ID đơn hàng mới tạo
        $id_donhang = mysqli_insert_id($conn);

        // 3. Gán đơn hàng cho các sản phẩm trong giỏ hàng (chưa thanh toán)
        $sql_update_cart = "UPDATE cart SET donhang = ? WHERE user_id = ? AND donhang IS NULL";
        $stmt = mysqli_prepare($conn, $sql_update_cart);
        mysqli_stmt_bind_param($stmt, "ii", $id_donhang, $user_id);
        mysqli_stmt_execute($stmt);
        mysqli_stmt_close($stmt);

        // 4. Lấy lại các sản phẩm vừa được gắn đơn hàng
        $sql_cart_items = "SELECT * FROM cart WHERE user_id = ? AND donhang = ?";
        $stmt = mysqli_prepare($conn, $sql_cart_items);
        mysqli_stmt_bind_param($stmt, "ii", $user_id, $id_donhang);
        mysqli_stmt_execute($stmt);
        $result_cart_items = mysqli_stmt_get_result($stmt);
        mysqli_stmt_close($stmt);

        while ($item = mysqli_fetch_assoc($result_cart_items)) {
            $product_id = $item['product_id'];
            $soluong = $item['Soluong'];

            // Lấy đơn giá sản phẩm
            $price_query = mysqli_query($conn, "SELECT PricePro FROM product WHERE ID_Pro = $product_id");
            $price_data = mysqli_fetch_assoc($price_query);
            $dongia = $price_data['PricePro'];

            // Chèn vào bảng chi tiết đơn hàng
            $sql_insert_detail = "INSERT INTO chitiet_donhang (donhang_id, product_id, soluong, dongia)
                                VALUES (?, ?, ?, ?)";
            $stmt_detail = mysqli_prepare($conn, $sql_insert_detail);
            mysqli_stmt_bind_param($stmt_detail, "iiid", $id_donhang, $product_id, $soluong, $dongia);
            mysqli_stmt_execute($stmt_detail);
            mysqli_stmt_close($stmt_detail);
        }

        // 5. Xoá giỏ hàng đã thanh toán
        $cart = new cart($conn);
        $cart->clear_cart($user_id);

        // 6. Thông báo thành công
        echo "<script>alert('Đặt hàng thành công!');
            window.location.href = '../Guest/donhang.php';
        </script>";
        exit();
    }
    ?>
