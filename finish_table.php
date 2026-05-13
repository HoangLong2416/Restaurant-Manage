<?php
require_once 'config/connect.php';

header('Content-Type: application/json');

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    
    $tableId = $_POST['table_id'] ?? null;

    if (!$tableId) {
        echo json_encode(['status' => 'error', 'msg' => 'Thiếu table_id']);
        exit();
    }

    // =======================
    // XÓA TẤT CẢ ORDER CỦA BÀN
    // =======================
    
    // 1. Lấy danh sách donhang của bàn
    $sql_orders = "SELECT id FROM donhang WHERE idBan = $tableId";
    $result = $conn->query($sql_orders);

    $order_ids = [];
    while ($row = $result->fetch_assoc()) {
        $order_ids[] = $row['id'];
    }

    // 2. Xóa chi tiết từng order
    foreach ($order_ids as $order_id) {
        $conn->query("DELETE FROM chitietdonhang WHERE idDonHang = $order_id");
    }

    // 3. Xóa order
    $conn->query("DELETE FROM donhang WHERE idBan = $tableId");

    // =======================
    // CẬP NHẬT TRẠNG THÁI BÀN
    // =======================
    $conn->query("UPDATE ban SET TrangThai = 0 WHERE id = $tableId");

    echo json_encode(['status' => 'success', 'msg' => 'Đã hoàn thành bàn']);
    exit();
}

?>
