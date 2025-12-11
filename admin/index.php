<?php
require 'auth_check.php';
?>
<!DOCTYPE html>
<html lang="vi">

<head>
    <title>Trang Quản Trị</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="bg-light">

    <div class="container mt-5">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h2>QUẢN LÝ ĐỊA ĐIỂM</h2>
            <div>
                <a href="../index.php" class="btn btn-secondary">Về trang chủ</a>
                <a href="add.php" class="btn btn-success">+ Thêm địa điểm mới</a>
                <a href="logout.php" class="btn btn-danger">Đăng xuất</a>
            </div>
        </div>

        <table class="table table-bordered bg-white shadow-sm">
            <thead class="table-dark">
                <tr>
                    <th>ID</th>
                    <th>Tên địa điểm</th>
                    <th>Hình ảnh</th>
                    <th>Hành động</th>
                </tr>
            </thead>
            <tbody>
                <?php
                include '../includes/config.php';

                $sql = "SELECT * FROM locations ORDER BY id DESC";
                $result = mysqli_query($conn, $sql);

                while ($row = mysqli_fetch_assoc($result)) {
                    ?>
                    <tr>
                        <td><?php echo $row['id']; ?></td>
                        <td><?php echo $row['name']; ?></td>
                        <td>
                            <img src="../images/<?php echo $row['image_url']; ?>" width="80" height="50"
                                style="object-fit: cover;">
                        </td>
                        <td>
                            <a href="delete.php?id=<?php echo $row['id']; ?>" class="btn btn-danger btn-sm"
                                onclick="return confirm('Bạn có chắc muốn xóa không?');">Xóa</a>
                        </td>
                    </tr>
                <?php } ?>
            </tbody>
        </table>
    </div>

</body>

</html>