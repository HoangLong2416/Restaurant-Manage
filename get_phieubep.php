<?php

require_once 'config/connect.php';

header('Content-Type: application/json');

$sql = "

SELECT *

FROM phieubep

ORDER BY id ASC
";

$result = $conn->query($sql);

$data = [];

while($row = $result->fetch_assoc()){

    $data[] = [

        'id' => (int)$row['id'],

        'idDonHang' =>
        (int)$row['idDonHang'],

        'idBan' =>
        (int)$row['idBan'],

        'NoiDung' =>
        $row['NoiDung'],

        'TrangThai' =>
        (int)$row['TrangThai'],

        'GioGui' =>
        date(
            'H:i',
            strtotime($row['NgayGio'])
        )
    ];
}

echo json_encode($data);