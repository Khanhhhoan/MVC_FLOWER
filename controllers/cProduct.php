<?php

include_once(__DIR__ . "/../models/mProduct.php");
include_once(__DIR__ . "/../models/mTypeOfProduct.php");
class controlProduct {
    function __construct() {
        // Có thể có các khởi tạo ở đây nếu cần
    }

    public function displayAllProducts() {
        $model = new modelProduct();
        $products = $model->selectAllProduct(); // Đã sửa thành selectAllProduct()
        if ($products && $products->num_rows > 0) {
            echo '<div class="product-list">';
            while ($row = $products->fetch_assoc()) {
                echo '<div class="product-item">';
                echo '<img src="images/' . $row['image'] . '" alt="' . $row['name'] . '">';
                echo '<h3>' . $row['name'] . '</h3>';
                echo '<p class="price">';
                if (is_numeric($row['price'])) {
                    echo number_format($row['price'], 0, ',', '.') . ' VNĐ';
                } else {
                    echo 'Giá: ' . htmlspecialchars($row['price']); // Hoặc một thông báo lỗi khác
                }
                echo '</p>';
                echo '<button>Xem chi tiết</button>';
                echo '</div>';
            }
            echo '</div>';
        } else {
            echo "<p>Không có sản phẩm nào.</p>";
        }
    }

    public function getAllProduct() {
        $model = new modelProduct();
        return $model->selectAllProduct(); // Cũng sửa ở đây để nhất quán nếu bạn gọi hàm này
    }

    public function getAllProductByType($typeId) {
        $model = new modelProduct();
        return $model->getProductByType($typeId);
    }

    /*
    public function search() {
        if (isset($_GET['keyword'])) {
            $keyword = $_GET['keyword'];
            $model = new modelProduct();
            $results = $model->searchProductsByName($keyword);
            echo '<h2>Kết quả tìm kiếm cho: "' . htmlspecialchars($keyword) . '"</h2>';
            if ($results && $results->num_rows > 0) {
                echo '<div class="product-list">';
                while ($row = $results->fetch_assoc()) {
                    echo '<div class="product-item">';
                    echo '<img src="images/' . $row['image'] . '" alt="' . $row['name'] . '">';
                    echo '<h3>' . $row['name'] . '</h3>';
                    echo '<p class="price">';
                    if (is_numeric($row['price'])) {
                        echo number_format($row['price'], 0, ',', '.') . ' VNĐ';
                    } else {
                        echo 'Giá: ' . htmlspecialchars($row['price']); // Hoặc một thông báo lỗi khác
                    }
                    echo '</p>';
                    echo '<button>Xem chi tiết</button>';
                    echo '</div>';
                }
                echo '</div>';
            } else {
                echo '<p>Không tìm thấy sản phẩm nào phù hợp.</p>';
            }
        } else {
            echo '<p>Vui lòng nhập từ khóa để tìm kiếm.</p>';
        }
    }
    */

    public function searchProductByName($name) {

    
        $model = new modelProduct();
        return $model->searchProductByName($name);
    }

    public function selectAllProduct() {
        $model = new modelProduct();
        return $model->selectAllProduct();
    }

    public function displayProductsByType($typeId) {
        $modelType = new modelTOP();
        $typeInfo = $modelType->getTypeById($typeId);

        if ($typeInfo && $typeInfo->num_rows > 0) {
            $rowType = $typeInfo->fetch_assoc();
            $typeName = $rowType['TenLoai'];
            $modelProduct = new modelProduct();
            $productsToDisplay = array();
            $title = htmlspecialchars($typeName);

            $result = $this->getAllProductByType($typeId);
            if ($result && $result->num_rows > 0) {
                while ($row = $result->fetch_assoc()) {
                    if ($typeId == 1) { // Kiểm tra nếu $typeId là 1 (ID của Tình yêu)
                        if (stripos($row['name'], 'Hoa Hồng') !== false) { // Kiểm tra nếu tên sản phẩm chứa 'Hoa Hồng'
                            $productsToDisplay[] = $row;
                        }
                    } else {
                        $productsToDisplay[] = $row;
                    }
                }
            }

            echo '<h2>' . $title . '</h2>';
            echo '<div class="product-list">';
            if (!empty($productsToDisplay)) {
                foreach ($productsToDisplay as $product) {
                    echo '<div class="product-item">';
                    echo '<img src="images/' . $product['image'] . '" alt="' . $product['name'] . '">';
                    echo '<h3>' . $product['name'] . '</h3>';
                    echo '<p class="price">';
                    if (is_numeric($product['price'])) {
                        echo number_format($product['price'], 0, ',', '.') . ' VNĐ';
                    } else {
                        echo 'Giá: ' . htmlspecialchars($product['price']);
                    }
                    echo '</p>';
                    echo '<button>Xem chi tiết</button>';
                    echo '</div>';
                }
            } else {
                echo '<p>Không có sản phẩm nào trong danh mục này.</p>';
            }
            echo '</div>';

        } else {
            echo '<p>Danh mục không tồn tại.</p>';
        }
    }
}
?>