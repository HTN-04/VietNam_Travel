<?php
include 'includes/config.php';
include 'includes/header.php';

// Lấy ID từ trên thanh địa chỉ (Ví dụ: detail.php?id=1)
if (isset($_GET['id'])) {
    $id = $_GET['id'];
    $sql = "SELECT * FROM locations WHERE id = $id";
    $result = mysqli_query($conn, $sql);
    $row = mysqli_fetch_assoc($result);
}
?>

<div class="row">
    <div class="col-md-6">
        <img src="images/<?php echo $row['image_url']; ?>" class="img-fluid rounded shadow" alt="">
    </div>

    <div class="col-md-6">
        <h2 class="text-primary"><?php echo $row['name']; ?></h2>
        <p class="text-muted"><i class="fa-regular fa-clock"></i> Ngày đăng: <?php echo $row['created_at']; ?></p>
        <hr>
        <div class="content">
            <p><strong>Mô tả ngắn:</strong> <?php echo $row['description']; ?></p>
            <p><?php echo $row['content']; // Nội dung chi tiết ?></p>
        </div>
        <div class="map-container mt-4">
            <h5>Vị trí trên bản đồ:</h5>
            <?php echo $row['map_link']; ?>
        </div>

        <button class="btn btn-primary mt-3"
            onclick="document.getElementById('user-input').value='Tôi muốn đi <?php echo $row['name']; ?>'; toggleChat();">
            <i class="fa-solid fa-robot"></i> Chat tư vấn ngay
        </button>
        <a href="index.php" class="btn btn-secondary mt-3">Quay lại</a>
    </div>
</div>

<?php include 'includes/footer.php'; ?>