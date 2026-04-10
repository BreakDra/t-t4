<?php
$servername = "localhost";
$db_username = "root";
$db_password = "An_cat_m0i";
$dbname     = "testdb";

$conn = new mysqli($servername, $db_username, $db_password, $dbname);

if ($conn->connect_error) {
    die("Kết nối thất bại: " . $conn->connect_error);
}

$username = $_POST['username'];
$password = $_POST['password'];

// Hash mật khẩu trước khi lưu
$hashed = password_hash($password, PASSWORD_DEFAULT);

$sql = "INSERT INTO users (username, password) VALUES (?, ?)";
$stmt = $conn->prepare($sql);
$stmt->bind_param("ss", $username, $hashed);

if ($stmt->execute()) {
    echo "Đăng ký thành công! <a href='login.html'>Đăng nhập ngay</a>";
} else {
    echo "Lỗi: " . $stmt->error;
}

$conn->close();
?>
