<?php
require_once 'config/connect.php';

$result = $conn->query("
    SELECT * FROM donhang 
    ORDER BY id ASC
");

$orders = [];

while ($row = $result->fetch_assoc()) {

    $id = $row['id'];

    $items = $conn->query("
        SELECT * FROM chitietdonhang 
        WHERE idDonHang = $id
    ");

    $list = [];

    while ($i = $items->fetch_assoc()) {
        $list[] = $i;
    }

    $row['items'] = $list;
    $orders[] = $row;
}

echo json_encode($orders);