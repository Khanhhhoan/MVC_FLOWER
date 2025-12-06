<?php
class clsKetNoi {
    private $conn;

    public function moketnoi() {
        $this->conn = new mysqli("localhost", "root", "", "flower_shop");
        if ($this->conn->connect_error) {
            die("Kết nối thất bại: " . $this->conn->connect_error);
        }
        return $this->conn;
    }

    public function dongketnoi() {
        $this->conn->close();
    }
}
?>
