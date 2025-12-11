<!DOCTYPE html>
<html lang="vi">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Du lịch Việt Nam</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
</head>

<body>
    <nav class="navbar navbar-expand-lg navbar-dark bg-primary shadow">
        <div class="container">
            <a class="navbar-brand fw-bold" href="index.php"><i class="fa-solid fa-plane"></i> VIETNAM TOUR</a>
            <div class="navbar-nav ms-auto">
                <a class="nav-link active" href="index.php">Trang chủ</a>
                <a class="nav-link" href="#">Liên hệ</a>
            </div>
        </div>
    </nav>

    <div id="chat-circle" class="btn btn-primary rounded-circle"
        style="position: fixed; bottom: 20px; right: 20px; width: 60px; height: 60px; display: flex; align-items: center; justify-content: center; font-size: 30px; cursor: pointer; z-index: 1000;"
        onclick="toggleChat()">
        <i class="fa-solid fa-robot"></i>
    </div>

    <div id="chat-box" class="card shadow"
        style="display: none; position: fixed; bottom: 90px; right: 20px; width: 320px; height: 400px; z-index: 1000;">
        <div class="card-header bg-primary text-white d-flex justify-content-between">
            <span>Trợ lý ảo Du lịch</span>
            <button type="button" class="btn-close btn-close-white" onclick="toggleChat()"></button>
        </div>
        <div class="card-body overflow-auto d-flex flex-column gap-2" id="chat-content"
            style="background: #f1f1f1; max-height: 300px;">
            <div class="align-self-start bg-success text-white p-2 rounded" style="max-width: 80%;">
                Chào bạn! Tôi có thể giúp gì?
            </div>
        </div>
        <div class="card-footer d-flex">
            <input type="text" id="user-input" class="form-control me-2" placeholder="Hỏi gì đó...">
            <button class="btn btn-primary" onclick="sendMessage()"><i class="fa-solid fa-paper-plane"></i></button>
        </div>
    </div>

    <script>
        // 1. Hàm bật tắt khung chat
        function toggleChat() {
            var box = document.getElementById('chat-box');
            box.style.display = (box.style.display === 'none') ? 'block' : 'none';
        }

        // 2. Hàm gửi tin nhắn và xử lý phản hồi (Cấu trúc Code AI giả lập)
        function sendMessage() {
            var input = document.getElementById('user-input').value.trim().toLowerCase();
            var chatContent = document.getElementById('chat-content');

            if (input == "") return;

            // Hiện tin nhắn người dùng
            chatContent.innerHTML +=
                `<div class="text-end mb-2"><span class="bg-primary text-white p-2 rounded">${document.getElementById('user-input').value}</span></div>`;
            document.getElementById('user-input').value = '';

            // LOGIC TRẢ LỜI (Rule-Based) - Bạn có thể thêm rules ở đây
            var reply = "Xin lỗi, tôi chưa hiểu. Hãy hỏi về 'giá vé', 'địa điểm', 'ăn uống'..."; // Câu mặc định

            if (input.includes("xin chào") || input.includes("hi")) reply = "Chào bạn! Chúc một ngày tốt lành.";
            else if (input.includes("cần thơ")) reply =
                "Cần Thơ có Chợ nổi Cái Răng, Bến Ninh Kiều và nhiều vườn trái cây.";
            else if (input.includes("giá") || input.includes("tiền")) reply =
                "Giá vé các địa điểm dao động từ 50k - 500k tùy nơi ạ.";
            else if (input.includes("liên hệ")) reply = "Bạn có thể gọi hotline: 1900 1234.";

            // Giả lập độ trễ cho giống người thật (500ms)
            setTimeout(function () {
                chatContent.innerHTML +=
                    `<div class="text-start mb-2"><span class="bg-white border p-2 rounded text-dark">${reply}</span></div>`;
                chatContent.scrollTop = chatContent.scrollHeight; // Tự cuộn xuống dưới
            }, 500);
        }
    </script>
</body>

</html>