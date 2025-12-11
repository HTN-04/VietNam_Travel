<?php
require 'auth_check.php'; 
?>
<?php
    include '../includes/config.php';

    if(isset($_GET['id'])) {
        $id = $_GET['id'];
        $sql = "DELETE FROM locations WHERE id = $id";
        
        if(mysqli_query($conn, $sql)) {
            header("Location: index.php"); // Quay về trang quản lý
        } else {
            echo "Lỗi xóa: " . mysqli_error($conn);
        }
    }
?>