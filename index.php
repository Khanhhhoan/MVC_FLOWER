
<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);
session_start(); // Di chuyển dòng này lên đầu file
// error_reporting(0); // Bạn có thể bỏ dòng này hoặc comment lại
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Trang Chủ - Cửa Hàng Hoa</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 0;
            padding: 0;
            background-color: #f8f8f8;
        }
        header {
            background-color: #fff;
            padding: 20px;
            border-bottom: 1px solid #eee;
            display: flex;
            justify-content: space-between; /* Để đẩy tiêu đề sang trái và tìm kiếm sang phải */
            align-items: center; /* Căn giữa theo chiều dọc */
        }
        header h1 {
            margin: 0;
        }
        .search-form {
            display: flex;
            align-items: center;
            margin-left: auto; /* Đẩy thanh tìm kiếm về bên phải */
        }
        .search-form input[type="text"] {
            padding: 10px; /* Tăng padding cho dễ nhìn */
            border: 1px solid #ccc;
            border-radius: 5px 0 0 5px;
            outline: none;
            width: 250px; /* Điều chỉnh độ rộng theo ý muốn */
        }
        .search-form button {
            padding: 10px 15px; /* Tăng padding cho dễ nhìn */
            background-color: #007bff; /* Đổi màu nút tìm kiếm */
            color: white;
            border: none;
            border-radius: 0 5px 5px 0;
            cursor: pointer;
            outline: none;
            transition: background-color 0.3s ease; /* Thêm hiệu ứng khi hover */
        }
        .search-form button:hover {
            background-color: #0056b3;
        }
        header > div:last-child { /* Style cho div chứa tên user và đăng xuất */
            display: flex;
            align-items: center;
            margin-left: 20px; /* Tạo khoảng cách với thanh tìm kiếm */
        }
        header > div:last-child span {
            margin-right: 10px;
            font-weight: bold;
        }
        header > div:last-child a {
            text-decoration: none;
            color: #007bff;
            transition: color 0.3s ease;
        }
        header > div:last-child a:hover {
            color: #0056b3;
        }
        .container {
            display: flex;
            width: 960px;
            margin: 20px auto;
            background-color: #fff;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
            border-radius: 5px;
            overflow: hidden;
        }
        .sidebar {
    width: 350px; /* Thử tăng lên giá trị này */
    padding: 10px;
    background-color: #f2f2f2;
    border-right: 1px solid #eee;
}
        .sidebar-top-links ul {
    list-style: none;
    padding: 0;
    margin: 0 0 15px 0;
    padding-bottom: 0;
    display: flex;
    gap: 20px; /* Hoặc bạn có thể thử 40px */
}
        .sidebar-top-links ul li {
            padding: 0; /* Loại bỏ padding dọc */
            border-bottom: none; /* Loại bỏ đường kẻ dưới mỗi liên kết */
        }
        .sidebar-top-links ul li a {
            text-decoration: none;
            color: #333;
            font-weight: bold;
        }
        .sidebar h2 {
            margin-top: 0;
            margin-bottom: 10px;
            color: #333;
            border-top: 1px solid #eee; /* Thêm đường kẻ ngang phía trên Danh Mục */
            padding-top: 15px; /* Thêm padding phía trên Danh Mục */
        }
        .sidebar ul {
            list-style: none;
            padding: 0;
            margin: 0;
        }
        .sidebar ul li {
            padding: 10px 0;
            border-bottom: 1px solid #ddd;
        }
        .sidebar ul li:last-child {
            border-bottom: none;
        }
        .sidebar ul li a {
            text-decoration: none;
            color: #555;
            display: block;
        }
        .main-content {
            flex-grow: 1;
            padding: 20px;
        }
        .product-list {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(150px, 1fr)); /* Giảm kích thước tối thiểu */
    gap: 10px; /* Giảm khoảng cách giữa các sản phẩm */
}
.product-item {
    border: 1px solid #ddd;
    padding: 10px; /* Giảm padding */
    border-radius: 5px;
    display: flex;
    flex-direction: column;
    align-items: center; /* Căn giữa các phần tử theo chiều ngang */
    text-align: center; /* Căn giữa văn bản */
}

.product-item h3 {
    font-size: 14px; /* Giảm kích thước font chữ tiêu đề */
    margin-top: 0;
    margin-bottom: 3px;
}

