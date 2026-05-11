<?php
require 'db.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $full_name = trim($_POST['full_name']);
    $username = trim($_POST['username']);
    $email = trim($_POST['email']);
    $password = trim($_POST['password']);

    // Kiểm tra rỗng
    if (
        empty($full_name) ||
        empty($username) ||
        empty($email) ||
        empty($password)
    ) {
        die("Vui lòng nhập đầy đủ thông tin");
    }

    // Username 4-30 ký tự
    if (strlen($username) < 4 || strlen($username) > 30) {
        die("Username phải từ 4 đến 30 ký tự");
    }

    // Password tối thiểu 8 ký tự
    if (strlen($password) < 8) {
        die("Mật khẩu tối thiểu 8 ký tự");
    }

    // Kiểm tra email hợp lệ
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        die("Email không hợp lệ");
    }

    // Kiểm tra trùng username hoặc email
    $sql_check = "SELECT id FROM users WHERE username = ? OR email = ?";
    $stmt_check = $conn->prepare($sql_check);

    $stmt_check->bind_param("ss", $username, $email);

    $stmt_check->execute();

    $result = $stmt_check->get_result();

    if ($result->num_rows > 0) {
        die("Username hoặc email đã tồn tại");
    }

    // Mã hóa mật khẩu
    $hashed_password = password_hash($password, PASSWORD_DEFAULT);

    // Insert dữ liệu
    $sql = "INSERT INTO users(full_name, username, email, password)
            VALUES (?, ?, ?, ?)";

    $stmt = $conn->prepare($sql);

    $stmt->bind_param(
        "ssss",
        $full_name,
        $username,
        $email,
        $hashed_password
    );

    if ($stmt->execute()) {
        echo "Đăng ký thành công <br>";
        echo "<a href='login.php'>Đăng nhập</a>";
    } else {
        echo "Lỗi đăng ký";
    }

    $stmt->close();
    $stmt_check->close();
    $conn->close();
}
?>