<?php
session_start();
session_unset();
session_destroy(); // Xóa sạch phiên làm việc
header("Location: login.php"); // Đá về trang đăng nhập
exit();
?>