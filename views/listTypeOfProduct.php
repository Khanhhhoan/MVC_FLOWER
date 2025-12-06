<?php
include("controllers/cTypeOfProduct.php");

$p = new controlTOP();
$tbl = $p->getAllType();

if ($tbl && $tbl->num_rows > 0) {
    while ($r = $tbl->fetch_assoc()) {
        echo "<a href='#'>" . $r["TypeName"] . "</a><br>";
    }
} else {
    echo "Không có loại sản phẩm nào!";
}
?>
