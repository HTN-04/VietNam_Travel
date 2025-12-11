<?php
session_start(); // Khởi động phiên làm việc

// Kiểm tra: Nếu chưa có thẻ bài 'admin_logged_in' thì đuổi về trang login
if (!isset($_SESSION['admin_logged_in'])) {
    // Chuyển hướng về trang login.php (đang nằm cùng thư mục admin)
    header("Location: login.php");
    exit();
}
?>