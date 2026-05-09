<?php
session_start();

$user = "admin";
$pass = "Admin@123";

// Nếu đã đăng nhập
if (isset($_SESSION["login"])) {
    echo "Đăng nhập thành công!<br>";
    echo "Xin chào: " . $_SESSION["user"] . "<br>";
    echo "<a href='?logout=1'>Đăng xuất</a>";
    exit();
}

// Logout
if (isset($_GET["logout"])) {
    session_destroy();
    header("Location: login.html");
    exit();
}

// Xử lý login
if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $u = $_POST["username"];
    $p = $_POST["password"];

    if ($u === "" || $p === "") {
        echo "Không được để trống!<br>";
        echo "<a href='login.html'>Quay lại</a>";
    }
    elseif ($u === $user && $p === $pass) {
        $_SESSION["login"] = true;
        $_SESSION["user"] = $u;

        header("Location: login.php");
    } else {
        echo "Sai tài khoản hoặc mật khẩu!<br>";
        echo "<a href='login.html'>Thử lại</a>";
    }
} else {
    header("Location: login.html");
}
?>