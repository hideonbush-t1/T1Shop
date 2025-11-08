<?php
    include ("connect.php");
    class order {
    private $conn;

    public function __construct() {
        include("../model/connect.php"); // file kết nối DB
        $this->conn = $conn;
    }
        public function sl_order(){
    $conn = $this->conn;
    $sql = "SELECT * FROM donhang";
    return mysqli_query($conn, $sql);
}

public function sl_id_donhang(){
    $conn = $this->conn;
    $sql = "SELECT MAX(id_donhang) AS max_id FROM donhang";
    $run = mysqli_query($conn, $sql);
    
    if ($run) {
        $row = mysqli_fetch_assoc($run);
        return $row['max_id'];
    } else {
        return null;
    }
}
        public function add_order($user_id, $hoten, $diachi, $sdt, $ngaynhan, $soluong, $cart_id_list) {
    $conn = $this->conn;

    // 1. Thêm đơn hàng mới
    $stmt = $conn->prepare("INSERT INTO donhang (user_id, hoten, diachi, sdt, ngaynhan, trangthai) 
                            VALUES (?, ?, ?, ?, ?, 'Chưa xác nhận')");
    $stmt->bind_param("issss", $user_id, $hoten, $diachi, $sdt, $ngaynhan);
    $run = $stmt->execute();
    $stmt->close();

    if (!$run) {
        die("Lỗi khi thêm đơn hàng: " . $conn->error);
    }

    // 2. Lấy ID đơn hàng mới tạo
    $id_donhang = $conn->insert_id;

    // 3. Lặp qua danh sách cart_id (mảng)
    foreach ($cart_id_list as $cart_id) {
        // 3.1. Lấy thông tin từ bảng cart
        $stmt_cart = $conn->prepare("SELECT product_id, Soluong FROM cart WHERE cart_id = ?");
        $stmt_cart->bind_param("i", $cart_id);
        $stmt_cart->execute();
        $res_cart = $stmt_cart->get_result();
        $row_cart = $res_cart->fetch_assoc();
        $stmt_cart->close();

        if ($row_cart) {
            $product_id = $row_cart['product_id'];
            $soluong = $row_cart['Soluong'];

            // 3.2. Lấy giá sản phẩm từ bảng product
            $stmt_price = $conn->prepare("SELECT Price FROM product WHERE ID_Pro = ?");
            $stmt_price->bind_param("i", $product_id);
            $stmt_price->execute();
            $res_price = $stmt_price->get_result();
            $row_price = $res_price->fetch_assoc();
            $stmt_price->close();

            $dongia = $row_price ? $row_price['Price'] : 0;

            // 3.3. Chèn vào bảng chitiet_donhang
            $stmt_detail = $conn->prepare("INSERT INTO chitiet_donhang (donhang_id, product_id, soluong, dongia) 
                                           VALUES (?, ?, ?, ?)");
            $stmt_detail->bind_param("iiid", $id_donhang, $product_id, $soluong, $dongia);
            $stmt_detail->execute();
            $stmt_detail->close();

            // 3.4. Cập nhật đơn hàng trong bảng cart
            $stmt_update_cart = $conn->prepare("UPDATE cart SET donhang = ? WHERE cart_id = ?");
            $stmt_update_cart->bind_param("ii", $id_donhang, $cart_id);
            $stmt_update_cart->execute();
            $stmt_update_cart->close();
        }
    }

    return true;
}
    public function get_all_order_details($user_id) {
    $sql = "
        SELECT 
            donhang.id_donhang,
            donhang.hoten,
            donhang.diachi,
            donhang.sdt,
            donhang.ngaynhan,
            donhang.trangthai,
            product.NamePro,
            chitiet_donhang.soluong
         FROM donhang
        JOIN chitiet_donhang ON donhang.id_donhang = chitiet_donhang.donhang_id
        JOIN product ON chitiet_donhang.product_id = product.ID_Pro
        WHERE donhang.user_id = ?
        ORDER BY donhang.ngaynhan DESC";
    $stmt = $this->conn->prepare($sql);
    $stmt->bind_param("i", $user_id);
    $stmt->execute();
    $result = $stmt->get_result();

    $orders = [];

    while ($row = $result->fetch_assoc()) {
        $orders[] = [
            'id_donhang' => $row['id_donhang'],
            'hoten' => $row['hoten'],
            'diachi' => $row['diachi'],
            'sdt' => $row['sdt'],
            'ngaynhan' => $row['ngaynhan'],
            'trangthai' => $row['trangthai'],
            'NamePro' => $row['NamePro'] ?? 'Chưa có sản phẩm',
            'soluong' => $row['soluong'] ?? 0
        ];
    }

    return $orders;
}
public function get_all_orders() {
        $sql = "
            SELECT 
                donhang.id_donhang, 
                donhang.hoten, 
                donhang.diachi, 
                donhang.sdt, 
                donhang.ngaynhan, 
                donhang.trangthai,
                chitiet_donhang.product_id,
                chitiet_donhang.soluong,
                chitiet_donhang.dongia,
                product.NamePro
            FROM donhang
            JOIN chitiet_donhang ON donhang.id_donhang = chitiet_donhang.donhang_id
            JOIN product ON chitiet_donhang.product_id = product.ID_Pro
            ORDER BY donhang.id_donhang DESC
        ";

        $result = mysqli_query($this->conn, $sql);
        $data = [];

        while ($row = mysqli_fetch_assoc($result)) {
            $data[] = $row;
        }

        return $data;
    }

    // Thêm phương thức xác nhận đơn hàng
    public function confirm_order($id_donhang) {
        $sql = "UPDATE donhang SET trangthai = 'Đã xác nhận' WHERE id_donhang = ?";
        $stmt = mysqli_prepare($this->conn, $sql);
        mysqli_stmt_bind_param($stmt, "i", $id_donhang);
        mysqli_stmt_execute($stmt);
        mysqli_stmt_close($stmt);
    }

    // Thêm phương thức hủy đơn hàng
    public function cancel_order($id_donhang) {
        $sql = "UPDATE donhang SET trangthai = 'Đã hủy' WHERE id_donhang = ?";
        $stmt = mysqli_prepare($this->conn, $sql);
        mysqli_stmt_bind_param($stmt, "i", $id_donhang);
        mysqli_stmt_execute($stmt);
        mysqli_stmt_close($stmt);
    }
    public function update_status($id_donhang, $trangthai) {
    $sql = "UPDATE donhang SET trangthai = ? WHERE id_donhang = ?";
    $stmt = $this->conn->prepare($sql);
    $stmt->bind_param("si", $trangthai, $id_donhang);
    return $stmt->execute();
}
public function delete_order($id_donhang) {
    $conn = $this->conn;

    // 1. Xóa chi tiết đơn hàng
    $stmt1 = $conn->prepare("DELETE FROM chitiet_donhang WHERE donhang_id = ?");
    $stmt1->bind_param("i", $id_donhang);
    $stmt1->execute();
    $stmt1->close();

    // 2. Xóa giỏ hàng nếu đơn hàng được tạo từ cart
    $stmt2 = $conn->prepare("DELETE FROM cart WHERE donhang = ?");
    $stmt2->bind_param("i", $id_donhang);
    $stmt2->execute();
    $stmt2->close();

    // 3. Xóa đơn hàng
    $stmt3 = $conn->prepare("DELETE FROM donhang WHERE id_donhang = ?");
    $stmt3->bind_param("i", $id_donhang);
    $stmt3->execute();
    $stmt3->close();

    return true;
}

// Lấy chi tiết đơn hàng
public function get_order_details($id_donhang) {
    $sql = "
        SELECT 
            donhang.id_donhang, 
            donhang.hoten, 
            donhang.diachi, 
            donhang.sdt, 
            donhang.ngaynhan, 
            donhang.trangthai,
            chitiet_donhang.soluong,
            chitiet_donhang.dongia,
            product.NamePro
        FROM donhang
        JOIN chitiet_donhang ON donhang.id_donhang = chitiet_donhang.donhang_id
        JOIN product ON chitiet_donhang.product_id = product.ID_Pro
        WHERE donhang.id_donhang = ?
    ";

    $stmt = $this->conn->prepare($sql);
    $stmt->bind_param("i", $id_donhang);
    $stmt->execute();
    $result = $stmt->get_result();

    // Kiểm tra nếu không có đơn hàng nào với ID này
    if ($result->num_rows === 0) {
        return null; // Trả về null nếu không tìm thấy
    }

    $details = [];
    while ($row = $result->fetch_assoc()) {
        // Chỉ lấy thông tin chung của đơn hàng một lần
        if (empty($details)) {
            $details = [
                'id_donhang' => $row['id_donhang'],
                'hoten' => $row['hoten'],
                'diachi' => $row['diachi'],
                'sdt' => $row['sdt'],
                'ngaynhan' => $row['ngaynhan'],
                'trangthai' => $row['trangthai'],
                'items' => []
            ];
        }
        // Thêm từng sản phẩm vào danh sách items nếu có
        if ($row['NamePro'] !== null) {
            $details['items'][] = [
                'NamePro' => $row['NamePro'],
                'soluong' => $row['soluong'],
                'dongia' => $row['dongia']
            ];
        }
    }

    return $details;
}

}
    
?>
