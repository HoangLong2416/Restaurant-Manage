<?php

require_once 'config/connect.php';

// =======================
// VALIDATE
// =======================

if(

    !isset($_POST['id']) ||

    !isset($_POST['status'])

){

    echo "Thiếu dữ liệu";

    exit;
}

$id =
intval($_POST['id']);

$status =
intval($_POST['status']);

// =======================
// UPDATE PHIẾU BẾP
// =======================

$result1 = mysqli_query($conn, "

    UPDATE phieubep

    SET TrangThai = $status

    WHERE id = $id
");

if(!$result1){

    echo "Lỗi update phieubep: "

    . mysqli_error($conn);

    exit;
}

// =======================
// LẤY ĐƠN + BÀN
// =======================

$get = mysqli_query($conn, "

    SELECT
    idDonHang,
    idBan

    FROM phieubep

    WHERE id = $id

    LIMIT 1
");

$row =
mysqli_fetch_assoc($get);

if(!$row){

    echo "Không tìm thấy phiếu";

    exit;
}

$orderId =
(int)$row['idDonHang'];

$tableId =
(int)$row['idBan'];

// =======================
// UPDATE CHI TIẾT ĐƠN
// =======================

$result2 = mysqli_query($conn, "

    UPDATE chitietdonhang

    SET TrangThai = $status

    WHERE idDonHang = $orderId
");

if(!$result2){

    echo "Lỗi update chitietdonhang: "

    . mysqli_error($conn);

    exit;
}

// =======================
// CHECK CÒN MÓN ĐANG LÀM?
// =======================

$check = mysqli_query($conn, "

    SELECT COUNT(*) as total

    FROM chitietdonhang c

    INNER JOIN donhang d

    ON c.idDonHang = d.id

    WHERE d.idBan = $tableId

    AND d.DaThanhToan = 0

    AND c.TrangThai = 0
");

$processing =
mysqli_fetch_assoc($check);

// =======================
// MAP TRẠNG THÁI BÀN
// =======================

// 0 = trống
// 1 = hoàn thành
// 2 = đang làm

$tableStatus = 1;

// còn món processing
if($processing['total'] > 0){

    $tableStatus = 2;
}

// =======================
// UPDATE BÀN
// =======================

$result3 = mysqli_query($conn, "

    UPDATE ban

    SET TrangThai = $tableStatus

    WHERE id = $tableId
");

if(!$result3){

    echo "Lỗi update bàn: "

    . mysqli_error($conn);

    exit;
}

// =======================
// SUCCESS
// =======================

echo "ok";