<?php

require_once 'config/connect.php';

// =======================
// VALIDATE
// =======================

if (
    !isset($_POST['id']) ||
    !isset($_POST['status'])
) {
    echo "Thiếu dữ liệu";
    exit;
}

$id = intval($_POST['id']);

$status = intval($_POST['status']);

// =======================
// UPDATE PHIẾU BẾP
// =======================

$result1 = mysqli_query($conn, "

    UPDATE phieubep

    SET TrangThai = $status

    WHERE id = $id
");

if (!$result1) {

    echo "Lỗi update phieubep: "
    . mysqli_error($conn);

    exit;
}

// =======================
// UPDATE CHI TIẾT ĐƠN
// =======================

$result2 = mysqli_query($conn, "

    UPDATE chitietdonhang

    SET TrangThai = $status

    WHERE idPhieuBep = $id
");

if (!$result2) {

    echo "Lỗi update chitietdonhang: "
    . mysqli_error($conn);

    exit;
}

// =======================
// SUCCESS
// =======================

echo "ok";