<?php
include 'includes/config.php';
include 'includes/header.php';
?>

<div class="container mt-4 mb-5">
    <div class="card bg-light border-0 shadow-sm">
        <div class="card-body">
            <h4 class="text-center text-primary mb-3"><i class="fa-solid fa-magnifying-glass"></i> Tìm kiếm địa điểm
            </h4>
            <form action="index.php" method="GET">
                <div class="row g-2">
                    <div class="col-md-4">
                        <input type="text" name="keyword" class="form-control"
                            placeholder="Nhập tên địa điểm hoặc Tỉnh (VD: Đà Lạt, Lâm Đồng)..."
                            value="<?php echo isset($_GET['keyword']) ? $_GET['keyword'] : ''; ?>">
                    </div>

                    <div class="col-md-3">
                        <select name="category" class="form-select">
                            <option value="">-- Tất cả các miền --</option>
                            <?php
                            $cat_sql = "SELECT * FROM categories";
                            $cat_res = mysqli_query($conn, $cat_sql);
                            while ($cat = mysqli_fetch_assoc($cat_res)) {
                                $selected = (isset($_GET['category']) && $_GET['category'] == $cat['id']) ? 'selected' : '';
                                echo "<option value='" . $cat['id'] . "' $selected>" . $cat['name'] . "</option>";
                            }
                            ?>
                        </select>
                    </div>

                    <div class="col-md-3">
                        <select name="type" class="form-select">
                            <option value="">-- Loại hình du lịch --</option>
                            <option value="Biển" <?php if (isset($_GET['type']) && $_GET['type'] == 'Biển')
                                echo 'selected'; ?>>Du lịch Biển
                            </option>
                            <option value="Núi" <?php if (isset($_GET['type']) && $_GET['type'] == 'Núi')
                                echo 'selected'; ?>>Du lịch Núi
                            </option>
                            <option value="Tâm linh" <?php if (isset($_GET['type']) && $_GET['type'] == 'Tâm linh')
                                echo 'selected'; ?>>Tâm linh
                            </option>
                            <option value="Sông nước" <?php if (isset($_GET['type']) && $_GET['type'] == 'Sông nước')
                                echo 'selected'; ?>>Sông
                                nước</option>
                            <option value="Văn hóa" <?php if (isset($_GET['type']) && $_GET['type'] == 'Văn hóa')
                                echo 'selected'; ?>>Văn hóa -
                                Lịch sử</option>
                        </select>
                    </div>

                    <div class="col-md-2">
                        <button type="submit" class="btn btn-primary w-100">Tìm kiếm</button>
                    </div>
                </div>
            </form>
        </div>
    </div>
</div>

<div class="text-center mb-4">
    <?php
    // Xây dựng câu lệnh SQL Tìm kiếm thông minh
    $sql = "SELECT * FROM locations WHERE 1=1"; // Kỹ thuật 1=1 giúp nối chuỗi dễ hơn
    
    // 1. Nếu có nhập từ khóa (Tìm theo Tên HOẶC Tỉnh)
    if (isset($_GET['keyword']) && !empty($_GET['keyword'])) {
        $key = $_GET['keyword'];
        $sql .= " AND (name LIKE '%$key%' OR province LIKE '%$key%')";
    }

    // 2. Nếu có chọn Miền
    if (isset($_GET['category']) && !empty($_GET['category'])) {
        $cat_id = $_GET['category'];
        $sql .= " AND category_id = '$cat_id'";
    }

    // 3. Nếu có chọn Loại hình
    if (isset($_GET['type']) && !empty($_GET['type'])) {
        $type = $_GET['type'];
        $sql .= " AND tourism_type LIKE '%$type%'";
    }

    $sql .= " ORDER BY id DESC"; // Mới nhất lên đầu
    $result = mysqli_query($conn, $sql);

    // Đếm số kết quả
    $count = mysqli_num_rows($result);
    ?>

    <h2>KHÁM PHÁ VIỆT NAM</h2>
    <p class="text-muted">Hàng ngàn địa điểm hấp dẫn đang chờ bạn</p>
    <p class="text-muted">Tìm thấy <b><?php echo $count; ?></b> địa điểm phù hợp</p>
</div>

<div class="row">
    <?php
    // Vòng lặp hiển thị kết quả (Code cũ của bạn, chỉ thay đổi biến $result)
    if ($count > 0) {
        while ($row = mysqli_fetch_assoc($result)) {
            ?>
            <div class="col-md-4 mb-4">
                <div class="card h-100 shadow-sm">
                    <img src="images/<?php echo $row['image_url']; ?>" class="card-img-top"
                        style="height: 200px; object-fit: cover;">
                    <div class="card-body">
                        <h5 class="card-title"><?php echo $row['name']; ?></h5>

                        <p class="mb-1"><small class="text-muted"><i class="fa-solid fa-location-dot"></i>
                                <?php echo $row['province']; ?></small></p>
                        <span class="badge bg-info text-dark mb-2"><?php echo $row['tourism_type']; ?></span>

                        <p class="card-text text-truncate"><?php echo $row['description']; ?></p>

                        <a href="detail.php?id=<?php echo $row['id']; ?>" class="btn btn-outline-primary btn-sm">Xem chi
                            tiết</a>
                        <button class="btn btn-sm btn-info text-white"
                            onclick="document.getElementById('user-input').value='Tư vấn <?php echo $row['name']; ?>'; toggleChat();">
                            <i class="fa-solid fa-comment-dots"></i> Hỏi Bot
                        </button>
                    </div>
                </div>
            </div>
        <?php
        }
    } else {
        echo "<div class='alert alert-warning text-center w-100'>Không tìm thấy địa điểm nào phù hợp! Hãy thử từ khóa khác.</div>";
    }
    ?>
</div>

<?php include 'includes/footer.php'; ?>