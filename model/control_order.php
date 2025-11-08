<?php
class Order {
    private $conn;

    public function __construct($conn) {
        $this->conn = $conn;
    }

    // Lấy tất cả đơn hàng
    public function get_all_orders() {
        $sql = "SELECT donhang.id_donhang, donhang.hoten, donhang.diachi, donhang.sdt, donhang.ngaynhan, donhang.trangthai, COUNT(chitiet_donhang.product_id) as total_items, SUM(chitiet_donhang.soluong * chitiet_donhang.dongia) as total_price
                FROM donhang
                LEFT JOIN chitiet_donhang ON donhang.id_donhang = chitiet_donhang.donhang_id
                GROUP BY donhang.id_donhang
                ORDER BY donhang.ngaynhan DESC";
        $result = mysqli_query($this->conn, $sql);
        $data = [];
        while ($row = mysqli_fetch_assoc($result)) {
            $data[] = $row;
        }
        return $data;
    }

    // Lấy chi tiết đơn hàng
    public function get_order_details($id_donhang) {
        $sql = "SELECT chitiet_donhang.*, product.NamePro
                FROM chitiet_donhang
                JOIN product ON chitiet_donhang.product_id = product.ID_Pro
                WHERE chitiet_donhang.donhang_id = ?";
        $stmt = mysqli_prepare($this->conn, $sql);
        mysqli_stmt_bind_param($stmt, "i", $id_donhang);
        mysqli_stmt_execute($stmt);
        $result = mysqli_stmt_get_result($stmt);
        $data = [];
        while ($row = mysqli_fetch_assoc($result)) {
            $data[] = $row;
        }
        mysqli_stmt_close($stmt);
        return $data;
    }

    // Cập nhật trạng thái đơn hàng
    public function update_order_status($id_donhang, $status) {
        $sql = "UPDATE donhang SET trangthai = ? WHERE id_donhang = ?";
        $stmt = mysqli_prepare($this->conn, $sql);
        mysqli_stmt_bind_param($stmt, "si", $status, $id_donhang);
        mysqli_stmt_execute($stmt);
        mysqli_stmt_close($stmt);
        return true;
    }

    // Hủy đơn hàng
    public function cancel_order($id_donhang) {
        $this->update_order_status($id_donhang, 'Đã hủy');
        return true;
    }
}
?>
