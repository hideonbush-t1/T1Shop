<?php
    include ("connect.php");
    class cart{
        private $conn;
        
    public function __construct($conn) {
        $this->conn = $conn;
    }
        public function sl_cart_user($user_id) {
    $sql = "SELECT cart.*, product.NamePro 
            FROM cart 
            JOIN product ON cart.product_id = product.ID_Pro
            WHERE cart.user_id = ? AND cart.donhang = 0";  // Donhang = 0 để lấy các sản phẩm chưa có đơn hàng
    $stmt = $this->conn->prepare($sql);
    $stmt->bind_param("i", $user_id);
    $stmt->execute();
    $result = $stmt->get_result();
    $data = [];
    while ($row = $result->fetch_assoc()) {
        $data[] = $row;
    }
    return $data;
}

        // Kiểm tra sản phẩm đã có trong giỏ của người dùng chưa
public function sl_cart($user_id, $product_id) {
    global $conn;
    $sql = "SELECT * FROM cart WHERE user_id = '$user_id' AND product_id = '$product_id' AND donhang = 0";
    $run = mysqli_query($conn, $sql);
            return $run;
}

// Thêm sản phẩm mới vào giỏ
public function add_cart($user_id, $product_id, $soluong) {
    global $conn;
    $sql = "INSERT INTO cart (user_id, product_id, Soluong, donhang) VALUES ('$user_id', '$product_id', '$soluong', 0)";
    $run = mysqli_query($conn, $sql);
            return $run;
}

// Cập nhật số lượng nếu đã có trong giỏ
public function update_cart($user_id, $product_id, $soluong) {
    global $conn;
    $sql = "UPDATE cart SET Soluong = '$soluong' WHERE user_id = '$user_id' AND product_id = '$product_id' AND donhang = 0";
    $run = mysqli_query($conn, $sql);
            return $run;
}

        public function delete_cart($product_id) {
            global $conn;
            $sql = "DELETE FROM cart WHERE product_id = '$product_id' ";
            $run = mysqli_query($conn, $sql);
            return $run;
        }
        public function delete_pro_in_cart($user_id, $id_cart) {
            global $conn;
            $sql = "DELETE FROM cart WHERE user_id = '$user_id' and cart_id = '$id_cart' ";
            $run = mysqli_query($conn, $sql);
            return $run;
        }
        public function update_donhang($id_donhang,$user_id ) {
            global $conn;
            $sql = "update cart set donhang = '$id_donhang' where user_id = '$user_id' and donhang = 0";
            $run = mysqli_query($conn, $sql);
            return $run;
        }

        public function capnhatgiohang($user_id, $cart_id, $sl ) {
            global $conn;
            $sql = "update cart set Soluong = '$sl' where user_id = '$user_id' and cart_id = '$cart_id'";
            $run = mysqli_query($conn, $sql);
            return $run;
        }
public function update_quantity($cart_id, $soluong) {
    global $conn;
    $sql = "UPDATE cart SET Soluong = '$soluong' WHERE cart_id = '$cart_id'";
    $run = mysqli_query($conn, $sql);
            return $run;
}
function clear_cart($user_id) {
    global $conn;
    $sql = "DELETE FROM cart WHERE user_id = '$user_id' AND donhang = 0";
    mysqli_query($conn, $sql);
}
    }
?>