<?php
// Trả về định dạng JSON
header('Content-Type: application/json');

// Kết nối CSDL
include 'config.php';

// Lấy dữ liệu từ POST
$maCay = $_POST['maCay'] ?? null;
$tenCay = $_POST['tenCay'] ?? null;
$cachSuDung = $_POST['cachSuDung'] ?? null;

// Kiểm tra dữ liệu đầu vào
if (!$maCay || !$tenCay) {
    echo json_encode([
        "status" => "error",
        "message" => "Thiếu MaCay hoặc TenCay"
    ]);
    exit;
}

// Câu lệnh SQL đơn giản (không dùng prepare để giữ đơn giản)
$sql = "INSERT INTO caytrong (maCay, tenCay, cachSuDung) 
        VALUES ('$maCay', '$tenCay', '$cachSuDung')";

if (mysqli_query($conn, $sql)) {
    echo json_encode([
        "status" => "success",
        "message" => "Thêm cây trồng thành công"
    ]);
} else {
    echo json_encode([
        "status" => "error",
        "message" => "Lỗi: " . mysqli_error($conn)
    ]);
}

// Đóng kết nối
mysqli_close($conn);
?>
