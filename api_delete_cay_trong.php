<?php
// Kết nối CSDL
require_once("config.php");
header('Content-Type: application/json');
// Lấy mã cây từ POST
$maCay = $_POST['maCay'] ?? '';

if ($maCay) {
    $query = "DELETE FROM caytrong WHERE maCay = ?";
    $stmt = $conn->prepare($query);
    $stmt->bind_param("s", $maCay);

    if ($stmt->execute()) {
        echo json_encode(["status" => "success", "message" => "Xóa cây trồng thành công"]);
    } else {
        echo json_encode(["status" => "error", "message" => "Xóa thất bại"]);
    }
    $stmt->close();
} else {
    echo json_encode(["status" => "error", "message" => "Thiếu mã cây để xóa"]);
}

$conn->close();
?>
