<h2>Sản Phẩm Tìm Kiếm</h2>
<div class="product-list">
    <?php
    if ($listProducts && $listProducts->num_rows > 0) {
        while ($rowProduct = $listProducts->fetch_assoc()) {
            echo '<div class="product-item">';
            echo '<img src="images/' . $rowProduct['image'] . '" alt="' . $rowProduct['name'] . '">';
            echo '<h3>' . $rowProduct['name'] . '</h3>';
            echo '<p class="price">' . number_format($rowProduct['price'], 0, ',', '.') . ' VNĐ</p>';
            echo '<button>Xem chi tiết</button>';
            echo '</div>';
        }
    } else {
        echo '<p>Không tìm thấy sản phẩm nào phù hợp.</p>';
    }
    ?>
</div>