<?php
require 'auth_check.php';
?>
<?php include '../includes/config.php'; ?>

<?php
// XỬ LÝ KHI BẤM NÚT LƯU
if (isset($_POST['submit'])) {
    $name = $_POST['name'];
    $desc = $_POST['description'];

    // Xử lý upload ảnh
    $image = $_FILES['image']['name']; // Lấy tên file
    $target = "../images/" . basename($image); // Đường dẫn lưu file

    // Câu lệnh SQL thêm mới
    $sql = "INSERT INTO locations (name, description, image_url) VALUES ('$name', '$desc', '$image')";

    if (mysqli_query($conn, $sql)) {
        // Di chuyển hình từ bộ nhớ tạm vào thư mục images
        move_uploaded_file($_FILES['image']['tmp_name'], $target);
        echo "<script>alert('Thêm thành công!'); window.location='index.php';</script>";
    } else {
        echo "Lỗi: " . mysqli_error($conn);
    }
}
?>

<!DOCTYPE html>
<html lang="vi">

<head>
    <title>Thêm Địa Điểm</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body>
    <div class="container mt-5">
        <div class="card shadow">
            <div class="card-header bg-primary text-white">Thêm địa điểm mới</div>
            <div class="card-body">
                <form method="POST" enctype="multipart/form-data">
                    <select name="category_id" class="form-control">
                        <?php
                        $cat_sql = "SELECT * FROM categories";
                        $cat_result = mysqli_query($conn, $cat_sql);
                        while ($cat = mysqli_fetch_assoc($cat_result)) {
                            echo "<option value='" . $cat['id'] . "'>" . $cat['name'] . "</option>";
                        }
                        ?>
                    </select>
                    <div class="mb-3">
                        <label>Tên địa điểm:</label>
                        <input type="text" name="name" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label>Mô tả ngắn:</label>
                        <textarea name="description" class="form-control" rows="3"></textarea>
                    </div>
                    <div class="mb-3">
                        <label>Hình ảnh:</label>
                        <input type="file" name="image" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label>Link Google Map (Iframe):</label>
                        <input type="text" name="map_link" class="form-control"
                            placeholder='Dán đoạn <iframe...> vào đây'>
                    </div>
                    <button type="submit" name="submit" class="btn btn-primary">Lưu lại</button>
                    <a href="index.php" class="btn btn-secondary">Hủy</a>
                </form>
            </div>
        </div>
    </div>
</body>

</html>