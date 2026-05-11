<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Đăng ký</title>
</head>
<body>

    <h2>Đăng ký tài khoản</h2>

    <form action="process_register.php" method="POST">

        <p>Họ tên</p>
        <input type="text" name="full_name">

        <p>Tên đăng nhập</p>
        <input type="text" name="username">

        <p>Email</p>
        <input type="email" name="email">

        <p>Mật khẩu</p>
        <input type="password" name="password">

        <br><br>

        <button type="submit">Đăng ký</button>

    </form>

    <p>
        Đã có tài khoản?
        <a href="login.php">Đăng nhập</a>
    </p>

</body>
</html>