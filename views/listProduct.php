<?php
include("controllers/cProduct.php");

$p = new controlProduct();

if (isset($_GET['type'])) {
    $type = $_GET['type'];
    $tbl = $p->getAllProductByType($type);
} else {
    $tbl = $p->getAllProduct();
}

if ($tbl && $tbl->num_rows > 0) {
    while ($r = $tbl->fetch_assoc()) {
        echo "<p>" . $r["ProductName"] . " - " . $r["Price"] . " VND</p>";
    }
} else {
    echo "Không có sản phẩm nào!";
}
?>
