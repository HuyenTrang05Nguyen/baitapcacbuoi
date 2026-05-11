<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Đăng nhập</title>
</head>
<body>

    <h2>Đăng nhập</h2>

    <form action="process_login.php" method="POST">

        <p>Tên đăng nhập</p>
        <input type="text" name="username">

        <p>Mật khẩu</p>
        <input type="password" name="password">

        <br><br>

        <button type="submit">Đăng nhập</button>

    </form>

    <p>
        Chưa có tài khoản?
        <a href="register.php">Đăng ký</a>
    </p>

</body>
</html>