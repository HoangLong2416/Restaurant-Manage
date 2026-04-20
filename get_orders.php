<?php
require_once 'config/connect.php';

header('Content-Type: application/json');

// =======================
// LẤY DANH SÁCH ĐƠN
// =======================
$sql = "SELECT * FROM donhang ORDER BY id ASC";
$result = $conn->query($sql);

$orders = [];

while ($row = $result->fetch_assoc()) {

    $order_id = (int)$row['id'];

    // =======================
    // LẤY CHI TIẾT MÓN
    // =======================
    $sql_items = "
        SELECT TenMonAn, SoLuong 
        FROM chitietdonhang 
        WHERE idDonHang = $order_id
    ";

    $items_result = $conn->query($sql_items);

    $items = [];

    while ($item = $items_result->fetch_assoc()) {
        $items[] = $item;
    }

    // =======================
    // GẮN ITEMS VÀO ORDER
    // =======================
    $row['items'] = $items;

    // ép kiểu cho chắc chắn (tránh bug JS)
    $row['TrangThai'] = (int)$row['TrangThai'];
    $row['id'] = (int)$row['id'];
    $row['idBan'] = (int)$row['idBan'];

    $orders[] = $row;
}

// =======================
// OUTPUT JSON
// =======================
echo json_encode($orders, JSON_UNESCAPED_UNICODE);