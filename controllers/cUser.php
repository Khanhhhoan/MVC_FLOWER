<?php
session_start(); // Bắt đầu session ở đầu file
include("../models/mUser.php");

class controlUser {
    public function cLogin($ID, $pwd) {
        $p = new modelUser();
        $user = $p->getUserByUsername($ID); // Lấy thông tin người dùng theo username

        if ($user && password_verify($pwd, $user['password'])) {
            // Đăng nhập thành công, lưu thông tin người dùng vào session
            $_SESSION['loggedin'] = true;
            $_SESSION['username'] = $user['username'];
            header("Location: ../index.php"); // Chuyển hướng đến trang chính
            exit();
        } else {
            // Đăng nhập thất bại, chuyển hướng trở lại trang đăng nhập với thông báo lỗi
            header("Location: ../views/dangnhap.php?error=1");
            exit();
        }
    }

    public function cRegis($ID, $pwd, $rePwd) {
        $p = new modelUser();

        if ($pwd != $rePwd) {
            echo '<script>alert("Mật khẩu không trùng khớp!"); window.location.href="../views/dangky.php";</script>';
            return;
        }

        if (!preg_match("/^[a-zA-Z0-9_]+$/", $ID)) {
            echo '<script>alert("Tên đăng nhập không hợp lệ. Chỉ được chứa chữ cái, số và dấu gạch dưới."); window.location.href="../views/dangky.php";</script>';
            return;
        }

        $chk = $p->mCheckID($ID);

        if ($chk && $chk->num_rows > 0) {
            echo '<script>alert("Tài khoản đã tồn tại!"); window.location.href="../views/dangky.php";</script>';
            return;
        } else {
            $hashedPassword = password_hash($pwd, PASSWORD_DEFAULT);
            $result = $p->mRegis($ID, $hashedPassword);
            if ($result) {
                echo '<script>alert("Đăng ký thành công!"); window.location.href="../views/dangnhap.php";</script>';
                return;
            } else {
                echo '<script>alert("Đăng ký thất bại. Vui lòng thử lại!"); window.location.href="../views/dangky.php";</script>';
                return;
            }
        }
    }

    public function register() {
        if ($_SERVER["REQUEST_METHOD"] == "POST") {
            $username = $_POST["username"];
            $password = $_POST["password"];
            $confirm_password = $_POST["confirm_password"];

            $this->cRegis($username, $password, $confirm_password);
        }
    }

    public function login() {
        if ($_SERVER["REQUEST_METHOD"] == "POST") {
            $username = $_POST["txtID"];
            $password = $_POST["txtPWD"];
            $this->cLogin($username, $password);
        }
    }

    public function logout() {
        session_start();
        session_destroy();
        header("Location: ../index.php");
        exit();
    }
}

// Xử lý action từ form
if (isset($_GET["action"])) {
    $action = $_GET["action"];
    $controllerUser = new controlUser();
    if ($action == "register") {
        $controllerUser->register();
    } elseif ($action == "login") {
        $controllerUser->login();
    } elseif ($action == "logout") {
        $controllerUser->logout();
    }
}
?>