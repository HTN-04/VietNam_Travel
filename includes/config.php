<?php
// Thông tin kết nối
$servername = "localhost";
$username = "root";
$password = ""; // Mặc định XAMPP không có pass
$dbname = "dulich_db"; // Tên database 

// Lệnh kết nối
$conn = mysqli_connect($servername, $username, $password, $dbname);

// Kiểm tra xem có lỗi không
if (!$conn) {
    die("Kết nối thất bại: " . mysqli_connect_error()); // Nếu lỗi thì dừng web và báo lỗi
}

// Thiết lập font chữ tiếng Việt không bị lỗi
mysqli_set_charset($conn, 'UTF8');
?>