.product-item .price {
    font-size: 12px; /* Giảm kích thước font chữ giá */
    color: green;
    font-weight: bold;
}

.product-item button {
    font-size: 10px; /* Giảm kích thước font chữ nút xem chi tiết */
    padding: 5px 8px; /* Giảm padding nút */
}
.product-item img {
    max-width: 100%; /* Đảm bảo hình ảnh không vượt quá chiều rộng của ô chứa */
    height: auto; /* Duy trì tỷ lệ khung hình */
    /* Hoặc bạn có thể đặt chiều cao cố định nếu muốn tất cả ảnh có cùng chiều cao */
    /* height: 150px; */
    object-fit: cover; /* Điều này sẽ cắt hoặc thu nhỏ hình ảnh để vừa với khung mà không bị méo */
    margin-bottom: 10px; /* Thêm khoảng cách bên dưới hình ảnh */
}
.product-item img {
    margin-left: auto;
    margin-right: auto; /* Một cách khác để căn giữa hình ảnh */
    /* ... các thuộc tính khác ... */
    border: 1px solid #eee; /* Thêm viền mỏng */
    border-radius: 5px; /* Bo tròn góc */
    box-shadow: 2px 2px 5px #ccc; /* Thêm bóng đổ nhẹ */
    width: 150px; /* Đặt chiều rộng cố định */
    height: auto; /* Để chiều cao tự động điều chỉnh theo tỷ lệ */
    object-fit: contain; /* Hoặc cover tùy theo bạn muốn hiển thị toàn bộ ảnh hay lấp đầy khung */

}
        footer {
            background-color: #333;
            color: #fff;
            text-align: center;
            padding: 10px;

            bottom: 0;
            width: 100%;
        }
    </style>
</head>
<body>
    <header>
        <h1>Cửa Hàng Hoa Tươi</h1>
        <div class="search-form">
        <form action="index.php" method="get">
    <input type="hidden" name="action" value="search">
    <input type="text" name="keyword" placeholder="Tìm kiếm sản phẩm..." required>
    <button type="submit">Tìm</button>
</form>
</div>
        <div>
    <?php
    if (isset($_SESSION['loggedin']) && $_SESSION['loggedin'] === true) {
        echo '<span>Chào ' . $_SESSION['username'] . '</span> | <a href="controllers/cUser.php?action=logout">Đăng Xuất</a>';
    } /*else {
        echo '<a href="views/dangnhap.php">Đăng Nhập</a> | <a href="views/dangky.php">Đăng Ký</a>';
    }*/
    ?>
</div>
    </header>

    <div class="container">
        <div class="sidebar">
        <div class="sidebar-top-links">
    <ul>
        <li><a href="index.php">Trang Chủ</a></li>
        <?php
        if (!isset($_SESSION['loggedin']) || $_SESSION['loggedin'] !== true) {
            echo '<li><a href="views/dangnhap.php">Đăng Nhập</a></li>';
            echo '<li><a href="views/dangky.php">Đăng Ký</a></li>';
        }
        ?>
    </ul>
</div>
            <h2>Danh Mục</h2>
            <ul>
                <?php
                include("controllers/cTypeOfProduct.php"); // Include controller loại sản phẩm
                $typeProductController = new controlTOP(); // Sử dụng đúng tên class
                $listTypes = $typeProductController->getAllType(); // Sử dụng đúng tên method
                if ($listTypes && $listTypes->num_rows > 0) {
                    while ($rowType = $listTypes->fetch_assoc()) {
                        echo '<li><a href="index.php?type=' . $rowType['MaLoai'] . '">' . $rowType['TenLoai'] . '</a></li>';
                    }
                }
                ?>
            </ul>
        </div>
        <div class="main-content">
    <?php
    include("controllers/cProduct.php");
    $productController = new controlProduct();

    if (isset($_GET['action']) && $_GET['action'] == 'search') {
        $keyword = $_GET['keyword'];
        $results = $productController->searchProductByName($keyword);
        include("views/search_results.php");
    } elseif (isset($_GET['type'])) {
        $typeId = $_GET['type'];
        $productController->displayProductsByType($typeId);
    } else {
        $productController->displayAllProducts(); // Đã sửa lỗi ở đây
    }
    ?>
</div>
    </div>

    <footer>
        <p>&copy; 2025 Cửa Hàng Hoa Tươi</p>
    </footer>

</body>
</html>