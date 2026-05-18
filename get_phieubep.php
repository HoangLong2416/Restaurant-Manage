<?php

require_once 'config/connect.php';

header('Content-Type: application/json');

// =======================
// GET FILTER
// =======================

$date =
isset($_GET['date'])
? $_GET['date']
: '';

$status =
isset($_GET['status'])
? $_GET['status']
: 'all';

// =======================
// SQL
// =======================

$sql = "

SELECT *

FROM phieubep

WHERE 1
";

// lọc ngày
if($date != ''){

    $sql .= "

    AND DATE(NgayGio) = '$date'
    ";
}

// lọc trạng thái
if($status != 'all'){

    $sql .= "

    AND TrangThai = $status
    ";
}

$sql .= "

ORDER BY id ASC
";

// =======================
// QUERY
// =======================

$result = $conn->query($sql);

$data = [];

while($row = $result->fetch_assoc()){

    $row['TrangThai'] =
    (int)$row['TrangThai'];

    $row['idBan'] =
    (int)$row['idBan'];

    $row['idDonHang'] =
    (int)$row['idDonHang'];

    $row['GioGui'] =
    date(
        'H:i',
        strtotime($row['NgayGio'])
    );

    $data[] = $row;
}

// =======================
// JSON
// =======================

echo json_encode(
    $data,
    JSON_UNESCAPED_UNICODE
);