<?php
// Thông tin kết nối CSDL
$servername = "localhost";
$username   = "root";   // mặc định XAMPP
$password   = "";       // thường để trống
$dbname     = "db_hanghoa";

// Kết nối MySQL
$conn = new mysqli($servername, $username, $password, $dbname);

// Kiểm tra kết nối
if ($conn->connect_error) {
    die("Kết nối thất bại: " . $conn->connect_error);
}

// Thiết lập charset để tránh lỗi tiếng Việt
$conn->set_charset("utf8");
?>
