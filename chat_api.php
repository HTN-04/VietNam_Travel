<?php

// 1. CẤU HÌNH API KEY
$apiKey = 'AIzaSyAckxfF7th1LZsGvL9uy3WG09xQEhjr2Cw';

// 2. CẤU HÌNH URL GOOGLE GEMINI 
$url = "https://generativelanguage.googleapis.com/v1beta/models/gemini-flash-latest:generateContent?key=" . $apiKey;

// 3. NHẬN DỮ LIỆU TỪ CLIENT
$inputJSON = file_get_contents('php://input');
$input = json_decode($inputJSON, TRUE);
$userMessage = $input['message'] ?? '';

if (empty($userMessage)) {
    echo json_encode(['reply' => 'Lỗi: Không có tin nhắn']);
    exit;
}

// 4. TẠO NGỮ CẢNH (PROMPT) - Dạy AI cách trả lời
$contextData = "
Bạn là trợ lý ảo của website 'Việt Nam Travel', là một chuyên gia về du lịch Việt Nam. Hãy trả lời ngắn gọn, vui vẻ, có sử dụng emoji.
Chỉ trả lời về du lịch Việt Nam. Nếu hỏi vấn đề khác, hãy từ chối khéo.
Câu hỏi của khách: ";

$finalPrompt = $contextData . $userMessage;

// 5. CẤU TRÚC GỬI DỮ LIỆU (Theo chuẩn Google)
$data = [
    "contents" => [
        [
            "parts" => [
                ["text" => $finalPrompt]
            ]
        ]
    ]
];

// 6. GỬI REQUEST (Dùng cURL)
$ch = curl_init($url);
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
curl_setopt($ch, CURLOPT_POST, true);
curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($data));
curl_setopt($ch, CURLOPT_HTTPHEADER, [
    'Content-Type: application/json'
]);

// --- QUAN TRỌNG: DÒNG NÀY ĐỂ SỬA LỖI TRÊN XAMPP ---
curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
// --------------------------------------------------

$response = curl_exec($ch);

if (curl_errno($ch)) {
    echo json_encode(['reply' => 'Lỗi kết nối Server: ' . curl_error($ch)]);
    exit;
}
curl_close($ch);

// 7. XỬ LÝ KẾT QUẢ
$result = json_decode($response, true);

// Lấy nội dung trả lời
if (isset($result['candidates'][0]['content']['parts'][0]['text'])) {
    $botReply = $result['candidates'][0]['content']['parts'][0]['text'];
} else {
    // In ra lỗi cụ thể nếu Google từ chối
    if (isset($result['error']['message'])) {
        $botReply = "Lỗi từ Google: " . $result['error']['message'];
    } else {
        $botReply = "Xin lỗi, hệ thống đang bận. (Không nhận được phản hồi hợp lệ)";
    }
}

echo json_encode(['reply' => $botReply]);
?>