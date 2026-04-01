<?php
// Thông tin kết nối MySQL
$servername = "localhost";
$db_username = "root";
$db_password = "An_cat_m0i";   // mật khẩu MySQL
$dbname     = "testdb";       // tên database

// Kết nối tới MySQL
$conn = new mysqli($servername, $db_username, $db_password, $dbname);

// Kiểm tra kết nối
if ($conn->connect_error) {
    die("Kết nối thất bại: " . $conn->connect_error);
}

// Lấy dữ liệu từ form
$username = $_POST['username'];
$password = $_POST['password'];

// Truy vấn kiểm tra tài khoản
$sql    = "SELECT * FROM users WHERE username='$username' AND password='$password'";
$result = $conn->query($sql);

if ($result->num_rows > 0) {
    // Nếu đăng nhập đúng, chuyển hướng sang success.html
    header("Location: success.html");
    exit();
} else {
    // Nếu sai, chuyển hướng sang error.html
    header("Location: error.html");
    exit();
}

$conn->close();
?>
