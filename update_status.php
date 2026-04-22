<?php
require_once 'config/connect.php';

// ====== VALIDATE ======
if (!isset($_POST['id']) || !isset($_POST['status'])) {
    echo "Thiếu dữ liệu";
    exit;
}

$id = intval($_POST['id']);
$status = intval($_POST['status']);

// ====== UPDATE ĐƠN ======
$result1 = mysqli_query($conn, "
    UPDATE donhang 
    SET TrangThai = $status 
    WHERE id = $id
");

if (!$result1) {
    echo "Lỗi update donhang: " . mysqli_error($conn);
    exit;
}

// ====== LẤY ID BÀN ======
$result = mysqli_query($conn, "
    SELECT idBan FROM donhang WHERE id = $id
");

$row = mysqli_fetch_assoc($result);

if (!$row) {
    echo "Không tìm thấy đơn";
    exit;
}

$tableId = intval($row['idBan']);

// ====== MAP TRẠNG THÁI ======
$tableStatus = 0;

if ($status == 0) $tableStatus = 1; // waiting → có khách (vàng)
if ($status == 1) $tableStatus = 2; // processing → xanh dương
if ($status == 2) $tableStatus = 2; // done → vẫn xanh dương

// ====== UPDATE BÀN ======
$result2 = mysqli_query($conn, "
    UPDATE ban 
    SET TrangThai = $tableStatus 
    WHERE id = $tableId
");

if (!$result2) {
    echo "Lỗi update ban: " . mysqli_error($conn);
    exit;
}

// ====== SUCCESS ======
echo "ok";
?>