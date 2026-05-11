<?php
// Kết nối database
$conn = new mysqli("localhost", "root", "", "ltweb_users");

if ($conn->connect_error) {
    die("❌ Kết nối thất bại: " . $conn->connect_error);
}

// Lấy dữ liệu
$sql = "SELECT * FROM users";
$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Bài 2 - Users</title>
</head>
<body>

<h2>✅ Kết nối database thành công</h2>

<h2>Danh sách Users</h2>

<table border="1" cellpadding="10">
<tr>
    <th>ID</th>
    <th>Username</th>
    <th>Họ tên</th>
    <th>Email</th>
    <th>Ngày tạo</th>
</tr>

<?php
if ($result->num_rows > 0) {
    while($row = $result->fetch_assoc()) {
        echo "<tr>";
        echo "<td>".$row["id"]."</td>";
        echo "<td>".$row["username"]."</td>";
        echo "<td>".$row["full_name"]."</td>";
        echo "<td>".$row["email"]."</td>";
        echo "<td>".$row["created_at"]."</td>";
        echo "</tr>";
    }
} else {
    echo "<tr><td colspan='5'>Không có dữ liệu</td></tr>";
}
?>

</table>

</body>
</html>