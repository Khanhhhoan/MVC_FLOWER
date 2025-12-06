<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Đăng Nhập</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f4f4f4;
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
            margin: 0;
        }
        .container {
            background-color: #fff;
            padding: 30px;
            border-radius: 8px;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
            width: 350px;
        }
        h2 {
            text-align: center;
            margin-bottom: 20px;
            color: #5cb85c;
        }
        .form-group {
            margin-bottom: 15px;
        }
        label {
            display: block;
            margin-bottom: 5px;
            font-weight: bold;
            color: #333;
        }
        input[type="text"],
        input[type="password"] {
            width: 100%;
            padding: 10px;
            border: 1px solid #ccc;
            border-radius: 4px;
            box-sizing: border-box;
            font-size: 16px;
        }
        button[type="submit"] {
            background-color: #5cb85c;
            color: white;
            padding: 12px 20px;
            border: none;
            border-radius: 4px;
            cursor: pointer;
            font-size: 16px;
            width: 100%;
        }
        button[type="submit"]:hover {
            background-color: #4cae4c;
        }
        .error-message {
            color: red;
            margin-top: 10px;
            text-align: center;
        }
    </style>
</head>
<body>
    <div class="container">
        <h2>Đăng Nhập</h2>
        <form action="../controllers/cUser.php?action=login" method="POST">
            <div class="form-group">
                <label for="txtID">Tên đăng nhập:</label>
                <input type="text" id="txtID" name="txtID" placeholder="Nhập tên đăng nhập">
            </div>
            <div class="form-group">
                <label for="txtPWD">Mật khẩu:</label>
                <input type="password" id="txtPWD" name="txtPWD" placeholder="Nhập mật khẩu">
            </div>
            <button type="submit" name="btnLogin">Đăng Nhập</button>
        </form>
        <?php
        if (isset($_GET['error'])) {
            echo '<p class="error-message">Đăng nhập thất bại. Vui lòng kiểm tra lại tên đăng nhập và mật khẩu.</p>';
        }
        ?>
        <p>Chưa có tài khoản? <a href="dangky.php">Đăng ký</a></p>
    </div>
</body>
</html>