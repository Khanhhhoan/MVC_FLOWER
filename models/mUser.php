<?php
include("ketnoi.php"); // Đảm bảo file ketnoi.php được include đúng cách

class modelUser {
    private $conn;

    public function __construct() {
        $db = new clsKetNoi(); // Sử dụng lớp clsKetNoi
        $this->conn = $db->moketnoi(); // Gọi phương thức moketnoi() để thiết lập kết nối
    }

    public function __destruct() {
        if ($this->conn) { // Kiểm tra xem kết nối có tồn tại trước khi đóng
            $this->conn->close();
        }
    }

    public function mLogin($ID, $pwd) {
        $sql = "SELECT * FROM users WHERE username = ?"; // Chỉ cần username để lấy thông tin và kiểm tra password sau
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("s", $ID);
        $stmt->execute();
        $result = $stmt->get_result();
        return $result->fetch_assoc(); // Trả về một mảng chứa thông tin người dùng hoặc null
    }

    public function mCheckID($ID) {
        $sql = "SELECT * FROM users WHERE username = ?"; // Sửa tên bảng thành 'users'
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("s", $ID);
        $stmt->execute();
        $result = $stmt->get_result();
        return $result;
    }

    public function mRegis($ID, $pwd) {
        $sql = "INSERT INTO users (username, password) VALUES (?, ?)"; // Sửa tên bảng thành 'users'
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("ss", $ID, $pwd);
        return $stmt->execute();
    }

    public function registerUser($username, $password) {
        $sql = "INSERT INTO users (username, password) VALUES (?, ?)";
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("ss", $username, $password);
        $result = $stmt->execute();
        $stmt->close();
        return $result;
    }

    public function getUserByUsername($username) {
        $sql = "SELECT * FROM users WHERE username = ?";
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("s", $username);
        $stmt->execute();
        $result = $stmt->get_result();
        return $result->fetch_assoc();
    }
}
?>