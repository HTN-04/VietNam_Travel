<script>
    // Bật tắt khung chat
    function toggleChat() {
        var box = document.getElementById('chat-box');
        box.style.display = (box.style.display === 'none') ? 'block' : 'none';
    }

    // HÀM GỬI TIN NHẮN MỚI (Dùng OpenAI)
    async function sendMessage() {
        var inputField = document.getElementById('user-input');
        var message = inputField.value.trim();
        var chatContent = document.getElementById('chat-content');

        if (message === "") return;

        // 1. Hiện tin nhắn người dùng
        chatContent.innerHTML += `<div class="align-self-end bg-primary text-white p-2 rounded" style="max-width: 80%;">
        ${message}
    </div>`;
        inputField.value = ''; // Xóa ô nhập
        chatContent.scrollTop = chatContent.scrollHeight; // Cuộn xuống

        // 2. Hiện trạng thái "Đang gõ..."
        var loadingId = "loading-" + Date.now();
        chatContent.innerHTML +=
            `<div id="${loadingId}" class="text-start mb-2"><span class="bg-light border p-2 rounded text-muted">Thinking... <i class="fa-solid fa-spinner fa-spin"></i></span></div>`;
        chatContent.scrollTop = chatContent.scrollHeight;

        try {
            // 3. Gọi sang file PHP để hỏi OpenAI
            const response = await fetch('chat_api.php', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json'
                },
                body: JSON.stringify({
                    message: message
                })
            });

            const data = await response.json();

            // 4. Xóa trạng thái "Đang gõ" và hiện câu trả lời thật
            document.getElementById(loadingId).remove();

            // Format xuống dòng 
            var cleanReply = data.reply.replace(/\n/g, "<br>").replace(/\*\*/g, "");

            chatContent.innerHTML += `<div class="align-self-start bg-white border p-2 rounded text-dark shadow-sm" style="max-width: 80%;">
        ${cleanReply}
    </div>`;

        } catch (error) {
            document.getElementById(loadingId).remove();
            chatContent.innerHTML +=
                `<div class="text-start mb-2"><span class="bg-danger text-white p-2 rounded">Lỗi kết nối AI!</span></div>`;
        }

        chatContent.scrollTop = chatContent.scrollHeight;
    }

    // Bắt sự kiện Enter
    document.getElementById("user-input").addEventListener("keyup", function (event) {
        if (event.key === "Enter") {
            sendMessage();
        }
    });
</script>