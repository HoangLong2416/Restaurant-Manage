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
// 1 = đã thanh toán
$sql = "
SELECT *
FROM donhang
WHERE DaThanhToan = 0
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

$orders = [];

while($row = $result->fetch_assoc()){

    $order_id = (int)$row['id'];

    // =======================
    // ITEMS
    // =======================

    $sql_items = "
        SELECT TenMonAn, SoLuong
        FROM chitietdonhang
        WHERE idDonHang = $order_id
    ";

    $items_result =
    $conn->query($sql_items);

    $items = [];

    while($item =
    $items_result->fetch_assoc()){

        $items[] = $item;
    }

    // =======================
    // FORMAT
    // =======================

    $row['items'] = $items;

    $row['TrangThai'] =
    (int)$row['TrangThai'];

    $row['id'] =
    (int)$row['id'];

    $row['idBan'] =
    (int)$row['idBan'];

    // giờ gửi món
    $row['GioGui'] = date(
        'H:i',
        strtotime($row['NgayGio'])
    );

    $orders[] = $row;
}

// =======================
// JSON
// =======================

echo json_encode(
    $orders,
    JSON_UNESCAPED_UNICODE
);
?>