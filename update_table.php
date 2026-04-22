<?php
require_once 'config/connect.php';

// kiểm tra request
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo json_encode(["success" => false, "message" => "Invalid request"]);
    exit;
}

// lấy dữ liệu
$id = $_POST['id'] ?? null;
$status = $_POST['status'] ?? null;

// validate
if (!$id || $status === null) {
    echo json_encode([
        "success" => false,
        "message" => "Thiếu id hoặc status"
    ]);
    exit;
}

// ép kiểu
$id = intval($id);
$status = intval($status);

// update bàn
$sql = "UPDATE ban SET TrangThai = $status WHERE id = $id";

if (mysqli_query($conn, $sql)) {
    echo json_encode([
        "success" => true,
        "message" => "Cập nhật bàn thành công",
        "id" => $id,
        "status" => $status
    ]);
} else {
    echo json_encode([
        "success" => false,
        "message" => "Lỗi SQL: " . mysqli_error($conn)
    ]);
}
?>