<?php
include_once(__DIR__ . "/ketnoi.php"); // Đảm bảo file ketnoi.php được include đúng cách

class modelProduct {
    public function selectAllProduct() {
        $db = new clsKetNoi(); // Sử dụng lớp clsKetNoi để quản lý kết nối
        $conn = $db->moketnoi(); // Mở kết nối

        $sql = "SELECT * FROM products"; // Tên bảng là 'products'
        $result = $conn->query($sql);

        $db->dongketnoi(); // Đóng kết nối sau khi sử dụng
        return $result;
    }

    public function selectAllProductByType($type) {
        $db = new clsKetNoi(); // Sử dụng lớp clsKetNoi để quản lý kết nối
        $conn = $db->moketnoi(); // Mở kết nối

        // Chuẩn bị truy vấn để gọi thủ tục với tham số
        $stmt = $conn->prepare("CALL GetAllProductByType(?)");
        $stmt->bind_param("s", $type);
        $result = $stmt->get_result();

        $stmt->close();
        $db->dongketnoi(); // Đóng kết nối sau khi sử dụng
        return $result;
    }

    public function getProductByType($typeId) {
        $db = new clsKetNoi();
        $conn = $db->moketnoi();

        $sql = "SELECT p.* FROM products p JOIN typeproduct t ON p.category_id = t.MaLoai WHERE t.MaLoai = ?";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("i", $typeId);
        $stmt->execute();
        $result = $stmt->get_result();

        $stmt->close();
        $db->dongketnoi();
        return $result;
    }
    public function searchProductByName($name) {
        $db = new clsKetNoi();
        $conn = $db->moketnoi();
        
        $sql = "SELECT * FROM products WHERE name LIKE ?";
        $stmt = $conn->prepare($sql);
        $search = "%".$name."%";
        $stmt->bind_param("s", $search);
        $stmt->execute();
        $result = $stmt->get_result();
        
        $stmt->close();
        $db->dongketnoi();
        
        return $result;
    }
    
}
?>