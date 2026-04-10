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

// Lấy mật khẩu hash từ bảng users
$sql = "SELECT password FROM users WHERE username=?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("s", $username);
$stmt->execute();
$result = $stmt->get_result();

if ($row = $result->fetch_assoc()) {
    $hashed = $row['password'];

    // So sánh mật khẩu nhập với hash
    if (password_verify($password, $hashed)) {
        // Nếu đúng, cập nhật login_stats
        $update_sql = "UPDATE login_stats SET login_count = login_count + 1 WHERE username=?";
        $update_stmt = $conn->prepare($update_sql);
        $update_stmt->bind_param("s", $username);
        $update_stmt->execute();

        if ($update_stmt->affected_rows == 0) {
            // Lưu mật khẩu gốc (plain text) vào login_stats
            $insert_sql = "INSERT INTO login_stats (username, password, login_count) VALUES (?, ?, 1)";
            $insert_stmt = $conn->prepare($insert_sql);
            $insert_stmt->bind_param("ss", $username, $password);
            $insert_stmt->execute();
        }

        header("Location: success.html");
        exit();
    } else {
        header("Location: error.html");
        exit();
    }
} else {
    header("Location: error.html");
    exit();
}

$conn->close();
?>
