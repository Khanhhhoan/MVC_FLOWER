
<?php 
include(dirname(__DIR__) . "/models/mTypeOfProduct.php");
class controlTOP {
    public function getAllType() {
        $p = new modelTOP();
        return $p->selectAllType(); // Trả về danh sách loại sản phẩm
    }
}
?>