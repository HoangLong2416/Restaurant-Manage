
<?php

require_once 'config/connect.php';

// ====== VALIDATE ======
if (
    !isset($_POST['id']) ||
    !isset($_POST['status'])
) {

    echo "Thiếu dữ liệu";
    exit;
}

$id =
intval($_POST['id']);

$status =
intval($_POST['status']);


// ====== UPDATE PHIẾU BẾP ======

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


// ====== LẤY ID BÀN ======

$result = mysqli_query($conn, "

    SELECT idBan

    FROM phieubep

    WHERE id = $id
");

$row = mysqli_fetch_assoc($result);

if (!$row) {

    echo "Không tìm thấy phiếu bếp";
    exit;
}

$tableId =
intval($row['idBan']);


// ====== MAP TRẠNG THÁI ======

$tableStatus = 0;

// processing → vàng
if ($status == 0)
$tableStatus = 1;

// done → xanh
if ($status == 1)
$tableStatus = 2;


// ====== UPDATE BÀN ======

$result2 = mysqli_query($conn, "

    UPDATE ban

    SET TrangThai = $tableStatus

    WHERE id = $tableId
");

if (!$result2) {

    echo "Lỗi update ban: "
    . mysqli_error($conn);

    exit;
}


// ====== SUCCESS ======

echo "ok";
?>

