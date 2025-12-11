<?php
// check_key.php
$apiKey = 'AIzaSyAckxfF7th1LZsGvL9uy3WG09xQEhjr2Cw';
// URL lấy danh sách các Model mà Key này được phép dùng
$url = "https://generativelanguage.googleapis.com/v1beta/models?key=" . $apiKey;

$ch = curl_init($url);
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false); // Tắt kiểm tra SSL cho XAMPP
$response = curl_exec($ch);
curl_close($ch);

$result = json_decode($response, true);

echo "<h1>KẾT QUẢ KIỂM TRA:</h1>";
if (isset($result['models'])) {
    echo "<p style='color:green'>✅ Key hoạt động tốt! Các model được phép dùng:</p>";
    echo "<ul>";
    foreach ($result['models'] as $model) {
        // Chỉ hiện các model tạo nội dung (generateContent)
        if (in_array("generateContent", $model['supportedGenerationMethods'])) {
            echo "<li><strong>" . $model['name'] . "</strong></li>";
        }
    }
    echo "</ul>";
} else {
    echo "<p style='color:red'>❌ Lỗi rồi: " . htmlspecialchars($response) . "</p>";
    echo "<p>Gợi ý: Key của bạn có thể bị sai, hoặc chưa chọn đúng Project.</p>";
}
?>