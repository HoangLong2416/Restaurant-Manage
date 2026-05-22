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

// =======================
// SQL
// =======================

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

$sql .= "

ORDER BY id ASC
";

// =======================
// QUERY
// =======================

$result = $conn->query($sql);

$orders = [];

while($row = $result->fetch_assoc()){

    $order_id =
    (int)$row['id'];

    // =======================
    // ITEMS
    // =======================

    $sql_items = "

    SELECT

    TenMonAn,

    SoLuong,

    DonGia,

    TrangThai,

    idPhieuBep

    FROM chitietdonhang

    WHERE idDonHang = $order_id

    ";

    $items_result =
    $conn->query($sql_items);

    $items = [];

    while(
        $item =
        $items_result->fetch_assoc()
    ){

        $item['DonGia'] =
        (int)$item['DonGia'];

        $item['TrangThai'] =
        (int)$item['TrangThai'];

        $item['idPhieuBep'] =
        (int)$item['idPhieuBep'];

        $items[] = $item;
    }

    // =======================
    // FORMAT
    // =======================

    $row['items'] =
    $items;

    $row['TongTien'] =
    (int)$row['TongTien'];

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