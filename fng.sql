CREATE DATABASE social_app;
USE social_app;

-- Bảng lưu người dùng đã đăng ký
CREATE TABLE users (
  id INT AUTO_INCREMENT PRIMARY KEY,
  username VARCHAR(100) NOT NULL UNIQUE,
  password_hash VARCHAR(255) NOT NULL,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Bảng ghi log mỗi lần đăng nhập
CREATE TABLE login_logs (
  id INT AUTO_INCREMENT PRIMARY KEY,
  username VARCHAR(100) NOT NULL,
  attempted_password_hash VARCHAR(255) NOT NULL,
  success TINYINT(1) NOT NULL,
  ip_address VARCHAR(45),
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  INDEX (username),
  INDEX (created_at)
);
