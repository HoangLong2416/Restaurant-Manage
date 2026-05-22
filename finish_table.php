
<?php

require_once 'config/connect.php';

header('Content-Type: application/json');

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $tableId =
    isset($_POST['table_id'])
    ? (int)$_POST['table_id']
    : 0;

    // VALIDATE
    if ($tableId <= 0){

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

