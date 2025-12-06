<?php
include_once("ketnoi.php"); // Sử dụng include_once để tránh include nhiều lần

class modelTOP {
    public function selectAllType() {
        $db = new clsKetNoi();
        $conn = $db->moketnoi();

        // Gọi thủ tục lưu trữ
        $sql = "CALL GetAllType()";
        $result = $conn->query($sql);

        $db->dongketnoi();
        return $result;
    }
    public function getTypeById($typeId) {
        $db = new clsKetNoi();
        $conn = $db->moketnoi();
        $sql = "SELECT * FROM typeproduct WHERE MaLoai = ?";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("i", $typeId);
        $stmt->execute();
        $result = $stmt->get_result();
        $db->dongketnoi();
        return $result;
    }
}
?>