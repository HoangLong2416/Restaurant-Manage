
<?php

require_once 'config/connect.php';

header('Content-Type: application/json');

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $tableId =
    $_POST['table_id'] ?? null;

    // VALIDATE
    if (!$tableId) {

        echo json_encode([
            'status' => 'error',
            'msg' => 'Thiếu table_id'
        ]);

        exit();
    }

    // =======================
    // ĐÁNH DẤU ĐÃ THANH TOÁN
    // =======================

    $conn->query("

        UPDATE donhang

        SET DaThanhToan = 1

        WHERE idBan = $tableId
    ");

    // =======================
    // RESET TRẠNG THÁI BÀN
    // =======================

    $conn->query("

        UPDATE ban

        SET TrangThai = 0

        WHERE id = $tableId
    ");

    // =======================
    // SUCCESS
    // =======================

    echo json_encode([
        'status' => 'success',
        'msg' => 'Đã hoàn thành bàn'
    ]);

    exit();
}

?>

